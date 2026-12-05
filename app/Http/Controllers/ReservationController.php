<?php

namespace App\Http\Controllers;

use App\Models\CarrinhoReserva;
use App\Models\CarrinhoReservaItem;
use App\Models\FarmaciaMedicamento;
use App\Models\PharmacyNotification;
use App\Models\PharmacyPayout;
use App\Services\MpesaGateway;
use App\Models\Reserva;
use App\Models\ReservaItem;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;
use Throwable;

class ReservationController extends Controller
{
    public function cart(Request $request): View
    {
        $query = trim((string) session('patient_last_public_query', ''));
        $cart = $this->getOrCreateCart((int) $request->user()->id);
        $cartItems = $cart->itens()
            ->with(['farmacia', 'medicamento'])
            ->orderByDesc('selecionado')
            ->orderByDesc('criado_em')
            ->get();

        $viewItems = $this->buildCartViewItems($cartItems);
        $selectedSummary = $this->buildSelectedCartSummary($viewItems);
        $paidReservations = Reserva::query()
            ->with(['farmacia', 'itens.medicamento'])
            ->where('paciente_id', (int) $request->user()->id)
            ->whereHas('itens', fn ($query) => $query->where('estado_pagamento', 'like', 'pago_%'))
            ->orderByDesc('criado_em')
            ->limit(6)
            ->get();

        return view('patient.cart', [
            'cartItems' => $viewItems,
            'selectedSummary' => $selectedSummary,
            'query' => $query,
            'paidReservations' => $paidReservations,
        ]);
    }

