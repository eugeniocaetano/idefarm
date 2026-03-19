<?php

namespace App\Http\Controllers;

use App\Models\FarmaciaMedicamento;
use App\Models\PharmacyNotification;
use App\Models\Reserva;
use App\Models\ReservaItem;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Http\Client\ConnectionException;
use Throwable;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function checkout(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'farmacia_id' => ['required', 'integer', 'exists:pharmacies,id'],
            'medicamento_id' => ['required', 'integer', 'exists:medicines,id'],
            'quantidade' => ['required', 'integer', 'min:1', 'max:999'],
            'q' => ['nullable', 'string', 'max:120'],
            'paypal_status' => ['nullable', 'string', 'max:20'],
            'token' => ['nullable', 'string', 'max:64'],
        ]);

        $catalogItem = FarmaciaMedicamento::query()
            ->with(['farmacia', 'medicamento'])
            ->where('farmacia_id', $data['farmacia_id'])
            ->where('medicamento_id', $data['medicamento_id'])
            ->where('ativo', true)
            ->whereHas('farmacia', fn ($query) => $query->where('estado', 'aprovada'))
            ->first();

        if (! $catalogItem) {
            return back()->withErrors([
                'quantidade' => 'Este medicamento não está disponível para reserva nesta farmácia.',
            ]);
        }

        $availableStock = $this->availableStockForReservation(
            (int) $data['farmacia_id'],
            (int) $data['medicamento_id'],
            $catalogItem
        );
        if ($availableStock < (int) $data['quantidade']) {
            return back()->withErrors([
                'quantidade' => 'Quantidade indisponivel para reserva.',
            ]);
        }

        $resumoPagamento = $this->resumoPagamentoReserva($catalogItem, (int) $data['quantidade']);

        $serverCapturePayload = null;
        $serverCaptureError = null;
        $paypalStatus = strtolower((string) ($data['paypal_status'] ?? ''));
        $paypalToken = trim((string) ($data['token'] ?? ''));
        if ($paypalStatus === 'approved' && $paypalToken !== '') {
            try {
                $serverCapturePayload = $this->capturePayPalAndFinalize(
                    $request,
                    $paypalToken,
                    [
                        'farmacia_id' => (int) $data['farmacia_id'],
                        'medicamento_id' => (int) $data['medicamento_id'],
                        'quantidade' => (int) $data['quantidade'],
                        'q' => trim((string) ($data['q'] ?? '')),
                    ],
                );

                $serverRedirectUrl = trim((string) ($serverCapturePayload['redirect_url'] ?? ''));
                if ($serverRedirectUrl !== '') {
                    return redirect()->to($serverRedirectUrl)
                        ->with('status', (string) ($serverCapturePayload['message'] ?? 'Pagamento confirmado e reserva criada com sucesso.'));
                }
            } catch (ValidationException $e) {
                $serverCaptureError = $e->getMessage() !== 'The given data was invalid.'
                    ? $e->getMessage()
                    : 'Não foi possível confirmar o pagamento no PayPal.';
            } catch (Throwable $e) {
                Log::error('Falha ao capturar pagamento PayPal no checkout', [
                    'order_id' => $paypalToken,
                    'error' => $e->getMessage(),
                ]);
                $serverCaptureError = 'Erro interno ao confirmar o pagamento. Tente novamente.';
            }
        }

        return view('patient.reservation-payment', [
            'catalogItem' => $catalogItem,
            'quantidade' => (int) $data['quantidade'],
            'query' => trim((string) ($data['q'] ?? '')),
            'total' => (float) $resumoPagamento['total_reserva'],
            'valorEntrada' => (float) $resumoPagamento['valor_entrada'],
            'valorRestante' => (float) $resumoPagamento['valor_restante'],
            'percentualEntrada' => (int) $resumoPagamento['percentual_entrada'],
            'exigeReceita' => (bool) $resumoPagamento['exige_receita'],
            'paypalClientId' => $this->paypalClientId(),
            'paypalCurrency' => $this->paypalCurrency(),
            'pharmacyLatitude' => $catalogItem->farmacia?->latitude,
            'pharmacyLongitude' => $catalogItem->farmacia?->longitude,
            'patientLatitude' => $request->user()?->latitude,
            'patientLongitude' => $request->user()?->longitude,
            'serverCapturePayload' => $serverCapturePayload,
            'serverCaptureError' => $serverCaptureError,
        ]);
    }

    public function createPayPalOrder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'farmacia_id' => ['required', 'integer', 'exists:pharmacies,id'],
            'medicamento_id' => ['required', 'integer', 'exists:medicines,id'],
            'quantidade' => ['required', 'integer', 'min:1', 'max:999'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $catalogItem = FarmaciaMedicamento::query()
            ->with(['farmacia', 'medicamento'])
            ->where('farmacia_id', $data['farmacia_id'])
            ->where('medicamento_id', $data['medicamento_id'])
            ->where('ativo', true)
            ->whereHas('farmacia', fn ($query) => $query->where('estado', 'aprovada'))
            ->first();

        if (! $catalogItem) {
            return response()->json(['message' => 'Medicamento indisponivel para reserva.'], 422);
        }

        $availableStock = $this->availableStockForReservation(
            (int) $data['farmacia_id'],
            (int) $data['medicamento_id'],
            $catalogItem
        );
        if ($availableStock < (int) $data['quantidade']) {
            return response()->json(['message' => 'Quantidade indisponivel no estoque.'], 422);
        }

        try {
            $resumoPagamento = $this->resumoPagamentoReserva($catalogItem, (int) $data['quantidade']);
            $currency = $this->paypalCurrency();
            $accessToken = $this->paypalAccessToken();

            $createOrderResponse = $this->paypalRequest()
                ->withToken($accessToken)
                ->acceptJson()
                ->post($this->paypalBaseUrl().'/v2/checkout/orders', [
                    'intent' => 'CAPTURE',
                    'application_context' => [
                        'return_url' => route('patient.reservations.checkout', [
                            'farmacia_id' => (int) $data['farmacia_id'],
                            'medicamento_id' => (int) $data['medicamento_id'],
                            'quantidade' => (int) $data['quantidade'],
                            'q' => trim((string) ($data['q'] ?? '')),
                            'paypal_status' => 'approved',
                        ]),
                        'cancel_url' => route('patient.reservations.checkout', [
                            'farmacia_id' => (int) $data['farmacia_id'],
                            'medicamento_id' => (int) $data['medicamento_id'],
                            'quantidade' => (int) $data['quantidade'],
                            'q' => trim((string) ($data['q'] ?? '')),
                            'paypal_status' => 'cancelled',
                        ]),
                    ],
                    'purchase_units' => [[
                        'description' => 'Reserva de medicamento IdeFarm',
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => number_format((float) $resumoPagamento['valor_entrada'], 2, '.', ''),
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
                return response()->json(['message' => 'Resposta invalida do PayPal.'], 422);
            }
        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'Falha de conexao SSL com o PayPal. Configure certificados CA locais ou defina PAYPAL_SSL_VERIFY=false no .env (apenas ambiente local).',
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

        $request->session()->put('paypal_checkout.'.$orderId, [
            'farmacia_id' => (int) $data['farmacia_id'],
            'medicamento_id' => (int) $data['medicamento_id'],
            'quantidade' => (int) $data['quantidade'],
            'q' => trim((string) ($data['q'] ?? '')),
        ]);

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
            'farmacia_id' => ['required', 'integer', 'exists:pharmacies,id'],
            'medicamento_id' => ['required', 'integer', 'exists:medicines,id'],
            'quantidade' => ['required', 'integer', 'min:1', 'max:999'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $catalogItem = FarmaciaMedicamento::query()
            ->with(['farmacia', 'medicamento'])
            ->where('farmacia_id', $data['farmacia_id'])
            ->where('medicamento_id', $data['medicamento_id'])
            ->where('ativo', true)
            ->whereHas('farmacia', fn ($query) => $query->where('estado', 'aprovada'))
            ->first();

        if (! $catalogItem) {
            return back()->withErrors([
                'quantidade' => 'Medicamento indisponivel para reserva.',
            ])->withInput();
        }

        $availableStock = $this->availableStockForReservation(
            (int) $data['farmacia_id'],
            (int) $data['medicamento_id'],
            $catalogItem
        );
        if ($availableStock < (int) $data['quantidade']) {
            return back()->withErrors([
                'quantidade' => 'Quantidade indisponivel no estoque.',
            ])->withInput();
        }

        try {
            $resumoPagamento = $this->resumoPagamentoReserva($catalogItem, (int) $data['quantidade']);
            $currency = $this->paypalCurrency();
            $accessToken = $this->paypalAccessToken();

            $createOrderResponse = $this->paypalRequest()
                ->withToken($accessToken)
                ->acceptJson()
                ->post($this->paypalBaseUrl().'/v2/checkout/orders', [
                    'intent' => 'CAPTURE',
                    'application_context' => [
                        'return_url' => route('patient.reservations.checkout', [
                            'farmacia_id' => (int) $data['farmacia_id'],
                            'medicamento_id' => (int) $data['medicamento_id'],
                            'quantidade' => (int) $data['quantidade'],
                            'q' => trim((string) ($data['q'] ?? '')),
                            'paypal_status' => 'approved',
                        ]),
                        'cancel_url' => route('patient.reservations.checkout', [
                            'farmacia_id' => (int) $data['farmacia_id'],
                            'medicamento_id' => (int) $data['medicamento_id'],
                            'quantidade' => (int) $data['quantidade'],
                            'q' => trim((string) ($data['q'] ?? '')),
                            'paypal_status' => 'cancelled',
                        ]),
                    ],
                    'purchase_units' => [[
                        'description' => 'Reserva de medicamento IdeFarm',
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => number_format((float) $resumoPagamento['valor_entrada'], 2, '.', ''),
                        ],
                    ]],
                ]);

            if (! $createOrderResponse->successful()) {
                return back()->withErrors([
                    'quantidade' => 'Falha ao iniciar pagamento no PayPal. '.$this->formatPayPalError($createOrderResponse->json()),
                ])->withInput();
            }

            $orderId = (string) $createOrderResponse->json('id');
            if ($orderId === '') {
                return back()->withErrors([
                    'quantidade' => 'Resposta invalida do PayPal.',
                ])->withInput();
            }

            $request->session()->put('paypal_checkout.'.$orderId, [
                'farmacia_id' => (int) $data['farmacia_id'],
                'medicamento_id' => (int) $data['medicamento_id'],
                'quantidade' => (int) $data['quantidade'],
                'q' => trim((string) ($data['q'] ?? '')),
            ]);

            $approveUrl = collect((array) $createOrderResponse->json('links'))
                ->firstWhere('rel', 'approve')['href'] ?? null;

            if (! is_string($approveUrl) || trim($approveUrl) === '') {
                return back()->withErrors([
                    'quantidade' => 'URL de aprovacao PayPal nao retornada.',
                ])->withInput();
            }

            return redirect()->away($approveUrl);
        } catch (ConnectionException $e) {
            return back()->withErrors([
                'quantidade' => 'Falha de conexao com o PayPal.',
            ])->withInput();
        } catch (ValidationException $e) {
            return back()->withErrors([
                'quantidade' => $e->getMessage() !== 'The given data was invalid.'
                    ? $e->getMessage()
                    : 'Nao foi possivel autenticar com o PayPal.',
            ])->withInput();
        } catch (Throwable $e) {
            return back()->withErrors([
                'quantidade' => 'Erro interno ao iniciar pagamento.',
            ])->withInput();
        }
    }

    public function capturePayPalOrder(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'string', 'max:64'],
            'farmacia_id' => ['nullable', 'integer', 'exists:pharmacies,id'],
            'medicamento_id' => ['nullable', 'integer', 'exists:medicines,id'],
            'quantidade' => ['nullable', 'integer', 'min:1', 'max:999'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        try {
            $checkoutData = $this->resolveCheckoutData($request, $data['order_id'], [
                'farmacia_id' => $data['farmacia_id'] ?? null,
                'medicamento_id' => $data['medicamento_id'] ?? null,
                'quantidade' => $data['quantidade'] ?? null,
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

    private function resolveCheckoutData(Request $request, string $orderId, array $fallback): array
    {
        $checkoutData = $request->session()->get('paypal_checkout.'.$orderId);
        if (! is_array($checkoutData)) {
            if (
                empty($fallback['farmacia_id'])
                || empty($fallback['medicamento_id'])
                || empty($fallback['quantidade'])
            ) {
                throw ValidationException::withMessages([
                'order_id' => 'Sessao de checkout expirada. Recarregue a pagina e tente novamente.',
                ]);
            }

            $checkoutData = [
                'farmacia_id' => (int) $fallback['farmacia_id'],
                'medicamento_id' => (int) $fallback['medicamento_id'],
                'quantidade' => (int) $fallback['quantidade'],
                'q' => trim((string) ($fallback['q'] ?? '')),
            ];
        }

        return $checkoutData;
    }

    private function buildCapturePayload(Reserva $reserva, string $query, string $message): array
    {
        $reserveMoreUrl = $query !== ''
            ? route('public.search', ['q' => $query])
            : route('home');
        $trackReservationUrl = route('patient.dashboard').'#patient-reservations';
        $successUrl = $this->reservationSuccessUrl($reserva, $query);

        return [
            'message' => $message,
            'reserve_more_url' => $reserveMoreUrl,
            'track_reservation_url' => $trackReservationUrl,
            'success_url' => $successUrl,
            'redirect_url' => $successUrl,
            'reservation_id' => $reserva->id,
            'reservation_number' => $reserva->farmacia_reserva_id ?: $reserva->id,
            'pickup_code' => (string) ($reserva->codigo_levantamento ?? ''),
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

    private function capturePayPalAndFinalize(Request $request, string $orderId, array $checkoutData): array
    {
        $cachedPayload = $this->resolveCapturedOrderFromSession($request, $orderId);
        if ($cachedPayload !== null) {
            return $cachedPayload;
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
                ->post($this->paypalBaseUrl().'/v2/checkout/orders/'.$orderId.'/capture');
        } catch (ConnectionException $e) {
            throw ValidationException::withMessages([
                'order_id' => 'Falha de conexao SSL com o PayPal durante captura.',
            ]);
        } catch (ValidationException $e) {
            throw ValidationException::withMessages([
                'order_id' => 'Não foi possível autenticar com o PayPal para capturar o pagamento.',
            ]);
        }

        if (! $captureResponse->successful()) {
            $capturePayload = $captureResponse->json();
            $issue = strtoupper((string) ($capturePayload['details'][0]['issue'] ?? ''));

            if ($issue === 'ORDER_ALREADY_CAPTURED') {
                Log::info('PayPal order ja estava capturada. Reutilizando detalhes da ordem.', [
                    'order_id' => $orderId,
                    'status' => $captureResponse->status(),
                ]);

                $orderDetailsResponse = $this->paypalRequest()
                    ->withToken($accessToken)
                    ->acceptJson()
                    ->asJson()
                    ->get($this->paypalBaseUrl().'/v2/checkout/orders/'.$orderId);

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
                    ? 'Falha ao capturar pagamento no PayPal: '.$paypalError
                    : 'Falha ao capturar pagamento no PayPal.',
            ]);
        }

        $captureStatus = (string) $captureResponse->json('status');
        if (strtoupper($captureStatus) !== 'COMPLETED') {
            throw ValidationException::withMessages([
                'order_id' => 'Pagamento n?o conclu?do no PayPal.',
            ]);
        }

        $captureId = (string) ($captureResponse->json('purchase_units.0.payments.captures.0.id') ?? $orderId);
        $estadoPagamento = 'pago_paypal_'.$captureId;
        $existingItem = ReservaItem::query()
            ->where('estado_pagamento', $estadoPagamento)
            ->first();

        if ($existingItem) {
            $existingReservation = Reserva::query()->find($existingItem->reserva_id);
            if ($existingReservation) {
                $payload = $this->buildCapturePayload(
                    $existingReservation,
                    trim((string) ($checkoutData['q'] ?? '')),
                    'Pagamento confirmado. A reserva j? estava registrada.'
                );
                $this->storeCapturedOrderInSession($request, $orderId, $payload);

                return $payload;
            }
        }

        $reserva = $this->finalizeReservation(
            $request->user()->id,
            [
                'farmacia_id' => (int) $checkoutData['farmacia_id'],
                'medicamento_id' => (int) $checkoutData['medicamento_id'],
                'quantidade' => (int) $checkoutData['quantidade'],
            ],
            'paypal',
            $captureId
        );

        $request->session()->forget('paypal_checkout.'.$orderId);

        $payload = $this->buildCapturePayload(
            $reserva,
            trim((string) ($checkoutData['q'] ?? '')),
            'Pagamento confirmado e reserva criada com sucesso.'
        );
        $this->storeCapturedOrderInSession($request, $orderId, $payload);

        return $payload;
    }

public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'farmacia_id' => ['required', 'integer', 'exists:pharmacies,id'],
            'medicamento_id' => ['required', 'integer', 'exists:medicines,id'],
            'quantidade' => ['required', 'integer', 'min:1', 'max:999'],
            'q' => ['nullable', 'string', 'max:120'],
            'metodo_pagamento' => ['required', 'string', 'in:paypal'],
            'referencia_pagamento' => ['nullable', 'string', 'max:100'],
        ]);

        $this->finalizeReservation(
            $request->user()->id,
            $data,
            (string) $data['metodo_pagamento'],
            (string) ($data['referencia_pagamento'] ?? '')
        );

        $query = trim((string) ($data['q'] ?? ''));

        if ($query !== '') {
            return redirect()->route('public.search', ['q' => $query])
                ->with('status', 'Pagamento confirmado e reserva criada com sucesso.');
        }

        return redirect()->route('home')->with('status', 'Pagamento confirmado e reserva criada com sucesso.');
    }

    private function finalizeReservation(int $patientId, array $data, string $paymentMethod, string $paymentReference = ''): Reserva
    {
        return DB::transaction(function () use ($patientId, $data, $paymentMethod, $paymentReference): Reserva {
            $catalogItem = FarmaciaMedicamento::query()
                ->with('farmacia')
                ->where('farmacia_id', (int) $data['farmacia_id'])
                ->where('medicamento_id', (int) $data['medicamento_id'])
                ->where('ativo', true)
                ->lockForUpdate()
                ->firstOrFail();

            if (strtolower((string) ($catalogItem->farmacia?->estado ?? '')) !== 'aprovada') {
                throw ValidationException::withMessages([
                    'quantidade' => 'A farmácia selecionada não está disponível para reservas.',
                ]);
            }

            $availableStock = $this->availableStockForReservation(
                (int) $data['farmacia_id'],
                (int) $data['medicamento_id'],
                $catalogItem
            );
            if ($availableStock < (int) $data['quantidade']) {
                throw ValidationException::withMessages([
                    'quantidade' => 'Quantidade indisponivel para reserva.',
                ]);
            }

            $catalogItem->estoque = max(0, (int) $catalogItem->estoque - (int) $data['quantidade']);
            $catalogItem->save();

            $nextPharmacyReservationId = ((int) Reserva::query()
                ->where('farmacia_id', (int) $data['farmacia_id'])
                ->lockForUpdate()
                ->max('farmacia_reserva_id')) + 1;

            $reserva = Reserva::create([
                'paciente_id' => $patientId,
                'farmacia_id' => (int) $data['farmacia_id'],
                'farmacia_reserva_id' => $nextPharmacyReservationId,
                'estado' => 'confirmada',
                'codigo_levantamento' => $this->generatePickupCode(),
            ]);
            if ($this->supportsPickupCodeExpiration()) {
                $reserva->pickup_code_expires_at = now()->addHours($this->pickupCodeValidityHours());
                $reserva->save();
            }

            $estadoPagamento = 'pago_'.strtolower($paymentMethod);
            if (trim($paymentReference) !== '') {
                $estadoPagamento .= '_'.$paymentReference;
            }

            ReservaItem::create([
                'reserva_id' => $reserva->id,
                'medicamento_id' => (int) $data['medicamento_id'],
                'quantidade' => (int) $data['quantidade'],
                'preco' => (float) $catalogItem->preco,
                'estado_pagamento' => $estadoPagamento,
                'data_pagamento' => now()->toDateString(),
                'stock_baixado_em' => now(),
            ]);

            $medicineName = (string) ($catalogItem->medicamento?->nome ?: $catalogItem->medicamento?->name ?: 'Medicamento');
            $patientName = (string) (User::query()->whereKey($patientId)->value('name') ?: 'Paciente');
            if (Schema::hasTable('pharmacy_notifications')) {
                try {
                    PharmacyNotification::create([
                        'pharmacy_id' => (int) $data['farmacia_id'],
                        'farmacia_id' => (int) $data['farmacia_id'],
                        'type' => 'new_reservation',
                        'title' => 'Nova reserva recebida',
                        'message' => "{$patientName} reservou {$medicineName} (Qtd: ".(int) $data['quantidade'].').',
                        'data' => [
                            'reservation_id' => $reserva->id,
                            'reserva_farmacia_id' => $reserva->farmacia_reserva_id,
                            'patient_id' => $patientId,
                            'medicamento_id' => (int) $data['medicamento_id'],
                            'reserva' => (int) ($reserva->farmacia_reserva_id ?: $reserva->id),
                            'paciente' => $patientName,
                            'nome_medicamento' => $medicineName,
                            'quantidade' => (int) $data['quantidade'],
                            'itens' => [[
                                'farmaco' => $medicineName,
                                'quantidade' => (int) $data['quantidade'],
                                'preco' => (float) $catalogItem->preco,
                                'estado_pagamento' => $estadoPagamento,
                            ]],
                            'metodo_pagamento' => strtolower($paymentMethod),
                        ],
                        'is_read' => false,
                        'read_at' => null,
                    ]);
                } catch (Throwable $notificationException) {
                    Log::warning('Reserva criada, mas falhou ao registrar notificação da farmácia.', [
                        'reservation_id' => $reserva->id,
                        'farmacia_id' => (int) $data['farmacia_id'],
                        'error' => $notificationException->getMessage(),
                    ]);
                }
            }

            return $reserva;
        });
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

        $reservationId = (int) ($payload['reservation_id'] ?? 0);
        if ($reservationId < 1 || ! Reserva::query()->whereKey($reservationId)->exists()) {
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
        $catalogItem = $catalogItem ?: FarmaciaMedicamento::query()
            ->with('farmacia')
            ->where('farmacia_id', $pharmacyId)
            ->where('medicamento_id', $medicineId)
            ->where('ativo', true)
            ->first();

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
}
