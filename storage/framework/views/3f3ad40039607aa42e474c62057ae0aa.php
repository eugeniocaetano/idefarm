<?php $__env->startSection('title', 'IdeFarm | Pagamento das Reservas'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>
<?php $__env->startSection('basic_footer', '1'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>

<?php
    $cartItems = collect($cartItems ?? []);
    $cartSummary = is_array($cartSummary ?? null) ? $cartSummary : [];
?>

<?php $__env->startPush('head'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
    #reservation-direction-map {
        width: 100%;
        height: 360px;
        border-radius: 18px;
        border: 1px solid #dbe7f6;
        background: #f8fbff;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-slate-50 pb-20 text-slate-700">
    <header class="relative overflow-hidden rounded-b-[2.5rem] bg-[#0b2e5b] py-12 text-white shadow-xl">
        <div class="relative z-10 mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-6 md:flex-row md:items-center">
            <div>
                <span class="mb-2 block text-xs font-bold uppercase tracking-[0.28em] text-amber-300">Checkout</span>
                <h1 class="text-3xl font-black tracking-tight lg:text-4xl">Pagamento do <span class="text-amber-300">carrinho</span></h1>
                <p class="mt-2 max-w-2xl text-sm text-blue-100">Revise os medicamentos selecionados e confirme o pagamento. Reservas de farmácias diferentes serão criadas separadamente após a captura.</p>
            </div>
            <a href="<?php echo e(route('patient.cart.show')); ?>"
               class="inline-flex items-center rounded-full border border-white/15 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                Voltar ao carrinho
            </a>
        </div>
    </header>

    <main class="mx-auto mt-8 max-w-7xl px-6">
        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.45fr)_380px]">
            <section class="space-y-4">
                <div class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.24em] text-slate-400">Resumo do checkout</p>
                            <h2 class="mt-2 text-2xl font-black text-[#0b2e5b]"><?php echo e((int) ($cartSummary['itens_count'] ?? 0)); ?> item(ns) selecionado(s)</h2>
                            <p class="mt-2 text-sm text-slate-500">
                                <?php echo e((int) ($cartSummary['farmacias_count'] ?? 0)); ?> farmácia(s) envolvida(s).
                                <?php if((int) ($cartSummary['farmacias_count'] ?? 0) > 1): ?>
                                    O pagamento é único, mas as reservas serão geradas por farmácia.
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="rounded-2xl bg-amber-50 px-4 py-3 text-right">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-700">Pagamento agora</p>
                            <p class="mt-1 text-2xl font-black text-amber-900">MZN <?php echo e(number_format((float) ($cartSummary['valor_entrada_total'] ?? 0), 2, ',', '.')); ?></p>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                <div class="space-y-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.2em] text-slate-500"><?php echo e($item['nome_farmacia']); ?></span>
                                        <?php if(!empty($item['exige_receita'])): ?>
                                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.2em] text-amber-700">Paga entrada</span>
                                        <?php else: ?>
                                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.2em] text-emerald-700">Pago integral</span>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-black text-[#0b2e5b]"><?php echo e($item['nome_medicamento']); ?></h3>
                                        <p class="text-sm text-slate-500">Quantidade: <?php echo e((int) $item['quantidade']); ?></p>
                                    </div>
                                </div>

                                <div class="grid min-w-[260px] grid-cols-2 gap-3">
                                    <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Unitário</p>
                                        <p class="mt-1 text-base font-black text-[#0b2e5b]">MZN <?php echo e(number_format((float) $item['preco_unitario'], 2, ',', '.')); ?></p>
                                    </div>
                                    <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Subtotal</p>
                                        <p class="mt-1 text-base font-black text-[#0b2e5b]">MZN <?php echo e(number_format((float) $item['total_reserva'], 2, ',', '.')); ?></p>
                                    </div>
                                    <div class="rounded-2xl bg-amber-50 px-4 py-3">
                                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-700">Pago agora</p>
                                        <p class="mt-1 text-base font-black text-amber-900">MZN <?php echo e(number_format((float) $item['valor_entrada'], 2, ',', '.')); ?></p>
                                    </div>
                                    <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Restante</p>
                                        <p class="mt-1 text-base font-black text-[#0b2e5b]">MZN <?php echo e(number_format((float) $item['valor_restante'], 2, ',', '.')); ?></p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>

            <aside class="h-fit rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm xl:sticky xl:top-24">
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-slate-400">Pagamento</p>
                <h2 class="mt-2 text-2xl font-black text-[#0b2e5b]">Escolha como pagar</h2>
                <div class="mt-5 space-y-3">
                    <div class="rounded-2xl bg-slate-50 px-4 py-3">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Total reservado</p>
                        <p class="mt-1 text-xl font-black text-[#0b2e5b]">MZN <?php echo e(number_format((float) ($cartSummary['total_reserva'] ?? 0), 2, ',', '.')); ?></p>
                    </div>
                    <div class="rounded-2xl bg-[#0b2e5b] px-4 py-4 text-white">
                        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-blue-100">Cobrado agora</p>
                        <p class="mt-1 text-2xl font-black">MZN <?php echo e(number_format((float) ($cartSummary['valor_entrada_total'] ?? 0), 2, ',', '.')); ?></p>
                    </div>
                    <?php if((float) ($cartSummary['valor_restante_total'] ?? 0) > 0): ?>
                        <div class="rounded-2xl bg-amber-50 px-4 py-3">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-700">Saldo no levantamento</p>
                            <p class="mt-1 text-xl font-black text-amber-900">MZN <?php echo e(number_format((float) ($cartSummary['valor_restante_total'] ?? 0), 2, ',', '.')); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if(trim((string) ($paypalClientId ?? '')) === ''): ?>
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                        `PAYPAL_CLIENT_ID` não foi lido do servidor. O botão usa `sb` apenas para teste visual.
                    </div>
                <?php endif; ?>

                <div class="mt-5">
                    <div class="grid grid-cols-3 gap-2">
                        <form id="paypal-fallback-form" method="POST" action="<?php echo e(route('patient.reservations.paypal.start')); ?>">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="q" value="<?php echo e((string) $query); ?>">
                            <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <input type="hidden" name="selected_item_ids[]" value="<?php echo e((int) $item['cart_item_id']); ?>">
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <button type="submit" id="select-paypal" class="flex w-full cursor-pointer flex-col items-center justify-center gap-1 rounded-xl border border-[#0b2e5b] bg-[#0b2e5b] px-2 py-3 text-sm font-bold text-white transition hover:bg-[#133a6c]"><img src="<?php echo e(asset('imagens/payment_methods_footer.png')); ?>" alt="" class="h-6 w-10 rounded bg-white object-cover object-right"><span>Continuar para PayPal</span></button>
                        </form>
                        <a href="<?php echo e(route('patient.reservations.mpesa.page', ['q' => $query])); ?>" id="select-mpesa" class="flex flex-col items-center justify-center gap-1 rounded-xl border border-emerald-700 bg-emerald-600 px-2 py-3 text-sm font-bold text-white"><img src="<?php echo e(asset('imagens/mpesa-logo.png')); ?>" alt="" class="h-6 w-10 rounded bg-white object-contain"><span>M-Pesa</span></a>
                        <button type="button" id="select-emola" disabled aria-label="Pagamento e-Mola em breve" class="flex cursor-not-allowed flex-col items-center justify-center gap-1 rounded-xl border border-slate-300 bg-slate-100 px-2 py-3 text-sm font-bold text-slate-500 opacity-80"><img src="<?php echo e(asset('imagens/emola-logo.png')); ?>" alt="" class="h-6 w-10 rounded object-contain"><span>e-Mola</span><span class="text-[10px] font-semibold uppercase tracking-wide">Em breve</span></button>
                    </div>
                    <p id="emola-message" class="mt-3 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">O pagamento por e-Mola estará disponível em breve.</p>
                    <div id="error-response" class="mt-2 min-h-5 text-sm font-semibold text-red-600"></div>
                    <div id="success-response" class="mt-1 min-h-5 text-sm font-semibold text-emerald-700"></div>
                </div>

                <div class="mt-6 rounded-2xl bg-slate-50 px-4 py-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Depois do pagamento</p>
                    <p class="mt-2 text-sm text-slate-600">Os itens pagos saem do carrinho. Se houver uma única farmácia, você verá a reserva diretamente; se houver várias, vai para o painel com todas registradas.</p>
                </div>
            </aside>
        </div>

        <section id="post-payment-panel" class="mt-6 hidden rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.24em] text-emerald-600">Pagamento confirmado</p>
                    <h2 class="mt-2 text-2xl font-black text-[#0b2e5b]">Reservas criadas com sucesso</h2>
                    <p id="post-payment-message" class="mt-2 text-sm text-slate-600">Seu pagamento foi confirmado. Use o botão abaixo para acompanhar as reservas.</p>
                </div>
                <a id="post-payment-track-reservation"
                   href="<?php echo e(route('patient.dashboard')); ?>#patient-reservations"
                   class="inline-flex items-center rounded-2xl bg-[#0b2e5b] px-5 py-3 text-sm font-black text-white transition hover:bg-[#133a6c]">
                    Acompanhar reservas
                </a>
            </div>

            <div class="mt-6 grid gap-4 lg:grid-cols-[minmax(0,1fr)_320px]">
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Código de levantamento</p>
                    <p id="pickup-code-display" class="mt-2 text-3xl font-black text-[#0b2e5b]">---</p>
                    <div id="pickup-qr-code" class="mt-3 inline-block rounded-2xl border border-slate-200 bg-white p-3"></div>
                    <p class="mt-2 text-xs text-slate-500">Se o checkout gerar mais de uma reserva, consulte todos os códigos no painel do paciente.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Navegação</p>
                    <div id="reservation-direction-map" class="mt-3"></div>
                    <a id="reservation-direction-link"
                       href="#"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="mt-3 inline-flex items-center rounded-xl border border-[#0b2e5b] px-4 py-2 text-sm font-bold text-[#0b2e5b] transition hover:bg-[#0b2e5b] hover:text-white">
                        Abrir rota
                    </a>
                    <p id="reservation-direction-status" class="mt-2 text-xs text-slate-500"></p>
                </div>
            </div>
        </section>
    </main>
