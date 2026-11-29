@extends('layouts.app')

@section('title', 'IdeFarm | Painel do Paciente')
@section('hide_footer', '1')

@push('head')
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    .qr-shadow { box-shadow: 0 4px 14px -2px rgba(11, 46, 91, 0.08); }
</style>
@endpush

@section('content')
@php
    $lastSearch = is_array($lastSearch ?? null) ? $lastSearch : [];
    $pharmacyFilters = collect($pharmacyFilters ?? []);
    $activeReservationFilters = is_array($activeReservationFilters ?? null) ? $activeReservationFilters : [];
    $hasActiveReservationFilters = (bool) ($hasActiveReservationFilters ?? false);
    $reservationStateOptions = [
        'pendente' => 'Pendente',
        'confirmada' => 'Confirmada',
        'levantada' => 'Levantada',
        'cancelada' => 'Cancelada',
    ];
    $lastPublicQuery = trim((string) session('patient_last_public_query', (string) ($lastSearch['query'] ?? '')));
    $hasLastSearch = $lastPublicQuery !== '';
    $searchBackUrl = $hasLastSearch
        ? route('public.search', ['q' => $lastPublicQuery])
        : route('home');
@endphp

<div class="font-sans text-gray-700 bg-slate-50 min-h-screen pb-20">

    <header class="relative py-12 bg-[#0b2e5b] text-white rounded-b-[2.5rem] shadow-xl mb-10 overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="2" fill="currentColor"/></pattern></defs>
                <rect width="100%" height="100%" fill="url(#dots)"/>
            </svg>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <span class="text-ideYellow font-bold uppercase tracking-widest text-xs mb-2 block">Área do Paciente</span>
                <h1 class="text-3xl lg:text-4xl font-black italic tracking-tight">Meu <span class="text-ideYellow">Painel</span></h1>
                <p class="text-blue-100 text-sm mt-2 max-w-xl font-light">Gerencie as suas reservas, aceda aos códigos de levantamento e acompanhe o estado dos seus pedidos em tempo real.</p>
            </div>
            <a href="{{ $searchBackUrl }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white px-6 py-3 rounded-full font-bold transition backdrop-blur-md border border-white/10 whitespace-nowrap">
                <i class="bi bi-search"></i> Nova Pesquisa
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6">

        @if (!empty($comunicadoAtivo))
        <div class="mb-10 bg-amber-50 border border-amber-200 rounded-2xl p-5 shadow-sm flex items-start gap-4" data-aos="fade-down">
            <div class="bg-amber-100 p-3 rounded-full text-amber-600 shrink-0">
                <i class="bi bi-bell-fill text-xl"></i>
            </div>
            <div>
                <p class="text-xs uppercase tracking-widest font-bold text-amber-800 mb-1">Aviso Importante</p>
                <h3 class="text-lg font-bold text-amber-900 leading-tight">{{ $comunicadoAtivo->titulo }}</h3>
                <p class="text-sm text-amber-800 mt-1">{{ $comunicadoAtivo->mensagem }}</p>
            </div>
        </div>
        @endif

        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-[#0b2e5b]">Minhas Reservas Ativas</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('patient.cart.show') }}"
                   class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-4 py-2 text-xs font-bold text-amber-800 transition hover:bg-amber-100">
                    <i class="bi bi-basket3-fill"></i> Carrinho
                </a>
                <span id="patient-reservation-count" class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full">{{ $reservas->count() }} Pedidos</span>
            </div>
        </div>

        <section class="mb-8 bg-white rounded-2xl border border-gray-100 p-4 md:p-5 shadow-sm">
            <form id="patient-reservation-filters" method="GET" action="{{ route('patient.dashboard') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-3">
                <div class="xl:col-span-2">
                    <label for="filter-q" class="text-xs font-bold uppercase tracking-widest text-gray-500">Buscar</label>
                    <input id="filter-q"
                           name="q"
                           type="text"
                           value="{{ $activeReservationFilters['q'] ?? '' }}"
                           placeholder="Farmácia, fármaco ou código"
                           class="mt-1 w-full h-11 rounded-xl border border-gray-200 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#0b2e5b]/20">
                </div>

                <div>
                    <label for="filter-farmacia" class="text-xs font-bold uppercase tracking-widest text-gray-500">Farmácia</label>
                    <select id="filter-farmacia"
                            name="farmacia_id"
                            class="mt-1 w-full h-11 rounded-xl border border-gray-200 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#0b2e5b]/20">
                        <option value="">Todas</option>
                        @foreach ($pharmacyFilters as $pharmacyFilter)
                            <option value="{{ (int) $pharmacyFilter->id }}"
                                @selected((string) ($activeReservationFilters['farmacia_id'] ?? '') === (string) $pharmacyFilter->id)>
                                {{ $pharmacyFilter->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter-estado" class="text-xs font-bold uppercase tracking-widest text-gray-500">Estado</label>
                    <select id="filter-estado"
                            name="estado"
                            class="mt-1 w-full h-11 rounded-xl border border-gray-200 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#0b2e5b]/20">
                        <option value="">Todos</option>
                        @foreach ($reservationStateOptions as $stateValue => $stateLabel)
                            <option value="{{ $stateValue }}"
                                @selected((string) ($activeReservationFilters['estado'] ?? '') === $stateValue)>
                                {{ $stateLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter-data-inicio" class="text-xs font-bold uppercase tracking-widest text-gray-500">Data inicial</label>
                    <input id="filter-data-inicio"
                           name="data_inicio"
                           type="date"
                           value="{{ $activeReservationFilters['data_inicio'] ?? '' }}"
                           class="mt-1 w-full h-11 rounded-xl border border-gray-200 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#0b2e5b]/20">
                </div>

                <div>
                    <label for="filter-data-fim" class="text-xs font-bold uppercase tracking-widest text-gray-500">Data final</label>
                    <input id="filter-data-fim"
                           name="data_fim"
                           type="date"
                           value="{{ $activeReservationFilters['data_fim'] ?? '' }}"
                           class="mt-1 w-full h-11 rounded-xl border border-gray-200 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#0b2e5b]/20">
                </div>

                <div class="md:col-span-2 xl:col-span-6 flex flex-wrap items-center gap-2 pt-1">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#0b2e5b] text-white h-11 px-5 rounded-xl font-bold text-sm hover:bg-[#133a6c] transition">
                        <i class="bi bi-funnel-fill"></i> Aplicar filtros
                    </button>
                    <button type="button"
                       id="clearReservationFilters"
                       class="inline-flex items-center gap-2 border border-gray-300 text-gray-700 h-11 px-4 rounded-xl font-semibold text-sm hover:bg-gray-100 transition">
                        <i class="bi bi-arrow-counterclockwise"></i> Limpar
                    </button>

                    <span id="patient-filters-active-badge"
                          class="text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 rounded-full px-3 py-1 {{ $hasActiveReservationFilters ? '' : 'hidden' }}">
                        Filtros ativos
                    </span>
                </div>
            </form>
        </section>

        @if ($reservas->isEmpty())
            <div class="bg-white rounded-3xl border border-gray-100 p-12 text-center shadow-sm">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                    <i class="bi bi-inbox text-4xl"></i>
                </div>
                <h3 class="text-xl font-bold text-[#0b2e5b] mb-2">Nenhuma reserva encontrada</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-6">Você ainda não possui reservas ativas no momento. Utilize a pesquisa para encontrar os medicamentos que necessita.</p>
                <a href="{{ route('home') }}" class="inline-block bg-[#F2A93B] text-[#0b2e5b] font-bold px-8 py-3 rounded-full hover:scale-105 transition shadow-lg">
                    Explorar Catálogo
                </a>
            </div>
        @else
            <div id="patient-reservations-grid" class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach ($reservas as $reserva)
                    @php
                        $reservaTotal = $reserva->itens->sum(fn ($item) => (float) $item->preco * (int) $item->quantidade);
                        $codigoLevantamento = trim((string) ($reserva->codigo_levantamento ?? ''));
                        $pickupCodeExpiresAt = $reserva->pickup_code_expires_at;
                        $pickupCodeAtivo = $codigoLevantamento !== '' && (
                            $pickupCodeExpiresAt === null
                            || $pickupCodeExpiresAt->isFuture()
                        );
                        
                        $createdDay = optional($reserva->criado_em)->format('Y-m-d') ?: '';
                        $medicineSearchText = $reserva->itens
                            ->map(fn ($item) => (string) ($item->medicamento?->nome ?: $item->medicamento?->name ?: ''))
                            ->implode(' ');

                        $statusConfig = match((string) $reserva->estado) {
                            'pendente' => ['classes' => 'bg-slate-100 text-slate-700', 'icon' => 'bi-clock-history', 'label' => 'Pendente'],
                            'confirmada' => ['classes' => 'bg-amber-100 text-amber-800', 'icon' => 'bi-check-circle-fill', 'label' => 'Confirmada'],
                            'cancelada' => ['classes' => 'bg-red-100 text-red-700', 'icon' => 'bi-x-circle-fill', 'label' => 'Cancelada'],
                            'levantada' => ['classes' => 'bg-blue-100 text-blue-700', 'icon' => 'bi-bag-check-fill', 'label' => 'Levantada'],
                            default => ['classes' => 'bg-gray-100 text-gray-700', 'icon' => 'bi-info-circle', 'label' => ucfirst($reserva->estado)]
                        };
                        $reservationSearchText = mb_strtolower(trim(implode(' ', array_filter([
                            (string) ($reserva->farmacia?->nome ?? ''),
                            $medicineSearchText,
                            $codigoLevantamento,
                            (string) ($reserva->farmacia_reserva_id ?: $reserva->id),
                        ]))), 'UTF-8');
                    @endphp

                    <article class="bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden group"
                             data-reservation-card
                             data-farmacia-id="{{ (int) $reserva->farmacia_id }}"
                             data-estado="{{ (string) $reserva->estado }}"
                             data-created-day="{{ $createdDay }}"
                             data-search-text="{{ $reservationSearchText }}">
                        
                        <div class="p-6 border-b border-gray-50 bg-slate-50/50 flex justify-between items-start">
                            <div>
                                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-1">
                                    Reserva #{{ $reserva->farmacia_reserva_id ?: $reserva->id }}
                                </span>
                                <h3 class="font-bold text-[#0b2e5b] text-lg leading-tight line-clamp-1" title="{{ $reserva->farmacia?->nome }}">
                                    {{ $reserva->farmacia?->nome }}
                                </h3>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ optional($reserva->criado_em)->format('d/m/Y \à\s H:i') ?: 'Data não informada' }}
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold shrink-0 {{ $statusConfig['classes'] }}">
                                <i class="bi {{ $statusConfig['icon'] }}"></i> {{ $statusConfig['label'] }}
                            </span>
                        </div>

                        <div class="p-6 flex-1">
                            <ul class="space-y-3">
                                @foreach ($reserva->itens as $item)
                                    <li class="flex justify-between items-center text-sm border-b border-dashed border-gray-100 pb-2 last:border-0 last:pb-0">
                                        <span class="text-gray-600 font-medium truncate pr-2">
                                            {{ $item->medicamento?->nome ?: $item->medicamento?->name }}
                                            <span class="text-gray-400 ml-1">x{{ (int) $item->quantidade }}</span>
                                        </span>
                                        <span class="font-bold text-[#0b2e5b] shrink-0">
                                            MZN {{ number_format($item->preco * $item->quantidade, 2) }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="p-6 bg-[#0b2e5b]/[0.02] border-t border-gray-50 mt-auto">
                            <div class="flex justify-between items-end mb-4">
                                <div>
                                    <p class="text-[10px] uppercase font-bold text-gray-400 tracking-widest">Total</p>
                                    <p class="text-xl font-black text-[#0b2e5b]">MZN {{ number_format($reservaTotal, 2, ',', '.') }}</p>
                                </div>

                                @if (in_array((string) $reserva->estado, ['pendente', 'confirmada'], true))
                                    <form method="POST" action="{{ route('patient.reservations.cancel', $reserva) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" onclick="return confirm('Tem certeza que deseja cancelar esta reserva?')" 
                                                class="text-xs font-bold text-red-500 hover:text-red-700 transition flex items-center gap-1">
                                            <i class="bi bi-trash3"></i> Cancelar
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('patient.reservations.reorder', $reserva) }}" class="mb-4">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-xl border border-[#0b2e5b]/15 bg-white px-3 py-2 text-xs font-bold text-[#0b2e5b] transition hover:bg-[#eef5ff]">
                                    <i class="bi bi-arrow-repeat"></i> Recomprar itens
                                </button>
                            </form>

                            @if ($pickupCodeAtivo)
                                <div class="bg-white p-3 rounded-2xl qr-shadow flex items-center justify-between gap-4 group-hover:border-[#F2A93B] border border-transparent transition-colors">
                                    <div>
                                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-widest">Código de Levantamento</p>
                                        <p class="text-lg font-black text-[#0b2e5b] tracking-wider">{{ $codigoLevantamento }}</p>
                                        @if ($pickupCodeExpiresAt)
                                            <p class="text-[10px] text-gray-500 mt-1">Expira em {{ $pickupCodeExpiresAt->format('d/m/Y H:i') }}</p>
                                        @endif
                                    </div>
                                    <div id="qr-code-{{ $reserva->id }}" class="shrink-0"></div>
                                    <span class="hidden pickup-code-value" data-qr-target="qr-code-{{ $reserva->id }}">{{ $codigoLevantamento }}</span>
                                </div>
                            @elseif ($codigoLevantamento !== '')
                                <div class="bg-red-50 border border-red-100 text-red-700 p-3 rounded-2xl text-xs font-semibold">
                                    Código de levantamento expirado.
                                </div>
                            @endif
                        </div>

                    </article>
                @endforeach
            </div>
            <div id="patient-reservations-empty-filtered" class="hidden mt-6 bg-white rounded-3xl border border-gray-100 p-10 text-center shadow-sm">
                <div class="w-20 h-20 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-4 text-amber-500">
                    <i class="bi bi-funnel text-3xl"></i>
                </div>
                <h3 class="text-lg font-bold text-[#0b2e5b] mb-1">Nenhuma reserva com esses filtros</h3>
                <p class="text-gray-500 text-sm">Ajuste os filtros para visualizar outras reservas.</p>
            </div>
        @endif
    </main>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.pickup-code-value').forEach((el) => {
            const code = (el.textContent || '').trim();
            if (!code) return;

            const qrTargetId = el.dataset.qrTarget;
            const qrTarget = qrTargetId ? document.getElementById(qrTargetId) : null;

            if (qrTarget && typeof QRCode !== 'undefined') {
                qrTarget.innerHTML = '';
                new QRCode(qrTarget, {
                    text: code,
                    width: 56, // Tamanho menor e mais elegante para caber no rodapé do card
                    height: 56,
                    colorDark : "#0b2e5b",
                    colorLight : "#ffffff",
                    correctLevel : QRCode.CorrectLevel.M
                });
            }
        });

        const filtersForm = document.getElementById('patient-reservation-filters');
        const reservationsGrid = document.getElementById('patient-reservations-grid');
        const reservationCards = Array.from(document.querySelectorAll('[data-reservation-card]'));
        const reservationCountBadge = document.getElementById('patient-reservation-count');
        const activeFiltersBadge = document.getElementById('patient-filters-active-badge');
        const clearFiltersButton = document.getElementById('clearReservationFilters');
        const filteredEmptyState = document.getElementById('patient-reservations-empty-filtered');

        if (!filtersForm || !reservationsGrid || reservationCards.length === 0) {
            return;
        }

        const qInput = document.getElementById('filter-q');
        const farmaciaInput = document.getElementById('filter-farmacia');
        const estadoInput = document.getElementById('filter-estado');
        const dataInicioInput = document.getElementById('filter-data-inicio');
        const dataFimInput = document.getElementById('filter-data-fim');
        const filterControls = [qInput, farmaciaInput, estadoInput, dataInicioInput, dataFimInput].filter(Boolean);

        const normalize = (value) => String(value || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();

        const syncFilterQueryString = () => {
            const params = new URLSearchParams(window.location.search);
            const setOrRemove = (key, value) => {
                const normalized = String(value || '').trim();
                if (normalized === '') {
                    params.delete(key);
                    return;
                }
                params.set(key, normalized);
            };

            setOrRemove('q', qInput?.value);
            setOrRemove('farmacia_id', farmaciaInput?.value);
            setOrRemove('estado', estadoInput?.value);
            setOrRemove('data_inicio', dataInicioInput?.value);
            setOrRemove('data_fim', dataFimInput?.value);

            const nextQuery = params.toString();
            const nextUrl = nextQuery !== ''
                ? `${window.location.pathname}?${nextQuery}`
                : window.location.pathname;
            window.history.replaceState({}, '', nextUrl);
        };

        const applyReservationFilters = () => {
            const q = normalize(qInput?.value || '');
            const farmaciaId = String(farmaciaInput?.value || '').trim();
            const estado = String(estadoInput?.value || '').trim();
            const dataInicio = String(dataInicioInput?.value || '').trim();
            const dataFim = String(dataFimInput?.value || '').trim();
            const hasAnyFilter = q !== '' || farmaciaId !== '' || estado !== '' || dataInicio !== '' || dataFim !== '';

            let visibleCount = 0;
            reservationCards.forEach((card) => {
                const cardSearchText = normalize(card.dataset.searchText || '');
                const cardFarmaciaId = String(card.dataset.farmaciaId || '').trim();
                const cardEstado = String(card.dataset.estado || '').trim();
                const cardDia = String(card.dataset.createdDay || '').trim();

                const matchesQuery = q === '' || cardSearchText.includes(q);
                const matchesFarmacia = farmaciaId === '' || cardFarmaciaId === farmaciaId;
                const matchesEstado = estado === '' || cardEstado === estado;
                const matchesDataInicio = dataInicio === '' || (cardDia !== '' && cardDia >= dataInicio);
                const matchesDataFim = dataFim === '' || (cardDia !== '' && cardDia <= dataFim);
                const visible = matchesQuery && matchesFarmacia && matchesEstado && matchesDataInicio && matchesDataFim;

                card.classList.toggle('hidden', !visible);
                if (visible) {
                    visibleCount += 1;
                }
            });

            if (reservationCountBadge) {
                reservationCountBadge.textContent = `${visibleCount} Pedidos`;
            }
            if (filteredEmptyState) {
                filteredEmptyState.classList.toggle('hidden', visibleCount > 0);
            }
            if (activeFiltersBadge) {
                activeFiltersBadge.classList.toggle('hidden', !hasAnyFilter);
            }
        };

        filterControls.forEach((control) => {
            const eventName = control === qInput ? 'input' : 'change';
            control.addEventListener(eventName, () => {
                applyReservationFilters();
                syncFilterQueryString();
            });
        });

        filtersForm.addEventListener('submit', (event) => {
            event.preventDefault();
            applyReservationFilters();
            syncFilterQueryString();
        });

        clearFiltersButton?.addEventListener('click', () => {
            if (qInput) qInput.value = '';
            if (farmaciaInput) farmaciaInput.value = '';
            if (estadoInput) estadoInput.value = '';
            if (dataInicioInput) dataInicioInput.value = '';
            if (dataFimInput) dataFimInput.value = '';

            applyReservationFilters();
            syncFilterQueryString();
        });

        applyReservationFilters();
        syncFilterQueryString();
    });
</script>
@endpush
