@extends('layouts.admin')

@section('title', 'IdeFarm | Auditoria')

@section('content')
@php
    $backUrl = url()->previous();
    $currentUrl = url()->current();
    $backUrl = $backUrl !== $currentUrl ? $backUrl : route('admin.dashboard');
    $totalAuditorias = (int) ($historicoEstados->total() ?? 0);
    $exibidos = (int) ($historicoEstados->count() ?? 0);
    $ultimaAuditoria = $historicoEstados->first();
@endphp

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Administração</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Auditoria</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Acompanhe alterações de estado das farmácias.</p>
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
            <p class="text-sm text-gray-500 dark:text-gray-400">Registros totais</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">{{ $totalAuditorias }}</h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Exibidos agora</p>
            <h3 class="mt-2 text-2xl font-bold text-brand-500">{{ $exibidos }}</h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Última atualização</p>
            <h3 class="mt-2 text-lg font-bold text-gray-800 dark:text-white">
                {{ $ultimaAuditoria?->created_at?->format('d/m/Y H:i') ?? 'N/A' }}
            </h3>
        </div>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Histórico de alterações</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Todas as mudanças de estado registradas pelas ações administrativas.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-auditoria">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar farmácia ou admin"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                </div>
                <select data-table-filter data-filter-key="status"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200">
                    <option value="">Todos os estados</option>
                    <option value="aprovada">Aprovada</option>
                    <option value="pendente">Pendente</option>
                    <option value="bloqueada">Bloqueada</option>
                </select>
            </div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm" id="tabela-auditoria">
                <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-3">Farmácia</th>
                        <th class="px-3 py-3">Administrador</th>
                        <th class="px-3 py-3">Estado anterior</th>
                        <th class="px-3 py-3">Estado novo</th>
                        <th class="px-3 py-3">Motivo</th>
                        <th class="px-3 py-3">Data</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($historicoEstados as $auditoria)
                    @php
                        $estadoAnterior = $auditoria->estado_anterior ?: '-';
                        $estadoNovo = $auditoria->estado_novo ?: '-';
                        $motivo = $auditoria->motivo ?: 'Sem motivo';
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60" data-status="{{ strtolower((string) $estadoNovo) }}">
                        <td class="px-3 py-3 font-semibold">
                            {{ $auditoria->farmacia?->nome ?: 'Farmácia' }}
                        </td>
                        <td class="px-3 py-3 text-gray-600 dark:text-gray-300">
                            {{ $auditoria->administrador?->name ?: 'Admin' }}
                        </td>
                        <td class="px-3 py-3 text-gray-600 dark:text-gray-300">{{ ucfirst($estadoAnterior) }}</td>
                        <td class="px-3 py-3 text-gray-600 dark:text-gray-300">{{ ucfirst($estadoNovo) }}</td>
                        <td class="px-3 py-3 text-gray-600 dark:text-gray-300">{{ $motivo }}</td>
                        <td class="px-3 py-3 text-gray-600 dark:text-gray-300">
                            {{ $auditoria->created_at?->format('d/m/Y H:i') ?? 'N/A' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                            Nenhuma alteração registrada.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Mostrando
                <span class="font-semibold text-gray-800 dark:text-white">{{ $historicoEstados->firstItem() ?? 0 }}</span>
                até
                <span class="font-semibold text-gray-800 dark:text-white">{{ $historicoEstados->lastItem() ?? 0 }}</span>
                de
                <span class="font-semibold text-gray-800 dark:text-white">{{ $historicoEstados->total() }}</span>
                registros
            </p>
            {{ $historicoEstados->links('vendor.pagination.idefarm-pt') }}
        </div>
    </section>
</div>
@endsection
