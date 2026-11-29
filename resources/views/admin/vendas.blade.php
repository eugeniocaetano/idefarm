@extends('layouts.admin')

@section('title', 'IdeFarm | Vendas')

@section('content')
@php
    $backUrl = url()->previous();
    $currentUrl = url()->current();
    $backUrl = $backUrl !== $currentUrl ? $backUrl : route('admin.dashboard');
    $totalReservas = (int) ($totais->total_reservas ?? 0);
    $totalItens = (int) ($totais->total_itens ?? 0);
    $totalVendas = (float) ($totais->total_vendas ?? 0);
    $cities = $salesByPharmacy->getCollection()
        ->map(fn ($row) => trim((string) ($row->pharmacy_city ?? '')))
        ->filter()
        ->unique()
        ->sort()
        ->values();
@endphp

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Administração</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Vendas</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Visão consolidada das vendas confirmadas.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ $backUrl }}"
               class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                Voltar
            </a>
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                Painel
            </a>
        </div>
    </div>

    <section class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Reservas confirmadas</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">{{ $totalReservas }}</h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Itens vendidos</p>
            <h3 class="mt-2 text-2xl font-bold text-emerald-600">{{ $totalItens }}</h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total vendido</p>
            <h3 class="mt-2 text-2xl font-bold text-brand-500">MZN {{ number_format($totalVendas, 2, ',', '.') }}</h3>
        </div>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Vendas por farmácia</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Comparativo de performance e faturamento.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-vendas">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar farmácia"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                </div>
                <select data-table-filter data-filter-key="city"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    <option value="">Cidade: todas</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city }}">{{ $city }}</option>
                    @endforeach
                </select>
                <select data-table-filter data-filter-key="tier"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    <option value="">Faturamento: todos</option>
                    <option value="alto">Alto (&gt;= 50.000 MZN)</option>
                    <option value="medio">Medio (10.000 a 49.999 MZN)</option>
                    <option value="baixo">Baixo (&lt; 10.000 MZN)</option>
                </select>
            </div>
        </div>

        @if ($salesByPharmacy->isEmpty())
            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Sem vendas registradas no período.</p>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm" id="tabela-vendas">
                    <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                        <tr>
                            <th class="px-3 py-3">Farmácia</th>
                            <th class="px-3 py-3">Cidade</th>
                            <th class="px-3 py-3">Reservas</th>
                            <th class="px-3 py-3">Itens vendidos</th>
                            <th class="px-3 py-3">Total vendido</th>
                            <th class="px-3 py-3 text-right">Ação</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($salesByPharmacy as $row)
                            @php
                                $city = trim((string) ($row->pharmacy_city ?? ''));
                                $totalRow = (float) $row->total_vendas;
                                $tier = $totalRow >= 50000 ? 'alto' : ($totalRow >= 10000 ? 'medio' : 'baixo');
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60"
                                data-search-text="{{ strtolower(trim(($row->pharmacy_name ?? '').' '.$city)) }}"
                                data-city="{{ $city }}"
                                data-tier="{{ $tier }}">
                                <td class="px-3 py-3 font-semibold">
                                    <a href="{{ route('admin.pharmacies.show', $row->farmacia_id) }}" class="text-brand-500 hover:underline">
                                        {{ $row->pharmacy_name }}
                                    </a>
                                </td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300">{{ $city !== '' ? $city : '-' }}</td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300">{{ (int) $row->total_reservas }}</td>
                                <td class="px-3 py-3 text-gray-600 dark:text-gray-300">{{ (int) $row->total_itens }}</td>
                                <td class="px-3 py-3 font-semibold text-gray-800 dark:text-white">MZN {{ number_format((float) $row->total_vendas, 2, ',', '.') }}</td>
                                <td class="px-3 py-3 text-right">
                                    <a href="{{ route('admin.pharmacies.show', $row->farmacia_id) }}"
                                       class="inline-flex items-center justify-center rounded-md border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                        Ver detalhes
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Mostrando
                <span class="font-semibold text-gray-800 dark:text-white">{{ $salesByPharmacy->firstItem() ?? 0 }}</span>
                até
                <span class="font-semibold text-gray-800 dark:text-white">{{ $salesByPharmacy->lastItem() ?? 0 }}</span>
                de
                <span class="font-semibold text-gray-800 dark:text-white">{{ $salesByPharmacy->total() }}</span>
                registros
            </p>
            {{ $salesByPharmacy->links('vendor.pagination.idefarm-pt') }}
        </div>
    </section>
</div>
@endsection