    public function addToCart(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'farmacia_id' => ['required', 'integer', 'exists:pharmacies,id'],
            'medicamento_id' => ['required', 'integer', 'exists:medicines,id'],
            'quantidade' => ['required', 'integer', 'min:1', 'max:999'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $patientId = (int) $request->user()->id;
        $catalogItem = $this->resolveCatalogItem((int) $data['farmacia_id'], (int) $data['medicamento_id']);
        if (! $catalogItem) {
            throw ValidationException::withMessages([
                'quantidade' => 'Este medicamento não está disponível para reserva nesta farmácia.',
            ]);
        }

        $cart = $this->getOrCreateCart($patientId);
        $existingItem = $cart->itens()
            ->where('farmacia_id', (int) $data['farmacia_id'])
            ->where('medicamento_id', (int) $data['medicamento_id'])
            ->first();

        $targetQuantity = (int) $data['quantidade'] + (int) ($existingItem?->quantidade ?? 0);
        $availableStock = $this->availableStockForReservation(
            (int) $data['farmacia_id'],
            (int) $data['medicamento_id'],
            $catalogItem
        );

        if ($availableStock < $targetQuantity) {
            throw ValidationException::withMessages([
                'quantidade' => 'A quantidade total no carrinho excede o estoque disponível neste momento.',
            ]);
        }

        if ($existingItem) {
            $existingItem->quantidade = $targetQuantity;
            $existingItem->selecionado = true;
            $existingItem->save();
        } else {
            $cart->itens()->create([
                'farmacia_id' => (int) $data['farmacia_id'],
                'medicamento_id' => (int) $data['medicamento_id'],
                'quantidade' => (int) $data['quantidade'],
                'selecionado' => true,
            ]);
        }

        $query = trim((string) ($data['q'] ?? ''));
        if ($query !== '') {
            session(['patient_last_public_query' => $query]);
			
        }

        if ($request->expectsJson() || $request->ajax()) {
            $cart->loadCount('itens');

            return response()->json([
                'message' => 'Item adicionado ao carrinho com sucesso.',
                'cart_url' => route('patient.cart.show'),
                'cart_items_count' => (int) $cart->itens_count,
                'item' => [
                    'farmacia_id' => (int) $data['farmacia_id'],
                    'medicamento_id' => (int) $data['medicamento_id'],
                    'quantidade' => $targetQuantity,
                ],
            ]);
        }

        return redirect()
            ->route('patient.cart.show')
            ->with('status', 'Item adicionado ao carrinho com sucesso.');
    }

    public function updateCartItem(Request $request, CarrinhoReservaItem $cartItem): RedirectResponse|JsonResponse
    {
        $this->ensureCartItemOwnership($cartItem, (int) $request->user()->id);

        $data = $request->validate([
            'quantidade' => ['required', 'integer', 'min:1', 'max:999'],
            'selecionado' => ['nullable', 'boolean'],
        ]);

        $catalogItem = $this->resolveCatalogItem((int) $cartItem->farmacia_id, (int) $cartItem->medicamento_id);
        if (! $catalogItem) {
            throw ValidationException::withMessages([
                'quantidade' => 'Este item deixou de estar disponível. Remova-o do carrinho.',
            ]);
        }

        $availableStock = $this->availableStockForReservation(
            (int) $cartItem->farmacia_id,
            (int) $cartItem->medicamento_id,
            $catalogItem
        );

        if ($availableStock < (int) $data['quantidade']) {
            throw ValidationException::withMessages([
                'quantidade' => 'A quantidade informada é maior do que o estoque disponível neste momento.',
            ]);
        }

        $cartItem->quantidade = (int) $data['quantidade'];
        if (array_key_exists('selecionado', $data)) {
            $cartItem->selecionado = (bool) $data['selecionado'];
        }
        $cartItem->save();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Item do carrinho atualizado.',
                'item' => [
                    'id' => (int) $cartItem->id,
                    'quantidade' => (int) $cartItem->quantidade,
                    'selecionado' => (bool) $cartItem->selecionado,
                ],
            ]);
        }

        return back()->with('status', 'Item do carrinho atualizado.');
    }

    public function removeCartItem(Request $request, CarrinhoReservaItem $cartItem): RedirectResponse|JsonResponse
    {
        $this->ensureCartItemOwnership($cartItem, (int) $request->user()->id);
        $cartItem->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Item removido do carrinho.',
            ]);
        }

        return back()->with('status', 'Item removido do carrinho.');
    }

    public function prepareCheckout(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'selected_items' => ['nullable', 'array'],
            'selected_items.*' => ['integer'],
        ]);

        $cart = $this->getOrCreateCart((int) $request->user()->id);
        $selectedIds = collect($data['selected_items'] ?? [])
            ->map(fn ($value) => (int) $value)
            ->filter(fn (int $value) => $value > 0)
            ->unique()
            ->values()
            ->all();

        $cartItemIds = $cart->itens()->pluck('id')->map(fn ($value) => (int) $value)->all();
        $invalidIds = array_diff($selectedIds, $cartItemIds);
        if ($invalidIds !== []) {
            throw ValidationException::withMessages([
                'selected_items' => 'Foram encontrados itens inválidos para o checkout.',
            ]);
        }

        DB::transaction(function () use ($cart, $selectedIds): void {
            $cart->itens()->update(['selecionado' => false]);
            if ($selectedIds !== []) {
                $cart->itens()->whereIn('id', $selectedIds)->update(['selecionado' => true]);
            }
        });

        if ($selectedIds === []) {
            return redirect()
                ->route('patient.cart.show')
                ->withErrors(['selected_items' => 'Selecione pelo menos um item do carrinho para pagar.']);
        }

        return redirect()->route('patient.reservations.checkout');
    }

    public function reorder(Request $request, Reserva $reserva): RedirectResponse
    {
        if ((int) $reserva->paciente_id !== (int) $request->user()->id) {
            abort(403);
        }

        $reserva->loadMissing(['itens.medicamento']);
        $cart = $this->getOrCreateCart((int) $request->user()->id);
        $addedCount = 0;
        $skippedNames = [];

        foreach ($reserva->itens as $item) {
            $catalogItem = $this->resolveCatalogItem((int) $reserva->farmacia_id, (int) $item->medicamento_id);
            $medicineName = (string) ($item->medicamento?->nome ?: $item->medicamento?->name ?: 'Medicamento');

            if (! $catalogItem) {
                $skippedNames[] = $medicineName;
                continue;
            }

            $existingCartItem = $cart->itens()
                ->where('farmacia_id', (int) $reserva->farmacia_id)
                ->where('medicamento_id', (int) $item->medicamento_id)
                ->first();

            $targetQuantity = (int) $item->quantidade + (int) ($existingCartItem?->quantidade ?? 0);
            $availableStock = $this->availableStockForReservation(
                (int) $reserva->farmacia_id,
                (int) $item->medicamento_id,
                $catalogItem
            );

            if ($availableStock < $targetQuantity) {
                $skippedNames[] = $medicineName;
                continue;
            }

            if ($existingCartItem) {
                $existingCartItem->quantidade = $targetQuantity;
                $existingCartItem->selecionado = true;
                $existingCartItem->save();
            } else {
                $cart->itens()->create([
                    'farmacia_id' => (int) $reserva->farmacia_id,
                    'medicamento_id' => (int) $item->medicamento_id,
                    'quantidade' => (int) $item->quantidade,
                    'selecionado' => true,
                ]);
            }

            $addedCount++;
        }

        $message = $addedCount > 0
            ? 'Itens adicionados novamente ao carrinho.'
            : 'Nenhum item pôde ser recomprado agora.';

        if ($skippedNames !== []) {
            $message .= ' Alguns itens foram ignorados por indisponibilidade: '.implode(', ', array_unique($skippedNames)).'.';
        }

        return redirect()->route('patient.cart.show')->with('status', $message);
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'paypal_status' => ['nullable', 'string', 'max:20'],
            'token' => ['nullable', 'string', 'max:64'],
        ]);

        $query = trim((string) ($data['q'] ?? session('patient_last_public_query', '')));
        $selectedItems = $this->selectedCartItemsForCheckout($request->user(), null);

        if ($selectedItems->isEmpty()) {
            return redirect()
                ->route('patient.cart.show')
                ->withErrors(['cart' => 'Selecione itens do carrinho antes de avançar para o pagamento.']);
        }

        $checkoutData = $this->buildCheckoutDataFromCartItems($selectedItems, $query);
        $lineItems = collect($checkoutData['line_items']);
        $singlePharmacy = $lineItems->pluck('farmacia_id')->unique()->count() === 1
            ? $lineItems->first()
            : null;

        $serverCapturePayload = null;
        $serverCaptureError = null;
        $paypalStatus = strtolower((string) ($data['paypal_status'] ?? ''));
        $paypalToken = trim((string) ($data['token'] ?? ''));

        if ($paypalStatus === 'approved' && $paypalToken !== '') {
            try {
                $serverCapturePayload = $this->capturePayPalAndFinalize($request, $paypalToken, $checkoutData);

                $serverRedirectUrl = trim((string) ($serverCapturePayload['redirect_url'] ?? ''));
                if ($serverRedirectUrl !== '') {
                    return redirect()->to($serverRedirectUrl)
                        ->with('status', (string) ($serverCapturePayload['message'] ?? 'Pagamento confirmado e reservas criadas com sucesso.'));
                }
            } catch (ValidationException $e) {
                $serverCaptureError = $e->getMessage() !== 'The given data was invalid.'
                    ? $e->getMessage()
                    : 'Não foi possível confirmar o pagamento no PayPal.';
            } catch (Throwable $e) {
                Log::error('Falha ao capturar pagamento PayPal no checkout do carrinho', [
                    'order_id' => $paypalToken,
                    'error' => $e->getMessage(),
                ]);
                $serverCaptureError = 'Erro interno ao confirmar o pagamento. Tente novamente.';
            }
        }

        return view('patient.reservation-payment', [
            'cartItems' => $lineItems,
            'cartSummary' => $checkoutData,
            'query' => $query,
            'paypalClientId' => $this->paypalClientId(),
            'paypalCurrency' => $this->paypalCurrency(),
            'pharmacyLatitude' => $singlePharmacy['pharmacy_latitude'] ?? null,
            'pharmacyLongitude' => $singlePharmacy['pharmacy_longitude'] ?? null,
            'patientLatitude' => $request->user()?->latitude,
            'patientLongitude' => $request->user()?->longitude,
            'serverCapturePayload' => $serverCapturePayload,
            'serverCaptureError' => $serverCaptureError,
        ]);
    }

    public function mpesaPaymentPage(Request $request): View|RedirectResponse
    {
        $data = $request->validate(['q' => ['nullable', 'string', 'max:120']]);
        $query = trim((string) ($data['q'] ?? session('patient_last_public_query', '')));
        $selectedItems = $this->selectedCartItemsForCheckout($request->user(), null);

        if ($selectedItems->isEmpty()) {
            return redirect()->route('patient.cart.show')
                ->withErrors(['cart' => 'Selecione itens do carrinho antes de avançar para o pagamento.']);
        }

        $checkoutData = $this->buildCheckoutDataFromCartItems($selectedItems, $query);

        return view('patient.mpesa-payment', [
            'cartItems' => collect($checkoutData['line_items']),
            'checkoutData' => $checkoutData,
            'query' => $query,
            'patient' => $request->user(),
        ]);
    }

    public function createPayPalOrder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'selected_item_ids' => ['nullable', 'array'],
            'selected_item_ids.*' => ['integer'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $selectedItems = $this->selectedCartItemsForCheckout(
            $request->user(),
            $data['selected_item_ids'] ?? null
        );

        if ($selectedItems->isEmpty()) {
            return response()->json(['message' => 'Selecione pelo menos um item do carrinho para pagar.'], 422);
        }

        try {
            $checkoutData = $this->buildCheckoutDataFromCartItems(
                $selectedItems,
                trim((string) ($data['q'] ?? session('patient_last_public_query', '')))
            );
			
			// O PayPal está configurado para receber USD.
		$currency = $this->paypalCurrency();

		if ($currency !== 'USD') {
			throw ValidationException::withMessages([
				'payment' => 'A conversão automática actualmente está configurada para USD.',
			]);
		}

		// Valor original do checkout em Meticais.
		$amountMzn = (float) $checkoutData['valor_entrada_total'];

		if ($amountMzn <= 0) {
			throw ValidationException::withMessages([
				'payment' => 'O valor do pagamento é inválido.',
			]);
		}

			// Obtém a taxa USD/MZN.
			$exchange = $this->getUsdMznExchangeRate();

			$exchangeRate = (float) $exchange['rate'];

			// Converte MZN para USD.
			// Exemplo: 3 MT / taxa USD-MZN = valor em USD.
			$amountUsd = round($amountMzn / $exchangeRate, 2);

			if ($amountUsd <= 0) {
				throw ValidationException::withMessages([
					'payment' => 'O valor convertido para USD é demasiado baixo.',
				]);
			}

	// Guarda os dados da conversão para reutilizar na captura.
	$checkoutData['paypal_exchange_rate'] = $exchangeRate;
	$checkoutData['paypal_exchange_rate_date'] = $exchange['date'];
	$checkoutData['paypal_amount_mzn'] = round($amountMzn, 2);
	$checkoutData['paypal_amount_usd'] = $amountUsd;
            $currency = $this->paypalCurrency();
            $accessToken = $this->paypalAccessToken();

            $createOrderResponse = $this->paypalRequest()
                ->withToken($accessToken)
                ->acceptJson()
                ->post($this->paypalBaseUrl().'/v2/checkout/orders', [
                    'intent' => 'CAPTURE',
                    'application_context' => [
                        'return_url' => route('patient.reservations.checkout', [
                            'q' => trim((string) ($checkoutData['q'] ?? '')),
                            'paypal_status' => 'approved',
                        ]),
                        'cancel_url' => route('patient.reservations.checkout', [
                            'q' => trim((string) ($checkoutData['q'] ?? '')),
                            'paypal_status' => 'cancelled',
                        ]),
                    ],
                    'purchase_units' => [[
                        'description' => 'Reserva de medicamentos IdeFarm',
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => number_format($amountUsd, 2, '.', ''),
                        ],
                    ]],
                ]);

            if (! $createOrderResponse->successful()) {
                return response()->json([
                    'message' => 'Falha ao iniciar pagamento no PayPal.',
                    'paypal_error' => $this->formatPayPalError($createOrderResponse->json()),
                    'details' => $createOrderResponse->json(),
                ], 422);
            }

            $orderId = (string) $createOrderResponse->json('id');
            if ($orderId === '') {
                return response()->json(['message' => 'Resposta inválida do PayPal.'], 422);
            }
        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'Falha de conexão SSL com o PayPal. Configure certificados CA locais ou defina PAYPAL_SSL_VERIFY=false no .env (apenas ambiente local).',
            ], 422);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage() !== 'The given data was invalid.'
                    ? $e->getMessage()
                    : 'Não foi possível autenticar com o PayPal.',
            ], 422);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Erro interno ao iniciar pagamento no PayPal.',
            ], 500);
        }

        $request->session()->put('paypal_checkout.'.$orderId, $checkoutData);

        $approveUrl = collect((array) $createOrderResponse->json('links'))
            ->firstWhere('rel', 'approve')['href'] ?? null;

        return response()->json([
            'order_id' => $orderId,
            'approve_url' => is_string($approveUrl) ? $approveUrl : null,
        ]);
    }

    public function startPayPalCheckout(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'selected_item_ids' => ['nullable', 'array'],
            'selected_item_ids.*' => ['integer'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $selectedItems = $this->selectedCartItemsForCheckout(
            $request->user(),
            $data['selected_item_ids'] ?? null
        );

        if ($selectedItems->isEmpty()) {
            return redirect()
                ->route('patient.cart.show')
                ->withErrors(['selected_items' => 'Selecione pelo menos um item do carrinho para pagar.']);
        }

        try {
            $checkoutData = $this->buildCheckoutDataFromCartItems(
                $selectedItems,
                trim((string) ($data['q'] ?? session('patient_last_public_query', '')))
            );
            $currency = $this->paypalCurrency();
            $accessToken = $this->paypalAccessToken();

            $createOrderResponse = $this->paypalRequest()
                ->withToken($accessToken)
                ->acceptJson()
                ->post($this->paypalBaseUrl().'/v2/checkout/orders', [
                    'intent' => 'CAPTURE',
                    'application_context' => [
                        'return_url' => route('patient.reservations.checkout', [
                            'q' => trim((string) ($checkoutData['q'] ?? '')),
                            'paypal_status' => 'approved',
                        ]),
                        'cancel_url' => route('patient.reservations.checkout', [
                            'q' => trim((string) ($checkoutData['q'] ?? '')),
                            'paypal_status' => 'cancelled',
                        ]),
                    ],
                    'purchase_units' => [[
                        'description' => 'Reserva de medicamentos IdeFarm',
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => number_format((float) $checkoutData['valor_entrada_total'], 2, '.', ''),
                        ],
                    ]],
                ]);

            if (! $createOrderResponse->successful()) {
                return back()->withErrors([
                    'selected_items' => 'Falha ao iniciar pagamento no PayPal. '.$this->formatPayPalError($createOrderResponse->json()),
                ])->withInput();
            }

            $orderId = (string) $createOrderResponse->json('id');
            if ($orderId === '') {
                return back()->withErrors([
                    'selected_items' => 'Resposta inválida do PayPal.',
                ])->withInput();
            }

            $request->session()->put('paypal_checkout.'.$orderId, $checkoutData);

            $approveUrl = collect((array) $createOrderResponse->json('links'))
                ->firstWhere('rel', 'approve')['href'] ?? null;

            if (! is_string($approveUrl) || trim($approveUrl) === '') {
                return back()->withErrors([
                    'selected_items' => 'URL de aprovação PayPal não retornada.',
                ])->withInput();
            }

            return redirect()->away($approveUrl);
        } catch (ConnectionException $e) {
            return back()->withErrors([
                'selected_items' => 'Falha de conexão com o PayPal.',
            ])->withInput();
        } catch (ValidationException $e) {
            return back()->withErrors([
                'selected_items' => $e->getMessage() !== 'The given data was invalid.'
                    ? $e->getMessage()
                    : 'Não foi possível autenticar com o PayPal.',
            ])->withInput();
        } catch (Throwable $e) {
            return back()->withErrors([
                'selected_items' => 'Erro interno ao iniciar pagamento.',
            ])->withInput();
        }
    }

    public function capturePayPalOrder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'string', 'max:64'],
            'selected_item_ids' => ['nullable', 'array'],
            'selected_item_ids.*' => ['integer'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        try {
            $checkoutData = $this->resolveCheckoutData($request, $data['order_id'], [
                'selected_item_ids' => $data['selected_item_ids'] ?? null,
                'q' => $data['q'] ?? null,
            ]);
            $payload = $this->capturePayPalAndFinalize($request, $data['order_id'], $checkoutData);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage() !== 'The given data was invalid.'
                    ? $e->getMessage()
                    : 'Não foi possível confirmar o pagamento no PayPal.',
            ], 422);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Erro interno ao capturar pagamento no PayPal.',
            ], 500);
        }

        return response()->json($payload);
    }

    public function pagarMpesa(Request $request): JsonResponse
    {
        $request->merge([
            'phone' => preg_replace('/[\\s-]+/', '', (string) $request->input('phone')),
        ]);

        $data = $request->validate([
            'phone' => ['required', 'regex:/^(?:\\+?258)?8[45]\\d{7}$/'],
            'selected_item_ids' => ['nullable', 'array'],
            'selected_item_ids.*' => ['integer'],
            'q' => ['nullable', 'string', 'max:120'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:190'],
        ], [
            'phone.regex' => 'Informe um número M-Pesa Vodacom válido: prefixo 84 ou 85 seguido de sete dígitos, com ou sem indicativo 258.',
        ]);

        $selectedItems = $this->selectedCartItemsForCheckout($request->user(), $data['selected_item_ids'] ?? null);
        if ($selectedItems->isEmpty()) {
            return response()->json(['message' => 'Selecione pelo menos um item para pagar.'], 422);
        }

        try {
            $checkoutData = $this->buildCheckoutDataFromCartItems(
                $selectedItems,
                trim((string) ($data['q'] ?? session('patient_last_public_query', '')))
            );

            /** @var MpesaGateway $gateway */
            $gateway = app(MpesaGateway::class);
            $c2b = $gateway->c2b(
                (float) $checkoutData['valor_entrada_total'],
                (string) $data['phone']
            );

            if (($c2b['response_code'] ?? '') !== 'INS-0') {
                return response()->json([
                    'status' => 'failed',
                    'reference' => $c2b['third_party_reference'] ?? null,
                    'message' => $c2b['description'] ?: 'O M-Pesa não confirmou a cobrança. Nenhuma reserva ou transferência foi criada.',
                    'gateway_response' => $c2b['raw'] ?? [],
                ], 422);
            }

            $reservas = $this->finalizeReservationsFromCheckout(
                (int) $request->user()->id,
                $checkoutData,
                'mpesa',
                (string) ($c2b['transaction_id'] ?: $c2b['third_party_reference'])
            );

           $payoutResults = $this->iniciarRepassesMpesa($reservas,$gateway,$checkoutData);

            $allSent = collect($payoutResults)->every(fn (array $payout) => in_array($payout['status'], ['enviado', 'pago'], true));
            $message = $allSent
                ? 'Pagamento recebido. As transferências para as farmácias foram submetidas ao M-Pesa.'
                : 'Pagamento recebido e reservas criadas. Algumas transferências para as farmácias precisam de verificação.';

            return response()->json(array_merge(
                $this->buildCapturePayload(
                    $reservas,
                    trim((string) ($checkoutData['q'] ?? '')),
                    $message
                ),
                [
                    'payment_status' => 'confirmed',
                    'mpesa_transaction_id' => $c2b['transaction_id'],
                    'payouts' => $payoutResults,
                ]
            ));
        } catch (ValidationException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (Throwable $e) {
			Log::error('Falha ao processar pagamento M-Pesa e repasses', [
				'patient_id' => $request->user()?->id,
				'exception' => get_class($e),
				'error' => $e->getMessage(),
				'file' => $e->getFile(),
				'line' => $e->getLine(),
				'trace' => $e->getTraceAsString(),
			]);

			return response()->json([
				'message' => 'Não foi possível concluir o processamento M-Pesa. Verifique os detalhes no log do servidor.',
			], 500);
		}
    }

    /**
     * Cria um registo por farmácia antes de chamar o B2C.
     * Um registo existente nunca é reenviado automaticamente, evitando pagamentos duplicados.
     */
    private function iniciarRepassesMpesa(
		Collection $reservas,
		MpesaGateway $gateway,
		array $checkoutData
			): array {
				$results = [];

		// Itens do checkout que contêm os valores realmente cobrados ao paciente.
		$lineItems = collect($checkoutData['line_items'] ?? []);

		foreach ($reservas as $reserva) {
			$reserva->loadMissing('farmacia');

			$pharmacyId = (int) $reserva->farmacia_id;

			// Verificar se já existe um repasse para esta reserva.
			$existing = PharmacyPayout::query()
				->where('reserva_id', $reserva->id)
				->first();

			if ($existing) {
				$results[] = [
					'reserva_id' => (int) $reserva->id,
					'pharmacy_id' => $pharmacyId,
					'status' => (string) $existing->status,
					'message' => 'Já existe um registo de repasse para esta reserva; não foi enviado novamente.',
				];

				continue;
			}

			/*
			 * IMPORTANTE:
			 * O valor bruto deve ser apenas a entrada efectivamente cobrada
			 * via C2B, e não o valor total dos medicamentos.
			 *
			 * Cada reserva pertence a uma farmácia. Por isso, somamos
			 * apenas os valores de entrada dos itens dessa farmácia.
			 */
			$total = (float) $lineItems
				->filter(function ($item) use ($pharmacyId) {
					return (int) ($item['farmacia_id'] ?? 0) === $pharmacyId;
				})
				->sum(function ($item) {
					return (float) ($item['valor_entrada'] ?? 0);
				});

			$total = round($total, 2);

			// Não efectuar transferências se não houver entrada identificada.
			if ($total <= 0) {
				Log::error('Repasse M-Pesa não iniciado: valor de entrada não encontrado no checkout.', [
					'reserva_id' => $reserva->id,
					'pharmacy_id' => $pharmacyId,
					'checkout_line_items' => $checkoutData['line_items'] ?? [],
				]);

				$results[] = [
					'reserva_id' => (int) $reserva->id,
					'pharmacy_id' => $pharmacyId,
					'status' => 'falhou',
					'message' => 'Não foi possível identificar o valor efectivamente recebido para esta farmácia. Nenhuma transferência foi enviada.',
				];

				continue;
			}

			// Comissão individual negociada com esta farmácia.
// Sem negociação activa, não se desconta comissão: a farmácia recebe
// integralmente o valor efectivamente cobrado ao paciente.
            $commissionType = (string) ($reserva->farmacia?->commission_type ?: 'percentage');
            $commissionValue = $reserva->farmacia?->commission_active
                ? (float) ($reserva->farmacia?->commission_value ?? 0)
                : 0.0;

            if ($commissionType === 'percentage') {
                if ($commissionValue < 0 || $commissionValue > 100) {
                    throw new \\RuntimeException('A comissão percentual da farmácia deve estar entre 0 e 100.');
                }
                $commission = round($total * ($commissionValue / 100), 2);
            } elseif ($commissionType === 'fixed') {
                if ($commissionValue < 0) {
                    throw new \\RuntimeException('A comissão fixa da farmácia não pode ser negativa.');
                }
                $commission = round($commissionValue, 2);
            } else {
                throw new \\RuntimeException('Tipo de comissão inválido para a farmácia.');
            }

            $commission = min($total, $commission);
            $net = max(0, round($total - $commission, 2));

            $phone = trim((string) ($reserva->farmacia?->phone ?? ''));

			$refs = $gateway->newReferences();

			$payout = PharmacyPayout::create([
				'pharmacy_id' => $pharmacyId,
				'reserva_id' => (int) $reserva->id,
				'total_bruto' => $total,
				'taxa_plataforma' => $commission,
                'commission_type_applied' => $commissionType,
                'commission_value_applied' => $commissionValue,
				'total_liquido' => $net,
				'status' => 'processando',
				'mpesa_transaction_reference' => $refs['transaction_reference'],
				'mpesa_third_party_reference' => $refs['third_party_reference'],
				'telefone_destino' => $phone,
				'tentativas' => 1,
				'autorizado_em' => now(),
				'observacao' => 'Repasse automático após confirmação C2B. Calculado sobre o valor de entrada recebido.',
			]);

			if ($phone === '' || $net <= 0) {
				$error = $phone === ''
					? 'A farmácia não tem número M-Pesa registado.'
					: 'O valor líquido do repasse é zero.';

				$payout->update([
					'status' => 'falhou',
					'erro' => $error,
				]);

				$results[] = [
					'reserva_id' => (int) $reserva->id,
					'pharmacy_id' => $pharmacyId,
					'payout_id' => (int) $payout->id,
					'status' => 'falhou',
					'message' => $error,
				];

				continue;
			}

			try {
				$response = $gateway->b2c(
					$net,
					$phone,
					$refs['transaction_reference'],
					$refs['third_party_reference']
				);

				$accepted = ($response['response_code'] ?? '') === 'INS-0';

				$transactionStatus = strtolower(trim(
					(string) ($response['transaction_status'] ?? '')
				));

				$completed = $accepted && in_array(
					$transactionStatus,
					['completed', 'success', 'successful', 'completed successfully'],
					true
				);

				$payout->update([
					'status' => $completed ? 'pago' : ($accepted ? 'enviado' : 'falhou'),
					'pago_em' => $completed ? now() : null,
					'mpesa_transaction_id' => $response['transaction_id'] ?? null,
					'mpesa_conversation_id' => $response['conversation_id'] ?? null,
					'resposta_gateway' => $response['raw'] ?? [],
					'erro' => $accepted
						? null
						: ($response['description'] ?? 'O M-Pesa recusou o pedido B2C.'),
					'enviado_em' => $accepted ? now() : null,
				]);

				$results[] = [
					'reserva_id' => (int) $reserva->id,
					'pharmacy_id' => $pharmacyId,
					'payout_id' => (int) $payout->id,
					'total_bruto' => $total,
					'taxa_plataforma' => $commission,
					'total_liquido' => $net,
					'status' => $completed ? 'pago' : ($accepted ? 'enviado' : 'falhou'),
					'transaction_id' => $response['transaction_id'] ?? null,
					'message' => $response['description'] ?? null,
				];
			} catch (Throwable $exception) {
				// A ligação pode falhar depois de o pedido chegar ao gateway.
				// Por segurança, não reenviar automaticamente este B2C.
				$payout->update([
					'status' => 'verificacao',
					'erro' => 'Resultado incerto; consultar o estado no M-Pesa antes de qualquer novo envio. '
						. $exception->getMessage(),
				]);

				Log::warning('Resultado incerto ao submeter repasse B2C.', [
					'payout_id' => $payout->id,
					'third_party_reference' => $refs['third_party_reference'],
					'error' => $exception->getMessage(),
				]);

				$results[] = [
					'reserva_id' => (int) $reserva->id,
					'pharmacy_id' => $pharmacyId,
					'payout_id' => (int) $payout->id,
					'status' => 'verificacao',
					'message' => 'Resultado incerto. Consulte a transacção antes de tentar novamente.',
				];
			}
		}

		return $results;
	}
	
    public function success(Request $request, Reserva $reserva): View
    {
        if ((int) $reserva->paciente_id !== (int) $request->user()->id) {
            abort(403);
        }

        $reserva->loadMissing(['farmacia', 'itens.medicamento']);

        $query = trim((string) $request->query('q', ''));
        $reserveMoreUrl = $query !== ''
            ? route('public.search', ['q' => $query])
            : route('home');
        $trackReservationUrl = route('patient.dashboard').'#patient-reservations';
        $pickupCodeExpiresAt = $reserva->pickup_code_expires_at;
        $isPickupCodeExpired = $pickupCodeExpiresAt !== null && now()->greaterThan($pickupCodeExpiresAt);

        $reservationTotal = (float) $reserva->itens
            ->sum(fn (ReservaItem $item) => ((float) $item->preco) * ((int) $item->quantidade));

        return view('patient.reservation-success', [
            'reserva' => $reserva,
            'query' => $query,
            'reserveMoreUrl' => $reserveMoreUrl,
            'trackReservationUrl' => $trackReservationUrl,
            'reservationTotal' => $reservationTotal,
            'pickupCodeExpiresAt' => $pickupCodeExpiresAt,
            'isPickupCodeExpired' => $isPickupCodeExpired,
            'pharmacyLatitude' => $reserva->farmacia?->latitude,
            'pharmacyLongitude' => $reserva->farmacia?->longitude,
            'patientLatitude' => $request->user()?->latitude,
            'patientLongitude' => $request->user()?->longitude,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'selected_item_ids' => ['nullable', 'array'],
            'selected_item_ids.*' => ['integer'],
            'q' => ['nullable', 'string', 'max:120'],
            'metodo_pagamento' => ['required', 'string', 'in:paypal'],
            'referencia_pagamento' => ['nullable', 'string', 'max:100'],
        ]);

        $selectedItems = $this->selectedCartItemsForCheckout(
            $request->user(),
            $data['selected_item_ids'] ?? null
        );

        if ($selectedItems->isEmpty()) {
            return redirect()
                ->route('patient.cart.show')
                ->withErrors(['selected_items' => 'Selecione itens do carrinho antes de pagar.']);
        }

        $checkoutData = $this->buildCheckoutDataFromCartItems(
            $selectedItems,
            trim((string) ($data['q'] ?? session('patient_last_public_query', '')))
        );

        $reservas = $this->finalizeReservationsFromCheckout(
            (int) $request->user()->id,
            $checkoutData,
            (string) $data['metodo_pagamento'],
            (string) ($data['referencia_pagamento'] ?? '')
        );

        $payload = $this->buildCapturePayload(
            $reservas,
            trim((string) ($checkoutData['q'] ?? '')),
            'Pagamento confirmado e reservas criadas com sucesso.'
        );

        return redirect()->to((string) $payload['redirect_url'])->with('status', (string) $payload['message']);
    }

    private function resolveCheckoutData(
		Request $request,
		string $orderId,
		array $fallback
		): array {
		$checkoutData = $request->session()->get('paypal_checkout.' . $orderId);

		if (
			is_array($checkoutData)
			&& isset(
				$checkoutData['paypal_exchange_rate'],
				$checkoutData['paypal_exchange_rate_date'],
				$checkoutData['paypal_amount_usd'],
				$checkoutData['paypal_amount_mzn']
			)
			&& (float) $checkoutData['paypal_exchange_rate'] > 0
			&& (float) $checkoutData['paypal_amount_usd'] > 0
			&& (float) $checkoutData['paypal_amount_mzn'] > 0
		) {
			return $checkoutData;
		}

		throw ValidationException::withMessages([
			'order_id' => 'Não foi possível recuperar os dados originais desta ordem PayPal, incluindo a taxa de câmbio. Por segurança, não é possível continuar a captura. Recarregue a página e inicie um novo pagamento.',
		]);
	}

    private function buildCapturePayload(Collection $reservas, string $query, string $message): array
    {
        $reserveMoreUrl = $query !== ''
            ? route('public.search', ['q' => $query])
            : route('home');
        $trackReservationUrl = route('patient.dashboard').'#patient-reservations';
        $reservas = $reservas->values();

        if ($reservas->count() === 1) {
            /** @var Reserva $reserva */
            $reserva = $reservas->first();
            $successUrl = $this->reservationSuccessUrl($reserva, $query);

            return [
                'message' => $message,
                'reserve_more_url' => $reserveMoreUrl,
                'track_reservation_url' => $trackReservationUrl,
                'success_url' => $successUrl,
                'redirect_url' => $successUrl,
                'reservation_id' => $reserva->id,
                'reservation_ids' => [$reserva->id],
                'reservation_number' => $reserva->farmacia_reserva_id ?: $reserva->id,
                'pickup_code' => (string) ($reserva->codigo_levantamento ?? ''),
            ];
        }

        return [
            'message' => $message,
            'reserve_more_url' => $reserveMoreUrl,
            'track_reservation_url' => $trackReservationUrl,
            'success_url' => $trackReservationUrl,
            'redirect_url' => $trackReservationUrl,
            'reservation_id' => (int) ($reservas->first()?->id ?? 0),
            'reservation_ids' => $reservas->pluck('id')->map(fn ($value) => (int) $value)->all(),
            'reservations_count' => $reservas->count(),
            'pickup_code' => '',
        ];
    }

    private function reservationSuccessUrl(Reserva $reserva, string $query = ''): string
    {
        $routeParams = ['reserva' => $reserva->id];
        if (trim($query) !== '') {
            $routeParams['q'] = trim($query);
        }

        return route('patient.reservations.success', $routeParams);
    }

   private function capturePayPalAndFinalize(
		Request $request,
		string $orderId,
		array $checkoutData
	): array {
		// Evita processar novamente uma ordem já finalizada nesta sessão.
		$cachedPayload = $this->resolveCapturedOrderFromSession($request, $orderId);

		if ($cachedPayload !== null) {
			return $cachedPayload;
		}

		// Confirma que a taxa e os valores originais estão associados à ordem.
		$exchangeRate = (float) ($checkoutData['paypal_exchange_rate'] ?? 0);
		$expectedUsd = (float) ($checkoutData['paypal_amount_usd'] ?? 0);

		if ($exchangeRate <= 0 || $expectedUsd <= 0) {
			throw ValidationException::withMessages([
				'order_id' => 'Dados da taxa de câmbio ou do valor original da ordem PayPal inválidos.',
			]);
		}

		try {
			$accessToken = $this->paypalAccessToken();

			$captureResponse = $this->paypalRequest()
				->withToken($accessToken)
				->acceptJson()
				->withHeaders([
					'Prefer' => 'return=representation',
				])
				->withBody('{}', 'application/json')
				->post($this->paypalBaseUrl() . '/v2/checkout/orders/' . $orderId . '/capture');

		} catch (ConnectionException $e) {
			throw ValidationException::withMessages([
				'order_id' => 'Falha de conexão SSL com o PayPal durante a captura.',
			]);

		} catch (ValidationException $e) {
			throw ValidationException::withMessages([
				'order_id' => 'Não foi possível autenticar com o PayPal para capturar o pagamento.',
			]);
		}

		// Se a ordem já tiver sido capturada, recupera os detalhes existentes.
		if (! $captureResponse->successful()) {
			$capturePayload = $captureResponse->json();

			$issue = strtoupper(
				(string) ($capturePayload['details'][0]['issue'] ?? '')
			);

			if ($issue === 'ORDER_ALREADY_CAPTURED') {
				Log::info('PayPal order já estava capturada. Recuperando detalhes.', [
					'order_id' => $orderId,
				]);

				$orderDetailsResponse = $this->paypalRequest()
					->withToken($accessToken)
					->acceptJson()
					->asJson()
					->get($this->paypalBaseUrl() . '/v2/checkout/orders/' . $orderId);

				if ($orderDetailsResponse->successful()) {
					$captureResponse = $orderDetailsResponse;
				}
			} else {
				Log::warning('PayPal capture falhou', [
					'order_id' => $orderId,
					'status' => $captureResponse->status(),
					'payload' => $capturePayload,
				]);
			}
		}

		if (! $captureResponse->successful()) {
			$paypalError = $this->formatPayPalError($captureResponse->json());

			throw ValidationException::withMessages([
				'order_id' => $paypalError !== ''
					? 'Falha ao capturar pagamento no PayPal: ' . $paypalError
					: 'Falha ao capturar pagamento no PayPal.',
			]);
		}

		// Verifica o estado da ordem.
		$orderStatus = strtoupper(
			(string) $captureResponse->json('status')
		);

		if ($orderStatus !== 'COMPLETED') {
			throw ValidationException::withMessages([
				'order_id' => 'Pagamento não concluído no PayPal.',
			]);
		}

		// Recupera os dados da captura individual.
		$capture = $captureResponse->json('purchase_units.0.payments.captures.0');

		if (! is_array($capture)) {
			throw ValidationException::withMessages([
				'order_id' => 'Não foi possível identificar a captura do pagamento PayPal.',
			]);
		}

		// Confirma que a captura individual também foi concluída.
		if (strtoupper((string) ($capture['status'] ?? '')) !== 'COMPLETED') {
			throw ValidationException::withMessages([
				'order_id' => 'A captura individual do pagamento ainda não foi concluída.',
			]);
		}

		$captureId = (string) ($capture['id'] ?? '');

		if ($captureId === '') {
			throw ValidationException::withMessages([
				'order_id' => 'O PayPal não forneceu a referência da captura.',
			]);
		}

		// Valida a moeda recebida.
		$capturedCurrency = strtoupper(
			(string) ($capture['amount']['currency_code'] ?? '')
		);

		if ($capturedCurrency !== 'USD') {
			Log::error('Moeda inesperada na captura PayPal.', [
				'order_id' => $orderId,
				'currency' => $capturedCurrency,
			]);

			throw ValidationException::withMessages([
				'order_id' => 'A moeda recebida pelo PayPal não corresponde à moeda esperada (USD).',
			]);
		}

		// Valida o montante efectivamente capturado.
		$capturedUsd = (float) (
			$capture['amount']['value'] ?? 0
		);

		if ($capturedUsd <= 0) {
			throw ValidationException::withMessages([
				'order_id' => 'O valor capturado pelo PayPal é inválido.',
			]);
		}

		// Compara em cêntimos para evitar problemas de precisão decimal.
		$expectedCents = (int) round($expectedUsd * 100);
		$capturedCents = (int) round($capturedUsd * 100);

		if ($expectedCents !== $capturedCents) {
			Log::error('Divergência no valor capturado pelo PayPal.', [
				'order_id' => $orderId,
				'expected_usd' => $expectedUsd,
				'captured_usd' => $capturedUsd,
			]);

			throw ValidationException::withMessages([
				'order_id' => 'O valor capturado pelo PayPal não corresponde ao valor original da ordem.',
			]);
		}

		// Converte o valor efectivamente recebido para MZN.
		// Utiliza a taxa guardada na criação da ordem.
		$capturedMzn = round($capturedUsd * $exchangeRate, 2);

		if ($capturedMzn <= 0) {
			throw ValidationException::withMessages([
				'order_id' => 'O valor convertido para MZN é inválido.',
			]);
		}

		$estadoPagamento = 'pago_paypal_' . $captureId;

		// Verifica se as reservas já foram criadas numa tentativa anterior.
		$existingReservations = Reserva::query()
			->whereIn(
				'id',
				ReservaItem::query()
					->where('estado_pagamento', $estadoPagamento)
					->pluck('reserva_id')
			)
			->get();

		if ($existingReservations->isNotEmpty()) {
			$reservas = $existingReservations;

			$mensagem = 'Pagamento confirmado. As reservas já estavam registradas.';
		} else {
			// Cria as reservas apenas depois de confirmar a captura.
			$reservas = $this->finalizeReservationsFromCheckout(
				(int) $request->user()->id,
				$checkoutData,
				'paypal',
				$captureId
			);

			$mensagem = $reservas->count() > 1
				? 'Pagamento confirmado e reservas criadas com sucesso.'
				: 'Pagamento confirmado e reserva criada com sucesso.';
		}

		/*
		 * Prepara os valores em MZN para os repasses.
		 *
		 * A conversão pode gerar uma diferença de alguns cêntimos
		 * devido ao arredondamento do valor em USD.
		 */
		$payoutCheckoutData = $this->adjustCheckoutDataForPayPalCapture(
			$checkoutData,
			$capturedMzn
		);

		// Inicia os repasses B2C para as farmácias.
		// A função iniciarRepassesMpesa já verifica se existe um
		// PharmacyPayout para a reserva, evitando duplicações.
		$gateway = app(MpesaGateway::class);

		$payoutResults = $this->iniciarRepassesMpesa(
			$reservas,
			$gateway,
			$payoutCheckoutData
		);

		Log::info('PayPal: captura confirmada e processamento dos repasses iniciado.', [
			'order_id' => $orderId,
			'capture_id' => $captureId,
			'captured_usd' => $capturedUsd,
			'exchange_rate' => $exchangeRate,
			'captured_mzn' => $capturedMzn,
			'payout_results' => $payoutResults,
		]);

		// A sessão original deixa de ser necessária.
		$request->session()->forget('paypal_checkout.' . $orderId);

		$payload = $this->buildCapturePayload(
			$reservas,
			trim((string) ($checkoutData['q'] ?? '')),
			$mensagem
		);

		$this->storeCapturedOrderInSession(
			$request,
			$orderId,
			$payload
		);

		return $payload;
	}

    private function finalizeReservationsFromCheckout(
        int $patientId,
        array $checkoutData,
        string $paymentMethod,
        string $paymentReference = ''
    ): Collection {
        $lineItems = collect($checkoutData['line_items'] ?? []);
        if ($lineItems->isEmpty()) {
            throw ValidationException::withMessages([
                'selected_items' => 'Não existem itens válidos para concluir esta reserva.',
            ]);
        }

        $estadoPagamento = 'pago_'.strtolower($paymentMethod);
        if (trim($paymentReference) !== '') {
            $estadoPagamento .= '_'.$paymentReference;
        }

        $reservas = DB::transaction(function () use ($patientId, $lineItems, $estadoPagamento, $paymentMethod): Collection {
            $reservationsByPharmacy = [];
            $notificationPayloads = [];

            foreach ($lineItems as $lineItem) {
                $farmaciaId = (int) ($lineItem['farmacia_id'] ?? 0);
                $medicamentoId = (int) ($lineItem['medicamento_id'] ?? 0);
                $quantidade = (int) ($lineItem['quantidade'] ?? 0);

                $catalogItem = $this->resolveCatalogItem($farmaciaId, $medicamentoId, true);
                if (! $catalogItem) {
                    throw ValidationException::withMessages([
                        'selected_items' => 'Um dos itens do carrinho deixou de estar disponível para reserva.',
                    ]);
                }

                $availableStock = $this->availableStockForReservation($farmaciaId, $medicamentoId, $catalogItem);
                if ($availableStock < $quantidade) {
                    $medicineName = (string) ($catalogItem->medicamento?->nome ?: $catalogItem->medicamento?->name ?: 'Medicamento');
                    throw ValidationException::withMessages([
                        'selected_items' => "Estoque insuficiente para {$medicineName}. Revise o carrinho antes de pagar.",
                    ]);
                }

                $catalogItem->estoque = max(0, (int) $catalogItem->estoque - $quantidade);
                $catalogItem->save();

                if (! isset($reservationsByPharmacy[$farmaciaId])) {
                    $nextPharmacyReservationId = ((int) Reserva::query()
                        ->where('farmacia_id', $farmaciaId)
                        ->lockForUpdate()
                        ->max('farmacia_reserva_id')) + 1;

                    $reserva = Reserva::create([
                        'paciente_id' => $patientId,
                        'farmacia_id' => $farmaciaId,
                        'farmacia_reserva_id' => $nextPharmacyReservationId,
                        'estado' => 'confirmada',
                        'codigo_levantamento' => $this->generatePickupCode(),
                    ]);

                    if ($this->supportsPickupCodeExpiration()) {
                        $reserva->pickup_code_expires_at = now()->addHours($this->pickupCodeValidityHours());
                        $reserva->save();
                    }

                    $reservationsByPharmacy[$farmaciaId] = $reserva;
                    $notificationPayloads[$farmaciaId] = [
                        'farmacia_id' => $farmaciaId,
                        'reservation_id' => $reserva->id,
                        'reserva_farmacia_id' => $reserva->farmacia_reserva_id,
                        'itens' => [],
                    ];
                }

                $reserva = $reservationsByPharmacy[$farmaciaId];
                $unitPrice = round((float) ($lineItem['preco_unitario'] ?? $catalogItem->preco ?? 0), 2);

                ReservaItem::create([
                    'reserva_id' => $reserva->id,
                    'medicamento_id' => $medicamentoId,
                    'quantidade' => $quantidade,
                    'preco' => $unitPrice,
                    'estado_pagamento' => $estadoPagamento,
                    'data_pagamento' => now()->toDateString(),
                    'stock_baixado_em' => now(),
                ]);

                $medicineName = (string) ($catalogItem->medicamento?->nome ?: $catalogItem->medicamento?->name ?: 'Medicamento');
                $notificationPayloads[$farmaciaId]['itens'][] = [
                    'farmaco' => $medicineName,
                    'quantidade' => $quantidade,
                    'preco' => $unitPrice,
                    'estado_pagamento' => $estadoPagamento,
                    'medicamento_id' => $medicamentoId,
                ];
            }

            $patientName = (string) (User::query()->whereKey($patientId)->value('name') ?: 'Paciente');
            $this->storeReservationNotifications(collect($notificationPayloads), $patientId, $patientName, strtolower($paymentMethod));

            CarrinhoReservaItem::query()
                ->whereIn('id', $lineItems->pluck('cart_item_id')->filter()->map(fn ($value) => (int) $value)->all())
                ->delete();

            return collect(array_values($reservationsByPharmacy))
                ->map(fn (Reserva $reserva) => $reserva->fresh(['farmacia', 'itens.medicamento']));
        });

        return $reservas;
    }

    private function storeReservationNotifications(
        Collection $notificationPayloads,
        int $patientId,
        string $patientName,
        string $paymentMethod
    ): void {
        if (! Schema::hasTable('pharmacy_notifications')) {
            return;
        }

        foreach ($notificationPayloads as $payload) {
            try {
                $itens = collect($payload['itens'] ?? []);
                $itemNames = $itens->pluck('farmaco')->filter()->values();
                $message = $itemNames->count() > 1
                    ? "{$patientName} reservou {$itemNames->count()} medicamentos."
                    : "{$patientName} reservou ".(string) ($itemNames->first() ?: 'medicamentos').'.';

                PharmacyNotification::create([
                    'pharmacy_id' => (int) $payload['farmacia_id'],
                    'farmacia_id' => (int) $payload['farmacia_id'],
                    'type' => 'new_reservation',
                    'title' => 'Nova reserva recebida',
                    'message' => $message,
                    'data' => [
                        'reservation_id' => (int) $payload['reservation_id'],
                        'reserva_farmacia_id' => (int) $payload['reserva_farmacia_id'],
                        'patient_id' => $patientId,
                        'reserva' => (int) $payload['reserva_farmacia_id'],
                        'paciente' => $patientName,
                        'itens' => $itens->all(),
                        'metodo_pagamento' => $paymentMethod,
                    ],
                    'is_read' => false,
                    'read_at' => null,
                ]);
            } catch (Throwable $notificationException) {
                Log::warning('Reserva criada, mas falhou ao registrar notificação da farmácia.', [
                    'reservation_id' => (int) ($payload['reservation_id'] ?? 0),
                    'farmacia_id' => (int) ($payload['farmacia_id'] ?? 0),
                    'error' => $notificationException->getMessage(),
                ]);
            }
        }
    }

    private function buildCheckoutDataFromCartItems(Collection $cartItems, string $query = ''): array
    {
        $catalogMap = $this->catalogMapForCartItems($cartItems);

        $lineItems = $cartItems->map(function (CarrinhoReservaItem $cartItem) use ($catalogMap): array {
            $catalogItem = $catalogMap->get($this->catalogKey((int) $cartItem->farmacia_id, (int) $cartItem->medicamento_id));
            if (! $catalogItem) {
                throw ValidationException::withMessages([
                    'selected_items' => 'Um dos itens selecionados deixou de estar disponível para reserva.',
                ]);
            }

            $availableStock = $this->availableStockForReservation(
                (int) $cartItem->farmacia_id,
                (int) $cartItem->medicamento_id,
                $catalogItem
            );

            if ($availableStock < (int) $cartItem->quantidade) {
                $medicineName = (string) ($catalogItem->medicamento?->nome ?: $catalogItem->medicamento?->name ?: 'Medicamento');
                throw ValidationException::withMessages([
                    'selected_items' => "Estoque insuficiente para {$medicineName}. Atualize o carrinho antes de pagar.",
                ]);
            }

            $resumo = $this->resumoPagamentoReserva($catalogItem, (int) $cartItem->quantidade);

            return [
                'cart_item_id' => (int) $cartItem->id,
                'farmacia_id' => (int) $cartItem->farmacia_id,
                'medicamento_id' => (int) $cartItem->medicamento_id,
                'quantidade' => (int) $cartItem->quantidade,
                'nome_farmacia' => (string) ($catalogItem->farmacia?->nome ?: $cartItem->farmacia?->nome ?: 'Farmácia'),
                'nome_medicamento' => (string) ($catalogItem->medicamento?->nome ?: $catalogItem->medicamento?->name ?: $cartItem->medicamento?->nome ?: $cartItem->medicamento?->name ?: 'Medicamento'),
                'preco_unitario' => round((float) $catalogItem->preco, 2),
                'total_reserva' => (float) $resumo['total_reserva'],
                'valor_entrada' => (float) $resumo['valor_entrada'],
                'valor_restante' => (float) $resumo['valor_restante'],
                'percentual_entrada' => (int) $resumo['percentual_entrada'],
                'exige_receita' => (bool) $resumo['exige_receita'],
                'pharmacy_latitude' => $catalogItem->farmacia?->latitude,
                'pharmacy_longitude' => $catalogItem->farmacia?->longitude,
                'pharmacy_address' => (string) ($catalogItem->farmacia?->endereco ?: $catalogItem->farmacia?->address ?: ''),
            ];
        })->values();

        return [
            'q' => $query,
            'cart_item_ids' => $lineItems->pluck('cart_item_id')->all(),
            'line_items' => $lineItems->all(),
            'itens_count' => $lineItems->count(),
            'farmacias_count' => $lineItems->pluck('farmacia_id')->unique()->count(),
            'total_reserva' => round((float) $lineItems->sum('total_reserva'), 2),
            'valor_entrada_total' => round((float) $lineItems->sum('valor_entrada'), 2),
            'valor_restante_total' => round((float) $lineItems->sum('valor_restante'), 2),
        ];
    }

    private function buildCartViewItems(Collection $cartItems): Collection
    {
        $catalogMap = $this->catalogMapForCartItems($cartItems);

        return $cartItems->map(function (CarrinhoReservaItem $cartItem) use ($catalogMap): array {
            $catalogItem = $catalogMap->get($this->catalogKey((int) $cartItem->farmacia_id, (int) $cartItem->medicamento_id));
            $availableStock = $catalogItem
                ? $this->availableStockForReservation((int) $cartItem->farmacia_id, (int) $cartItem->medicamento_id, $catalogItem)
                : 0;

            $unitPrice = $catalogItem ? round((float) $catalogItem->preco, 2) : null;
            $subtotal = $unitPrice !== null ? round($unitPrice * (int) $cartItem->quantidade, 2) : null;
            $isAvailable = $catalogItem !== null && $availableStock >= (int) $cartItem->quantidade;
            $medicineName = (string) ($catalogItem?->medicamento?->nome ?: $catalogItem?->medicamento?->name ?: $cartItem->medicamento?->nome ?: $cartItem->medicamento?->name ?: 'Medicamento');

            return [
                'id' => (int) $cartItem->id,
                'farmacia_id' => (int) $cartItem->farmacia_id,
                'medicamento_id' => (int) $cartItem->medicamento_id,
                'quantidade' => (int) $cartItem->quantidade,
                'selecionado' => (bool) $cartItem->selecionado,
                'nome_farmacia' => (string) ($catalogItem?->farmacia?->nome ?: $cartItem->farmacia?->nome ?: 'Farmácia'),
                'nome_medicamento' => $medicineName,
                'preco_unitario' => $unitPrice,
                'subtotal' => $subtotal,
                'exige_receita' => (bool) ($catalogItem?->exige_receita ?? false),
                'estoque_disponivel' => $availableStock,
                'disponivel_para_checkout' => $isAvailable,
                'mensagem_disponibilidade' => $isAvailable
                    ? null
                    : ($catalogItem
                        ? "Quantidade indisponível agora para {$medicineName}."
                        : "{$medicineName} deixou de estar disponível nesta farmácia."),
            ];
        });
    }

    private function buildSelectedCartSummary(Collection $viewItems): array
    {
        $selectedPayable = $viewItems
            ->filter(fn (array $item) => (bool) $item['selecionado'] && (bool) $item['disponivel_para_checkout']);

        $entryTotal = round((float) $selectedPayable->sum(function (array $item): float {
            $total = ((float) ($item['preco_unitario'] ?? 0)) * ((int) $item['quantidade']);

            return (bool) $item['exige_receita']
                ? round($total * 0.30, 2)
                : round($total, 2);
        }), 2);

        return [
            'selected_items_count' => $selectedPayable->count(),
            'selected_pharmacies_count' => $selectedPayable->pluck('farmacia_id')->unique()->count(),
            'selected_total' => round((float) $selectedPayable->sum(fn (array $item) => (float) ($item['subtotal'] ?? 0)), 2),
            'selected_entry_total' => $entryTotal,
        ];
    }

    private function selectedCartItemsForCheckout(User $user, ?array $selectedItemIds): Collection
    {
        $cart = $this->getOrCreateCart((int) $user->id);
        $query = $cart->itens()->with(['farmacia', 'medicamento']);

        if (is_array($selectedItemIds)) {
            $selectedIds = collect($selectedItemIds)
                ->map(fn ($value) => (int) $value)
                ->filter(fn (int $value) => $value > 0)
                ->unique()
                ->values();

            if ($selectedIds->isEmpty()) {
                return collect();
            }

            $query->whereIn('id', $selectedIds->all());
        } else {
            $query->where('selecionado', true);
        }

        return $query->orderByDesc('criado_em')->get();
    }

    private function getOrCreateCart(int $patientId): CarrinhoReserva
    {
        return CarrinhoReserva::query()->firstOrCreate([
            'paciente_id' => $patientId,
        ]);
    }

    private function ensureCartItemOwnership(CarrinhoReservaItem $cartItem, int $patientId): void
    {
        if ((int) $cartItem->carrinho()->value('paciente_id') !== $patientId) {
            abort(403);
        }
    }

    private function catalogMapForCartItems(Collection $cartItems): Collection
    {
        if ($cartItems->isEmpty()) {
            return collect();
        }

        $catalogItems = FarmaciaMedicamento::query()
            ->with(['farmacia', 'medicamento'])
            ->where(function ($query) use ($cartItems): void {
                foreach ($cartItems as $cartItem) {
                    $query->orWhere(function ($nested) use ($cartItem): void {
                        $nested
                            ->where('farmacia_id', (int) $cartItem->farmacia_id)
                            ->where('medicamento_id', (int) $cartItem->medicamento_id);
                    });
                }
            })
            ->get();

        return $catalogItems->keyBy(
            fn (FarmaciaMedicamento $item) => $this->catalogKey((int) $item->farmacia_id, (int) $item->medicamento_id)
        );
    }

    private function resolveCatalogItem(int $pharmacyId, int $medicineId, bool $forUpdate = false): ?FarmaciaMedicamento
    {
        $query = FarmaciaMedicamento::query()
            ->with(['farmacia', 'medicamento'])
            ->where('farmacia_id', $pharmacyId)
            ->where('medicamento_id', $medicineId)
            ->where('ativo', true)
            ->whereHas('farmacia', fn ($builder) => $builder->where('estado', 'aprovada'));

        if ($forUpdate) {
            $query->lockForUpdate();
        }

        return $query->first();
    }

    private function catalogKey(int $pharmacyId, int $medicineId): string
    {
        return $pharmacyId.':'.$medicineId;
    }

    private function resumoPagamentoReserva(FarmaciaMedicamento $catalogItem, int $quantidade): array
    {
        $totalReserva = round((float) $catalogItem->preco * max(1, $quantidade), 2);
        $exigeReceita = (bool) ($catalogItem->exige_receita ?? false);
        $percentualEntrada = $exigeReceita ? 30 : 100;
        $valorEntrada = $exigeReceita
            ? round($totalReserva * 0.30, 2)
            : $totalReserva;
        $valorRestante = max(0, round($totalReserva - $valorEntrada, 2));

        return [
            'total_reserva' => $totalReserva,
            'exige_receita' => $exigeReceita,
            'percentual_entrada' => $percentualEntrada,
            'valor_entrada' => $valorEntrada,
            'valor_restante' => $valorRestante,
        ];
    }

    private function paypalAccessToken(): string
    {
        $clientId = (string) config('services.paypal.client_id');
        $secret = (string) config('services.paypal.secret');

        if ($clientId === '' || $secret === '') {
            throw ValidationException::withMessages([
                'metodo_pagamento' => 'Credenciais do PayPal não configuradas no servidor.',
            ]);
        }

        $tokenResponse = $this->paypalRequest()
            ->asForm()
            ->withBasicAuth($clientId, $secret)
            ->post($this->paypalBaseUrl().'/v1/oauth2/token', [
                'grant_type' => 'client_credentials',
            ]);

        if (! $tokenResponse->successful()) {
            throw ValidationException::withMessages([
                'metodo_pagamento' => 'Não foi possível autenticar com o PayPal.',
            ]);
        }

        return (string) $tokenResponse->json('access_token');
    }

    private function paypalBaseUrl(): string
    {
        return rtrim((string) config('services.paypal.base_url', 'https://api-m.sandbox.paypal.com'), '/');
    }

    private function paypalRequest()
    {
        $verify = filter_var(config('services.paypal.ssl_verify', true), FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
        if ($verify === null) {
            $verify = true;
        }

        return Http::withOptions([
            'verify' => $verify,
        ]);
    }

    private function paypalCurrency(): string
    {
        $configured = strtoupper(trim((string) config('services.paypal.currency', 'USD')));
        $supported = [
            'AUD', 'BRL', 'CAD', 'CHF', 'CZK', 'DKK', 'EUR', 'GBP', 'HKD', 'HUF',
            'ILS', 'JPY', 'MXN', 'MYR', 'NOK', 'NZD', 'PHP', 'PLN', 'SEK', 'SGD',
            'THB', 'TWD', 'USD',
        ];

        return in_array($configured, $supported, true) ? $configured : 'USD';
    }

    private function paypalClientId(): string
    {
        $configured = trim((string) config('services.paypal.client_id', ''));
        if ($configured !== '') {
            return $configured;
        }

        return trim((string) env('PAYPAL_CLIENT_ID', ''));
    }

    private function resolveCapturedOrderFromSession(Request $request, string $orderId): ?array
    {
        $payload = $request->session()->get('paypal_capture_result.'.$orderId);
        if (! is_array($payload)) {
            return null;
        }

        $reservationIds = collect($payload['reservation_ids'] ?? [])
            ->map(fn ($value) => (int) $value)
            ->filter(fn (int $value) => $value > 0)
            ->values();

        if ($reservationIds->isEmpty()) {
            $singleReservationId = (int) ($payload['reservation_id'] ?? 0);
            if ($singleReservationId > 0) {
                $reservationIds = collect([$singleReservationId]);
            }
        }

        if (
            $reservationIds->isEmpty()
            || Reserva::query()->whereIn('id', $reservationIds->all())->count() !== $reservationIds->count()
        ) {
            $request->session()->forget('paypal_capture_result.'.$orderId);

            return null;
        }

        return $payload;
    }

    private function storeCapturedOrderInSession(Request $request, string $orderId, array $payload): void
    {
        $request->session()->put('paypal_capture_result.'.$orderId, $payload);
    }

    private function formatPayPalError(?array $payload): string
    {
        if (! is_array($payload)) {
            return '';
        }

        $name = trim((string) ($payload['name'] ?? ''));
        $message = trim((string) ($payload['message'] ?? ''));
        $issue = trim((string) ($payload['details'][0]['issue'] ?? ''));
        $description = trim((string) ($payload['details'][0]['description'] ?? ''));

        $parts = array_filter([$name, $message, $issue, $description], fn ($item) => $item !== '');

        return implode(' | ', array_unique($parts));
    }

    private function availableStockForReservation(int $pharmacyId, int $medicineId, ?FarmaciaMedicamento $catalogItem = null): int
    {
        $catalogItem = $catalogItem ?: $this->resolveCatalogItem($pharmacyId, $medicineId);

        if (! $catalogItem || strtolower((string) ($catalogItem->farmacia?->estado ?? '')) !== 'aprovada') {
            return 0;
        }

        $reservedNotDeducted = (int) ReservaItem::query()
            ->join('reservas', 'reservas.id', '=', 'reserva_itens.reserva_id')
            ->where('reservas.farmacia_id', $pharmacyId)
            ->where('reserva_itens.medicamento_id', $medicineId)
            ->whereIn('reservas.estado', ['pendente', 'confirmada'])
            ->whereNull('reserva_itens.stock_baixado_em')
            ->sum('reserva_itens.quantidade');

        return max(0, (int) $catalogItem->estoque - $reservedNotDeducted);
    }

    private function generatePickupCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
            $exists = Reserva::query()->where('codigo_levantamento', $code)->exists();
        } while ($exists);

        return $code;
    }

    private function pickupCodeValidityHours(): int
    {
        $hours = (int) SystemSetting::getValue('pickup_code_validity_hours', '48');
        if ($hours < 1) {
            $hours = 48;
        }

        return min($hours, 720);
    }

    private function supportsPickupCodeExpiration(): bool
    {
        static $hasColumn = null;
        if ($hasColumn !== null) {
            return $hasColumn;
        }

        $hasColumn = Schema::hasColumn('reservas', 'pickup_code_expires_at');

        return $hasColumn;
    }
	
	private function adjustCheckoutDataForPayPalCapture(
		array $checkoutData,
		float $capturedMzn
	): array {
		$lineItems = $checkoutData['line_items'] ?? [];

		if (! is_array($lineItems) || empty($lineItems)) {
			throw ValidationException::withMessages([
				'order_id' => 'Não existem itens de checkout para calcular os repasses.',
			]);
		}

		$originalTotalCents = 0;

		foreach ($lineItems as $item) {
			$originalTotalCents += (int) round(
				((float) ($item['valor_entrada'] ?? 0)) * 100
			);
		}

		if ($originalTotalCents <= 0) {
			throw ValidationException::withMessages([
				'order_id' => 'O valor original das entradas é inválido.',
			]);
		}

		$targetCents = (int) round($capturedMzn * 100);

		if ($targetCents <= 0) {
			throw ValidationException::withMessages([
				'order_id' => 'O valor disponível para os repasses é inválido.',
			]);
		}

		$allocatedCents = 0;
		$lastKey = array_key_last($lineItems);

		foreach ($lineItems as $key => $item) {
			$originalItemCents = (int) round(
				((float) ($item['valor_entrada'] ?? 0)) * 100
			);

			if ($key === $lastKey) {
				// O último item recebe o restante para garantir
				// que a soma final seja exactamente igual ao total.
				$itemCents = $targetCents - $allocatedCents;
			} else {
				$itemCents = (int) round(
					($originalItemCents / $originalTotalCents) * $targetCents
				);

				$allocatedCents += $itemCents;
			}

			$lineItems[$key]['valor_entrada'] = $itemCents / 100;
		}

		$checkoutData['line_items'] = $lineItems;
		$checkoutData['valor_entrada_total'] = $targetCents / 100;

		return $checkoutData;
	}
	
	private function getUsdMznExchangeRate(): array
{
    return Cache::remember('idefarm.usd_mzn.exchange_rate', now()->addMinutes(30), function () {
        $response = Http::acceptJson()
            ->timeout(15)
            ->get('https://api.frankfurter.dev/v2/rate/USD/MZN');

        if (! $response->successful()) {
            throw ValidationException::withMessages([
                'payment' => 'Não foi possível obter a taxa de câmbio USD/MZN. Tente novamente.',
            ]);
        }

        $data = $response->json();

        $rate = (float) ($data['rate'] ?? 0);

        if (
            strtoupper((string) ($data['base'] ?? '')) !== 'USD'
            || strtoupper((string) ($data['quote'] ?? '')) !== 'MZN'
            || $rate <= 0
        ) {
            throw ValidationException::withMessages([
                'payment' => 'A taxa de câmbio USD/MZN recebida é inválida.',
            ]);
        }

        return [
            'rate' => $rate,
            'date' => (string) ($data['date'] ?? now()->toDateString()),
        ];
    });
}
}
