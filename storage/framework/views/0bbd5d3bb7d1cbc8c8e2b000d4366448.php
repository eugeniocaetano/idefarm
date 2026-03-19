

<?php $__env->startSection('title', 'IdeFarm | Resultado da Busca'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>

<?php $__env->startPush('head'); ?>
<style>
    #public-results-map {
        width: 100%;
        height: 420px;
        border-radius: 16px;
        border: 1px solid #d2def4;
    }

    .caixa-sugestoes-busca {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        right: 0;
        z-index: 40;
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 12px;
        box-shadow: 0 12px 28px rgba(16, 24, 40, 0.12);
        max-height: 280px;
        overflow-y: auto;
    }

    .item-sugestao-busca {
        width: 100%;
        text-align: left;
        padding: 10px 14px;
        font-size: 0.875rem;
        color: #1f2937;
        background: transparent;
        border: 0;
    }

    .item-sugestao-busca:hover {
        background: #f3f4f6;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="painel-dashboard">
<section class="painel-hero" data-aos="fade-up">
    <p class="painel-hero-kicker">Busca Publica</p>
    <h1 class="painel-hero-title">Resultados para "<?php echo e($query); ?>"</h1>
    <p class="painel-hero-subtitle">Todas as farmácias com disponibilidade para este fármaco.</p>
</section>

<section class="painel-card p-6 mb-6" data-aos="fade-up">
    <div class="mb-4">
        <button type="button"
                onclick="window.history.back()"
                class="inline-block border border-ideBlue/40 text-ideBlueDark px-4 py-2 rounded-lg hover:bg-ideBlue/10 transition">
            Voltar
        </button>
    </div>

    <form id="publicSearchForm" action="<?php echo e(route('public.search')); ?>" method="GET" class="w-full mb-5" autocomplete="off">
        <div class="relative flex items-center bg-white rounded-full shadow-md overflow-hidden border border-ideBlue/30">
            <input
                type="text"
                name="q"
                id="publicSearchInput"
                value="<?php echo e(old('q', $query)); ?>"
                placeholder="Pesquisar outro fármaco..."
                class="w-full px-5 py-3 text-ideBlueDark focus:outline-none"
                required>
            <div id="publicSearchSuggestions" class="caixa-sugestoes-busca hidden" role="listbox" aria-label="Sugestões de busca"></div>
            <button
                type="submit"
                class="bg-ideBlueDark text-white px-6 py-3 hover:bg-ideBlue transition font-semibold">
                Buscar
            </button>
        </div>
    </form>
</section>

<?php if($results->isEmpty()): ?>
    <section class="painel-card p-6" data-aos="fade-up">
        <p class="text-gray-600">
            Nenhum medicamento encontrado com disponibilidade para este termo.
        </p>
    </section>
<?php else: ?>
    <section class="painel-card p-6 mb-6" data-aos="fade-up">
        <p id="geo-status" class="text-sm text-gray-500 mb-4">
            Calculando distância com base na sua localização atual...
        </p>
        <div class="grid md:grid-cols-2 gap-3 mb-4">
            <div>
                <label for="filter-max-distance" class="block text-xs font-semibold text-gray-600 mb-1">Distância máxima (km)</label>
                <input id="filter-max-distance" type="number" min="0" step="0.1"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label for="filter-max-price" class="block text-xs font-semibold text-gray-600 mb-1">Preço máximo (MZN)</label>
                <input id="filter-max-price" type="number" min="0" step="0.01"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="border-b border-gray-200 text-left text-gray-600">
                    <tr>
                        <th class="py-3 pr-4">Farmácia</th>
                        <th class="py-3 pr-4">Medicamento</th>
                        <th class="py-3 pr-4">Horario</th>
                        <th class="py-3 pr-4">Endereço</th>
                        <th class="py-3 pr-4">Distancia</th>
                        <th class="py-3 pr-4">Preco</th>
                        <!-- <th class="py-3 pr-4">Estoque</th> -->
                        <!-- <th class="py-3 pr-4">Receita</th> -->
                        <th class="py-3">Reservar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="result-rows">
                    <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-gray-50 transition"
                            data-lat="<?php echo e($item['latitude']); ?>"
                            data-lng="<?php echo e($item['longitude']); ?>"
                            data-price="<?php echo e((float) $item['preco']); ?>"
                            data-distance="">
                            <td class="py-4 pr-4">
                                <div class="font-semibold"><?php echo e($item['pharmacy_name']); ?></div>
                            </td>
                            <td class="py-4 pr-4">
                                <div class="font-semibold"><?php echo e($item['medicine']); ?></div>
                                <div class="text-xs text-gray-500">
                                    <?php if(!empty($item['mostrar_nome_generico_busca'])): ?>
                                        <?php echo e($item['active_ingredient'] ?: 'N/A'); ?>

                                    <?php else: ?>
                                        --
                                    <?php endif; ?>
                                    |
                                    <?php if(!empty($item['mostrar_dosagem_busca'])): ?>
                                        <?php echo e($item['dosage'] ?: 'N/A'); ?>

                                    <?php else: ?>
                                        --
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="py-4 pr-4">
                                <?php echo e(($item['opening_time'] === '00:00' && in_array($item['closing_time'], ['23:59', '23:59:59'], true)) ? '24h' : ($item['opening_time'].' - '.$item['closing_time'])); ?>

                            </td>
                            <td class="py-4 pr-4">
                                <?php echo e($item['address']); ?>

                            </td>
                            <td class="py-4 pr-4 distance-cell text-gray-500">
                                --
                            </td>
                            <td class="py-4 pr-4 font-medium">
                                <?php if(!empty($item['mostrar_preco_busca'])): ?>
                                    MZN <?php echo e(number_format($item['preco'], 2, ',', '.')); ?>

                                <?php else: ?>
                                    <span class="text-xs text-gray-500">Consultar farmácia</span>
                                <?php endif; ?>
                            </td>
                          
                            <td class="py-4">
                                <?php if(auth()->guard()->check()): ?>
                                    <?php if(auth()->user()->role === 'patient' || auth()->user()->role === 'paciente'): ?>
                                        <form method="GET" action="<?php echo e(route('patient.reservations.checkout')); ?>" class="flex items-center gap-2">
                                            <input type="hidden" name="farmacia_id" value="<?php echo e($item['farmacia_id']); ?>">
                                            <input type="hidden" name="medicamento_id" value="<?php echo e($item['medicamento_id']); ?>">
                                            <input type="hidden" name="q" value="<?php echo e($query); ?>">
                                            <input type="number"
                                                   name="quantidade"
                                                   min="1"
                                                   max="<?php echo e($item['estoque']); ?>"
                                                   value="1"
                                                   class="w-20 border border-gray-300 rounded-lg px-2 py-1">
                                            <button type="submit"
                                                    class="bg-ideBlue text-white px-3 py-1.5 rounded-lg hover:bg-ideBlueDark transition">
                                                Reservar
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-500">
                                            Reserva disponivel apenas para pacientes.
                                        </span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <form method="GET" action="<?php echo e(route('patient.reservations.checkout')); ?>" class="flex items-center gap-2">
                                        <input type="hidden" name="farmacia_id" value="<?php echo e($item['farmacia_id']); ?>">
                                        <input type="hidden" name="medicamento_id" value="<?php echo e($item['medicamento_id']); ?>">
                                        <input type="hidden" name="q" value="<?php echo e($query); ?>">
                                        <input type="number"
                                               name="quantidade"
                                               min="1"
                                               max="<?php echo e($item['estoque']); ?>"
                                               value="1"
                                               class="w-20 border border-gray-300 rounded-lg px-2 py-1">
                                        <button type="submit"
                                                class="bg-ideBlue text-white px-3 py-1.5 rounded-lg hover:bg-ideBlueDark transition">
                                            Reservar
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <?php if(method_exists($results, 'links')): ?>
            <div class="mt-4">
                <?php echo e($results->links()); ?>

            </div>
        <?php endif; ?>
    </section>

    <section class="space-y-6" data-aos="fade-up">
        <div class="painel-card p-6">
            <h2 class="text-lg font-bold mb-4">Farmácias no mapa</h2>
            <div id="public-results-map"></div>
        </div>
    </section>
<?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const formularioBuscaPublica = document.getElementById('publicSearchForm');
    const inputBuscaPublica = document.getElementById('publicSearchInput');
    const caixaSugestoesPublicas = document.getElementById('publicSearchSuggestions');
    const rotaSugestoesPublicas = <?php echo json_encode(route('public.search.suggestions'), 15, 512) ?>;
    let temporizadorSugestoes = null;
    let requisicaoSugestoes = null;

    const esconderSugestoesPublicas = () => {
        if (!caixaSugestoesPublicas) return;
        caixaSugestoesPublicas.innerHTML = '';
        caixaSugestoesPublicas.classList.add('hidden');
    };

    const renderizarSugestoesPublicas = (sugestoes) => {
        if (!caixaSugestoesPublicas) return;
        caixaSugestoesPublicas.innerHTML = '';

        if (!Array.isArray(sugestoes) || sugestoes.length === 0) {
            caixaSugestoesPublicas.classList.add('hidden');
            return;
        }

        sugestoes.forEach((sugestao) => {
            const botao = document.createElement('button');
            botao.type = 'button';
            botao.className = 'item-sugestao-busca';
            botao.textContent = String(sugestao || '');
            botao.addEventListener('click', () => {
                if (!inputBuscaPublica) return;
                inputBuscaPublica.value = String(sugestao || '');
                esconderSugestoesPublicas();
                formularioBuscaPublica?.requestSubmit();
            });
            caixaSugestoesPublicas.appendChild(botao);
        });

        caixaSugestoesPublicas.classList.remove('hidden');
    };

    const buscarSugestoesPublicas = (termo) => {
        if (!rotaSugestoesPublicas || termo.length < 2) {
            esconderSugestoesPublicas();
            return;
        }

        if (requisicaoSugestoes) {
            requisicaoSugestoes.abort();
        }
        requisicaoSugestoes = new AbortController();

        fetch(`${rotaSugestoesPublicas}?termo=${encodeURIComponent(termo)}`, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            signal: requisicaoSugestoes.signal,
        })
            .then((resposta) => resposta.ok ? resposta.json() : { suggestions: [] })
            .then((dados) => renderizarSugestoesPublicas(dados?.suggestions || []))
            .catch((erro) => {
                if (erro?.name !== 'AbortError') {
                    esconderSugestoesPublicas();
                }
            });
    };

    inputBuscaPublica?.addEventListener('input', (evento) => {
        const termo = String(evento.target?.value || '').trim();
        if (temporizadorSugestoes) {
            clearTimeout(temporizadorSugestoes);
        }
        temporizadorSugestoes = setTimeout(() => {
            buscarSugestoesPublicas(termo);
        }, 200);
    });

    inputBuscaPublica?.addEventListener('focus', () => {
        const termo = String(inputBuscaPublica.value || '').trim();
        if (termo.length >= 2) {
            buscarSugestoesPublicas(termo);
        }
    });

    document.addEventListener('click', (evento) => {
        if (!caixaSugestoesPublicas || !inputBuscaPublica) return;
        if (caixaSugestoesPublicas.contains(evento.target) || inputBuscaPublica.contains(evento.target)) return;
        esconderSugestoesPublicas();
    });
