@extends('layouts.app')

@section('title', 'IdeFarm | Carrinho')
@section('hide_footer', '1')
@section('navbar_avatar_menu', '1')

@push('head')
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endpush

@section('content')
<div class="min-h-screen bg-slate-50 pb-20 text-slate-700">
    <header class="relative overflow-hidden rounded-b-[2.5rem] bg-[#0b2e5b] py-12 text-white shadow-xl">
        <div class="relative z-10 mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-6 md:flex-row md:items-center">
            <div>
                <span class="mb-2 block text-xs font-bold uppercase tracking-[0.28em] text-amber-300">Reserva inteligente</span>
                <h1 class="text-3xl font-black tracking-tight lg:text-4xl">Meu carrinho de <span class="text-amber-300">reservas</span></h1>
                <p class="mt-2 max-w-2xl text-sm text-blue-100">Adicione vários fármacos, escolha o que quer pagar agora e mantenha o restante no carrinho para outro momento.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ $query !== '' ? route('public.search', ['q' => $query]) : route('home') }}"
                   class="inline-flex items-center rounded-full border border-white/15 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                    Continuar pesquisando
                </a>
                <a href="{{ route('patient.dashboard') }}"
                   class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-5 py-3 text-sm font-bold text-amber-800 transition hover:bg-amber-100">
                    Ver reservas
                </a>
            </div>
        </div>
    </header>

    <main class="mx-auto mt-8 max-w-7xl px-6">
        @php
            $paidReservations = collect($paidReservations ?? []);
        @endphp

        @if ($cartItems->isEmpty())
            <section class="rounded-[2rem] border border-dashed border-slate-300 bg-white p-14 text-center shadow-sm">
                <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-slate-100 text-3xl text-slate-400">
                    <i class="bi bi-basket3"></i>
                </div>
                <h2 class="text-2xl font-black text-[#0b2e5b]">Seu carrinho está vazio</h2>
                <p class="mx-auto mt-2 max-w-xl text-sm text-slate-500">Quando encontrar medicamentos na busca, você poderá adicioná-los aqui para pagar só os itens que fizerem sentido agora.</p>
                <a href="{{ route('home') }}"
                   class="mt-6 inline-flex items-center rounded-full bg-amber-400 px-6 py-3 text-sm font-black text-[#0b2e5b] transition hover:bg-amber-300">
                    Procurar medicamentos
                </a>
            </section>
        @else
            <div class="grid gap-6 xl:grid-cols-[minmax(0,1.45fr)_360px]">
                <div class="space-y-4">
                    @foreach ($cartItems as $item)
                        <article class="cart-item rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm"
                                 data-cart-item-id="{{ $item['id'] }}"
                                 data-unit-price="{{ (float) ($item['preco_unitario'] ?? 0) }}"
                                 data-quantity="{{ (int) $item['quantidade'] }}"
                                 data-max-quantity="{{ max(1, (int) $item['estoque_disponivel']) }}"
                                 data-available="{{ $item['disponivel_para_checkout'] ? 1 : 0 }}"
                                 data-prescription="{{ $item['exige_receita'] ? 1 : 0 }}"
                                 data-pharmacy-id="{{ $item['farmacia_id'] }}">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                <div class="flex gap-4">
                                    <label class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center">
                                        <input type="checkbox"
                                               name="selected_items[]"
                                               value="{{ $item['id'] }}"
                                               form="cart-selection-form"
                                               @checked($item['selecionado'])
                                               @disabled(! $item['disponivel_para_checkout'])
                                               data-cart-select
                                               class="h-5 w-5 rounded border-slate-300 text-[#0b2e5b] focus:ring-[#0b2e5b]">
                                    </label>
                                    <div class="space-y-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.2em] text-slate-500">{{ $item['nome_farmacia'] }}</span>
                                            @if ($item['exige_receita'])
                                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.2em] text-amber-700">Entrada 30%</span>
                                            @endif
                                            @if (! $item['disponivel_para_checkout'])
                                                <span class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-bold uppercase tracking-[0.2em] text-red-700">Revisar item</span>
                                            @endif
                                        </div>
                                        <div>
                                            <h2 class="text-lg font-black text-[#0b2e5b]">{{ $item['nome_medicamento'] }}</h2>
                                            <p class="text-sm text-slate-500">Estoque disponível agora: {{ $item['estoque_disponivel'] }}</p>
                                        </div>
                                        @if ($item['mensagem_disponibilidade'])
                                            <p class="text-sm font-semibold text-red-600">{{ $item['mensagem_disponibilidade'] }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="w-full max-w-md space-y-3">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Preço unitário</p>
                                            <p class="mt-1 text-base font-black text-[#0b2e5b]">
                                                @if ($item['preco_unitario'] !== null)
                                                    MZN {{ number_format((float) $item['preco_unitario'], 2, ',', '.') }}
                                                @else
                                                    Indisponível
                                                @endif
                                            </p>
                                        </div>
                                        <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Subtotal</p>
                                            <p class="mt-1 text-base font-black text-[#0b2e5b]" data-item-subtotal>
                                                @if ($item['subtotal'] !== null)
                                                    MZN {{ number_format((float) $item['subtotal'], 2, ',', '.') }}
                                                @else
                                                    --
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                                        <form method="POST" action="{{ route('patient.cart.update', $item['id']) }}" class="js-ajax-crud-form cart-quantity-form flex flex-1 items-end gap-3">
                                            @csrf
                                            @method('PATCH')
                                            <div class="flex-1">
                                                <label class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Quantidade</label>
                                                <div class="mt-1 grid h-11 grid-cols-[44px_minmax(56px,1fr)_44px] overflow-hidden rounded-xl border border-slate-200 bg-white">
                                                    <button type="button"
                                                            data-quantity-decrement
                                                            class="flex items-center justify-center text-lg font-black text-[#0b2e5b] transition hover:bg-slate-100"
                                                            aria-label="Diminuir quantidade">
                                                        <i class="bi bi-dash"></i>
                                                    </button>
                                                    <input type="number"
                                                           name="quantidade"
                                                           min="1"
                                                           max="{{ max(1, (int) $item['estoque_disponivel']) }}"
                                                           value="{{ $item['quantidade'] }}"
                                                           data-quantity-input
                                                           class="h-full w-full border-0 text-center text-sm font-black text-slate-700 focus:outline-none focus:ring-0">
                                                    <button type="button"
                                                            data-quantity-increment
                                                            class="flex items-center justify-center text-lg font-black text-[#0b2e5b] transition hover:bg-slate-100"
                                                            aria-label="Aumentar quantidade">
                                                        <i class="bi bi-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <input type="hidden" name="selecionado" value="{{ $item['selecionado'] ? 1 : 0 }}">
                                            <p class="hidden text-xs font-bold text-slate-500 sm:block" data-quantity-status>Atualizado</p>
                                        </form>

                                        <form method="POST" action="{{ route('patient.cart.remove', $item['id']) }}" class="js-ajax-crud-form cart-remove-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="h-11 rounded-xl border border-red-200 px-4 text-sm font-bold text-red-600 transition hover:bg-red-50">
                                                Remover
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <aside class="h-fit rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm xl:sticky xl:top-24">
                    <p class="text-xs font-bold uppercase tracking-[0.24em] text-slate-400">Resumo selecionado</p>
                    <h2 class="mt-2 text-2xl font-black text-[#0b2e5b]">O que será pago agora</h2>
                    <div class="mt-5 space-y-3">
                        <div class="rounded-2xl bg-slate-50 px-4 py-3">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Itens</p>
                            <p class="mt-1 text-xl font-black text-[#0b2e5b]" data-summary-items>{{ $selectedSummary['selected_items_count'] }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 px-4 py-3">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Farmácias</p>
                            <p class="mt-1 text-xl font-black text-[#0b2e5b]" data-summary-pharmacies>{{ $selectedSummary['selected_pharmacies_count'] }}</p>
                        </div>
                        <div class="rounded-2xl bg-amber-50 px-4 py-3">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-700">Total reservado</p>
                            <p class="mt-1 text-xl font-black text-amber-900" data-summary-total>MZN {{ number_format((float) $selectedSummary['selected_total'], 2, ',', '.') }}</p>
                        </div>
                        <div class="rounded-2xl bg-[#0b2e5b] px-4 py-4 text-white">
                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-blue-100">Pagamento agora</p>
                            <p class="mt-1 text-2xl font-black" data-summary-entry>MZN {{ number_format((float) $selectedSummary['selected_entry_total'], 2, ',', '.') }}</p>
                            <p class="mt-2 text-xs text-blue-100">Itens com receita cobram apenas a entrada no checkout.</p>
                        </div>
                    </div>

                    <form id="cart-selection-form" method="POST" action="{{ route('patient.cart.prepare_checkout') }}" class="mt-6">
                        @csrf
                        <button type="submit"
                                data-checkout-button
                                class="w-full rounded-2xl bg-[#0b2e5b] px-5 py-4 text-sm font-black text-white transition hover:bg-[#133a6c]">
                            Continuar para pagamento
                        </button>
                    </form>

                    <p class="mt-3 text-xs text-slate-500">A seleção usada no checkout é a que estiver marcada na lista.</p>
                </aside>
            </div>
        @endif

        @if ($paidReservations->isNotEmpty())
            <section class="mt-8 rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.24em] text-slate-400">Compras anteriores</p>
                        <h2 class="mt-2 text-2xl font-black text-[#0b2e5b]">Pagar novamente</h2>
                    </div>
                    <p class="max-w-xl text-sm text-slate-500">Reaproveite produtos já pagos antes. Eles voltam para o carrinho como uma nova compra, sujeitos ao estoque atual.</p>
                </div>

                <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($paidReservations as $reservation)
                        @php
                            $reservationTotal = $reservation->itens->sum(fn ($reservationItem) => (float) $reservationItem->preco * (int) $reservationItem->quantidade);
                            $medicineNames = $reservation->itens
                                ->map(fn ($reservationItem) => (string) ($reservationItem->medicamento?->nome ?: $reservationItem->medicamento?->name ?: 'Medicamento'))
                                ->filter()
                                ->values();
                        @endphp
                        <article class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Reserva #{{ $reservation->farmacia_reserva_id ?: $reservation->id }}</p>
                                    <h3 class="mt-1 line-clamp-1 text-base font-black text-[#0b2e5b]">{{ $reservation->farmacia?->nome ?? 'Farmácia' }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ optional($reservation->criado_em)->format('d/m/Y H:i') }}</p>
                                </div>
                                <span class="rounded-full bg-green-100 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.14em] text-green-700">Pago</span>
                            </div>

                            <ul class="mt-4 space-y-2 text-sm text-slate-600">
                                @foreach ($medicineNames->take(3) as $medicineName)
                                    <li class="flex items-center gap-2">
                                        <i class="bi bi-capsule text-amber-600"></i>
                                        <span class="truncate">{{ $medicineName }}</span>
                                    </li>
                                @endforeach
                                @if ($medicineNames->count() > 3)
                                    <li class="text-xs font-bold text-slate-400">+{{ $medicineNames->count() - 3 }} item(ns)</li>
                                @endif
                            </ul>

                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-200 pt-4">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Total anterior</p>
                                    <p class="font-black text-[#0b2e5b]">MZN {{ number_format((float) $reservationTotal, 2, ',', '.') }}</p>
                                </div>
                                <form method="POST" action="{{ route('patient.reservations.reorder', $reservation) }}">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-xl bg-[#0b2e5b] px-3 py-2 text-xs font-black text-white transition hover:bg-[#133a6c]">
                                        <i class="bi bi-arrow-repeat"></i>
                                        Reaproveitar
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const money = new Intl.NumberFormat('pt-MZ', {
            style: 'currency',
            currency: 'MZN',
            minimumFractionDigits: 2,
        });
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const rows = () => Array.from(document.querySelectorAll('.cart-item'));
        const summaryItems = document.querySelector('[data-summary-items]');
        const summaryPharmacies = document.querySelector('[data-summary-pharmacies]');
        const summaryTotal = document.querySelector('[data-summary-total]');
        const summaryEntry = document.querySelector('[data-summary-entry]');
        const checkoutButton = document.querySelector('[data-checkout-button]');

        const formatMoney = (value) => money.format(Number(value || 0)).replace('MTn', 'MZN');

        const rowQuantity = (row) => {
            const input = row.querySelector('[data-quantity-input]');
            return Math.max(1, Number.parseInt(input?.value || row.dataset.quantity || '1', 10) || 1);
        };

        const recalculate = () => {
            let selectedItems = 0;
            let selectedTotal = 0;
            let selectedEntry = 0;
            const pharmacies = new Set();

            rows().forEach((row) => {
                const quantity = rowQuantity(row);
                const unitPrice = Number(row.dataset.unitPrice || 0);
                const subtotal = unitPrice * quantity;
                const subtotalEl = row.querySelector('[data-item-subtotal]');
                const checkbox = row.querySelector('[data-cart-select]');
                const available = row.dataset.available === '1';
                const prescription = row.dataset.prescription === '1';

                row.dataset.quantity = String(quantity);
                if (subtotalEl) {
                    subtotalEl.textContent = unitPrice > 0 ? formatMoney(subtotal) : '--';
                }

                if (checkbox?.checked && available) {
                    selectedItems += 1;
                    selectedTotal += subtotal;
                    selectedEntry += prescription ? subtotal * 0.30 : subtotal;
                    pharmacies.add(row.dataset.pharmacyId || '');
                }
            });

            if (summaryItems) summaryItems.textContent = String(selectedItems);
            if (summaryPharmacies) summaryPharmacies.textContent = String(Array.from(pharmacies).filter(Boolean).length);
            if (summaryTotal) summaryTotal.textContent = formatMoney(selectedTotal);
            if (summaryEntry) summaryEntry.textContent = formatMoney(selectedEntry);
            if (checkoutButton) {
                checkoutButton.disabled = selectedItems === 0;
                checkoutButton.classList.toggle('opacity-60', selectedItems === 0);
                checkoutButton.classList.toggle('cursor-not-allowed', selectedItems === 0);
            }
        };

        const persistQuantity = async (row) => {
            const form = row.querySelector('.cart-quantity-form');
            const status = row.querySelector('[data-quantity-status]');
            if (!form) return;

            if (status) {
                status.textContent = 'A guardar...';
                status.classList.remove('text-red-600');
                status.classList.add('text-slate-500');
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
                        || 'Nao foi possivel atualizar.';
                    throw new Error(message);
                }
                if (status) status.textContent = 'Atualizado';
            } catch (error) {
                if (status) {
                    status.textContent = error?.message || 'Nao foi possivel atualizar.';
                    status.classList.remove('text-slate-500');
                    status.classList.add('text-red-600');
                }
            }
        };

        const setQuantity = (row, nextQuantity) => {
            const input = row.querySelector('[data-quantity-input]');
            if (!input) return;
            const min = Number(input.min || 1);
            const max = Number(input.max || row.dataset.maxQuantity || 999);
            const quantity = Math.min(Math.max(Number(nextQuantity) || min, min), max);
            input.value = String(quantity);
            const selected = row.querySelector('[data-cart-select]')?.checked ? '1' : '0';
            const hiddenSelected = row.querySelector('input[name="selecionado"]');
            if (hiddenSelected) hiddenSelected.value = selected;
            recalculate();
            persistQuantity(row);
        };

        rows().forEach((row) => {
            const input = row.querySelector('[data-quantity-input]');
            row.querySelector('[data-quantity-decrement]')?.addEventListener('click', () => {
                setQuantity(row, rowQuantity(row) - 1);
            });
            row.querySelector('[data-quantity-increment]')?.addEventListener('click', () => {
                setQuantity(row, rowQuantity(row) + 1);
            });
            input?.addEventListener('change', () => setQuantity(row, input.value));
            row.querySelector('[data-cart-select]')?.addEventListener('change', () => {
                const hiddenSelected = row.querySelector('input[name="selecionado"]');
                if (hiddenSelected) hiddenSelected.value = row.querySelector('[data-cart-select]')?.checked ? '1' : '0';
                recalculate();
            });
            row.querySelector('.cart-quantity-form')?.addEventListener('submit', (event) => {
                event.preventDefault();
                setQuantity(row, rowQuantity(row));
            });
            row.querySelector('.cart-remove-form')?.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (!confirm('Remover este item do carrinho?')) return;
                const form = event.currentTarget;
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: new FormData(form),
                });
                if (response.ok) {
                    row.remove();
                    recalculate();
                    if (rows().length === 0) window.location.reload();
                } else {
                    window.location.reload();
                }
            });
        });

        recalculate();
    })();
</script>
@endpush
