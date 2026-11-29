

<?php $__env->startSection('title', 'IdeFarm | Resultado da Busca'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>


<?php $__env->startSection('title', 'IdeFarm | Resultados'); ?>

<?php $__env->startPush('head'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #public-results-map {
        width: 100%;
        height: 450px;
        border-radius: 24px;
        border: 4px solid white;
        box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1);
    }
    
    .bg-ideBlueDark { background-color: #0b2e5b; }
    .text-ideBlueDark { color: #0b2e5b; }
    .btn-sort-active { background-color: #0b2e5b; color: white; border-color: #0b2e5b; }
    
    /* Sugest�es de Busca Estilizadas */
    .caixa-sugestoes-busca {
        position: absolute;
        top: calc(100% + 12px);
        left: 0; right: 0;
        z-index: 50;
        background: white;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }

    .cart-add-status {
        min-height: 1.25rem;
    }
</style>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50 min-h-screen pb-20">
    
    <header class="bg-[#0b2e5b] pt-16 pb-24 text-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="flex items-center gap-4 mb-6" data-aos="fade-down">
                <button onclick="window.history.back()" class="bg-white/10 hover:bg-white/20 p-2 rounded-full transition">
                    <i class="fas fa-arrow-left px-2"></i>
                </button>
                <span class="uppercase tracking-widest text-xs font-bold text-[#F2A93B]">Resultados Encontrados</span>
            </div>
            <h1 class="text-3xl lg:text-5xl font-black italic tracking-tight mb-4">
                Busca: <span class="text-[#F2A93B]">"<?php echo e($queryLabel ?? $query); ?>"</span>
            </h1>
            <p class="text-blue-100 opacity-80">Encontramos farmácias com <span class="text-main-green font-bold">stock disponível</span> próximo de si.</p>
        </div>
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg class="relative block w-full h-[50px]" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M0,0 C480,100 720,0 1200,100 L1200,120 L0,120 Z" fill="#f9fafb"></path>
            </svg>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 -mt-12">
        
        <div class="bg-white p-4 rounded-3xl shadow-xl mb-12 relative z-30" data-aos="zoom-in">
            <form id="publicSearchForm" action="<?php echo e(route('public.search')); ?>" method="GET" class="relative" autocomplete="off">
                <div class="flex flex-col md:flex-row gap-3">
                    <div class="relative flex-grow">
                        <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="q" id="publicSearchInput" value="<?php echo e(old('q', $query)); ?>"
                               placeholder="Pesquisar outro medicamento..."
                               class="w-full pl-12 pr-5 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#0b2e5b] text-[#0b2e5b] font-medium">
                        <div id="publicSearchSuggestions" class="caixa-sugestoes-busca hidden"></div>
                    </div>
                    <button type="submit" class="bg-[#0b2e5b] text-white px-8 py-4 rounded-2xl font-bold hover:bg-[#1a3d75] transition shadow-lg">
                        Nova Busca
                    </button>
                </div>
            </form>
        </div>

        <?php if($results->isEmpty()): ?>
            <div class="text-center py-20 bg-white rounded-3xl shadow-sm border border-dashed border-gray-300">
                <i class="fas fa-pills text-6xl text-gray-200 mb-6"></i>
                <h3 class="text-xl font-bold text-gray-400">Nenhum resultado para "<?php echo e($queryLabel ?? $query); ?>"</h3>
                <p class="text-gray-400">Tente usar termos mais genéricos ou verifique a ortografia.</p>
            </div>
        <?php else: ?>
            <div class="grid lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 space-y-6">
                    <div class="flex flex-col gap-3 bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                        
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Filtrar por</span>
                            <div class="flex items-center gap-2 bg-gray-50 rounded-xl px-3 py-2">
                                <span class="text-[11px] font-semibold text-gray-500">Preço(MZN)</span>
                                <input id="filter-price-min" type="number" step="0.01" min="0"
                                       placeholder="Min"
                                       class="w-24 bg-white rounded-lg border border-gray-200 px-2 py-1 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#0b2e5b]">
                                <input id="filter-price-max" type="number" step="0.01" min="0"
                                       placeholder="Max"
                                       class="w-24 bg-white rounded-lg border border-gray-200 px-2 py-1 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#0b2e5b]">
                            </div>
                            <div class="flex items-center gap-2 bg-gray-50 rounded-xl px-3 py-2">
                                <span class="text-[11px] font-semibold text-gray-500">Distância (km)</span>
                                <input id="filter-distance-max" type="number" step="0.1" min="0"
                                       placeholder="Até"
                                       class="w-24 bg-white rounded-lg border border-gray-200 px-2 py-1 text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#0b2e5b]">
                            </div>
                        </div>
                    </div>

                    <p id="geo-status" class="text-xs text-blue-600 font-medium animate-pulse">
                        <i class="fas fa-location-arrow mr-2"></i>Sincronizando sua localização para calcular distâncias...
                    </p>

                    <div id="result-rows" class="space-y-4">
                        <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="bg-white p-6 rounded-3xl shadow-sm hover:shadow-md transition border border-gray-100 group"
                             data-result-card
                             data-lat="<?php echo e($item['latitude']); ?>"
                             data-lng="<?php echo e($item['longitude']); ?>"
                             data-price="<?php echo e((float) $item['preco']); ?>"
                             data-distance="">
                            
                            <div class="flex flex-col md:flex-row justify-between gap-6">
                                <div class="space-y-3">
                                    <div class="flex items-center gap-2">
                                        <span class="bg-[#F2A93B]/15 text-[#F2A93B] text-[10px] font-black px-2 py-0.5 rounded uppercase">Disponível</span>
                                        <h3 class="text-xl font-black text-[#0b2e5b] italic tracking-tight"><?php echo e($item['medicine']); ?></h3>
                                    </div>
                                    <div class="text-sm text-gray-500 space-y-1">
                                        <p><i class="fas fa-hospital-alt mr-2"></i><strong><?php echo e($item['pharmacy_name']); ?></strong></p>
                                        <p><i class="fas fa-map-marker-alt mr-2 text-red-400"></i><?php echo e($item['address']); ?></p>
                                        <p class="distance-cell font-bold text-[#0b2e5b]">-- km de distância</p>
                                    </div>
                                </div>

                                <div class="flex flex-col items-end justify-between border-t md:border-t-0 md:border-l border-gray-100 pt-4 md:pt-0 md:pl-8">
                                    <div class="text-right mb-4">
                                        <span class="block text-xs text-gray-400 uppercase font-bold">Preço Estimado</span>
                                        <span class="text-2xl font-black text-[#F2A93B]">
                                            <?php if(!empty($item['mostrar_preco_busca'])): ?>
                                                MZN <?php echo e(number_format($item['preco'], 2, ',', '.')); ?>

                                            <?php else: ?>
                                                Sob Consulta
                                            <?php endif; ?>
                                        </span>
                                    </div>

                                    <?php if(auth()->guard()->check()): ?>
                                        <?php if(auth()->user()->role === 'patient' || auth()->user()->role === 'paciente'): ?>
                                        <form method="POST" action="<?php echo e(route('patient.cart.add')); ?>" class="js-ajax-crud-form js-add-to-cart-form flex items-center gap-2 w-full">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="farmacia_id" value="<?php echo e($item['farmacia_id']); ?>">
                                            <input type="hidden" name="medicamento_id" value="<?php echo e($item['medicamento_id']); ?>">
                                            <input type="hidden" name="q" value="<?php echo e($query); ?>">
                                            <div class="grid h-11 w-32 shrink-0 grid-cols-[36px_1fr_36px] overflow-hidden rounded-xl border border-gray-200 bg-gray-50">
                                                <button type="button"
                                                        class="js-quantity-decrement flex items-center justify-center text-lg font-black text-[#0b2e5b] transition hover:bg-gray-100"
                                                        aria-label="Diminuir quantidade">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number"
                                                       name="quantidade"
                                                       min="1"
                                                       max="<?php echo e(max(1, (int) $item['estoque'])); ?>"
                                                       value="1"
                                                       class="js-quantity-input h-full w-full border-0 bg-transparent text-center text-sm font-black text-[#0b2e5b] focus:outline-none focus:ring-0">
                                                <button type="button"
                                                        class="js-quantity-increment flex items-center justify-center text-lg font-black text-[#0b2e5b] transition hover:bg-gray-100"
                                                        aria-label="Aumentar quantidade">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                            <button type="submit" class="bg-[#F2A93B] text-white px-6 py-2.5 rounded-xl font-bold hover:bg-[#d8942d] transition shadow-lg w-full">
                                                Adicionar
                                            </button>
                                        </form>
                                        <p class="cart-add-status mt-2 text-xs font-bold text-green-700" aria-live="polite"></p>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('login', ['redirect' => route('public.search', ['q' => $query])])); ?>"
                                           class="bg-[#0b2e5b] text-white px-6 py-2.5 rounded-xl font-bold hover:bg-[#1a3d75] transition text-center w-full">
                                            Entrar para Adicionar
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="sticky top-6">
                        <div class="bg-white p-4 rounded-[2rem] shadow-xl border border-gray-100">
                            <div class="flex items-center justify-between mb-4 px-2">
                                <h2 class="font-black italic text-[#0b2e5b] uppercase tracking-tight">Visualizar no Mapa</h2>
                                <i class="fas fa-map-marked-alt text-[#F2A93B]"></i>
                            </div>
                            <div id="public-results-map"></div>
                            <div class="mt-4 p-4 bg-blue-50 rounded-2xl">
                                <p class="text-[10px] text-blue-800 leading-tight">
                                    <i class="fas fa-info-circle mr-1"></i> 
                                    As marcações mostram a localização exacta das farmácias parceiras com o fármaco em stock.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        <?php endif; ?>
    </main>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const formularioBuscaPublica = document.getElementById('publicSearchForm');
    const inputBuscaPublica = document.getElementById('publicSearchInput');
    const caixaSugestoesPublicas = document.getElementById('publicSearchSuggestions');
    const rotaSugestoesPublicas = "<?php echo e(route('public.search.suggestions')); ?>";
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
            .then((resposta) => resposta.ok ? resposta.json() : {
                suggestions: []
            })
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
    const mapaContainer = document.getElementById('public-results-map');

    const geoStatus = document.getElementById('geo-status');
    const rows = Array.from(document.querySelectorAll('[data-result-card]'));
    const tabelaResultados = document.getElementById('result-rows');
    const botoesOrdenacao = Array.from(document.querySelectorAll('.ordenar-botao'));
    let ordenacaoAtual = {
        field: 'none',
        direction: 'none'
    };

    rows.forEach((row, index) => {
        row.dataset.index = String(index);
    });

    const pontosValidos = Array.isArray(points)
        ? points.filter((point) => Number.isFinite(Number(point?.latitude)) && Number.isFinite(Number(point?.longitude)))
        : [];

    const exibirAvisoMapa = (mensagem) => {
        if (!mapaContainer) return;
        mapaContainer.innerHTML = `<div class="text-sm text-gray-500 bg-gray-50 border border-dashed border-gray-200 rounded-xl p-4">${mensagem}</div>`;
    };

    let map = null;
    const markers = [];

    if (!mapaContainer) {
        // sem container do mapa
    } else if (!window.L) {
        exibirAvisoMapa('Mapa indispon�vel no momento. Recarregue a p�gina para tentar novamente.');
    } else if (pontosValidos.length === 0) {
        exibirAvisoMapa('Nenhuma farm�cia com coordenadas v�lidas para mostrar no mapa.');
    } else {
        map = L.map('public-results-map').setView([pontosValidos[0].latitude, pontosValidos[0].longitude], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        pontosValidos.forEach((point) => {
            const scheduleLabel = (point.opening_time === '00:00' && (point.closing_time === '23:59' || point.closing_time === '23:59:59')) ?
                '24h' :
                `${point.opening_time} - ${point.closing_time}`;
            const marker = L.marker([point.latitude, point.longitude]).addTo(map);
            marker.bindPopup(
                `<strong>${point.pharmacy_name}</strong><br>${point.medicine}<br>${point.address}<br>Horario: ${scheduleLabel}`
            );
            markers.push(marker);
        });

        const group = L.featureGroup(markers);
        map.fitBounds(group.getBounds().pad(0.15));
    }

    const ordenarTabela = () => {
        if (!tabelaResultados) return;
        const {
            field,
            direction
        } = ordenacaoAtual;
        if (field === 'none' || direction === 'none') {
            const ordenadoOriginal = [...rows].sort((a, b) => Number(a.dataset.index) - Number(b.dataset.index));
            ordenadoOriginal.forEach((row) => tabelaResultados.appendChild(row));
            return;
        }

        const getValor = (row) => {
            if (field === 'price') {
                return Number(row.dataset.price || 0);
            }
            if (field === 'distance') {
                const distancia = Number(row.dataset.distance || '');
                return Number.isFinite(distancia) ? distancia : null;
            }
            return 0;
        };

        const ordenado = [...rows].sort((a, b) => {
            const valorA = getValor(a);
            const valorB = getValor(b);
            if (valorA === null && valorB !== null) return 1;
            if (valorA !== null && valorB === null) return -1;
            if (valorA === null && valorB === null) return 0;
            if (valorA === valorB) {
                return Number(a.dataset.index) - Number(b.dataset.index);
            }
            const comparacao = valorA < valorB ? -1 : 1;
            return direction === 'asc' ? comparacao : -comparacao;
        });

        ordenado.forEach((row) => tabelaResultados.appendChild(row));
    };

    const priceMinInput = document.getElementById('filter-price-min');
    const priceMaxInput = document.getElementById('filter-price-max');
    const distanceMaxInput = document.getElementById('filter-distance-max');

    const parseNumber = (value) => {
        const normalized = String(value ?? '').trim().replace(',', '.');
        if (normalized === '') {
            return null;
        }

        const number = Number(normalized);
        return Number.isFinite(number) ? number : null;
    };

    const applyFilters = () => {
        const minPrice = parseNumber(priceMinInput?.value);
        const maxPrice = parseNumber(priceMaxInput?.value);
        const maxDistance = parseNumber(distanceMaxInput?.value);

        rows.forEach((row) => {
            let visible = true;
            const price = Number(row.dataset.price || '');
            const distance = Number(row.dataset.distance || '');

            if (minPrice !== null) {
                if (!Number.isFinite(price) || price < minPrice) {
                    visible = false;
                }
            }

            if (visible && maxPrice !== null) {
                if (!Number.isFinite(price) || price > maxPrice) {
                    visible = false;
                }
            }

            if (visible && maxDistance !== null) {
                if (!Number.isFinite(distance) || distance > maxDistance) {
                    visible = false;
                }
            }

            row.classList.toggle('hidden', !visible);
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
        applyFilters();
        ordenarTabela();
    }

    const requestIdeFarmCurrentLocation = (onSuccess, onFailure) => {
        if (!('geolocation' in navigator)) {
            onFailure({
                code: 0,
                message: 'Geolocalização não suportada neste navegador.'
            });
            return;
        }

        if (!window.isSecureContext) {
            onFailure({
                code: 0,
                message: 'A geolocalização exige HTTPS (ou localhost).'
            });
            return;
        }

        const attempts = [{
                enableHighAccuracy: true,
                timeout: 20000,
                maximumAge: 0
            },
            {
                enableHighAccuracy: false,
                timeout: 30000,
                maximumAge: 600000
            },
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

                    onFailure(error || {
                        code: 0,
                        message: 'Não foi possível obter sua localização atual.'
                    });
                },
                attempts[index]
            );
        };

        tryGet(0);
    };

    requestIdeFarmCurrentLocation(
        (position) => {
            updateDistances(position.coords.latitude, position.coords.longitude);

            if (map) {
                const userMarker = L.marker([position.coords.latitude, position.coords.longitude], {
                    title: 'Sua localização'
                }).addTo(map);
                userMarker.bindPopup('Sua localização atual').openPopup();

                const bounds = L.latLngBounds(markers.map((marker) => marker.getLatLng()));
                bounds.extend([position.coords.latitude, position.coords.longitude]);
                map.fitBounds(bounds.pad(0.15));
            }
        },
        (error) => {
            const code = Number(error?.code || 0);
            if (code === 1) {
                geoStatus.textContent = 'Permissão de localização negada. Distância indisponível.';
                return;
            }

            geoStatus.textContent = error?.message ?
                `${error.message} Distância indisponível.` :
                'Não foi possível obter sua localização. Distância indisponível.';
        },
    );

    botoesOrdenacao.forEach((botao) => {
        botao.addEventListener('click', () => {
            ordenacaoAtual = {
                field: botao.dataset.sortField || 'none',
                direction: botao.dataset.sortDirection || 'none',
            };
            ordenarTabela();
        });
    });

    [priceMinInput, priceMaxInput, distanceMaxInput].forEach((input) => {
        input?.addEventListener('input', () => {
            applyFilters();
        });
    });

    if (!('geolocation' in navigator)) {
        geoStatus.textContent = 'Seu navegador não suporta geolocalização.';
    } else if (!window.isSecureContext) {
        geoStatus.textContent = 'Para usar localização atual, abra em HTTPS (ou localhost).';
    }
</script>
<?php endif; ?>
<script>
    document.querySelectorAll('.js-add-to-cart-form').forEach((form) => {
        const button = form.querySelector('button[type="submit"]');
        const status = form.parentElement?.querySelector('.cart-add-status');
        const quantityInput = form.querySelector('.js-quantity-input');
        const decrementButton = form.querySelector('.js-quantity-decrement');
        const incrementButton = form.querySelector('.js-quantity-increment');

        const clampQuantity = (value) => {
            const min = Number(quantityInput?.min || 1);
            const max = Number(quantityInput?.max || 999);
            const parsed = Number.parseInt(String(value || min), 10);
            return Math.min(Math.max(Number.isFinite(parsed) ? parsed : min, min), max);
        };

        const setQuantity = (value) => {
            if (!quantityInput) return;
            quantityInput.value = String(clampQuantity(value));
        };

        decrementButton?.addEventListener('click', () => {
            setQuantity(Number(quantityInput?.value || 1) - 1);
        });

        incrementButton?.addEventListener('click', () => {
            setQuantity(Number(quantityInput?.value || 1) + 1);
        });

        quantityInput?.addEventListener('change', () => {
            setQuantity(quantityInput.value);
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (!button) return;
            setQuantity(quantityInput?.value || 1);

            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = 'Adicionando...';
            if (status) {
                status.textContent = '';
                status.classList.remove('text-red-700');
                status.classList.add('text-green-700');
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(form),
                });
                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    const message = payload?.message
                        || Object.values(payload?.errors || {})?.flat()?.[0]
                        || 'Nao foi possivel adicionar este item.';
                    throw new Error(message);
                }

                if (status) {
                    const quantidade = Number(payload?.item?.quantidade || 0);
                    status.textContent = quantidade > 0
                        ? `Adicionado. Quantidade no carrinho: ${quantidade}.`
                        : (payload?.message || 'Item adicionado ao carrinho.');
                }
            } catch (error) {
                if (status) {
                    status.classList.remove('text-green-700');
                    status.classList.add('text-red-700');
                    status.textContent = error?.message || 'Nao foi possivel adicionar este item.';
                }
            } finally {
                button.disabled = false;
                button.textContent = originalText;
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pages\search-results.blade.php ENDPATH**/ ?>