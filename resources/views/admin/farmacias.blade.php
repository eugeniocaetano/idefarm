@extends('layouts.admin')

@section('title', 'IdeFarm | Farmácias')

@section('content')
@php
    $backUrl = url()->previous();
    $currentUrl = url()->current();
    $backUrl = $backUrl !== $currentUrl ? $backUrl : route('admin.dashboard');
@endphp

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Administração</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Farmácias</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Gestão de cadastros e estados das farmácias.</p>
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

    <section class="grid gap-4 md:grid-cols-4">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total cadastradas</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">{{ (int) ($stats['pharmacies_total'] ?? 0) }}</h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Aprovadas</p>
            <h3 class="mt-2 text-2xl font-bold text-emerald-600">{{ $farmaciasAprovadas }}</h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Pendentes</p>
            <h3 class="mt-2 text-2xl font-bold text-amber-600">{{ (int) ($stats['pharmacies_pending'] ?? 0) }}</h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Bloqueadas</p>
            <h3 class="mt-2 text-2xl font-bold text-red-600">{{ (int) ($stats['pharmacies_blocked'] ?? 0) }}</h3>
        </div>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Farmácias cadastradas</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">Filtre por nome, gestor ou localização.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="tabela-farmacias">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar farmácia"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-300 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <select data-table-filter data-filter-key="status"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-300 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Todos os estados</option>
                    <option value="aprovada">Aprovada</option>
                    <option value="pendente">Pendente</option>
                    <option value="bloqueada">Bloqueada</option>
                </select>
            </div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm" id="tabela-farmacias">
                <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                    <tr>
                        <th class="px-3 py-3">Nome</th>
                        <th class="px-3 py-3">Localização</th>
                        <th class="px-3 py-3">Gestor</th>
                        <th class="px-3 py-3">Cadastro</th>
                        <th class="px-3 py-3">Estado</th>
                        <th class="px-3 py-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @foreach ($pharmacies as $pharmacy)
                    @php
                        $estado = strtolower((string) $pharmacy->estado);
                        $cadastroRaw = $pharmacy->criado_em ?? $pharmacy->created_at;
                        $cadastroFormatado = 'N/A';

                        if ($cadastroRaw instanceof \Carbon\CarbonInterface) {
                            $cadastroFormatado = $cadastroRaw->format('d/m/Y');
                        } elseif (is_string($cadastroRaw) && trim($cadastroRaw) !== '') {
                            try {
                                $cadastroFormatado = \Illuminate\Support\Carbon::parse($cadastroRaw)->format('d/m/Y');
                            } catch (\Throwable $e) {
                                $cadastroFormatado = 'N/A';
                            }
                        }
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60" data-status="{{ $estado }}">
                        <td class="px-3 py-3 font-semibold">
                            <a href="{{ route('admin.pharmacies.show', $pharmacy) }}" class="text-brand-500 hover:underline">
                                {{ $pharmacy->nome }}
                            </a>
                        </td>
                        <td class="px-3 py-3 text-gray-600 dark:text-gray-300">
                            {{ $pharmacy->cidade ?: 'N/A' }}@if (!empty($pharmacy->provincia)), {{ $pharmacy->provincia }}@endif
                        </td>
                        <td class="px-3 py-3 text-gray-600 dark:text-gray-300">{{ $pharmacy->user->name ?: 'N/A' }}</td>
                        <td class="px-3 py-3 text-gray-600 dark:text-gray-300">{{ $cadastroFormatado }}</td>
                        <td class="px-3 py-3">
                            @if ($estado === 'aprovada')
                                <span class="inline-block rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">Aprovada</span>
                            @elseif ($estado === 'bloqueada')
                                <span class="inline-block rounded-full bg-red-100 px-2 py-1 text-xs font-semibold text-red-700 dark:bg-red-500/15 dark:text-red-300">Bloqueada</span>
                            @else
                                <span class="inline-block rounded-full bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-800 dark:bg-amber-500/15 dark:text-amber-300">Pendente</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 text-right">
                            @if ($estado === 'pendente')
                                <div class="flex flex-wrap justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.pharmacies.approve', $pharmacy) }}" class="js-ajax-crud-form">
                                        @csrf
                                        <button type="submit"
                                                class="rounded-md bg-brand-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-600">
                                            Aprovar
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.pharmacies.reject', $pharmacy) }}" class="flex items-center gap-1 js-ajax-crud-form">
                                        @csrf
                                        <input type="text" name="motivo" required placeholder="Motivo"
                                               class="w-28 rounded-md border border-gray-200 bg-white px-2 py-1 text-xs text-gray-700 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                        <button type="submit"
                                                class="rounded-md border border-red-500 px-2 py-1 text-xs font-semibold text-red-600 hover:bg-red-500 hover:text-white">
                                            Rejeitar
                                        </button>
                                    </form>
                                </div>
                            @elseif ($estado === 'aprovada')
                                <form method="POST" action="{{ route('admin.pharmacies.block', $pharmacy) }}" class="flex items-center justify-end gap-1 js-ajax-crud-form">
                                    @csrf
                                    <input type="text" name="motivo" placeholder="Motivo"
                                           class="w-32 rounded-md border border-gray-200 bg-white px-2 py-1 text-xs text-gray-700 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                                    <button type="submit"
                                            class="rounded-md border border-red-500 px-2 py-1 text-xs font-semibold text-red-600 hover:bg-red-500 hover:text-white">
                                        Bloquear
                                    </button>
                                </form>
                            @elseif ($estado === 'bloqueada')
                                <form method="POST" action="{{ route('admin.pharmacies.unblock', $pharmacy) }}" class="js-ajax-crud-form">
                                    @csrf
                                    <button type="submit"
                                            class="rounded-md border border-emerald-600 px-3 py-1.5 text-xs font-semibold text-emerald-600 hover:bg-emerald-600 hover:text-white">
                                        Desbloquear
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Mostrando
                <span class="font-semibold text-gray-800 dark:text-white">{{ $pharmacies->firstItem() ?? 0 }}</span>
                até
                <span class="font-semibold text-gray-800 dark:text-white">{{ $pharmacies->lastItem() ?? 0 }}</span>
                de
                <span class="font-semibold text-gray-800 dark:text-white">{{ $pharmacies->total() }}</span>
                registros
            </p>
            {{ $pharmacies->links('vendor.pagination.idefarm-pt') }}
        </div>
    </section>
</div>
@endsection
