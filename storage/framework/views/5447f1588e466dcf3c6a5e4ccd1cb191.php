<?php $__env->startSection('title', 'IdeFarm | Pagamentos Sandbox'); ?>
<?php $__env->startSection('full_width', '1'); ?>

<?php
    $rawPayPalClientId = trim((string) ($paypalClientId ?? ''));
    $effectivePayPalClientId = $rawPayPalClientId !== '' ? $rawPayPalClientId : 'sb';
?>

<?php $__env->startPush('head'); ?>
<script src="https://www.paypal.com/sdk/js?client-id=<?php echo e(urlencode($effectivePayPalClientId)); ?>&currency=<?php echo e(urlencode($paypalCurrency)); ?>&intent=capture&components=buttons&enable-funding=card"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
    #paypal-sandbox-button {
        min-height: 44px;
        position: relative;
    }

    #sandbox-route-map {
        width: 100%;
        height: 420px;
        border-radius: 16px;
        border: 1px solid #d2def4;
        background: #f8fbff;
    }

    .sandbox-hero {
        background:
            radial-gradient(circle at 12% 18%, rgba(255, 211, 106, 0.22), transparent 35%),
            radial-gradient(circle at 88% 10%, rgba(30, 76, 154, 0.18), transparent 34%),
            linear-gradient(150deg, #ffffff 0%, #f3f8ff 100%);
        border: 1px solid #dce8f8;
        border-radius: 22px;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="sandbox-hero p-6 md:p-10 mb-8">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-ideBlue">Pagamentos</p>
            <h1 class="text-3xl md:text-4xl font-extrabold text-ideBlueDark mt-2">
                Pagamento PayPal Sandbox com rota no mapa
            </h1>
            <p class="text-gray-600 mt-3 max-w-2xl">
                Demonstração de checkout com PayPal Sandbox e visualização da rota até a farmácia de destino.
                Use esta tela para validar a integração antes de ir para produção.
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="<?php echo e(route('home')); ?>"
               class="inline-flex items-center border border-ideBlue text-ideBlue px-4 py-2.5 rounded-lg hover:bg-ideBlue hover:text-white transition">
                Voltar ao início
            </a>
            <a href="#rota-mapa"
               class="inline-flex items-center bg-ideBlueDark text-white px-4 py-2.5 rounded-lg hover:bg-ideBlue transition">
                Ver rota no mapa
            </a>
        </div>
    </div>
</section>

<section class="grid xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)] gap-6">
    <article class="card-pro p-6 lg:p-8">
        <div class="flex items-center justify-between gap-3">
            <h2 class="text-2xl font-extrabold text-ideBlueDark">Checkout Sandbox</h2>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                Ambiente de teste
            </span>
        </div>
        <p class="text-sm text-gray-600 mt-2">
            Valor total simulando uma reserva. O PayPal Sandbox é ideal para validar fluxo, notificações e captura.
        </p>

        <div class="grid md:grid-cols-2 gap-4 mt-5">
            <div class="border border-gray-200 rounded-xl p-4 bg-white">
                <p class="text-xs text-gray-500 uppercase">Produto</p>
                <p class="font-semibold text-ideBlueDark"><?php echo e($demoProduct); ?></p>
                <p class="text-sm text-gray-600">Pedido #<?php echo e($demoOrder); ?></p>
            </div>
            <div class="border border-gray-200 rounded-xl p-4 bg-white">
                <p class="text-xs text-gray-500 uppercase">Valor</p>
                <p class="text-2xl font-extrabold text-ideBlueDark">
                    <?php echo e($paypalCurrency); ?> <?php echo e(number_format((float) $demoAmount, 2, ',', '.')); ?>

                </p>
                <p class="text-xs text-gray-500 mt-1">Captura imediata via PayPal.</p>
            </div>
        </div>

        <?php if($rawPayPalClientId === ''): ?>
            <div class="rounded-lg border border-red-300 bg-red-50 text-red-700 p-4 mt-4">
                PAYPAL_CLIENT_ID não foi lido do servidor. O botão usa client-id sandbox padrão (`sb`) apenas para teste visual.
            </div>
        <?php endif; ?>

        <div class="mt-5 rounded-xl border border-blue-100 bg-blue-50 p-4">
            <p class="text-sm font-semibold text-slate-800 mb-2">PayPal oficial</p>
            <div id="paypal-sandbox-button"></div>
            <small class="mt-2 block text-xs text-slate-600">
                Pagamento processado em <?php echo e($paypalCurrency); ?>.
            </small>
            <small id="paypal-sandbox-status" class="mt-1 block text-xs text-slate-600">
                Conclua o pagamento no botão PayPal para ver o estado.
            </small>
        </div>

        <div id="paypal-sandbox-error" class="min-h-5 text-sm text-red-600 mt-2"></div>
        <div id="paypal-sandbox-success" class="min-h-5 text-sm text-emerald-600"></div>
    </article>

    <aside id="rota-mapa" class="card-pro p-6 lg:p-8">
        <h3 class="text-xl font-extrabold text-ideBlueDark">Rota da entrega</h3>
        <p class="text-sm text-gray-600 mt-2">
            Visualize a rota simulada entre origem e farmácia para apoiar o cliente.
        </p>
        <div class="mt-4" id="sandbox-route-map"></div>
        <a id="sandbox-route-link"
           href="#"
           target="_blank"
           rel="noopener noreferrer"
           class="mt-4 inline-flex items-center border border-ideBlue text-ideBlue px-3 py-2 rounded-lg hover:bg-ideBlue hover:text-white transition text-sm">
            Abrir rota no Google Maps
        </a>
        <p id="sandbox-route-status" class="mt-2 text-xs text-gray-500"></p>
    </aside>
</section>

<script id="sandbox-paypal-data" type="application/json">
<?php echo json_encode([
    'amount' => (float) $demoAmount,
    'currency' => (string) $paypalCurrency,
    'order' => (string) $demoOrder,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<script id="sandbox-route-data" type="application/json">
<?php echo json_encode([
    'origin_latitude' => (float) $originLatitude,
    'origin_longitude' => (float) $originLongitude,
    'origin_label' => (string) $originLabel,
    'destination_latitude' => (float) $destinationLatitude,
    'destination_longitude' => (float) $destinationLongitude,
    'destination_label' => (string) $destinationLabel,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const sandboxPayPalData = JSON.parse(document.getElementById('sandbox-paypal-data')?.textContent || '{}');
    const sandboxRouteData = JSON.parse(document.getElementById('sandbox-route-data')?.textContent || '{}');
    const paypalStatus = document.getElementById('paypal-sandbox-status');
    const paypalError = document.getElementById('paypal-sandbox-error');
    const paypalSuccess = document.getElementById('paypal-sandbox-success');

    const showSandboxError = (message) => {
        if (paypalError) paypalError.textContent = message || 'Falha ao processar pagamento.';
        if (paypalSuccess) paypalSuccess.textContent = '';
        if (paypalStatus) paypalStatus.textContent = 'Erro no pagamento. Tente novamente.';
    };

    const showSandboxSuccess = (message) => {
        if (paypalSuccess) paypalSuccess.textContent = message || 'Pagamento concluído com sucesso.';
        if (paypalError) paypalError.textContent = '';
        if (paypalStatus) paypalStatus.textContent = 'Pagamento confirmado no PayPal.';
    };

    const renderSandboxPayPal = () => {
        if (!window.paypal || typeof window.paypal.Buttons !== 'function') {
            showSandboxError('SDK PayPal não disponível.');
            return false;
        }

        const paypalButtons = paypal.Buttons({
            style: {
                layout: 'vertical',
                color: 'gold',
                shape: 'rect',
                label: 'paypal',
                height: 45,
                tagline: true,
            },
            createOrder: (data, actions) => {
                const amountValue = Number(sandboxPayPalData.amount || 0).toFixed(2);
                return actions.order.create({
                    purchase_units: [
                        {
                            reference_id: String(sandboxPayPalData.order || 'sandbox'),
                            amount: {
                                value: amountValue,
                                currency_code: String(sandboxPayPalData.currency || 'USD'),
                            },
                        },
                    ],
                });
            },
            onApprove: (data, actions) => {
                if (paypalStatus) paypalStatus.textContent = 'A confirmar pagamento no PayPal...';
                return actions.order.capture().then((details) => {
                    const payer = details?.payer?.name?.given_name || 'cliente';
                    showSandboxSuccess(`Pagamento aprovado para ${payer}.`);
                }).catch((error) => {
                    console.error(error);
                    showSandboxError('Não foi possível capturar o pagamento.');
                });
            },
            onCancel: () => {
                showSandboxError('Pagamento cancelado.');
            },
            onError: (err) => {
                console.error(err);
                showSandboxError('Erro ao comunicar com o PayPal.');
            },
        });

        paypalButtons.render('#paypal-sandbox-button')
            .then(() => {
                if (paypalStatus) paypalStatus.textContent = 'Botão oficial do PayPal carregado.';
            })
            .catch(() => {
                showSandboxError('Não foi possível renderizar o botão do PayPal.');
            });

        return true;
    };

    if (document.readyState === 'complete') {
        renderSandboxPayPal();
    } else {
        window.addEventListener('load', renderSandboxPayPal, { once: true });
    }

    const sandboxRouteMap = document.getElementById('sandbox-route-map');
    const sandboxRouteStatus = document.getElementById('sandbox-route-status');
    const sandboxRouteLink = document.getElementById('sandbox-route-link');

    const initSandboxRoute = () => {
        if (!sandboxRouteMap || !window.L) {
            return;
        }

        const originLat = Number(sandboxRouteData.origin_latitude);
        const originLng = Number(sandboxRouteData.origin_longitude);
        const destLat = Number(sandboxRouteData.destination_latitude);
        const destLng = Number(sandboxRouteData.destination_longitude);
        const originLabel = String(sandboxRouteData.origin_label || 'Origem');
        const destLabel = String(sandboxRouteData.destination_label || 'Farmácia');

        const map = L.map('sandbox-route-map').setView([destLat, destLng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([originLat, originLng]).addTo(map).bindPopup(originLabel);
        L.marker([destLat, destLng]).addTo(map).bindPopup(destLabel);

        const bounds = L.latLngBounds([[originLat, originLng], [destLat, destLng]]);
        map.fitBounds(bounds.pad(0.2));

        if (sandboxRouteLink) {
            sandboxRouteLink.href = `https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(`${originLat},${originLng}`)}&destination=${encodeURIComponent(`${destLat},${destLng}`)}&travelmode=driving`;
        }

        const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${originLng},${originLat};${destLng},${destLat}?overview=full&geometries=geojson`;
        fetch(osrmUrl)
            .then((res) => res.json())
            .then((payload) => {
                const route = payload?.routes?.[0]?.geometry?.coordinates;
                if (!Array.isArray(route) || route.length === 0) {
                    throw new Error('Rota vazia');
                }
                const latLngs = route.map((coord) => [coord[1], coord[0]]);
                L.polyline(latLngs, { color: '#1D4E89', weight: 5, opacity: 0.85 }).addTo(map);
                if (sandboxRouteStatus) {
                    sandboxRouteStatus.textContent = 'Rota calculada via OSRM.';
                }
            })
            .catch(() => {
                L.polyline(
                    [[originLat, originLng], [destLat, destLng]],
                    { color: '#1D4E89', weight: 4, opacity: 0.7, dashArray: '8 6' }
                ).addTo(map);
                if (sandboxRouteStatus) {
                    sandboxRouteStatus.textContent = 'Rota simplificada exibida.';
                }
            });

        setTimeout(() => {
            map.invalidateSize();
        }, 150);
    };

    if (window.L) {
        initSandboxRoute();
    } else {
        const leafletScript = document.querySelector('script[src*="leaflet"]');
        if (leafletScript) {
            leafletScript.addEventListener('load', initSandboxRoute, { once: true });
        }
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/pages/payments-sandbox.blade.php ENDPATH**/ ?>