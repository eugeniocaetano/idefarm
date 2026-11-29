@extends('layouts.admin')

@section('title', 'IdeFarm | Gestão de Repasses')

@section('content')
@php
    $farmaciasPendentes = $eligible->getCollection()
        ->map(fn ($item) => trim((string) ($item->farmacia?->nome ?? '')))
        ->filter()
        ->unique()
        ->sort()
        ->values();
    $farmaciasHistorico = $payouts->getCollection()
        ->map(fn ($item) => trim((string) ($item->farmacia?->nome ?? '')))
        ->filter()
        ->unique()
        ->sort()
        ->values();
@endphp
<div class="min-w-0 space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Financeiro</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Gestão de Repasses</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Autorize o envio do dinheiro após a confirmação do levantamento.</p>
        </div>
        <a href="{{ route('admin.split') }}"
           class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
            Ver Split de Pagamento
        </a>
    </div>

    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Repasses pendentes</h2>
                <p class="text-xs text-gray-500 dark:text-gray-400">Taxa aplicada: {{ number_format($feePercent, 2, ',', '.') }}% (mín. MZN {{ number_format($feeMin, 2, ',', '.') }})</p>
            </div>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-repasses-pendentes">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar reserva ou farmácia"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <select data-table-filter data-filter-key="pharmacy"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Farmacia: todas</option>
                    @foreach ($farmaciasPendentes as $farmaciaNome)
                        <option value="{{ $farmaciaNome }}">{{ $farmaciaNome }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm" id="tabela-repasses-pendentes">
                <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-3">Reserva</th>
                        <th class="px-3 py-3">Farmácia</th>
                        <th class="px-3 py-3">Total</th>
                        <th class="px-3 py-3">Comissão</th>
                        <th class="px-3 py-3">Repasse</th>
                        <th class="px-3 py-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse ($eligible as $reserva)
                        @php
                            $nomeFarmacia = trim((string) ($reserva->farmacia?->nome ?? 'Farmácia'));
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60"
                            data-search-text="{{ strtolower(trim(($reserva->farmacia_reserva_id ?: $reserva->id).' '.$nomeFarmacia)) }}"
                            data-pharmacy="{{ $nomeFarmacia }}"
                            data-filter-date="{{ optional($reserva->atualizado_em ?: $reserva->criado_em)->format('Y-m-d H:i:s') }}">
                            <td class="px-3 py-3">#{{ $reserva->farmacia_reserva_id ?: $reserva->id }}</td>
                            <td class="px-3 py-3">{{ $nomeFarmacia }}</td>
                            <td class="px-3 py-3 font-semibold text-gray-800 dark:text-white">MZN {{ number_format((float) $reserva->total_bruto, 2, ',', '.') }}</td>
                            <td class="px-3 py-3 text-brand-500">MZN {{ number_format((float) $reserva->taxa_plataforma, 2, ',', '.') }}</td>
                            <td class="px-3 py-3 text-emerald-600">MZN {{ number_format((float) $reserva->total_liquido, 2, ',', '.') }}</td>
                            <td class="px-3 py-3 text-right">
                                <form method="POST" action="{{ route('admin.repasses.autorizar') }}" class="inline-flex flex-wrap items-center justify-end gap-2">
                                    @csrf
                                    <input type="hidden" name="reserva_id" value="{{ $reserva->id }}">
                                    <input type="text" name="observacao" placeholder="Observação" class="hidden 2xl:block h-9 w-40 rounded-md border border-gray-200 bg-white px-2 text-xs text-gray-700 dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                                    <button type="submit" class="rounded-md bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">
                                        Autorizar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                Nenhuma reserva pendente de repasse.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $eligible->links('vendor.pagination.idefarm-pt') }}
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Histórico de repasses</h2>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-repasses-historico">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar reserva ou farmácia"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <select data-table-filter data-filter-key="status"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Todos os status</option>
                    <option value="autorizado">Autorizado</option>
                    <option value="processando">Processando</option>
                    <option value="enviado">Enviado ao M-Pesa</option>
                    <option value="verificacao">Em verificação</option>
                    <option value="falhou">Falhou</option>
                    <option value="pago">Pago</option>
                </select>
                <select data-table-filter data-filter-key="pharmacy"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Farmacia: todas</option>
                    @foreach ($farmaciasHistorico as $farmaciaNome)
                        <option value="{{ $farmaciaNome }}">{{ $farmaciaNome }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm" id="tabela-repasses-historico">
                <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-3">Reserva</th>
                        <th class="px-3 py-3">Farmácia</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3">Repasse</th>
                        <th class="px-3 py-3">Autorizado por</th>
                        <th class="px-3 py-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach ($payouts as $payout)
                        @php
                            $nomeFarmacia = trim((string) ($payout->farmacia?->nome ?? 'Farmácia'));
                            $rowDate = $payout->pago_em ?: $payout->autorizado_em ?: $payout->created_at;
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60"
                            data-search-text="{{ strtolower(trim(($payout->reserva?->farmacia_reserva_id ?: $payout->reserva_id).' '.$nomeFarmacia.' '.($payout->status ?? ''))) }}"
                            data-pharmacy="{{ $nomeFarmacia }}"
                            data-status="{{ strtolower((string) $payout->status) }}"
                            data-filter-date="{{ optional($rowDate)->format('Y-m-d H:i:s') }}">
                            <td class="px-3 py-3">#{{ $payout->reserva?->farmacia_reserva_id ?: $payout->reserva_id }}</td>
                            <td class="px-3 py-3">{{ $nomeFarmacia }}</td>
                            <td class="px-3 py-3">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $payout->status === 'pago' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' }}">
                                    {{ ucfirst($payout->status) }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-emerald-600">
                                MZN {{ number_format((float) $payout->total_liquido, 2, ',', '.') }}
                                @if ($payout->mpesa_third_party_reference)
                                    <p class="mt-1 text-[11px] text-gray-400">Ref.: {{ $payout->mpesa_third_party_reference }}</p>
                                @endif
                                @if ($payout->erro)
                                    <p class="mt-1 max-w-xs text-[11px] text-rose-500">{{ $payout->erro }}</p>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-gray-500 dark:text-gray-400">{{ $payout->autorizadoPor?->name ?? ($payout->mpesa_transaction_id ? 'M-Pesa automático' : '-') }}</td>
                            <td class="px-3 py-3 text-right">
                                @if (in_array($payout->status, ['enviado', 'verificacao', 'processando'], true))
                                    <form method="POST" action="{{ route('admin.repasses.consultar', $payout) }}">
                                        @csrf
                                        <button type="submit" class="rounded-md border border-brand-500 px-3 py-1.5 text-xs font-semibold text-brand-600 hover:bg-brand-500 hover:text-white">
                                            Consultar M-Pesa
                                        </button>
                                    </form>
                                @elseif ($payout->status === 'autorizado')
                                    <form method="POST" action="{{ route('admin.repasses.pago', $payout) }}">
                                        @csrf
                                        <button type="submit" class="rounded-md border border-emerald-600 px-3 py-1.5 text-xs font-semibold text-emerald-600 hover:bg-emerald-600 hover:text-white">
                                            Marcar pago
                                        </button>
                                    </form>
                                @elseif ($payout->status === 'pago')
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Pago em {{ optional($payout->pago_em)->format('d/m/Y') }}</span>
                                @else
                                    <span class="text-xs text-rose-500">Verificar manualmente</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $payouts->links('vendor.pagination.idefarm-pt') }}
        </div>
    </section>
</div>
@endsection
