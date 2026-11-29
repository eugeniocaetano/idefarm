<?php $__env->startSection('title', 'IdeFarm | Reserva Confirmada'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>
<?php $__env->startSection('basic_footer', '1'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>

<?php $__env->startPush('head'); ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #reservation-success-map {
        width: 100%;
        height: 380px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background: #f8fbff;
        z-index: 10;
    }
    .ticket-border {
        position: relative;
        background: #fffbeb; /* amber-50 */
        border: 2px dashed #fcd34d; /* amber-300 */
    }
    /* Efeito de "corte" de ticket nas laterais */
    .ticket-border::before, .ticket-border::after {
        content: '';
        position: absolute;
        top: 50%;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        border: 2px dashed #fcd34d;
        transform: translateY(-50%);
    }
    .ticket-border::before { left: -12px; }
    .ticket-border::after { right: -12px; }

    .btn-hover {
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }

    .btn-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.14);
        filter: saturate(1.05);
    }

    .success-card {
        border: 1px solid #d8e5f7;
        border-radius: 24px;
        background: #ffffff;
        box-shadow: 0 10px 24px rgba(13, 47, 91, 0.08);
    }

    .success-card-soft {
        border: 1px solid #e4ecfb;
        background: linear-gradient(160deg, #ffffff, #f8fbff);
    }

    .success-chip {
        border-radius: 999px;
        border: 1px solid #f2cc81;
        background: #fff8e8;
        color: #8a5a06;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        padding: 4px 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .success-hover {
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .success-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 26px rgba(13, 47, 91, 0.11);
        border-color: #c9daf7;
    }

    .success-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-weight: 700;
        transition: all 0.2s ease;
        border-radius: 14px;
        letter-spacing: 0.01em;
    }

    .success-btn:focus-visible {
        outline: none;
        box-shadow: 0 0 0 3px rgba(217, 164, 65, 0.3);
    }

    .success-btn-header {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(8px);
        padding: 12px 24px;
        border-radius: 999px;
    }

    .success-btn-header:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-1px);
    }

    .success-btn-primary {
        background: #0b2e5b;
        color: #fff;
        border: 1px solid #0b2e5b;
        padding: 12px 20px;
    }

    .success-btn-primary:hover {
        background: #133a6c;
        border-color: #133a6c;
        transform: translateY(-1px);
        box-shadow: 0 12px 20px rgba(11, 46, 91, 0.22);
    }

    .success-btn-gold {
        background: #f2a93b;
        color: #0b2e5b;
        border: 1px solid #f2a93b;
        padding: 12px 20px;
    }

    .success-btn-gold:hover {
        background: #dc9322;
        border-color: #dc9322;
        transform: translateY(-1px);
        box-shadow: 0 12px 20px rgba(220, 147, 34, 0.24);
    }

    .success-btn-outline {
        background: #fff;
        color: #0b2e5b;
        border: 1px solid #d7e4f8;
        padding: 10px 14px;
    }

    .success-btn-outline:hover {
        background: #eef5ff;
        border-color: #bfd3f4;
        color: #0b2e5b;
    }

    .success-btn-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        border: 1px solid #d7e4f8;
        color: #1d4e89;
        background: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .success-btn-icon:hover {
        background: #eef5ff;
        border-color: #bfd3f4;
        transform: translateY(-1px);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="font-sans text-gray-700 bg-slate-50 min-h-screen pb-20">
    <header class="relative py-12 bg-[#0b2e5b] text-white rounded-b-[2.5rem] shadow-xl mb-10 overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs><pattern id="dots-success" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="2" fill="currentColor"/></pattern></defs>
                <rect width="100%" height="100%" fill="url(#dots-success)"/>
            </svg>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl lg:text-4xl font-black italic tracking-tight">Reserva <span class="text-ideYellow">Confirmada</span></h1>
                <p class="text-blue-100 text-sm mt-2 max-w-xl font-light">Pagamento concluído com sucesso. Veja o código de levantamento e a rota para a farmácia.</p>
            </div>
            <a href="<?php echo e($reserveMoreUrl); ?>"
               class="success-btn success-btn-header whitespace-nowrap">
                <i class="bi bi-search"></i> Nova pesquisa
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 space-y-6">
    <section class="space-y-6" data-aos="fade-up">
        
        <div class="success-card p-8 md:p-10 mb-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-start gap-5">
                    <div class="flex-shrink-0 w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center shadow-inner">
                        <svg class="w-10 h-10 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.15em] text-amber-700 mb-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                            Pagamento Confirmado
                        </div>
                        <div class="mb-2">
                            <span class="success-chip"><i class="bi bi-shield-check"></i> Reserva segura</span>
                        </div>
                        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Reserva concluída!</h1>
                        <p class="text-slate-500 mt-1 max-w-md">Sua reserva foi processada com sucesso. Verifique os detalhes abaixo para o levantamento.</p>
                    </div>
                </div>
            </div>

            <div class="grid lg:grid-cols-12 gap-8 mt-10">
                <div class="lg:col-span-5 flex flex-col items-center justify-center rounded-2xl p-8 ticket-border text-center shadow-sm success-hover">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-700 mb-6 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                        Código de Levantamento
                    </p>
                    
                    <?php if($isPickupCodeExpired): ?>
                        <div class="bg-red-50 text-red-700 p-6 rounded-2xl border border-red-100">
                            <p class="text-xl font-black mb-1">Código Expirado</p>
                            <p class="text-xs opacity-80">O prazo terminou. Contacte a farmácia.</p>
                        </div>
                    <?php else: ?>
                        <p id="pickup-code-value" class="text-5xl font-black text-amber-950 tracking-tighter mb-6"><?php echo e((string) ($reserva->codigo_levantamento ?? '---')); ?></p>
                        <div id="pickup-qr-code" class="bg-white border-4 border-white shadow-xl rounded-2xl p-4 inline-block transform hover:scale-105 transition-transform duration-300">
                            </div>
                    <?php endif; ?>

                    <?php if($pickupCodeExpiresAt): ?>
                        <div class="mt-8 flex items-center gap-2 text-amber-800/70">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-[11px] font-bold uppercase">Válido até <?php echo e($pickupCodeExpiresAt->format('d/m/Y H:i')); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="lg:col-span-7 flex flex-col rounded-2xl success-card-soft p-6 success-hover">
                    <div class="flex items-center gap-2 mb-6">
                        <h2 class="text-xs font-bold uppercase tracking-widest text-slate-400">Resumo do Pedido</h2>
                        <div class="h-px flex-1 bg-slate-200"></div>
                    </div>
                    
                    <div class="mb-8">
                        <p class="font-black text-2xl text-slate-900"><?php echo e((string) ($reserva->farmacia?->nome ?? 'Farmácia Local')); ?></p>
                        <p class="text-sm text-slate-500 flex items-start gap-2 mt-2">
                            <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            <?php echo e((string) ($reserva->farmacia?->endereco ?: 'Endereço não disponível')); ?>

                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-y-6 gap-x-4 text-sm mt-auto border-t border-slate-200 pt-6">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nº Reserva</p>
                            <p class="font-bold text-slate-800 text-lg">#<?php echo e((int) ($reserva->farmacia_reserva_id ?: $reserva->id)); ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Data/Hora</p>
                            <p class="font-bold text-slate-800 text-lg"><?php echo e(optional($reserva->criado_em)->format('d/m/Y H:i')); ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Total</p>
                            <p class="font-black text-amber-600 text-xl">MZN <?php echo e(number_format((float) $reservationTotal, 2, ',', '.')); ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status</p>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase bg-amber-100 text-amber-700">
                                <?php echo e((string) ($reserva->estado ?? 'confirmada')); ?>

                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="success-card overflow-hidden mb-6 success-hover">
            <div class="px-6 py-5 border-b border-slate-50 flex items-center justify-between">
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Itens Reservados</h3>
                <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-2.5 py-1 rounded-lg">
                    <?php echo e(count($reserva->itens ?? [])); ?> ITENS
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-slate-50/50 text-slate-400 uppercase text-[10px] font-bold tracking-widest border-b border-slate-100">
                        <tr>
                            <th class="px-8 py-4">Fármaco</th>
                            <th class="px-8 py-4 text-center">Quantidade</th>
                            <th class="px-8 py-4 text-right">Preço Unit.</th>
                            <th class="px-8 py-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <?php $__empty_1 = true; $__currentLoopData = $reserva->itens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-[#f8fbff] transition-colors group">
                                <td class="px-8 py-5">
                                    <span class="font-bold text-slate-800 group-hover:text-amber-700 transition-colors">
                                        <?php echo e((string) ($item->medicamento?->nome ?: 'Medicamento')); ?>

                                    </span>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <span class="bg-slate-100 px-3 py-1 rounded-lg font-bold text-slate-600"><?php echo e((int) $item->quantidade); ?>x</span>
                                </td>
                                <td class="px-8 py-5 text-right text-slate-500 font-medium">MZN <?php echo e(number_format((float) $item->preco, 2, ',', '.')); ?></td>
                                <td class="px-8 py-5 text-right font-black text-slate-900">MZN <?php echo e(number_format((float) $item->preco * (int) $item->quantidade, 2, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="px-8 py-12 text-center text-slate-400 font-medium italic">Nenhum item encontrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="success-card overflow-hidden p-2 success-hover">
            <div class="p-6 flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-[#eef5ff] border border-[#d8e5f7] rounded-xl">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Como chegar à farmácia</h3>
                        <p id="reservation-direction-status" class="text-xs text-slate-500 font-medium">Localizando...</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" id="reservation-route-refresh" class="success-btn-icon" title="Atualizar localização">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </button>
                    <a id="reservation-direction-link" href="#" target="_blank" class="success-btn success-btn-primary text-xs">
                        Abrir Maps
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </div>
            </div>
            <div id="reservation-success-map"></div>
        </div>

        <div class="mt-12 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="<?php echo e($trackReservationUrl); ?>" class="success-btn success-btn-gold w-full sm:w-auto px-8 py-4 rounded-2xl text-center">
                Acompanhar Minhas Reservas
            </a>
            <form method="POST" action="<?php echo e(route('patient.reservations.reorder', $reserva)); ?>" class="w-full sm:w-auto">
                <?php echo csrf_field(); ?>
                <button type="submit" class="success-btn success-btn-outline w-full px-8 py-4 rounded-2xl text-center">
                    <i class="bi bi-arrow-repeat"></i> Pagar novamente
                </button>
            </form>
            <a href="<?php echo e($reserveMoreUrl); ?>" class="success-btn success-btn-primary w-full sm:w-auto px-8 py-4 rounded-2xl text-center">
                Nova Pesquisa
            </a>
        </div>
    </section>
    </main>
</div>
<?php $__env->stopSection(); ?>

<script id="reservation-success-map-data" type="application/json">
<?php echo json_encode([
    'pharmacy_latitude' => $pharmacyLatitude !== null ? (float) $pharmacyLatitude : null,
    'pharmacy_longitude' => $pharmacyLongitude !== null ? (float) $pharmacyLongitude : null,
    'patient_latitude' => $patientLatitude !== null ? (float) $patientLatitude : null,
    'patient_longitude' => $patientLongitude !== null ? (float) $patientLongitude : null,
    'pharmacy_address' => (string) ($reserva->farmacia?->endereco ?: $reserva->farmacia?->address ?: ''),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const mapData = JSON.parse(document.getElementById('reservation-success-map-data')?.textContent || '{}');
    const mapContainer = document.getElementById('reservation-success-map');
    const routeStatus = document.getElementById('reservation-direction-status');
    const routeLink = document.getElementById('reservation-direction-link');
    const refreshRouteButton = document.getElementById('reservation-route-refresh');
    const pickupCodeEl = document.getElementById('pickup-code-value');
    const pickupQrCode = document.getElementById('pickup-qr-code');

    if (pickupCodeEl && pickupQrCode && typeof QRCode !== 'undefined') {
        const pickupCode = String(pickupCodeEl.textContent || '').trim();
        if (pickupCode !== '' && pickupCode !== '---') {
            new QRCode(pickupQrCode, {
                text: pickupCode,
                width: 140, // Aumentado ligeiramente para melhor leitura
                height: 140,
                colorDark : "#451a03", // Tom de amber escuro para combinar
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.M
            });
        }
    }

    const setRouteLink = (originLat, originLng, destinationLat, destinationLng) => {
        if (!routeLink) return;

        if (Number.isFinite(originLat) && Number.isFinite(originLng)) {
            routeLink.href = `https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(`${originLat},${originLng}`)}&destination=${encodeURIComponent(`${destinationLat},${destinationLng}`)}&travelmode=driving`;
            return;
        }

        routeLink.href = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(`${destinationLat},${destinationLng}`)}&travelmode=driving`;
    };

    const renderFallbackMap = (mapQuery) => {
        if (!mapContainer) return;
        mapContainer.innerHTML = `
            <iframe
                title="Mapa da rota"
                src="https://www.google.com/maps?q=${encodeURIComponent(mapQuery)}&z=14&output=embed"
                style="border:0;width:100%;height:360px;border-radius:12px;"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        `;
    };

    const initReservationMap = () => {
        if (!mapContainer) return;

        const pharmacyLat = Number(mapData.pharmacy_latitude);
        const pharmacyLng = Number(mapData.pharmacy_longitude);
        const pharmacyAddress = String(mapData.pharmacy_address || '').trim();

        if (!Number.isFinite(pharmacyLat) || !Number.isFinite(pharmacyLng)) {
            const query = pharmacyAddress !== '' ? pharmacyAddress : 'farmacia';
            renderFallbackMap(query);
            if (routeStatus) {
                routeStatus.textContent = 'Coordenadas indisponíveis. Exibindo por endereço.';
            }
            if (routeLink) {
                routeLink.href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(query)}`;
            }
            return;
        }

        if (!window.L) {
            renderFallbackMap(`${pharmacyLat},${pharmacyLng}`);
            setRouteLink(null, null, pharmacyLat, pharmacyLng);
            if (routeStatus) {
                routeStatus.textContent = 'Mapa interativo indisponível. Abra a rota externa.';
            }
            return;
        }

        const map = L.map('reservation-success-map').setView([pharmacyLat, pharmacyLng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
        }).addTo(map);

        L.marker([pharmacyLat, pharmacyLng]).addTo(map).bindPopup('Farmácia de destino');

        const drawRoute = async (originLat, originLng) => {
            const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${originLng},${originLat};${pharmacyLng},${pharmacyLat}?overview=full&geometries=geojson`;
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
                    [[originLat, originLng], [pharmacyLat, pharmacyLng]],
                    { color: '#1D4E89', weight: 4, opacity: 0.7, dashArray: '8 6' }
                ).addTo(map);
            }
        };

        const fitMapWithOrigin = (originLat, originLng, label) => {
            L.marker([originLat, originLng]).addTo(map).bindPopup(label);
            const bounds = L.latLngBounds([[originLat, originLng], [pharmacyLat, pharmacyLng]]);
            map.fitBounds(bounds.pad(0.2));
            setRouteLink(originLat, originLng, pharmacyLat, pharmacyLng);
            drawRoute(originLat, originLng);
            setTimeout(() => map.invalidateSize(), 120);
        };

        const patientLat = Number(mapData.patient_latitude);
        const patientLng = Number(mapData.patient_longitude);
        if (Number.isFinite(patientLat) && Number.isFinite(patientLng)) {
            fitMapWithOrigin(patientLat, patientLng, 'Sua localização');
            if (routeStatus) {
                routeStatus.textContent = 'Rota baseada na sua localização.';
            }
        } else {
            setRouteLink(null, null, pharmacyLat, pharmacyLng);
            if (routeStatus) {
                routeStatus.textContent = 'Ative a localização para calcular a rota.';
            }
        }

        const requestCurrentLocation = () => {
            if (!('geolocation' in navigator)) {
                if (routeStatus) {
                    routeStatus.textContent = 'Geolocalização não suportada.';
                }
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    fitMapWithOrigin(position.coords.latitude, position.coords.longitude, 'Sua localização atual');
                    if (routeStatus) {
                        routeStatus.textContent = 'Rota atualizada com sucesso.';
                    }
                },
                () => {
                    if (routeStatus) {
                        routeStatus.textContent = 'Não foi possível obter sua localização.';
                    }
                },
                { enableHighAccuracy: true, timeout: 12000, maximumAge: 300000 }
            );
        };

        refreshRouteButton?.addEventListener('click', requestCurrentLocation);
    };

    if (document.readyState === 'complete') {
        initReservationMap();
    } else {
        window.addEventListener('load', initReservationMap, { once: true });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\patient\reservation-success.blade.php ENDPATH**/ ?>