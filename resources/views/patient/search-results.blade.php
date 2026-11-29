@extends('layouts.app')

@section('title', 'IdeFarm | Resultado da Busca')
@section('hide_footer', '1')

@push('head')
<style>
    #results-map {
        width: 100%;
        height: 440px;
        border-radius: 16px;
        border: 1px solid #d2def4;
    }

    .caixa-sugestoes {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        z-index: 40;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(16, 24, 40, 0.12);
        max-height: 280px;
        overflow-y: auto;
    }

    .item-sugestao {
        width: 100%;
        text-align: left;
        padding: 10px 12px;
        font-size: 0.875rem;
        color: #1f2937;
        border: 0;
        background: transparent;
    }

    .item-sugestao:hover {
        background: #f3f4f6;
    }
</style>
@endpush

@section('content')
<section class="painel-dashboard">
    <section class="painel-hero" data-aos="fade-up">
        <p class="painel-hero-kicker">Busca do Paciente</p>
        <h1 class="painel-hero-title">Resultados para "{{ $query }}"</h1>
        <p class="painel-hero-subtitle">
            {{ !empty($canCalculateDistance) ? 'Lista ordenada por distância e preço.' : 'Lista ordenada por preço (distância indisponível sem localização).' }}
        </p>
    </section>

    <section class="painel-card p-6 mb-6" data-aos="fade-up">
        <div class="mb-6">
            <span class="inline-block bg-ideYellow text-ideBlueDark px-4 py-2 rounded-full font-semibold text-sm">
                Busca geolocalizada
            </span>
        </div>

        <form id="formBuscaPaciente" method="GET" action="{{ route('patient.search') }}" class="grid md:grid-cols-2 gap-4 mb-6" autocomplete="off">
            <div>
                <label for="query" class="block mb-2 font-semibold text-sm">Nome do fármaco ou princípio ativo</label>
                <div class="relative">
                    <input id="query"
                           name="query"
                           type="text"
                           value="{{ old('query', request('query', $query)) }}"
                           required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                    <div id="patient-search-suggestions" class="caixa-sugestoes hidden" role="listbox" aria-label="Sugestões de busca"></div>
                </div>
            </div>

            <div>
                <label for="active_ingredient" class="block mb-2 font-semibold text-sm">Princípio ativo (opcional)</label>
                <input id="active_ingredient"
                       name="active_ingredient"
                       type="text"
                       value="{{ old('active_ingredient', request('active_ingredient')) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
            </div>

            <div>
                <label for="dosage" class="block mb-2 font-semibold text-sm">Dosagem (opcional)</label>
                <input id="dosage"
                       name="dosage"
                       type="text"
                       value="{{ old('dosage', request('dosage')) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
            </div>

            <div>
                <label for="exige_receita" class="block mb-2 font-semibold text-sm">Exige receita?</label>
                <select id="exige_receita"
                        name="exige_receita"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                    <option value="" @selected(request('exige_receita') === null || request('exige_receita') === '')>Não filtrar</option>
                    <option value="1" @selected((string) request('exige_receita') === '1')>Sim</option>
                    <option value="0" @selected((string) request('exige_receita') === '0')>Não</option>
                </select>
            </div>

            <div>
                <label for="max_distance_km" class="block mb-2 font-semibold text-sm">Distância máxima (km)</label>
                <input id="max_distance_km"
                       name="max_distance_km"
                       type="number"
                       min="0"
                       max="{{ (float) ($filterLimits['max_distance_km'] ?? 500) }}"
                       step="0.1"
                       value="{{ old('max_distance_km', request('max_distance_km', $activeFilters['max_distance_km'] ?? '')) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
            </div>

            <div>
                <label for="max_price" class="block mb-2 font-semibold text-sm">Preço máximo (MZN)</label>
                <input id="max_price"
                       name="max_price"
                       type="number"
                       min="0"
                       max="{{ (float) ($filterLimits['max_price'] ?? 1000000) }}"
                       step="0.01"
                       value="{{ old('max_price', request('max_price', $activeFilters['max_price'] ?? '')) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
            </div>

            <input type="hidden" name="origin_lat" id="origin_lat">
            <input type="hidden" name="origin_lng" id="origin_lng">

            <div class="md:col-span-2 flex flex-wrap gap-3">
                <button type="submit"
                        class="bg-ideBlue text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-ideBlueDark transition">
                    Pesquisar
                </button>
                <button type="button"
                        id="openTips"
                        class="border border-gray-400 text-gray-700 px-5 py-2.5 rounded-lg hover:bg-gray-100 transition">
                    Dicas de busca
                </button>
            </div>
            <p id="patient-geo-status" class="md:col-span-2 text-xs text-gray-500"></p>
        </form>

        <div class="flex flex-col md:flex-row md:items-center md:justify-end gap-4">
            <a href="{{ route('patient.dashboard') }}"
               class="inline-block border border-ideBlue text-ideBlue px-5 py-2 rounded-lg hover:bg-ideBlue hover:text-white transition">
                Nova busca
            </a>
        </div>
    </section>

    @if ($results->isEmpty())
        <section class="painel-card p-6" data-aos="fade-up">
            <p class="text-gray-600">Nenhuma farmácia encontrada com disponibilidade para este critério.</p>
        </section>
    @else
        <section class="mb-6" data-aos="fade-right">
            <div class="painel-card p-6 h-full">
                <h2 class="text-lg font-bold mb-4">Farmácias encontradas</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="border-b border-gray-200 text-left">
                            <tr class="text-gray-600">
                                <th class="py-3 pr-4">Farmácia</th>
                                <th class="py-3 pr-4">Fármaco</th>
                                <th class="py-3 pr-4">Preço</th>
                                <th class="py-3 pr-4">Estoque</th>
                                <th class="py-3 pr-4">Distância</th>
                                <th class="py-3 pr-4">Exige receita</th>
                                <th class="py-3">Oferta</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($results as $item)
                                <tr class="hover:bg-gray-50 transition"
                                    data-result-row
                                    data-price="{{ (float) $item['preco'] }}"
                                    data-distance="{{ $item['distance_km'] !== null ? (float) $item['distance_km'] : '' }}">
                                    <td class="py-4 pr-4">
                                        <div class="font-semibold">{{ $item['pharmacy_name'] }}</div>
                                        <div class="text-xs text-gray-500">{{ $item['address'] }}</div>
                                    </td>
                                    <td class="py-4 pr-4">
                                        <div class="font-semibold">{{ $item['medicine'] }}</div>
                                        @if (!empty($item['mostrar_nome_generico_busca']) && !empty($item['active_ingredient']))
                                            <div class="text-xs text-gray-500">{{ $item['active_ingredient'] }}</div>
                                        @endif
                                        @if (!empty($item['mostrar_dosagem_busca']))
                                            <div class="text-xs text-gray-500">Dosagem: {{ $item['dosage'] ?: 'N/A' }}</div>
                                        @endif
                                    </td>
                                    <td class="py-4 pr-4 font-medium">
                                        @if (!empty($item['mostrar_preco_busca']))
                                            MZN {{ number_format($item['preco'], 2, ',', '.') }}
                                        @else
                                            <span class="text-xs text-gray-500">Consultar farmácia</span>
                                        @endif
                                    </td>
                                    <td class="py-4 pr-4">{{ !empty($item['mostrar_estoque_busca']) ? $item['estoque'] : 'Disponível' }}</td>
                                    <td class="py-4 pr-4">
                                        @if ($item['distance_km'] !== null)
                                            {{ number_format($item['distance_km'], 2, ',', '.') }} km
                                        @else
                                            <span class="text-xs text-gray-500">Indisponível</span>
                                        @endif
                                    </td>
                                    <td class="py-4 pr-4">
                                        @if (!empty($item['mostrar_receita_busca']))
                                            @if ($item['exige_receita'])
                                                <span class="inline-block bg-yellow-400 text-gray-900 text-xs px-3 py-1 rounded-full font-semibold">Sim</span>
                                            @else
                                                <span class="inline-block bg-green-500 text-white text-xs px-3 py-1 rounded-full font-semibold">Não</span>
                                            @endif
                                        @else
                                            <span class="text-xs text-gray-500">Não informado</span>
                                        @endif
                                    </td>
                                    <td class="py-4">
                                        @if ($item['exige_receita'])
                                            <div class="flex flex-wrap gap-1">
                                                @if ((int) $item['estoque'] <= 10)
                                                    <span class="inline-block bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full font-semibold">Stock limitado</span>
                                                @endif
                                                <span class="inline-block bg-amber-100 text-amber-800 text-xs px-2 py-1 rounded-full font-semibold">Alta procura</span>
                                                <span class="inline-block bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full font-semibold">Reserve com 30% agora</span>
                                            </div>
                                            <p class="text-xs text-gray-600 mt-1">Garanta já com entrada reduzida e evite ruptura de stock.</p>
                                        @else
                                            <span class="text-xs text-gray-500">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if (method_exists($results, 'links'))
                    <div class="mt-4">
                        {{ $results->links() }}
                    </div>
                @endif
            </div>
        </section>

        <section class="painel-card p-6" data-aos="fade-up">
            <h2 class="text-lg font-bold mb-4">Visualização no mapa</h2>
            <div id="results-map"></div>
        </section>
    @endif