</script>
<?php if(! $results->isEmpty()): ?>
<script id="public-results-points" type="application/json">
<?php echo json_encode(collect($results)->values()->all(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>

</script>
<script>
    const points = JSON.parse(document.getElementById('public-results-points')?.textContent || '[]');

    const geoStatus = document.getElementById('geo-status');
    const rows = Array.from(document.querySelectorAll('#result-rows tr'));
    const filterMaxDistance = document.getElementById('filter-max-distance');
    const filterMaxPrice = document.getElementById('filter-max-price');

    const map = L.map('public-results-map').setView([points[0].latitude, points[0].longitude], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const markers = [];
    points.forEach((point) => {
        const scheduleLabel = (point.opening_time === '00:00' && (point.closing_time === '23:59' || point.closing_time === '23:59:59'))
            ? '24h'
            : `${point.opening_time} - ${point.closing_time}`;
        const marker = L.marker([point.latitude, point.longitude]).addTo(map);
        marker.bindPopup(
            `<strong>${point.pharmacy_name}</strong><br>${point.medicine}<br>${point.address}<br>Horario: ${scheduleLabel}`
        );
        markers.push(marker);
    });

    const group = L.featureGroup(markers);
    map.fitBounds(group.getBounds().pad(0.15));

    const applyTableFilters = () => {
        const maxDistance = Number(filterMaxDistance?.value || '');
        const maxPrice = Number(filterMaxPrice?.value || '');
        const hasDistanceFilter = Number.isFinite(maxDistance) && maxDistance >= 0;
        const hasPriceFilter = Number.isFinite(maxPrice) && maxPrice >= 0;

        rows.forEach((row) => {
            const rowPrice = Number(row.dataset.price || 0);
            const rowDistance = Number(row.dataset.distance || '');
            const passPrice = !hasPriceFilter || rowPrice <= maxPrice;
            const passDistance = !hasDistanceFilter || (Number.isFinite(rowDistance) && rowDistance <= maxDistance);
            row.style.display = passPrice && passDistance ? '' : 'none';
        });
    };

    function haversineDistanceKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a =
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    function updateDistances(userLat, userLng) {
        rows.forEach((row, index) => {
            const lat = Number(row.dataset.lat);
            const lng = Number(row.dataset.lng);
            const distanceKm = haversineDistanceKm(userLat, userLng, lat, lng);
            const distanceCell = row.querySelector('.distance-cell');
            distanceCell.textContent = `${distanceKm.toFixed(2)} km`;
            distanceCell.classList.remove('text-gray-500');
            row.dataset.distance = String(Number(distanceKm.toFixed(2)));
        });

        geoStatus.textContent = 'Distâncias calculadas pela sua localização atual.';
        applyTableFilters();
    }

    const requestIdeFarmCurrentLocation = (onSuccess, onFailure) => {
        if (!('geolocation' in navigator)) {
            onFailure({ code: 0, message: 'Geolocalização não suportada neste navegador.' });
            return;
        }

        if (!window.isSecureContext) {
            onFailure({ code: 0, message: 'A geolocalização exige HTTPS (ou localhost).' });
            return;
        }

        const attempts = [
            { enableHighAccuracy: true, timeout: 20000, maximumAge: 0 },
            { enableHighAccuracy: false, timeout: 30000, maximumAge: 600000 },
        ];

        const tryGet = (index) => {
            navigator.geolocation.getCurrentPosition(
                onSuccess,
                (error) => {
                    const timedOut = Number(error?.code) === Number(error?.TIMEOUT);
                    if (timedOut && index < attempts.length - 1) {
                        tryGet(index + 1);
                        return;
                    }

                    onFailure(error || { code: 0, message: 'Não foi possível obter sua localização atual.' });
                },
                attempts[index]
            );
        };

        tryGet(0);
    };

    requestIdeFarmCurrentLocation(
        (position) => {
            updateDistances(position.coords.latitude, position.coords.longitude);

            const userMarker = L.marker([position.coords.latitude, position.coords.longitude], {
                title: 'Sua localização'
            }).addTo(map);
            userMarker.bindPopup('Sua localização atual').openPopup();

            const bounds = L.latLngBounds(markers.map((marker) => marker.getLatLng()));
            bounds.extend([position.coords.latitude, position.coords.longitude]);
            map.fitBounds(bounds.pad(0.15));
        },
        (error) => {
            const code = Number(error?.code || 0);
            if (code === 1) {
                geoStatus.textContent = 'Permissão de localização negada. Distância indisponível.';
                return;
            }

            geoStatus.textContent = error?.message
                ? `${error.message} Distância indisponível.`
                : 'Não foi possível obter sua localização. Distância indisponível.';
        },
    );

    filterMaxDistance?.addEventListener('input', applyTableFilters);
    filterMaxPrice?.addEventListener('input', applyTableFilters);
    applyTableFilters();

    if (!('geolocation' in navigator)) {
        geoStatus.textContent = 'Seu navegador não suporta geolocalização.';
    } else if (!window.isSecureContext) {
        geoStatus.textContent = 'Para usar localização atual, abra em HTTPS (ou localhost).';
    }
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pages\search-results.blade.php ENDPATH**/ ?>