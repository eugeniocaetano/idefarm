@extends('layouts.app')

@section('title', 'IdeFarm | Pagamento da Reserva')
@section('hide_footer', '1')
@section('basic_footer', '1')
@section('navbar_avatar_menu', '1')

@php
    $rawPayPalClientId = trim((string) ($paypalClientId ?? ''));
    $effectivePayPalClientId = $rawPayPalClientId !== '' ? $rawPayPalClientId : 'sb';
@endphp

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://www.paypal.com/sdk/js?client-id={{ urlencode($effectivePayPalClientId) }}&currency={{ urlencode($paypalCurrency) }}&intent=capture&components=buttons"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
    #paypal-button-container {
        min-height: 44px;
        position: relative;
    }

    #reservation-direction-map {
        width: 100%;
        height: 360px;
        border-radius: 16px;
        border: 1px solid #d2def4;
        background: #f8fbff;
    }

    .payment-highlight {
        background: linear-gradient(135deg, rgba(13, 81, 160, 0.08), rgba(250, 206, 94, 0.12));
        border: 1px solid rgba(13, 81, 160, 0.12);
    }

    .checkout-card {
        border: 1px solid #d8e5f7;
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 10px 24px rgba(13, 47, 91, 0.06);
    }

    .checkout-card-soft {
        border: 1px solid #e7edf9;
        border-radius: 16px;
        background: linear-gradient(160deg, #ffffff, #f8fbff);
    }

    .checkout-pay-card {
        border: 1px solid #cfdff6;
        border-radius: 18px;
        background: linear-gradient(180deg, #eef5ff, #f7faff);
        box-shadow: 0 12px 26px rgba(13, 47, 91, 0.10);
    }

    .checkout-chip {
        border-radius: 999px;
        border: 1px solid #d6e4fb;
        background: #ffffff;
        color: #1d4e89;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.04em;
        padding: 4px 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .checkout-hover {
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .checkout-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 26px rgba(13, 47, 91, 0.10);
        border-color: #c4d7f5;
    }

    .payment-method-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .payment-method-card {
        border: 1px solid #d7e4f8;
        border-radius: 14px;
        background: #ffffff;
        min-height: 74px;
        padding: 10px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 6px;
    }

    .payment-method-card.is-active {
        border-color: #c4d7f5;
        background: #f8fbff;
    }

    .payment-method-card.is-disabled {
        opacity: 0.72;
    }

    .payment-method-logo {
        height: 18px;
        width: auto;
        object-fit: contain;
    }

    @media (max-width: 640px) {
        .payment-method-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="font-sans text-gray-700 bg-slate-50 min-h-screen pb-20">
    <header class="relative py-12 bg-[#0b2e5b] text-white rounded-b-[2.5rem] shadow-xl mb-10 overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs><pattern id="dots-payment" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="2" fill="currentColor"/></pattern></defs>
                <rect width="100%" height="100%" fill="url(#dots-payment)"/>
            </svg>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl lg:text-4xl font-black italic tracking-tight">Pagamento da <span class="text-ideYellow">Reserva</span></h1>
                <p class="text-blue-100 text-sm mt-2 max-w-xl font-light">Confirme os dados da reserva e finalize o pagamento com segurança.</p>
            </div>
            <a href="{{ route('public.search', ['q' => $query]) }}"
               class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white px-6 py-3 rounded-full font-bold transition backdrop-blur-md border border-white/10 whitespace-nowrap">
                <i class="bi bi-search"></i> Voltar à pesquisa
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 space-y-6">
<section class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 lg:p-8 overflow-hidden" data-aos="fade-up">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-ideBlue">Reserva</p>
            <h1 class="text-2xl md:text-3xl font-extrabold text-ideBlueDark mt-1">Pagamento da reserva</h1>
            <p class="text-gray-600 mt-2">Confirme o resumo da reserva e conclua o pagamento no PayPal Sandbox.</p>
        </div>
        <div class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
            Pagamento
        </div>
    </div>

    <div class="grid lg:grid-cols-[minmax(0,1.25fr)_minmax(0,0.85fr)] gap-6 mt-6">
        <div class="space-y-4">
            <div class="checkout-card checkout-hover p-5">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Farmácia</p>
                <div class="mb-2"><span class="checkout-chip"><i class="bi bi-shop"></i> Destino</span></div>
                <p class="font-semibold text-ideBlueDark">{{ $catalogItem->farmacia?->nome }}</p>
                <p class="text-sm text-gray-600">{{ $catalogItem->farmacia?->endereco ?: $catalogItem->farmacia?->address }}</p>
            </div>
            <div class="checkout-card checkout-hover p-5">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Medicamento</p>
                <div class="mb-2"><span class="checkout-chip"><i class="bi bi-capsule"></i> {{ (int) $quantidade }} un.</span></div>
                <p class="font-semibold text-ideBlueDark">{{ $catalogItem->medicamento?->nome ?: $catalogItem->medicamento?->name }}</p>
                <p class="text-sm text-gray-600">Quantidade: {{ $quantidade }}</p>
            </div>
            <div class="payment-highlight checkout-hover rounded-2xl p-5">
                <div class="mb-2"><span class="checkout-chip border-amber-200 text-amber-700 bg-amber-50"><i class="bi bi-wallet2"></i> Resumo financeiro</span></div>
                <p class="text-sm text-gray-700">Preço unitário: <strong>MZN {{ number_format((float) $catalogItem->preco, 2, ',', '.') }}</strong></p>
                <p class="text-xl font-black text-ideBlueDark mt-1">Total da reserva: MZN {{ number_format((float) $total, 2, ',', '.') }}</p>
                @if (!empty($exigeReceita))
                    <p class="text-sm text-amber-800 mt-2">
                        Este fármaco exige receita: agora paga
                        <strong>{{ (int) ($percentualEntrada ?? 30) }}%</strong>
                        (MZN {{ number_format((float) ($valorEntrada ?? 0), 2, ',', '.') }})
                        e o restante
                        <strong>MZN {{ number_format((float) ($valorRestante ?? 0), 2, ',', '.') }}</strong>
                        no levantamento na farmácia.
                    </p>
                @else
                    <p class="text-sm text-gray-700 mt-2">
                        Pagamento integral agora: <strong>MZN {{ number_format((float) ($valorEntrada ?? $total), 2, ',', '.') }}</strong>.
                    </p>
                @endif
            </div>
        </div>

        <div class="checkout-pay-card p-5 lg:sticky lg:top-24 h-fit">
            <p class="text-sm font-semibold text-slate-800">Métodos de pagamento</p>
            <div class="payment-method-grid mt-3 mb-4">
                <button type="button" class="payment-method-card is-active text-left">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-[#0b2e5b] text-sm">PayPal</span>
                        <span class="text-[10px] font-bold uppercase tracking-wide text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full">Ativo</span>
                    </div>
                    <span class="text-[11px] text-slate-500">Sandbox</span>
                </button>
                <button type="button" class="payment-method-card is-disabled text-left" disabled aria-disabled="true">
                    <div class="flex items-center justify-between gap-2">
                        <img src="{{ asset('imagens/mpesa-logo.png') }}" alt="Logo M-Pesa" class="payment-method-logo">
                        <span class="text-[10px] font-bold uppercase tracking-wide text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">Em breve</span>
                    </div>
                    <span class="text-[11px] text-slate-500">Pagamento móvel</span>
                </button>
                <button type="button" class="payment-method-card is-disabled text-left" disabled aria-disabled="true">
                    <div class="flex items-center justify-between gap-2">
                        <img src="{{ asset('imagens/emola-logo.png') }}" alt="Logo e-Mola" class="payment-method-logo">
                        <span class="text-[10px] font-bold uppercase tracking-wide text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">Em breve</span>
                    </div>
                    <span class="text-[11px] text-slate-500">Pagamento móvel</span>
                </button>
            </div>

            <p class="text-sm font-semibold text-slate-800">Pagar com PayPal Sandbox</p>
            <div class="mt-2">
                <span class="checkout-chip border-[#f3d38a] bg-[#fff8e8] text-[#a16207]"><i class="bi bi-shield-check"></i> Seguro</span>
            </div>
            <p class="text-xs text-slate-600 mt-1">O pagamento será capturado automaticamente para confirmar a reserva.</p>

            @if ($rawPayPalClientId === '')
                <div class="rounded-lg border border-red-300 bg-red-50 text-red-700 p-3 mt-3 text-sm">
                    PAYPAL_CLIENT_ID não foi lido do servidor. O botão usa client-id sandbox padrão (`sb`) apenas para teste visual.
                </div>
            @endif

            <div class="mt-4">
                <div id="paypal-button-container"></div>
                <form id="paypal-fallback-form" method="POST" action="{{ route('patient.reservations.paypal.start') }}" class="mt-2">
                    @csrf
                    <input type="hidden" name="farmacia_id" value="{{ (int) $catalogItem->farmacia_id }}">
                    <input type="hidden" name="medicamento_id" value="{{ (int) $catalogItem->medicamento_id }}">
                    <input type="hidden" name="quantidade" value="{{ (int) $quantidade }}">
                    <input type="hidden" name="q" value="{{ (string) $query }}">
                    <button type="submit"
                            class="w-full border border-[#0b2e5b] text-[#0b2e5b] bg-ideYellow font-bold px-4 py-2.5 rounded-lg transition hover:bg-[#d99a2b] hover:shadow-md">
                        Continuar pagamento no PayPal
                    </button>
                </form>
                <noscript>
                    <style>#paypal-fallback-form{display:block !important;}</style>
                    <p class="mt-2 text-xs text-slate-600">Ative o JavaScript para ver o botão oficial do PayPal.</p>
                </noscript>
                <small class="mt-2 block text-xs text-slate-600">Pagamento processado em {{ $paypalCurrency }}.</small>
                <small id="paypal-status" class="mt-1 block text-xs text-slate-600">
                    Conclua o pagamento no botão PayPal antes de confirmar a reserva.
                </small>
            </div>

            <div id="error-response" class="min-h-5 text-sm text-red-600 mt-2 font-medium"></div>
            <div id="success-response" class="min-h-5 text-sm text-amber-700 mt-1 font-medium"></div>
        </div>
    </div>

    <div class="mt-5 flex flex-wrap gap-2">
        <button type="button"
                onclick="window.history.back();"
                class="border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-100 transition inline-block">
            Anterior
        </button>
        <a href="{{ route('public.search', ['q' => $query]) }}"
           class="border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-100 transition inline-block">
            Cancelar
        </a>
    </div>
</section>

<section id="post-payment-panel" class="hidden" data-aos="fade-up">
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 lg:p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-700">Pagamento confirmado</p>
                <h2 class="text-2xl font-extrabold text-ideBlueDark mt-1">Reserva pronta para levantamento</h2>
                <p id="post-payment-message" class="text-sm text-gray-700 mt-2">Seu pagamento foi confirmado. Use o código abaixo no momento do levantamento.</p>
            </div>
            <div class="rounded-full bg-amber-100 text-amber-700 px-3 py-1 text-xs font-semibold">
                Reserva confirmada
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-5">
            <div class="checkout-card-soft checkout-hover p-4">
                <p class="text-xs uppercase tracking-wide text-amber-700 font-semibold">Código de levantamento</p>
                <p id="pickup-code-display" class="text-2xl font-black text-amber-900 mt-2">---</p>
                <p class="text-xs text-amber-800 mt-1">Mostre este código (ou o QR code) na farmácia.</p>
                <div class="mt-3">
                    <div id="pickup-qr-code" class="bg-white border border-amber-200 rounded p-2 inline-block"></div>
                </div>
            </div>
            <div class="checkout-card checkout-hover p-4">
                <p class="text-xs uppercase tracking-wide text-gray-500">Resumo confirmado</p>
                <p class="font-semibold text-ideBlueDark">{{ $catalogItem->medicamento?->nome ?: $catalogItem->medicamento?->name }}</p>
                <p class="text-sm text-gray-600">Farmácia: {{ $catalogItem->farmacia?->nome }}</p>
                <p class="text-sm text-gray-600">Qtd: {{ $quantidade }} | Total: MZN {{ number_format((float) $total, 2, ',', '.') }}</p>
                <p id="reservation-number" class="text-xs text-gray-500 mt-2">Reserva #--</p>
            </div>
        </div>

        <div class="checkout-card p-4 mt-5">
            <p class="text-sm font-semibold text-ideBlueDark mb-2">Rota da sua localização atual até a farmácia</p>
            <div id="reservation-direction-map"></div>
            <div class="flex flex-wrap items-center gap-3 mt-3">
                <a id="reservation-direction-link"
                   href="#"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center border border-[#0b2e5b] text-[#0b2e5b] px-3 py-2 rounded-lg hover:bg-[#0b2e5b] hover:text-white transition text-sm font-semibold">
                    Abrir rota no Google Maps
                </a>
                <button type="button"
                        id="reservation-route-refresh"
                        class="inline-flex items-center border border-[#d7e4f8] text-[#1d4e89] px-3 py-2 rounded-lg hover:bg-[#eef5ff] transition text-sm font-semibold">
                    Atualizar localização
                </button>
            </div>
            <p id="reservation-direction-status" class="mt-2 text-xs text-gray-500"></p>
        </div>

        <div class="mt-5 flex flex-wrap gap-3">
            <a id="post-payment-reserve-more"
               href="{{ route('home') }}"
               class="bg-[#0b2e5b] text-white px-4 py-2.5 rounded-lg hover:bg-[#133a6c] transition font-semibold">
                Reservar mais
            </a>
            <a id="post-payment-track-reservation"
               href="{{ route('patient.dashboard') }}#patient-reservations"
               class="border border-[#f2cc81] text-[#8a5a06] bg-[#fff8e8] px-4 py-2.5 rounded-lg hover:bg-[#f6e5bf] transition font-semibold">
                Acompanhar reserva
            </a>
        </div>
    </div>
</section>
    </main>
</div>

<script id="checkout-reservation-data" type="application/json">
{!! json_encode([
    'farmacia_id' => (int) $catalogItem->farmacia_id,
    'medicamento_id' => (int) $catalogItem->medicamento_id,
    'quantidade' => (int) $quantidade,
    'q' => (string) $query,
    'pharmacy_latitude' => $pharmacyLatitude !== null ? (float) $pharmacyLatitude : null,
    'pharmacy_longitude' => $pharmacyLongitude !== null ? (float) $pharmacyLongitude : null,
    'pharmacy_address' => (string) ($catalogItem->farmacia?->endereco ?: $catalogItem->farmacia?->address ?: ''),
    'patient_latitude' => $patientLatitude !== null ? (float) $patientLatitude : null,
    'patient_longitude' => $patientLongitude !== null ? (float) $patientLongitude : null,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
<script id="checkout-route-data" type="application/json">
{!! json_encode([
    'paypal_create_order' => route('patient.reservations.paypal.create_order'),
    'paypal_capture_order' => route('patient.reservations.paypal.capture_order'),
    'patient_dashboard' => route('patient.dashboard'),
    'home' => route('home'),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
<script id="checkout-server-capture" type="application/json">
{!! json_encode($serverCapturePayload ?? null, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
<script id="checkout-server-capture-error" type="application/json">
{!! json_encode($serverCaptureError ?? null, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const checkoutData = JSON.parse(document.getElementById('checkout-reservation-data')?.textContent || '{}');
    const checkoutRoutes = JSON.parse(document.getElementById('checkout-route-data')?.textContent || '{}');
    const serverCapturePayload = JSON.parse(document.getElementById('checkout-server-capture')?.textContent || 'null');
    const serverCaptureError = JSON.parse(document.getElementById('checkout-server-capture-error')?.textContent || 'null');
    const paypalCreateOrderUrl = String(checkoutRoutes.paypal_create_order || '');
    const paypalCaptureOrderUrl = String(checkoutRoutes.paypal_capture_order || '');
    const patientDashboardUrl = String(checkoutRoutes.patient_dashboard || '/paciente/painel');
    const homeUrl = String(checkoutRoutes.home || '/');
    const errorBox = document.getElementById('error-response');
    const successBox = document.getElementById('success-response');
    const paypalStatus = document.getElementById('paypal-status');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const queryParams = new URLSearchParams(window.location.search);
    const reservationDirectionMap = document.getElementById('reservation-direction-map');
    const reservationDirectionStatus = document.getElementById('reservation-direction-status');
    const reservationDirectionLink = document.getElementById('reservation-direction-link');
    const reservationRouteRefresh = document.getElementById('reservation-route-refresh');
    const paypalFallbackForm = document.getElementById('paypal-fallback-form');
    const postPaymentPanel = document.getElementById('post-payment-panel');
    const postPaymentMessage = document.getElementById('post-payment-message');
    const pickupCodeDisplay = document.getElementById('pickup-code-display');
    const pickupQrCode = document.getElementById('pickup-qr-code');
    const reservationNumber = document.getElementById('reservation-number');
    const postPaymentReserveMore = document.getElementById('post-payment-reserve-more');
    const postPaymentTrackReservation = document.getElementById('post-payment-track-reservation');
    const processedPayPalOrders = new Set();
    let paypalCaptureInProgress = false;

    const showError = (message) => {
        if (!errorBox) return;
        errorBox.textContent = message || 'Falha ao processar pagamento.';
        if (successBox) successBox.textContent = '';
        if (paypalStatus) paypalStatus.textContent = 'Erro no pagamento. Tente novamente.';
    };

    const showSuccess = (message) => {
        if (successBox) successBox.textContent = message || 'Pagamento concluído com sucesso.';
        if (errorBox) errorBox.textContent = '';
        if (paypalStatus) paypalStatus.textContent = 'Pagamento confirmado no PayPal.';
    };

    const postJson = async (url, payload) => {
        if (!url) throw new Error('Rota de pagamento PayPal não configurada.');

        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'application/json',
            },
            body: JSON.stringify(payload),
        });

        const contentType = response.headers.get('content-type') || '';
        const body = contentType.includes('application/json') ? await response.json() : {};

        if (!response.ok) {
            if (response.status === 419) throw new Error('Sua sessão expirou. Recarregue a página e tente novamente.');
            const details = body?.details?.name || body?.details?.message || '';
            throw new Error(body.paypal_error || body.message || details || 'Falha ao processar pagamento.');
        }

        return body;
    };

    const renderPickupQr = (code) => {
        if (!pickupQrCode || typeof QRCode === 'undefined') return;
        pickupQrCode.innerHTML = '';
        new QRCode(pickupQrCode, { text: code, width: 120, height: 120 });
    };

    const ensurePostPaymentPanel = (payload) => {
        if (!postPaymentPanel) return;

        const pickupCode = String(payload?.pickup_code || '').trim();
        if (pickupCodeDisplay) pickupCodeDisplay.textContent = pickupCode !== '' ? pickupCode : '---';
        if (pickupCode !== '') renderPickupQr(pickupCode);

        if (reservationNumber) {
            reservationNumber.textContent = payload?.reservation_number
                ? `Reserva #${payload.reservation_number}`
                : 'Reserva confirmada';
        }

        if (postPaymentMessage) {
            postPaymentMessage.textContent = payload?.message || 'Pagamento confirmado. Use o código para levantamento.';
        }
        if (postPaymentReserveMore) postPaymentReserveMore.href = payload?.reserve_more_url || homeUrl;
        if (postPaymentTrackReservation) postPaymentTrackReservation.href = payload?.track_reservation_url || patientDashboardUrl;

        postPaymentPanel.classList.remove('hidden');
        postPaymentPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        initDirectionMap();
    };

    const redirectToSuccessScreen = (payload) => {
        const redirectUrl = String(payload?.redirect_url || payload?.success_url || '').trim();
        if (!redirectUrl) return false;
        window.location.assign(redirectUrl);
        return true;
    };

    const capturePayPalOrderOnce = async (orderToken) => {
        const normalizedOrderToken = String(orderToken || '').trim();
        if (!normalizedOrderToken) throw new Error('Ordem PayPal inválida.');
        if (processedPayPalOrders.has(normalizedOrderToken)) return null;
        if (paypalCaptureInProgress) throw new Error('Pagamento já está a ser confirmado. Aguarde alguns segundos.');

        paypalCaptureInProgress = true;
        try {
            const payload = await postJson(paypalCaptureOrderUrl, {
                order_id: normalizedOrderToken,
                farmacia_id: checkoutData.farmacia_id,
                medicamento_id: checkoutData.medicamento_id,
                quantidade: checkoutData.quantidade,
                q: checkoutData.q,
            });
            processedPayPalOrders.add(normalizedOrderToken);
            return payload;
        } finally {
            paypalCaptureInProgress = false;
        }
    };

    const captureReturnedPayPalOrder = async () => {
        const paypalReturnStatus = String(queryParams.get('paypal_status') || '').toLowerCase();
        const orderToken = String(queryParams.get('token') || '');
        if (paypalReturnStatus === 'cancelled') {
            showError('Pagamento cancelado no PayPal.');
            return;
        }
        if (paypalReturnStatus !== 'approved' || !orderToken) return;

        try {
            if (paypalStatus) paypalStatus.textContent = 'A confirmar pagamento no PayPal...';
            const payload = await capturePayPalOrderOnce(orderToken);
            if (!payload) return;
            const successMessage = payload.message || 'Pagamento confirmado e reserva criada com sucesso.';
            showSuccess(successMessage);
            sessionStorage.setItem('status_toast', successMessage);
            if (redirectToSuccessScreen(payload)) return;
            ensurePostPaymentPanel(payload);
            if (window.history && window.history.replaceState) {
                const cleanUrl = window.location.pathname + window.location.hash;
                window.history.replaceState({}, document.title, cleanUrl);
            }
        } catch (error) {
            showError(error?.message || 'Não foi possível confirmar o pagamento.');
        }
    };

    if (serverCapturePayload) {
        const serverOrderToken = String(queryParams.get('token') || '').trim();
        if (serverOrderToken !== '') processedPayPalOrders.add(serverOrderToken);

        const successMessage = serverCapturePayload.message || 'Pagamento confirmado e reserva criada com sucesso.';
        showSuccess(successMessage);
        sessionStorage.setItem('status_toast', successMessage);
        if (!redirectToSuccessScreen(serverCapturePayload)) {
            ensurePostPaymentPanel(serverCapturePayload);
            if (window.history && window.history.replaceState) {
                const cleanUrl = window.location.pathname + window.location.hash;
                window.history.replaceState({}, document.title, cleanUrl);
            }
        }
    } else if (serverCaptureError) {
        showError(serverCaptureError);
    } else {
        captureReturnedPayPalOrder();
    }

    const initDirectionMap = () => {
        if (!reservationDirectionMap || reservationDirectionMap.dataset.initialized === '1') return;

        const pharmacyLat = Number(checkoutData.pharmacy_latitude);
        const pharmacyLng = Number(checkoutData.pharmacy_longitude);
        const pharmacyAddress = String(checkoutData.pharmacy_address || '');

        if (!Number.isFinite(pharmacyLat) || !Number.isFinite(pharmacyLng)) {
            if (reservationDirectionStatus) reservationDirectionStatus.textContent = 'Coordenadas indisponíveis. Usando endereço da farmácia.';
            const mapQuery = pharmacyAddress !== '' ? pharmacyAddress : 'farmácia';
            reservationDirectionMap.innerHTML = `
                <iframe
                    title="Mapa da rota"
                    src="https://www.google.com/maps?q=${encodeURIComponent(mapQuery)}&z=14&output=embed"
                    style="border:0;width:100%;height:360px;border-radius:16px;"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            `;
            if (reservationDirectionLink) reservationDirectionLink.href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(mapQuery)}`;
            reservationDirectionMap.dataset.initialized = '1';
            return;
        }

        if (!window.L) {
            if (reservationDirectionStatus) reservationDirectionStatus.textContent = 'Mapa indisponível no momento. Use o botão para abrir a rota.';
            if (reservationDirectionLink) reservationDirectionLink.href = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(`${pharmacyLat},${pharmacyLng}`)}&travelmode=driving`;
            reservationDirectionMap.dataset.initialized = '1';
            return;
        }

        const map = L.map('reservation-direction-map').setView([pharmacyLat, pharmacyLng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
        L.marker([pharmacyLat, pharmacyLng]).addTo(map).bindPopup('Farmácia de destino');

        const openDirectionsLink = (startLat, startLng) => {
            if (!reservationDirectionLink) return;
            reservationDirectionLink.href = `https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(`${startLat},${startLng}`)}&destination=${encodeURIComponent(`${pharmacyLat},${pharmacyLng}`)}&travelmode=driving`;
        };

        if (reservationDirectionLink) reservationDirectionLink.href = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(`${pharmacyLat},${pharmacyLng}`)}&travelmode=driving`;

        const patientLat = Number(checkoutData.patient_latitude);
        const patientLng = Number(checkoutData.patient_longitude);
        if (Number.isFinite(patientLat) && Number.isFinite(patientLng)) {
            L.marker([patientLat, patientLng]).addTo(map).bindPopup('Sua localização');
            map.fitBounds(L.latLngBounds([[patientLat, patientLng], [pharmacyLat, pharmacyLng]]).pad(0.2));
            openDirectionsLink(patientLat, patientLng);
            if (reservationDirectionStatus) reservationDirectionStatus.textContent = 'Rota preparada usando sua localização no perfil.';
            reservationDirectionMap.dataset.initialized = '1';
            setTimeout(() => map.invalidateSize(), 150);
            return;
        }

        const pedirLocalizacaoAtual = () => {
            if (!('geolocation' in navigator)) {
                openDirectionsLink(pharmacyLat, pharmacyLng);
                if (reservationDirectionStatus) reservationDirectionStatus.textContent = 'Sem geolocalização no navegador. Use o botão para rota manual.';
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    L.marker([userLat, userLng]).addTo(map).bindPopup('Sua localização atual');
                    map.fitBounds(L.latLngBounds([[userLat, userLng], [pharmacyLat, pharmacyLng]]).pad(0.2));
                    openDirectionsLink(userLat, userLng);
                    if (reservationDirectionStatus) reservationDirectionStatus.textContent = 'Rota exibida com base na sua localização atual.';
                },
                () => {
                    openDirectionsLink(pharmacyLat, pharmacyLng);
                    if (reservationDirectionStatus) reservationDirectionStatus.textContent = 'Não foi possível obter sua localização atual.';
                },
                { enableHighAccuracy: true, timeout: 12000, maximumAge: 300000 }
            );
        };

        pedirLocalizacaoAtual();
        reservationRouteRefresh?.addEventListener('click', pedirLocalizacaoAtual);
        reservationDirectionMap.dataset.initialized = '1';
        setTimeout(() => map.invalidateSize(), 150);
    };

    const renderPayPalButtons = () => {
        if (!window.paypal || typeof window.paypal.Buttons !== 'function') {
            paypalFallbackForm?.classList.remove('hidden');
            return false;
        }

        const commonCallbacks = {
            createOrder: async () => {
                const payload = await postJson(paypalCreateOrderUrl, checkoutData);
                if (!payload.order_id) throw new Error('Não foi possível iniciar o pagamento.');
                if (paypalStatus) paypalStatus.textContent = 'Ordem criada. Conclua no popup do PayPal.';
                return payload.order_id;
            },
            onApprove: async (data) => {
                try {
                    if (paypalStatus) paypalStatus.textContent = 'A confirmar pagamento no PayPal...';
                    const payload = await capturePayPalOrderOnce(data.orderID);
                    if (!payload) return;
                    const successMessage = payload.message || 'Pagamento confirmado e reserva criada com sucesso.';
                    showSuccess(successMessage);
                    sessionStorage.setItem('status_toast', successMessage);
                    if (redirectToSuccessScreen(payload)) return;
                    ensurePostPaymentPanel(payload);
                } catch (error) {
                    showError(error?.message || 'Não foi possível confirmar o pagamento.');
                }
            },
            onError: (err) => {
                console.error(err);
                showError(err?.message || 'Erro ao comunicar com o PayPal. Tente novamente.');
            },
            onCancel: () => {
                showError('Pagamento cancelado.');
                if (paypalStatus) paypalStatus.textContent = 'Pagamento cancelado no PayPal.';
            },
        };

        const buildButtons = (config = {}) => paypal.Buttons({
            style: {
                layout: 'vertical',
                color: 'gold',
                shape: 'rect',
                label: 'paypal',
                height: 48,
                tagline: false,
            },
            ...commonCallbacks,
            ...config,
        });

        try {
            const explicitPayPalSource = window.paypal?.FUNDING?.PAYPAL ? { fundingSource: window.paypal.FUNDING.PAYPAL } : {};
            let paypalButtons = buildButtons(explicitPayPalSource);
            const hasEligibleFn = paypalButtons && typeof paypalButtons.isEligible === 'function';
            const isEligible = !hasEligibleFn || paypalButtons.isEligible();

            if (!isEligible) paypalButtons = buildButtons();

            if (!paypalButtons || typeof paypalButtons.render !== 'function') {
                showError('SDK PayPal carregado, mas o botão não pôde ser inicializado.');
                paypalFallbackForm?.classList.remove('hidden');
                return false;
            }

            paypalButtons
                .render('#paypal-button-container')
                .then(() => {
                    if (paypalStatus) paypalStatus.textContent = 'Botão oficial do PayPal carregado.';
                    paypalFallbackForm?.classList.add('hidden');
                })
                .catch((error) => {
                    console.error(error);
                    showError('Não foi possível renderizar o botão oficial do PayPal.');
                    paypalFallbackForm?.classList.remove('hidden');
                });

            return true;
        } catch (error) {
            console.error(error);
            showError('Não foi possível inicializar o botão do PayPal.');
            paypalFallbackForm?.classList.remove('hidden');
            return false;
        }
    };

    const initPayPalSandboxButton = () => {
        let paypalRenderAttempts = 0;
        const paypalRenderMaxAttempts = 30;
        const paypalRenderInterval = setInterval(() => {
            paypalRenderAttempts += 1;
            const rendered = renderPayPalButtons();
            if (rendered || paypalRenderAttempts >= paypalRenderMaxAttempts) {
                clearInterval(paypalRenderInterval);
                if (!rendered) {
                    showError('Botão oficial do PayPal indisponível.');
                    paypalFallbackForm?.classList.remove('hidden');
                }
            }
        }, 250);
    };

    if (document.readyState === 'complete') {
        initPayPalSandboxButton();
    } else {
        window.addEventListener('load', initPayPalSandboxButton, { once: true });
    }
</script>
@endpush
