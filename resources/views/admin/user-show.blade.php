@extends('layouts.admin')

@section('title', 'IdeFarm | Usuário')

@section('content')
@php
    $backUrl = url()->previous();
    $currentUrl = url()->current();
    $backUrl = $backUrl !== $currentUrl ? $backUrl : route('admin.usuarios');

    $statusAtivo = (bool) ($user->is_active ?? true);
@endphp

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Administração</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $user->name }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $perfil }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ $backUrl }}"
               class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                Voltar
            </a>
            <a href="{{ route('admin.usuarios') }}"
               class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                Ver lista
            </a>
        </div>
    </div>

    <section class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Perfil</p>
            <h3 class="mt-2 text-xl font-bold text-gray-800 dark:text-white">{{ $perfil }}</h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Estado da conta</p>
            <h3 class="mt-2 text-xl font-bold {{ $statusAtivo ? 'text-emerald-600' : 'text-red-600' }}">
                {{ $statusAtivo ? 'Ativa' : 'Inativa' }}
            </h3>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm text-gray-500 dark:text-gray-400">Cadastro</p>
            <h3 class="mt-2 text-xl font-bold text-gray-800 dark:text-white">{{ $user->created_at?->format('d/m/Y H:i') ?: 'N/A' }}</h3>
        </div>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Informações gerais</h2>
        <div class="mt-4 grid gap-4 text-sm md:grid-cols-2">
            <div class="space-y-2 text-gray-700 dark:text-gray-300">
                <p><strong>Nome:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Telefone:</strong> {{ $user->phone ?: 'N/A' }}</p>
            </div>
            <div class="space-y-2 text-gray-700 dark:text-gray-300">
                <p><strong>Endereço:</strong> {{ $user->address ?: 'N/A' }}</p>
                <p><strong>Última atualização:</strong> {{ $user->updated_at?->format('d/m/Y H:i') ?: 'N/A' }}</p>
            </div>
        </div>
    </section>

    @if ($papelNormalizado === 'admin')
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Permissões administrativas</h2>
            @php
                $permissoes = is_array($user->permissions) ? $user->permissions : [];
            @endphp
            @if (empty($permissoes))
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Sem permissões específicas. Usa permissões padrão de administrador.</p>
            @else
                <ul class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                    @foreach ($permissoes as $permissao)
                        <li class="rounded-lg border border-gray-200 px-3 py-2 text-gray-700 dark:border-gray-800 dark:text-gray-300">
                            {{ $permissao }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    @if ($farmaciaPrincipal)
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Farmácia principal do usuário</h2>
            <div class="mt-4 grid gap-4 text-sm md:grid-cols-2">
                <div class="space-y-2 text-gray-700 dark:text-gray-300">
                    <p><strong>Nome:</strong> {{ $farmaciaPrincipal->nome }}</p>
                    <p><strong>Licença:</strong> {{ $farmaciaPrincipal->numero_licenca ?: $farmaciaPrincipal->cnpj ?: 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $farmaciaPrincipal->email ?: 'N/A' }}</p>
                    <p><strong>Telefone:</strong> {{ $farmaciaPrincipal->phone ?: 'N/A' }}</p>
                    <p><strong>Estado:</strong> {{ ucfirst((string) ($farmaciaPrincipal->estado ?: 'N/A')) }}</p>
                </div>
                <div class="space-y-2 text-gray-700 dark:text-gray-300">
                    <p><strong>Endereço:</strong> {{ $farmaciaPrincipal->endereco ?: $farmaciaPrincipal->address ?: 'N/A' }}</p>
                    <p><strong>Cidade:</strong> {{ $farmaciaPrincipal->cidade ?: 'N/A' }}</p>
                    <p><strong>Província:</strong> {{ $farmaciaPrincipal->provincia ?: 'N/A' }}</p>
                    <p><strong>Horário:</strong> {{ $farmaciaPrincipal->horario_funcionamento ?: 'N/A' }}</p>
                    <p><strong>Localização:</strong> {{ $farmaciaPrincipal->latitude && $farmaciaPrincipal->longitude ? $farmaciaPrincipal->latitude.', '.$farmaciaPrincipal->longitude : 'N/A' }}</p>
                </div>
            </div>

            <div class="mt-4 grid gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-gray-200 p-4 shadow-theme-xs dark:border-gray-800">
                    <small class="text-gray-500 dark:text-gray-400">Reservas vendidas</small>
                    <h3 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ (int) ($resumoFarmacia->total_reservas ?? 0) }}</h3>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 shadow-theme-xs dark:border-gray-800">
                    <small class="text-gray-500 dark:text-gray-400">Itens vendidos</small>
                    <h3 class="mt-1 text-2xl font-bold text-emerald-600">{{ (int) ($resumoFarmacia->total_itens ?? 0) }}</h3>
                </div>
                <div class="rounded-xl border border-gray-200 p-4 shadow-theme-xs dark:border-gray-800">
                    <small class="text-gray-500 dark:text-gray-400">Total vendido</small>
                    <h3 class="mt-1 text-2xl font-bold text-brand-500">MZN {{ number_format((float) ($resumoFarmacia->total_vendas ?? 0), 2, ',', '.') }}</h3>
                </div>
            </div>
        </section>
    @endif

    @if ($farmaciasComoGestor->isNotEmpty())
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Farmácias relacionadas como gestor</h2>
            <ul class="mt-4 grid gap-2 text-sm md:grid-cols-2">
                @foreach ($farmaciasComoGestor as $farmaciaGestao)
                    <li class="rounded-lg border border-gray-200 px-3 py-2 text-gray-700 dark:border-gray-800 dark:text-gray-300">
                        <strong>{{ $farmaciaGestao->nome }}</strong>
                        <span class="text-gray-500 dark:text-gray-400">({{ $farmaciaGestao->cidade ?: 'Cidade N/A' }})</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
        <div class="space-y-3">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Histórico de reservas do paciente</h2>
            <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="admin-user-patient-reservations-table">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar reserva ou farmácia"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                </div>
                <select data-table-filter data-filter-key="status"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    <option value="">Todos os estados</option>
                    <option value="pendente">Pendente</option>
                    <option value="confirmada">Confirmada</option>
                    <option value="levantada">Levantada</option>
                    <option value="cancelada">Cancelada</option>
                </select>
            </div>
        </div>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <div class="rounded-xl border border-gray-200 p-4 shadow-theme-xs dark:border-gray-800">
                <small class="text-gray-500 dark:text-gray-400">Total de reservas</small>
                <h3 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ (int) ($resumoPaciente->total_reservas ?? 0) }}</h3>
            </div>
            <div class="rounded-xl border border-gray-200 p-4 shadow-theme-xs dark:border-gray-800">
                <small class="text-gray-500 dark:text-gray-400">Reservas levantadas</small>
                <h3 class="mt-1 text-2xl font-bold text-emerald-600">{{ (int) ($resumoPaciente->total_levantadas ?? 0) }}</h3>
            </div>
        </div>

        @if ($reservasRecentesPaciente->isEmpty())
            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Sem reservas como paciente.</p>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm" id="admin-user-patient-reservations-table">
                    <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                        <tr>
                            <th class="px-3 py-2">Reserva</th>
                            <th class="px-3 py-2">Farmácia</th>
                            <th class="px-3 py-2">Estado</th>
                            <th class="px-3 py-2">Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($reservasRecentesPaciente as $reservaPaciente)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60" data-status="{{ strtolower((string) $reservaPaciente->estado) }}">
                                <td class="px-3 py-2 text-gray-700 dark:text-gray-200">#{{ $reservaPaciente->farmacia_reserva_id ?: $reservaPaciente->id }}</td>
                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300">{{ $reservaPaciente->farmacia?->nome ?: 'N/A' }}</td>
                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300">{{ ucfirst((string) $reservaPaciente->estado) }}</td>
                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300">{{ $reservaPaciente->criado_em?->format('d/m/Y H:i') ?: 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($farmaciaPrincipal)
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="space-y-3">
                <h2 class="text-lg font-bold text-gray-800 dark:text-white">Últimas reservas da farmácia</h2>
                <div class="flex flex-wrap items-center gap-2" data-admin-table-filter data-table-id="admin-user-pharmacy-reservations-table">
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               data-table-search
                               placeholder="Pesquisar reserva ou paciente"
                               class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                    </div>
                    <select data-table-filter data-filter-key="status"
                            class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-brand-500 focus:outline-none dark:border-gray-800 dark:bg-gray-900 dark:text-white">
                        <option value="">Todos os estados</option>
                        <option value="pendente">Pendente</option>
                        <option value="confirmada">Confirmada</option>
                        <option value="levantada">Levantada</option>
                        <option value="cancelada">Cancelada</option>
                    </select>
                </div>
            </div>
            @if ($reservasRecentesFarmacia->isEmpty())
                <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">Sem reservas recebidas para esta farmácia.</p>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-sm" id="admin-user-pharmacy-reservations-table">
                        <thead class="bg-gray-50 text-left text-gray-600 dark:bg-gray-800/60 dark:text-gray-300">
                            <tr>
                                <th class="px-3 py-2">Reserva</th>
                                <th class="px-3 py-2">Paciente</th>
                                <th class="px-3 py-2">Estado</th>
                                <th class="px-3 py-2">Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach ($reservasRecentesFarmacia as $reservaFarmacia)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/60" data-status="{{ strtolower((string) $reservaFarmacia->estado) }}">
                                    <td class="px-3 py-2 text-gray-700 dark:text-gray-200">#{{ $reservaFarmacia->farmacia_reserva_id ?: $reservaFarmacia->id }}</td>
                                    <td class="px-3 py-2 text-gray-600 dark:text-gray-300">{{ $reservaFarmacia->paciente?->name ?: 'N/A' }}</td>
                                    <td class="px-3 py-2 text-gray-600 dark:text-gray-300">{{ ucfirst((string) $reservaFarmacia->estado) }}</td>
                                    <td class="px-3 py-2 text-gray-600 dark:text-gray-300">{{ $reservaFarmacia->criado_em?->format('d/m/Y H:i') ?: 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif
</div>
@endsection