</div>

<script id="checkout-reservation-data" type="application/json">
<?php echo json_encode([
    'selected_item_ids' => $cartItems->pluck('cart_item_id')->map(fn ($value) => (int) $value)->all(),
    'q' => (string) $query,
    'pharmacy_latitude' => $pharmacyLatitude !== null ? (float) $pharmacyLatitude : null,
    'pharmacy_longitude' => $pharmacyLongitude !== null ? (float) $pharmacyLongitude : null,
    'pharmacy_address' => (string) ($cartItems->first()['pharmacy_address'] ?? ''),
    'patient_latitude' => $patientLatitude !== null ? (float) $patientLatitude : null,
    'patient_longitude' => $patientLongitude !== null ? (float) $patientLongitude : null,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<script id="checkout-route-data" type="application/json">
<?php echo json_encode([
    'patient_dashboard' => route('patient.dashboard'),
    'home' => route('home'),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<script id="checkout-server-capture" type="application/json">
<?php echo json_encode($serverCapturePayload ?? null, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<script id="checkout-server-capture-error" type="application/json">
<?php echo json_encode($serverCaptureError ?? null, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const checkoutData = JSON.parse(document.getElementById('checkout-reservation-data')?.textContent || '{}');
    const checkoutRoutes = JSON.parse(document.getElementById('checkout-route-data')?.textContent || '{}');
    const serverCapturePayload = JSON.parse(document.getElementById('checkout-server-capture')?.textContent || 'null');
    const serverCaptureError = JSON.parse(document.getElementById('checkout-server-capture-error')?.textContent || 'null');
    const patientDashboardUrl = String(checkoutRoutes.patient_dashboard || '/paciente/painel');
    const homeUrl = String(checkoutRoutes.home || '/');
    const errorBox = document.getElementById('error-response');
    const successBox = document.getElementById('success-response');
    const paypalStatus = document.getElementById('paypal-status');
    const reservationDirectionMap = document.getElementById('reservation-direction-map');
    const reservationDirectionStatus = document.getElementById('reservation-direction-status');
    const reservationDirectionLink = document.getElementById('reservation-direction-link');
    const postPaymentPanel = document.getElementById('post-payment-panel');
    const postPaymentMessage = document.getElementById('post-payment-message');
    const pickupCodeDisplay = document.getElementById('pickup-code-display');
    const pickupQrCode = document.getElementById('pickup-qr-code');
    const postPaymentTrackReservation = document.getElementById('post-payment-track-reservation');
    const showError = (message) => {
        if (errorBox) errorBox.textContent = message || 'Falha ao processar pagamento.';
        if (successBox) successBox.textContent = '';
        if (paypalStatus) paypalStatus.textContent = 'Erro no pagamento. Tente novamente.';
    };

    const showSuccess = (message) => {
        if (successBox) successBox.textContent = message || 'Pagamento concluído com sucesso.';
        if (errorBox) errorBox.textContent = '';
        if (paypalStatus) paypalStatus.textContent = 'Pagamento confirmado no PayPal.';
    };

    const renderPickupQr = (code) => {
        if (!pickupQrCode || typeof QRCode === 'undefined' || !code) return;
        pickupQrCode.innerHTML = '';
        new QRCode(pickupQrCode, { text: code, width: 110, height: 110 });
    };

    const ensurePostPaymentPanel = (payload) => {
        if (!postPaymentPanel) return;

        if (pickupCodeDisplay) pickupCodeDisplay.textContent = String(payload?.pickup_code || '---').trim() || '---';
        renderPickupQr(String(payload?.pickup_code || '').trim());
        if (postPaymentMessage) {
            postPaymentMessage.textContent = payload?.message || 'Pagamento confirmado. Acompanhe suas reservas no painel.';
        }
        if (postPaymentTrackReservation) {
            postPaymentTrackReservation.href = payload?.track_reservation_url || `${patientDashboardUrl}#patient-reservations`;
        }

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

    if (serverCapturePayload) {
        const successMessage = serverCapturePayload.message || 'Pagamento confirmado e reservas criadas com sucesso.';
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
    } else if (new URLSearchParams(window.location.search).get('paypal_status') === 'cancelled') {
        showError('Pagamento cancelado no PayPal.');
    }

    const initDirectionMap = () => {
        if (!reservationDirectionMap || reservationDirectionMap.dataset.initialized === '1') return;

        const pharmacyLat = Number(checkoutData.pharmacy_latitude);
        const pharmacyLng = Number(checkoutData.pharmacy_longitude);
        const pharmacyAddress = String(checkoutData.pharmacy_address || '');

        if (!Number.isFinite(pharmacyLat) || !Number.isFinite(pharmacyLng)) {
            if (reservationDirectionStatus) reservationDirectionStatus.textContent = 'O checkout envolve várias farmácias ou não há coordenadas disponíveis.';
            reservationDirectionMap.innerHTML = '<div class="flex h-full items-center justify-center rounded-2xl bg-slate-50 px-4 text-center text-sm text-slate-500">Abra o painel do paciente para consultar a rota de cada reserva.</div>';
            if (reservationDirectionLink) reservationDirectionLink.href = patientDashboardUrl;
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
        L.marker([pharmacyLat, pharmacyLng]).addTo(map).bindPopup(pharmacyAddress || 'Farmácia de destino');

        const openDirectionsLink = (startLat, startLng) => {
            if (!reservationDirectionLink) return;
            reservationDirectionLink.href = `https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(`${startLat},${startLng}`)}&destination=${encodeURIComponent(`${pharmacyLat},${pharmacyLng}`)}&travelmode=driving`;
        };

        if (reservationDirectionLink) {
            reservationDirectionLink.href = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(`${pharmacyLat},${pharmacyLng}`)}&travelmode=driving`;
        }

        const patientLat = Number(checkoutData.patient_latitude);
        const patientLng = Number(checkoutData.patient_longitude);

        if (Number.isFinite(patientLat) && Number.isFinite(patientLng)) {
            L.marker([patientLat, patientLng]).addTo(map).bindPopup('Sua localização');
            map.fitBounds(L.latLngBounds([[patientLat, patientLng], [pharmacyLat, pharmacyLng]]).pad(0.2));
            openDirectionsLink(patientLat, patientLng);
            if (reservationDirectionStatus) reservationDirectionStatus.textContent = 'Rota preparada usando sua localização do perfil.';
            reservationDirectionMap.dataset.initialized = '1';
            setTimeout(() => map.invalidateSize(), 150);
            return;
        }

        if (reservationDirectionStatus) reservationDirectionStatus.textContent = 'Abra a rota para navegar até a farmácia.';
        reservationDirectionMap.dataset.initialized = '1';
        setTimeout(() => map.invalidateSize(), 150);
    };

</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/patient/reservation-payment.blade.php ENDPATH**/ ?>