</section>

<div id="patientTipsModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">
        <h3 class="text-lg font-bold mb-4 text-ideBlueDark">Dicas para melhorar os resultados</h3>
        <ul class="list-disc list-inside space-y-2 text-gray-600 mb-6">
            <li>Informe nome comercial e princípio ativo quando possível.</li>
            <li>Use dosagem exata da prescrição para maior precisão.</li>
            <li>Verifique se o medicamento exige receita antes de se deslocar.</li>
        </ul>
        <div class="flex justify-end">
            <button id="closeTips"
                    class="bg-ideBlue text-white px-5 py-2 rounded-lg hover:bg-ideBlueDark transition">
                Continuar
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const openTips = document.getElementById('openTips');
    const closeTips = document.getElementById('closeTips');
    const tipsModal = document.getElementById('patientTipsModal');
    const originLat = document.getElementById('origin_lat');
    const originLng = document.getElementById('origin_lng');
    const patientGeoStatus = document.getElementById('patient-geo-status');

    const inputBuscaPaciente = document.getElementById('query');
    const formBuscaPaciente = document.getElementById('formBuscaPaciente');
    const caixaSugestoes = document.getElementById('patient-search-suggestions');
    const rotaSugestoes = "{{ route('patient.search.suggestions') }}";
    let temporizadorSugestoes = null;
    let requisicaoSugestoes = null;

    const esconderSugestoes = () => {
        if (!caixaSugestoes) return;
        caixaSugestoes.innerHTML = '';
        caixaSugestoes.classList.add('hidden');
    };

    const renderizarSugestoes = (sugestoes) => {
        if (!caixaSugestoes) return;
        caixaSugestoes.innerHTML = '';

        if (!Array.isArray(sugestoes) || sugestoes.length === 0) {
            caixaSugestoes.classList.add('hidden');
            return;
        }

        sugestoes.forEach((sugestao) => {
            const botao = document.createElement('button');
            botao.type = 'button';
            botao.className = 'item-sugestao';
            botao.textContent = String(sugestao || '');
            botao.addEventListener('click', () => {
                if (!inputBuscaPaciente) return;
                inputBuscaPaciente.value = String(sugestao || '');
                esconderSugestoes();
                formBuscaPaciente?.requestSubmit();
            });
            caixaSugestoes.appendChild(botao);
        });

        caixaSugestoes.classList.remove('hidden');
    };

    const buscarSugestoes = (termo) => {
        if (!rotaSugestoes || termo.length < 2) {
            esconderSugestoes();
            return;
        }

        if (requisicaoSugestoes) {
            requisicaoSugestoes.abort();
        }

        requisicaoSugestoes = new AbortController();
        const url = `${rotaSugestoes}?termo=${encodeURIComponent(termo)}`;

        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            signal: requisicaoSugestoes.signal,
        })
            .then((resposta) => resposta.ok ? resposta.json() : { suggestions: [] })
            .then((dados) => renderizarSugestoes(dados?.suggestions || []))
            .catch((erro) => {
                if (erro?.name !== 'AbortError') {
                    esconderSugestoes();
                }
            });
    };

    inputBuscaPaciente?.addEventListener('input', (evento) => {
        const termo = String(evento.target?.value || '').trim();
        if (temporizadorSugestoes) {
            clearTimeout(temporizadorSugestoes);
        }

        temporizadorSugestoes = setTimeout(() => {
            buscarSugestoes(termo);
        }, 200);
    });

    inputBuscaPaciente?.addEventListener('focus', (evento) => {
        const termo = String(evento.target?.value || '').trim();
        if (termo.length >= 2) {
            buscarSugestoes(termo);
        }
    });

    document.addEventListener('click', (evento) => {
        if (!caixaSugestoes || !inputBuscaPaciente) return;
        if (caixaSugestoes.contains(evento.target) || inputBuscaPaciente.contains(evento.target)) return;
        esconderSugestoes();
    });

    window.requestIdeFarmCurrentLocation = (onSuccess, onFailure) => {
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
                    onFailure(error || { code: 0, message: 'Não foi possível obter a localização atual.' });
                },
                attempts[index]
            );
        };

        tryGet(0);
    };

    openTips?.addEventListener('click', () => {
        tipsModal?.classList.remove('hidden');
        tipsModal?.classList.add('flex');
    });

    closeTips?.addEventListener('click', () => {
        tipsModal?.classList.add('hidden');
    });

    tipsModal?.addEventListener('click', (e) => {
        if (e.target === tipsModal) {
            tipsModal.classList.add('hidden');
        }
    });

    if (originLat && originLng && typeof window.requestIdeFarmCurrentLocation === 'function') {
        patientGeoStatus.textContent = 'Obtendo localização atual...';
        window.requestIdeFarmCurrentLocation(
            (position) => {
                originLat.value = String(position.coords.latitude);
                originLng.value = String(position.coords.longitude);
                patientGeoStatus.textContent = 'Localização atual capturada com sucesso.';
            },
            (error) => {
                originLat.value = '';
                originLng.value = '';
                const code = Number(error?.code || 0);
                if (code === 1) {
                    patientGeoStatus.textContent = 'Permissão de localização negada. A busca usará o endereço do perfil.';
                    return;
                }
                patientGeoStatus.textContent = error?.message
                    ? `${error.message} A busca usará o endereço do perfil.`
                    : 'Não foi possível obter a localização atual. A busca usará o endereço do perfil.';
            },
        );
    }

    const tableRows = Array.from(document.querySelectorAll('[data-result-row]'));
    const maxDistanceLive = document.getElementById('max_distance_km');
    const maxPriceLive = document.getElementById('max_price');

    const parseNumber = (value) => {
        const normalized = String(value ?? '').trim().replace(',', '.');
        if (normalized === '') {
            return null;
        }

        const n = Number(normalized);
        return Number.isFinite(n) ? n : null;
    };

    const applyLiveResultFilters = () => {
        const maxDistance = parseNumber(maxDistanceLive?.value);
        const maxPrice = parseNumber(maxPriceLive?.value);

        tableRows.forEach((row) => {
            const price = parseNumber(row.getAttribute('data-price'));
            const distance = parseNumber(row.getAttribute('data-distance'));
            let visible = true;

            if (maxPrice !== null && (price === null || price > maxPrice)) {
                visible = false;
            }
            if (visible && maxDistance !== null) {
                if (distance === null || distance > maxDistance) {
                    visible = false;
                }
            }

            row.classList.toggle('hidden', !visible);
        });
    };

    maxDistanceLive?.addEventListener('input', applyLiveResultFilters);
    maxPriceLive?.addEventListener('input', applyLiveResultFilters);
    applyLiveResultFilters();
