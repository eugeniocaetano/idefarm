

<?php $__env->startSection('title', 'IdeFarm | Pagamento da Reserva'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>
<?php $__env->startSection('basic_footer', '1'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>

<?php
    $rawPayPalClientId = trim((string) ($paypalClientId ?? ''));
    $effectivePayPalClientId = $rawPayPalClientId !== '' ? $rawPayPalClientId : 'sb';
?>

<?php $__env->startPush('head'); ?>
<script src="https://www.paypal.com/sdk/js?client-id=<?php echo e(urlencode($effectivePayPalClientId)); ?>&currency=<?php echo e(urlencode($paypalCurrency)); ?>&intent=capture&components=buttons&enable-funding=card"></script>
<style>
    #paypal-button-container {
        min-height: 44px;
        position: relative;
    }

    #reservation-direction-map {
        width: 100%;
        height: 320px;
        border-radius: 12px;
        border: 1px solid #d2def4;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="card-pro p-6 lg:p-8 max-w-3xl mx-auto" data-aos="fade-up">
    <h1 class="text-2xl font-extrabold text-ideBlueDark mb-2">Pagamento da reserva</h1>
    <p class="text-gray-600 mb-6">Confirme os dados e finalize com PayPal para concluir a reserva.</p>

    <div class="grid md:grid-cols-2 gap-4 mb-6">
        <div class="border border-gray-200 rounded-lg p-4">
            <p class="text-xs text-gray-500 uppercase">Farmácia</p>
            <p class="font-semibold"><?php echo e($catalogItem->farmacia?->nome); ?></p>
            <p class="text-sm text-gray-600"><?php echo e($catalogItem->farmacia?->endereco ?: $catalogItem->farmacia?->address); ?></p>
        </div>
        <div class="border border-gray-200 rounded-lg p-4">
            <p class="text-xs text-gray-500 uppercase">Medicamento</p>
            <p class="font-semibold"><?php echo e($catalogItem->medicamento?->nome ?: $catalogItem->medicamento?->name); ?></p>
            <p class="text-sm text-gray-600">Quantidade: <?php echo e($quantidade); ?></p>
        </div>
    </div>

    <div class="border border-ideBlue/20 rounded-lg p-4 mb-6 bg-ideBlue/5">
        <p class="text-sm text-gray-700">Preco unitario: <strong>MZN <?php echo e(number_format((float) $catalogItem->preco, 2, ',', '.')); ?></strong></p>
        <p class="text-lg font-extrabold text-ideBlueDark mt-1">Total da reserva: MZN <?php echo e(number_format((float) $total, 2, ',', '.')); ?></p>
        <?php if(!empty($exigeReceita)): ?>
            <p class="text-sm text-amber-800 mt-2">
                Este fármaco exige receita: agora paga
                <strong><?php echo e((int) ($percentualEntrada ?? 30)); ?>%</strong>
                (MZN <?php echo e(number_format((float) ($valorEntrada ?? 0), 2, ',', '.')); ?>)
                e o restante
                <strong>MZN <?php echo e(number_format((float) ($valorRestante ?? 0), 2, ',', '.')); ?></strong>
                no levantamento na farmácia.
            </p>
        <?php else: ?>
            <p class="text-sm text-gray-700 mt-2">
                Pagamento integral agora: <strong>MZN <?php echo e(number_format((float) ($valorEntrada ?? $total), 2, ',', '.')); ?></strong>.
            </p>
        <?php endif; ?>
    </div>

    <div class="border border-gray-200 rounded-lg p-4 mb-6">
        <p class="text-sm font-semibold text-ideBlueDark mb-2">Direção até a farmácia</p>
        <div id="reservation-direction-map"></div>
        <a id="reservation-direction-link"
           href="#"
           target="_blank"
           rel="noopener noreferrer"
           class="mt-3 inline-flex items-center border border-ideBlue text-ideBlue px-3 py-2 rounded-lg hover:bg-ideBlue hover:text-white transition text-sm">
            Abrir rota no Google Maps
        </a>
        <p id="reservation-direction-status" class="mt-2 text-xs text-gray-500"></p>
    </div>

    <?php if($rawPayPalClientId === ''): ?>
        <div class="rounded-lg border border-red-300 bg-red-50 text-red-700 p-4 mb-5">
            PAYPAL_CLIENT_ID não foi lido do servidor. O botão usa client-id sandbox padrão (`sb`) apenas para teste visual.
        </div>
    <?php endif; ?>

    <input type="hidden" id="payment_method" name="payment_method" value="PayPal Sandbox">
    <input type="hidden" id="payment_reference" name="payment_reference" value="">
    <input type="hidden" id="paypal_order_id" name="paypal_order_id" value="">

    <div class="rounded-xl border border-blue-100 bg-blue-50 p-3">
        <p class="mb-2 text-sm font-semibold text-slate-800">PayPal oficial</p>
        <div id="paypal-button-container"></div>
        <form id="paypal-fallback-form" method="POST" action="<?php echo e(route('patient.reservations.paypal.start')); ?>" class="hidden mt-2">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="farmacia_id" value="<?php echo e((int) $catalogItem->farmacia_id); ?>">
            <input type="hidden" name="medicamento_id" value="<?php echo e((int) $catalogItem->medicamento_id); ?>">
            <input type="hidden" name="quantidade" value="<?php echo e((int) $quantidade); ?>">
            <input type="hidden" name="q" value="<?php echo e((string) $query); ?>">
            <button type="submit"
                    class="w-full border border-[#003087] text-[#003087] bg-white hover:bg-[#f2f7ff] font-semibold px-4 py-2.5 rounded-lg transition">
                Continuar pagamento no PayPal
            </button>
        </form>
        <small class="mt-2 block text-xs text-slate-600">
            Pagamento processado em <?php echo e($paypalCurrency); ?>.
        </small>
        <small id="paypal-status" class="mt-1 block text-xs text-slate-600">
            Conclua o pagamento no botao PayPal antes de confirmar o pedido.
        </small>
    </div>

    <div id="error-response" class="min-h-5 text-sm text-red-600 mt-2"></div>
    <div id="success-response" class="min-h-5 text-sm text-emerald-600"></div>

    <div class="mt-4 flex flex-wrap gap-2">
        <button type="button"
                onclick="window.history.back();"
                class="border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-100 transition inline-block">
            Anterior
        </button>
        <a href="<?php echo e(route('public.search', ['q' => $query])); ?>"
           class="border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg hover:bg-gray-100 transition inline-block">
            Cancelar
        </a>
    </div>
</section>

<div id="post-payment-choice-modal" class="fixed inset-0 z-[90] hidden items-center justify-center bg-black/55 p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl p-6">
        <h3 class="text-lg font-bold text-ideBlueDark mb-2">Pagamento confirmado</h3>
        <p class="text-sm text-gray-700 mb-5" id="post-payment-choice-message">
            Sua reserva foi criada com sucesso. O que deseja fazer agora?
        </p>
        <div class="grid sm:grid-cols-2 gap-3">
            <button type="button"
                    id="post-payment-reserve-more"
                    class="bg-ideBlue text-white px-4 py-2.5 rounded-lg hover:bg-ideBlueDark transition">
                Reservar mais
            </button>
            <button type="button"
                    id="post-payment-track-reservation"
                    class="border border-gray-300 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition">
                Acompanhar reserva
            </button>
        </div>
    </div>
</div>

<script id="checkout-reservation-data" type="application/json">
<?php echo json_encode([
    'farmacia_id' => (int) $catalogItem->farmacia_id,
    'medicamento_id' => (int) $catalogItem->medicamento_id,
    'quantidade' => (int) $quantidade,
    'q' => (string) $query,
    'pharmacy_latitude' => $pharmacyLatitude !== null ? (float) $pharmacyLatitude : null,
    'pharmacy_longitude' => $pharmacyLongitude !== null ? (float) $pharmacyLongitude : null,
    'patient_latitude' => $patientLatitude !== null ? (float) $patientLatitude : null,
    'patient_longitude' => $patientLongitude !== null ? (float) $patientLongitude : null,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<script id="checkout-route-data" type="application/json">
<?php echo json_encode([
    'paypal_create_order' => route('patient.reservations.paypal.create_order'),
    'paypal_capture_order' => route('patient.reservations.paypal.capture_order'),
    'patient_dashboard' => route('patient.dashboard'),
    'home' => route('home'),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const checkoutData = JSON.parse(document.getElementById('checkout-reservation-data')?.textContent || '{}');
    const checkoutRoutes = JSON.parse(document.getElementById('checkout-route-data')?.textContent || '{}');
    const paypalCreateOrderUrl = String(checkoutRoutes.paypal_create_order || '');
    const paypalCaptureOrderUrl = String(checkoutRoutes.paypal_capture_order || '');
    const patientDashboardUrl = String(checkoutRoutes.patient_dashboard || '/paciente/painel');
    const homeUrl = String(checkoutRoutes.home || '/');
    const errorBox = document.getElementById('error-response');
    const successBox = document.getElementById('success-response');
    const paypalStatus = document.getElementById('paypal-status');
    const paymentReferenceInput = document.getElementById('payment_reference');
    const paypalOrderIdInput = document.getElementById('paypal_order_id');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const postPaymentChoiceModal = document.getElementById('post-payment-choice-modal');
    const postPaymentChoiceMessage = document.getElementById('post-payment-choice-message');
    const postPaymentReserveMoreButton = document.getElementById('post-payment-reserve-more');
    const postPaymentTrackReservationButton = document.getElementById('post-payment-track-reservation');
    const queryParams = new URLSearchParams(window.location.search);
    const reservationDirectionMap = document.getElementById('reservation-direction-map');
    const reservationDirectionStatus = document.getElementById('reservation-direction-status');
    const reservationDirectionLink = document.getElementById('reservation-direction-link');
    const paypalFallbackForm = document.getElementById('paypal-fallback-form');

    const showError = (message) => {
        if (!errorBox) return;
        errorBox.textContent = message || 'Falha ao processar pagamento.';
        if (successBox) successBox.textContent = '';
        if (paypalStatus) paypalStatus.textContent = 'Erro no pagamento. Tente novamente.';
    };

    const showSuccess = (message) => {
        if (successBox) {
            successBox.textContent = message || 'Pagamento concluido com sucesso.';
        }
        if (errorBox) {
            errorBox.textContent = '';
        }
        if (paypalStatus) {
            paypalStatus.textContent = 'Pagamento confirmado no PayPal.';
        }
    };

    const postJson = async (url, payload) => {
        if (!url) {
            throw new Error('Rota de pagamento PayPal não configurada.');
        }

        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        });

        const contentType = response.headers.get('content-type') || '';
        const isJson = contentType.includes('application/json');
        const body = isJson ? await response.json() : {};

        if (!response.ok) {
            if (response.status === 419) {
                throw new Error('Sua sessão expirou. Recarregue a página e tente novamente.');
            }

            const details = body?.details?.name || body?.details?.message || '';
            throw new Error(body.paypal_error || body.message || details || 'Falha ao processar pagamento.');
        }

        return body;
    };

    const openPostPaymentChoice = (payload) => {
        if (!postPaymentChoiceModal) {
            window.location.href = payload.track_reservation_url || payload.reserve_more_url || patientDashboardUrl;
            return;
        }

        if (postPaymentChoiceMessage) {
            postPaymentChoiceMessage.textContent = `${payload.message || 'Reserva criada com sucesso.'} Deseja reservar mais alguma coisa ou acompanhar o estado da sua reserva?`;
        }

        postPaymentReserveMoreButton?.addEventListener('click', () => {
            window.location.href = payload.reserve_more_url || homeUrl;
        }, { once: true });

        postPaymentTrackReservationButton?.addEventListener('click', () => {
            window.location.href = payload.track_reservation_url || patientDashboardUrl;
        }, { once: true });

        postPaymentChoiceModal.classList.remove('hidden');
        postPaymentChoiceModal.classList.add('flex');
    };

    const captureReturnedPayPalOrder = async () => {
        const paypalReturnStatus = String(queryParams.get('paypal_status') || '').toLowerCase();
        const orderToken = String(queryParams.get('token') || '');
        if (paypalReturnStatus === 'cancelled') {
            showError('Pagamento cancelado no PayPal.');
            return;
        }
        if (paypalReturnStatus !== 'approved' || !orderToken) {
            return;
        }

        try {
            if (paypalStatus) paypalStatus.textContent = 'A confirmar pagamento no PayPal...';
            const payload = await postJson(paypalCaptureOrderUrl, { order_id: orderToken });
            const successMessage = payload.message || 'Pagamento confirmado e reserva criada com sucesso.';
            if (paymentReferenceInput) paymentReferenceInput.value = String(orderToken);
            if (paypalOrderIdInput) paypalOrderIdInput.value = String(orderToken);
            showSuccess(successMessage);
            sessionStorage.setItem('status_toast', successMessage);
            openPostPaymentChoice(payload);
        } catch (error) {
            showError(error?.message || 'Não foi possivel confirmar o pagamento.');
        }
    };

    captureReturnedPayPalOrder();

    const initDirectionMap = () => {
        const pharmacyLat = Number(checkoutData.pharmacy_latitude);
        const pharmacyLng = Number(checkoutData.pharmacy_longitude);
        if (!Number.isFinite(pharmacyLat) || !Number.isFinite(pharmacyLng) || !reservationDirectionMap) {
            if (reservationDirectionStatus) {
                reservationDirectionStatus.textContent = 'Coordenadas da farmácia indisponíveis.';
            }
            return;
        }

        const map = L.map('reservation-direction-map').setView([pharmacyLat, pharmacyLng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const pharmacyMarker = L.marker([pharmacyLat, pharmacyLng]).addTo(map);
        pharmacyMarker.bindPopup('Farmácia de destino');

        const openDirectionsLink = (startLat, startLng) => {
            if (!reservationDirectionLink) return;
            reservationDirectionLink.href = `https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(`${startLat},${startLng}`)}&destination=${encodeURIComponent(`${pharmacyLat},${pharmacyLng}`)}&travelmode=driving`;
        };
        if (reservationDirectionLink) {
            reservationDirectionLink.href = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(`${pharmacyLat},${pharmacyLng}`)}&travelmode=driving`;
        }

        const desenharRota = async (origemLat, origemLng) => {
            const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${origemLng},${origemLat};${pharmacyLng},${pharmacyLat}?overview=full&geometries=geojson`;
            try {
                const response = await fetch(osrmUrl);
                const payload = await response.json();
                const route = payload?.routes?.[0]?.geometry?.coordinates;
                if (!Array.isArray(route) || route.length === 0) {
                    throw new Error('Rota vazia');
                }
                const latLngs = route.map((coord) => [coord[1], coord[0]]);
                L.polyline(latLngs, { color: '#1D4E89', weight: 5, opacity: 0.85 }).addTo(map);
            } catch (_) {
                L.polyline(
                    [[origemLat, origemLng], [pharmacyLat, pharmacyLng]],
                    { color: '#1D4E89', weight: 4, opacity: 0.7, dashArray: '8 6' }
                ).addTo(map);
            }
        };

        const patientLat = Number(checkoutData.patient_latitude);
        const patientLng = Number(checkoutData.patient_longitude);
        if (Number.isFinite(patientLat) && Number.isFinite(patientLng)) {
            const patientMarker = L.marker([patientLat, patientLng]).addTo(map);
            patientMarker.bindPopup('Sua localização');
            const bounds = L.latLngBounds([[patientLat, patientLng], [pharmacyLat, pharmacyLng]]);
            map.fitBounds(bounds.pad(0.2));
            openDirectionsLink(patientLat, patientLng);
            desenharRota(patientLat, patientLng);
            if (reservationDirectionStatus) {
                reservationDirectionStatus.textContent = 'Rota preparada usando sua localização no perfil.';
            }
            return;
        }

        if (!('geolocation' in navigator)) {
            openDirectionsLink(pharmacyLat, pharmacyLng);
            if (reservationDirectionStatus) {
                reservationDirectionStatus.textContent = 'Sem geolocalização no navegador. Use o botão para rota manual.';
            }
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (position) => {
                const userLat = position.coords.latitude;
                const userLng = position.coords.longitude;
                const userMarker = L.marker([userLat, userLng]).addTo(map);
                userMarker.bindPopup('Sua localização atual');
                const bounds = L.latLngBounds([[userLat, userLng], [pharmacyLat, pharmacyLng]]);
                map.fitBounds(bounds.pad(0.2));
                openDirectionsLink(userLat, userLng);
                desenharRota(userLat, userLng);

                if (reservationDirectionStatus) {
                    reservationDirectionStatus.textContent = 'Rota exibida com base na sua localização atual.';
                }
            },
            () => {
                openDirectionsLink(pharmacyLat, pharmacyLng);
                if (reservationDirectionStatus) {
                    reservationDirectionStatus.textContent = 'Não foi possível obter sua localização atual.';
                }
            },
            { enableHighAccuracy: true, timeout: 12000, maximumAge: 300000 }
        );

        setTimeout(() => {
            map.invalidateSize();
        }, 150);
    };

    initDirectionMap();

    const renderPayPalButtons = () => {
        if (!window.paypal || typeof window.paypal.Buttons !== 'function') {
            return false;
        }

        const commonCallbacks = {
            createOrder: async () => {
                try {
                    const payload = await postJson(paypalCreateOrderUrl, checkoutData);
                    if (!payload.order_id) {
                        throw new Error('Não foi possivel iniciar o pagamento.');
                    }
                    if (paypalOrderIdInput) paypalOrderIdInput.value = String(payload.order_id);
                    if (paypalStatus) paypalStatus.textContent = 'Ordem criada. Conclua no popup do PayPal.';

                    return payload.order_id;
                } catch (error) {
                    showError(error?.message || 'Falha ao iniciar pagamento.');
                    throw error;
                }
            },
            onApprove: async (data) => {
                try {
                    if (paypalStatus) paypalStatus.textContent = 'A confirmar pagamento no PayPal...';
                    const payload = await postJson(paypalCaptureOrderUrl, {
                        order_id: data.orderID,
                    });
                    const successMessage = payload.message || 'Pagamento confirmado e reserva criada com sucesso.';
                    if (paymentReferenceInput) paymentReferenceInput.value = String(data.orderID || '');
                    if (paypalOrderIdInput) paypalOrderIdInput.value = String(data.orderID || '');
                    showSuccess(successMessage);
                    sessionStorage.setItem('status_toast', successMessage);
                    openPostPaymentChoice(payload);
                } catch (error) {
                    showError(error?.message || 'Não foi possivel confirmar o pagamento.');
                    console.error(error);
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

        const paypalButtons = paypal.Buttons({
            style: {
                layout: 'vertical',
                color: 'gold',
                shape: 'rect',
                label: 'paypal',
                height: 45,
                tagline: true,
            },
            ...commonCallbacks,
        });

        if (!paypalButtons || typeof paypalButtons.render !== 'function') {
            showError('SDK PayPal carregado, mas o botão não pôde ser inicializado.');
            return false;
        }

        if (typeof paypalButtons.isEligible === 'function' && !paypalButtons.isEligible()) {
            showError('PayPal indisponível para esta configuração de conta/moeda.');
            if (paypalStatus) {
                paypalStatus.textContent = 'PayPal indisponível no momento.';
            }
            return false;
        }

        paypalButtons
            .render('#paypal-button-container')
            .then(() => {
                if (paypalStatus) {
                    paypalStatus.textContent = 'Botão oficial do PayPal carregado.';
                }
            })
            .catch((error) => {
                console.error(error);
                showError('Não foi possível renderizar o botão oficial do PayPal.');
            });

        return true;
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\patient\reservation-payment.blade.php ENDPATH**/ ?>