</script>

@if (!empty($resultsForMap))
<script id="results-for-map" type="application/json">
{!! json_encode($resultsForMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
<script>
    const points = JSON.parse(document.getElementById('results-for-map')?.textContent || '[]');

    if (points.length > 0) {
        const map = L.map('results-map').setView([points[0].latitude, points[0].longitude], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const markers = [];
        points.forEach((point) => {
            const marker = L.marker([point.latitude, point.longitude]).addTo(map);
            marker.bindTooltip(point.name || 'Farmácia', {
                direction: 'top',
                offset: [0, -10],
                opacity: 0.95,
            });
            marker.bindPopup(
                `<strong>${point.name}</strong><br>
                 ${point.medicine}<br>
                 ${point.address}<br>
                 ${point.mostrar_preco_busca ? `MZN ${Number(point.preco).toFixed(2)}<br>` : 'Preço indisponível<br>'}
                 ${point.distance_km !== null ? `${point.distance_km} km` : 'Distância indisponível'}`
            );
            markers.push(marker);
        });

        if (typeof window.requestIdeFarmCurrentLocation === 'function') {
            window.requestIdeFarmCurrentLocation(
                (position) => {
                    const userMarker = L.marker([position.coords.latitude, position.coords.longitude], {
                        title: 'Sua localização atual'
                    }).addTo(map);
                    userMarker.bindPopup('Sua localização atual');

                    const bounds = L.latLngBounds(markers.map((marker) => marker.getLatLng()));
                    bounds.extend([position.coords.latitude, position.coords.longitude]);
                    map.fitBounds(bounds.pad(0.15));
                },
                () => {},
            );
        }
    }
</script>
@endif
@endpush
