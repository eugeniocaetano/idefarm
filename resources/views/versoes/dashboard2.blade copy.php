@extends('layouts.app')

@section('title', 'IdeFarm | Painel Administrativo')
@section('navbar_avatar_menu', '1')
@section('hide_footer', '1')

@section('content')
@php
    $painelCompacto = !empty($adminSettings['painel_compacto']);
@endphp
<section class="painel-dashboard">
    <div class="painel-hero" data-aos="fade-up">
        <p class="painel-hero-kicker">Administração</p>
        <h1 class="painel-hero-title">Painel Administrativo</h1>
        <p class="painel-hero-subtitle">Controle operacional, aprovações e monitoramento da plataforma.</p>
    </div>

    <div class="grid md:grid-cols-3 gap-4" data-aos="fade-up">
        <a href="{{ route('admin.saude') }}" class="painel-card p-5 hover:bg-gray-50 transition">
            <p class="text-xs font-semibold uppercase tracking-wide text-ideBlue">Governança</p>
            <h2 class="text-lg font-bold text-ideBlueDark mt-1">Saúde do sistema</h2>
            <p class="text-sm text-gray-600 mt-1">Monitore qualidade de dados, pendências e inconsistências.</p>
        </a>
        <a href="{{ route('admin.comunicados') }}" class="painel-card p-5 hover:bg-gray-50 transition">
            <p class="text-xs font-semibold uppercase tracking-wide text-ideBlue">Comunicação</p>
            <h2 class="text-lg font-bold text-ideBlueDark mt-1">Comunicados da plataforma</h2>
            <p class="text-sm text-gray-600 mt-1">Publique avisos institucionais visíveis na página inicial.</p>
        </a>
        <a href="{{ route('admin.access_control') }}" class="painel-card p-5 hover:bg-gray-50 transition">
            <p class="text-xs font-semibold uppercase tracking-wide text-ideBlue">Segurança</p>
            <h2 class="text-lg font-bold text-ideBlueDark mt-1">Controle de acesso</h2>
            <p class="text-sm text-gray-600 mt-1">Atribua papéis e permissões para definir o que cada usuário pode fazer no sistema.</p>
        </a>
    </div>

    <div class="painel-card {{ $painelCompacto ? 'p-4' : 'p-6' }}" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-3">Indicadores do painel</h2>
        <canvas id="adminStatsChart" height="110"></canvas>
        <p class="text-xs text-gray-500 mt-2">Total de usuários: <strong>{{ (int) ($stats['users_total'] ?? 0) }}</strong></p>
        <p class="text-xs text-gray-500 mt-1">Notificações pendentes: <span id="admin-pending-notifications-count">{{ $unreadNotifications }}</span></p>
    </div>

    <div class="flex flex-wrap gap-2">
        <button type="button" class="admin-tab px-4 py-2.5 rounded-lg bg-ideBlueDark text-white" data-target="admin-overview">Visão geral</button>
        <button type="button" class="admin-tab px-4 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50" data-target="admin-pharmacies">Farmácias</button>
        <button type="button" class="admin-tab px-4 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50" data-target="admin-users">Usuários</button>
        <button type="button" class="admin-tab px-4 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50" data-target="admin-history">Auditoria</button>
        <button type="button" class="admin-tab px-4 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50" data-target="admin-sales">Relatório de vendas</button>
    </div>

    <section id="admin-overview" class="admin-pane card-pro {{ $painelCompacto ? 'p-4' : 'p-6' }}" data-aos="fade-up">
        <div class="grid md:grid-cols-3 gap-4">
            <div class="metric-box p-4">
                <small class="text-gray-500">Farmácias aprovadas</small>
                <h3 class="text-2xl font-bold">{{ max(0, (int) ($stats['pharmacies_total'] ?? 0) - (int) ($stats['pharmacies_pending'] ?? 0) - (int) ($stats['pharmacies_blocked'] ?? 0)) }}</h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Farmácias pendentes</small>
                <h3 class="text-2xl font-bold text-amber-600">{{ (int) ($stats['pharmacies_pending'] ?? 0) }}</h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Farmácias bloqueadas</small>
                <h3 class="text-2xl font-bold text-red-600">{{ (int) ($stats['pharmacies_blocked'] ?? 0) }}</h3>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4">
            <div class="painel-card p-4">
                <h3 class="font-bold text-ideBlueDark mb-3">Top farmácias por venda</h3>
                @php
                    $topFarmaciasVenda = ($salesByPharmacy ?? collect())->take(5);
                @endphp
                @if ($topFarmaciasVenda->isEmpty())
                    <p class="text-sm text-gray-600">Sem vendas registradas.</p>
                @else
                    <ul class="space-y-2 text-sm">
                        @foreach ($topFarmaciasVenda as $linhaVenda)
                            <li class="flex items-center justify-between gap-2">
                                <a href="{{ route('admin.pharmacies.show', $linhaVenda->farmacia_id) }}" class="text-ideBlue hover:underline">
                                    {{ $linhaVenda->pharmacy_name }}
                                </a>
                                <span class="font-semibold text-ideBlueDark">MZN {{ number_format((float) $linhaVenda->total_vendas, 2, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="painel-card p-4">
                <h3 class="font-bold text-ideBlueDark mb-3">Últimas auditorias</h3>
                @php
                    $ultimasAuditorias = ($historicoEstados ?? collect())->take(5);
                @endphp
                @if ($ultimasAuditorias->isEmpty())
                    <p class="text-sm text-gray-600">Sem auditorias recentes.</p>
                @else
                    <ul class="space-y-2 text-sm">
                        @foreach ($ultimasAuditorias as $auditoria)
                            <li class="border border-gray-200 rounded-lg px-3 py-2">
                                <p class="font-semibold">{{ $auditoria->farmacia?->nome ?: 'Farmácia' }}</p>
                                <p class="text-xs text-gray-600">
                                    {{ $auditoria->estado_anterior ?: '-' }} -> {{ $auditoria->estado_novo }}
                                    | {{ $auditoria->created_at?->format('d/m/Y H:i') }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

    </section>

    <section id="admin-pharmacies" class="admin-pane card-pro {{ $painelCompacto ? 'p-4' : 'p-6' }}" data-aos="fade-up">
        <h3 class="text-lg font-bold mb-4 text-ideBlueDark">Farmácias cadastradas</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                    <tr>
                        <th class="px-3 py-3">Nome</th>
                        <th class="px-3 py-3">Localização</th>
                        <th class="px-3 py-3">Gestor</th>
                        <th class="px-3 py-3">Cadastro</th>
                        <th class="px-3 py-3">Estado</th>
                        <th class="px-3 py-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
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
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-3 font-semibold">
                            <a href="{{ route('admin.pharmacies.show', $pharmacy) }}" class="text-ideBlue hover:underline">
                                {{ $pharmacy->nome }}
                            </a>
                        </td>
                        <td class="px-3 py-3">
                            {{ $pharmacy->cidade ?: 'N/A' }}@if (!empty($pharmacy->provincia)), {{ $pharmacy->provincia }}@endif
                        </td>
                        <td class="px-3 py-3">{{ $pharmacy->user->name ?: 'N/A' }}</td>
                        <td class="px-3 py-3">{{ $cadastroFormatado }}</td>
                        <td class="px-3 py-3">
                            @if ($estado === 'aprovada')
                                <span class="inline-block bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Aprovada</span>
                            @elseif ($estado === 'bloqueada')
                                <span class="inline-block bg-red-100 text-red-700 text-xs px-2 py-1 rounded-full">Bloqueada</span>
                            @else
                                <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">Pendente</span>
                            @endif
                        </td>
                        <td class="px-3 py-3 text-right">
                            @if ($estado === 'pendente')
                                <div class="flex justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.pharmacies.approve', $pharmacy) }}">
                                        @csrf
                                        <button type="submit"
                                                class="bg-ideBlue text-white px-3 py-1.5 rounded-md text-xs font-semibold hover:bg-ideBlueDark transition">
                                            Aprovar
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.pharmacies.reject', $pharmacy) }}" class="flex items-center gap-1">
                                        @csrf
                                        <input type="text" name="motivo" required placeholder="Motivo"
                                               class="w-32 border border-gray-300 rounded-md px-2 py-1 text-xs">
                                        <button type="submit"
                                                class="border border-red-500 text-red-600 px-2 py-1 rounded-md text-xs font-semibold hover:bg-red-500 hover:text-white transition">
                                            Rejeitar
                                        </button>
                                    </form>
                                </div>
                            @elseif ($estado === 'aprovada')
                                <form method="POST" action="{{ route('admin.pharmacies.block', $pharmacy) }}" class="flex items-center justify-end gap-1">
                                    @csrf
                                    <input type="text" name="motivo" placeholder="Motivo (opcional)"
                                           class="w-36 border border-gray-300 rounded-md px-2 py-1 text-xs">
                                    <button type="submit"
                                            class="border border-red-500 text-red-600 px-2 py-1 rounded-md text-xs font-semibold hover:bg-red-500 hover:text-white transition">
                                        Bloquear
                                    </button>
                                </form>
                            @elseif ($estado === 'bloqueada')
                                <form method="POST" action="{{ route('admin.pharmacies.unblock', $pharmacy) }}">
                                    @csrf
                                    <button type="submit"
                                            class="border border-green-600 text-green-700 px-3 py-1.5 rounded-md text-xs font-semibold hover:bg-green-600 hover:text-white transition">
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
        <div class="mt-4 flex items-center justify-between gap-3">
            <p class="text-sm text-gray-600">
                Mostrando
                <span class="font-semibold">{{ $pharmacies->firstItem() ?? 0 }}</span>
                até
                <span class="font-semibold">{{ $pharmacies->lastItem() ?? 0 }}</span>
                de
                <span class="font-semibold">{{ $pharmacies->total() }}</span>
                registros
            </p>
            {{ $pharmacies->appends(array_merge(request()->except('pagina_farmacias'), ['aba' => 'admin-pharmacies']))->links('vendor.pagination.idefarm-pt') }}
        </div>
    </section>

    <section id="admin-sales" class="admin-pane card-pro {{ $painelCompacto ? 'p-4' : 'p-6' }}" data-aos="fade-up">
        <h3 class="text-lg font-bold mb-4 text-ideBlueDark">Relatório de vendas por farmácia</h3>
        @if (($salesByPharmacy ?? collect())->isEmpty())
            <p class="text-sm text-gray-600">Sem vendas registradas até o momento.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                        <tr>
                            <th class="px-3 py-3">Farmácia</th>
                            <th class="px-3 py-3">Reservas</th>
                            <th class="px-3 py-3">Itens vendidos</th>
                            <th class="px-3 py-3">Total vendido</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($salesByPharmacy as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-3 font-semibold">
                                    <a href="{{ route('admin.pharmacies.show', $row->farmacia_id) }}" class="text-ideBlue hover:underline">
                                        {{ $row->pharmacy_name }}
                                    </a>
                                </td>
                                <td class="px-3 py-3">{{ (int) $row->total_reservas }}</td>
                                <td class="px-3 py-3">{{ (int) $row->total_itens }}</td>
                                <td class="px-3 py-3 font-semibold text-ideBlueDark">MZN {{ number_format((float) $row->total_vendas, 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 flex items-center justify-between gap-3">
                <p class="text-sm text-gray-600">
                    Mostrando
                    <span class="font-semibold">{{ $salesByPharmacy->firstItem() ?? 0 }}</span>
                    até
                    <span class="font-semibold">{{ $salesByPharmacy->lastItem() ?? 0 }}</span>
                    de
                    <span class="font-semibold">{{ $salesByPharmacy->total() }}</span>
                    registros
                </p>
                {{ $salesByPharmacy->appends(array_merge(request()->except('pagina_vendas'), ['aba' => 'admin-sales']))->links('vendor.pagination.idefarm-pt') }}
            </div>
        @endif
    </section>

    <section id="admin-history" class="admin-pane card-pro {{ $painelCompacto ? 'p-4' : 'p-6' }}" data-aos="fade-up">
        <h3 class="text-lg font-bold mb-4 text-ideBlueDark">Auditoria de estados das farmácias</h3>
        @if ($historicoEstados->isEmpty())
            <p class="text-sm text-gray-600">Sem histórico registrado.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                    <tr>
                        <th class="px-3 py-3">Data</th>
                        <th class="px-3 py-3">Farmácia</th>
                        <th class="px-3 py-3">Admin</th>
                        <th class="px-3 py-3">De</th>
                        <th class="px-3 py-3">Para</th>
                        <th class="px-3 py-3">Motivo</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @foreach ($historicoEstados as $entry)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3">{{ $entry->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-3 py-3">{{ $entry->farmacia?->nome ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $entry->administrador?->name ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $entry->estado_anterior ?: '-' }}</td>
                            <td class="px-3 py-3">{{ $entry->estado_novo }}</td>
                            <td class="px-3 py-3 text-xs text-gray-600">{{ $entry->motivo ?: '-' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 flex items-center justify-between gap-3">
                <p class="text-sm text-gray-600">
                    Mostrando
                    <span class="font-semibold">{{ $historicoEstados->firstItem() ?? 0 }}</span>
                    até
                    <span class="font-semibold">{{ $historicoEstados->lastItem() ?? 0 }}</span>
                    de
                    <span class="font-semibold">{{ $historicoEstados->total() }}</span>
                    registros
                </p>
                {{ $historicoEstados->appends(array_merge(request()->except('pagina_auditoria'), ['aba' => 'admin-history']))->links('vendor.pagination.idefarm-pt') }}
            </div>
        @endif
    </section>

    <section id="admin-users" class="admin-pane card-pro {{ $painelCompacto ? 'p-4' : 'p-6' }}" data-aos="fade-up">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <h3 class="text-lg font-bold leading-none text-ideBlueDark">Usuários recentes</h3>
            <div class="flex items-center gap-2">
                <label for="filtro-perfil-usuarios-recentes" class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Perfil</label>
                <select id="filtro-perfil-usuarios-recentes"
                        class="filtro-perfil-usuarios"
                        data-tabela="tabela-usuarios-recentes">
                    <option value="">Todos</option>
                    <option value="Administrador">Administrador</option>
                    <option value="Farmácia">Farmácia</option>
                    <option value="Paciente">Paciente</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="tabela-usuarios-recentes">
                <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                    <tr>
                        <th class="px-3 py-3">Nome</th>
                        <th class="px-3 py-3">Email</th>
                        <th class="px-3 py-3">Perfil</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @foreach ($recentUsers as $user)
                    @php
                        $perfilNormalizado = strtolower((string) $user->role);
                        if ($perfilNormalizado === 'admin' || $perfilNormalizado === 'administrador') {
                            $perfil = 'Administrador';
                        } elseif ($perfilNormalizado === 'pharmacy' || $perfilNormalizado === 'farmácia' || $perfilNormalizado === 'farmacia') {
                            $perfil = 'Farmácia';
                        } else {
                            $perfil = 'Paciente';
                        }

                        $nomeExibicaoUsuario = (string) $user->name;
                        if ($perfil === 'Farmácia') {
                            $nomeExibicaoUsuario = (string) ($user->pharmacy->nome ?? $user->name);
                        }
                    @endphp
                    <tr class="hover:bg-gray-50 linha-usuario" data-perfil="{{ $perfil }}">
                        <td class="px-3 py-3">
                            <a href="{{ route('admin.users.show', $user) }}" class="text-ideBlue hover:underline font-semibold">
                                {{ $nomeExibicaoUsuario }}
                            </a>
                        </td>
                        <td class="px-3 py-3">{{ $user->email }}</td>
                        <td class="px-3 py-3">
                            <span class="inline-block bg-ideBlue text-white text-xs px-2 py-1 rounded-full">{{ $perfil }}</span>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4 flex items-center justify-between gap-3">
            <p class="text-sm text-gray-600">
                Mostrando
                <span class="font-semibold">{{ $recentUsers->firstItem() ?? 0 }}</span>
                até
                <span class="font-semibold">{{ $recentUsers->lastItem() ?? 0 }}</span>
                de
                <span class="font-semibold">{{ $recentUsers->total() }}</span>
                registros
            </p>
            {{ $recentUsers->appends(array_merge(request()->except('pagina_usuarios'), ['aba' => 'admin-users']))->links('vendor.pagination.idefarm-pt') }}
        </div>
    </section>

    <section id="admin-notifications" class="admin-pane card-pro {{ $painelCompacto ? 'p-4' : 'p-6' }}" data-aos="fade-up">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h3 class="text-lg font-bold text-ideBlueDark">Notificações administrativas</h3>
            <form id="admin-panel-mark-all-form" method="POST" action="{{ route('admin.notifications.read_all') }}">
                @csrf
                <button type="submit"
                        class="border border-ideBlue text-ideBlue px-3 py-1.5 rounded-md text-xs font-semibold hover:bg-ideBlue hover:text-white transition">
                    Marcar todas como lidas
                </button>
            </form>
        </div>

        @if ($notifications->isEmpty())
            <p id="admin-notifications-empty" class="text-gray-600">Sem notificações registradas.</p>
        @else
            <div id="admin-notifications-list" class="space-y-3">
                @foreach ($notifications as $notification)
                    <div class="border rounded-xl p-4 {{ $notification->is_read ? 'bg-gray-50 border-gray-200' : 'bg-blue-50 border-blue-200' }}" data-admin-notification-item>
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                            <div>
                                <p class="font-semibold text-ideBlueDark">{{ $notification->title }}</p>
                                <p class="text-sm text-gray-700">{{ $notification->message }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at?->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                @if ($notification->is_read)
                                    <span class="inline-block text-xs px-2 py-1 rounded-full bg-gray-200 text-gray-700">Lida</span>
                                @else
                                    <span class="inline-block text-xs px-2 py-1 rounded-full bg-yellow-100 text-yellow-800">Nova</span>
                                    <form method="POST" action="{{ route('admin.notifications.read', $notification) }}" class="js-admin-panel-mark-read-form">
                                        @csrf
                                        <button type="submit"
                                                class="border border-ideBlue text-ideBlue px-3 py-1.5 rounded-md text-xs font-semibold hover:bg-ideBlue hover:text-white transition">
                                            Marcar como lida
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</section>

<script id="admin-stats-chart-data" type="application/json">
{!! json_encode([
    'labels' => [
        'Admins',
        'Pacientes',
        'Farmácias',
        'Pendentes',
        'Bloqueadas',
        'Fármacos',
    ],
    'values' => [
        (int) ($stats['admins_total'] ?? 0),
        (int) ($stats['patients_total'] ?? 0),
        (int) ($stats['pharmacies_total'] ?? 0),
        (int) ($stats['pharmacies_pending'] ?? 0),
        (int) ($stats['pharmacies_blocked'] ?? 0),
        (int) ($stats['medicines_total'] ?? 0),
    ],
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>

@endsection

@push('styles')
<style>
    .filtro-perfil-usuarios {
        min-width: 180px;
        height: 40px;
        padding: 0 36px 0 12px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background-color: #ffffff;
        color: #0f172a;
        font-size: 0.875rem;
        font-weight: 600;
        line-height: 1;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
        transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
        appearance: none;
        background-image:
            linear-gradient(45deg, transparent 50%, #1e3a8a 50%),
            linear-gradient(135deg, #1e3a8a 50%, transparent 50%);
        background-position:
            calc(100% - 18px) calc(50% - 3px),
            calc(100% - 12px) calc(50% - 3px);
        background-size: 6px 6px, 6px 6px;
        background-repeat: no-repeat;
    }

    .filtro-perfil-usuarios:hover {
        border-color: #94a3b8;
    }

    .filtro-perfil-usuarios:focus {
        outline: none;
        border-color: #1d4ed8;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
    }

    .filtro-perfil-usuarios:disabled {
        background-color: #f8fafc;
        color: #94a3b8;
        cursor: not-allowed;
    }
</style>
@endpush

@push('scripts')
<script>
    (() => {
    const aTabs = Array.from(document.querySelectorAll('.admin-tab'));
    const aPanes = Array.from(document.querySelectorAll('.admin-pane'));
    const abaDaUrl = new URLSearchParams(window.location.search).get('aba');
    const defaultAdminPaneId = aPanes.some((pane) => pane.id === abaDaUrl) ? abaDaUrl : 'admin-overview';

    const activateAdminPane = (paneId) => {
        aPanes.forEach((pane) => {
            if (pane.id === paneId) {
                pane.classList.remove('hidden');
            } else {
                pane.classList.add('hidden');
            }
        });

        aTabs.forEach((tab) => {
            if (tab.dataset.target === paneId) {
                tab.className = 'admin-tab px-4 py-2.5 rounded-lg bg-ideBlueDark text-white';
            } else {
                tab.className = 'admin-tab px-4 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50';
            }
        });
    };

    if (aTabs.length > 0 && aPanes.length > 0) {
        activateAdminPane(defaultAdminPaneId);
        aTabs.forEach((tab) => {
            tab.addEventListener('click', (event) => {
                event.preventDefault();
                const paneId = String(tab.dataset.target || '').trim();
                if (paneId !== '') {
                    activateAdminPane(paneId);
                }
            });
        });
    }

    const graficoIndicadores = document.getElementById('adminStatsChart');
    if (graficoIndicadores && typeof window.Chart === 'function') {
        const scriptDadosIndicadores = document.getElementById('admin-stats-chart-data');
        const dadosIndicadores = JSON.parse(
            (scriptDadosIndicadores && scriptDadosIndicadores.textContent)
                ? scriptDadosIndicadores.textContent
                : '{"labels":[],"values":[]}'
        );

        new Chart(graficoIndicadores, {
            type: 'bar',
            data: {
                labels: dadosIndicadores.labels || [],
                datasets: [{
                    label: 'Quantidade',
                    data: dadosIndicadores.values || [],
                    backgroundColor: ['#0E2F66', '#2D6CC0', '#FFD36A', '#F2A900', '#D64545', '#4B7FD1'],
                    borderRadius: 6,
                    maxBarThickness: 40,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = (csrfMeta && csrfMeta.getAttribute('content')) ? csrfMeta.getAttribute('content') : '';
    const adminPanelNotificationsList = document.getElementById('admin-notifications-list');
    const adminPanelEmptyState = document.getElementById('admin-notifications-empty');
    const adminPanelPendingCount = document.getElementById('admin-pending-notifications-count');
    const adminPanelBadge = document.getElementById('admin-panel-notifications-badge');
    const adminPanelMarkAllForm = document.getElementById('admin-panel-mark-all-form');

    const postJson = async (url) => {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken,
            },
            credentials: 'same-origin',
        });

        if (!response.ok) {
            throw new Error('Falha ao processar solicitação.');
        }

        return response.json().catch(() => ({}));
    };

    const getUnreadFormsCount = () => document.querySelectorAll('.js-admin-panel-mark-read-form').length;

    const updateAdminPanelCounters = () => {
        const unreadCount = getUnreadFormsCount();
        if (adminPanelPendingCount) {
            adminPanelPendingCount.textContent = String(unreadCount);
        }

        if (adminPanelBadge) {
            if (unreadCount > 0) {
                adminPanelBadge.textContent = String(unreadCount);
                adminPanelBadge.classList.remove('hidden');
            } else {
                adminPanelBadge.classList.add('hidden');
            }
        }

        document.querySelectorAll('.js-unread-badge').forEach((badge) => {
            if (unreadCount > 0) {
                badge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
                badge.classList.remove('hidden');
            } else {
                badge.textContent = '0';
                badge.classList.add('hidden');
            }
        });
    };

    const ensureAdminPanelEmptyState = () => {
        const hasItems = adminPanelNotificationsList
            ? adminPanelNotificationsList.querySelector('[data-admin-notification-item]')
            : null;
        if (!hasItems) {
            if (adminPanelEmptyState) {
                adminPanelEmptyState.classList.remove('hidden');
                return;
            }

            if (adminPanelNotificationsList && !document.getElementById('admin-notifications-empty')) {
                const p = document.createElement('p');
                p.id = 'admin-notifications-empty';
                p.className = 'text-gray-600';
                p.textContent = 'Sem notificações registradas.';
                if (adminPanelNotificationsList.parentElement) {
                    adminPanelNotificationsList.parentElement.appendChild(p);
                }
            }
        }
    };

    document.querySelectorAll('.js-admin-panel-mark-read-form').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            try {
                await postJson(form.action);
                const item = form.closest('[data-admin-notification-item]');
                if (item) {
                    item.remove();
                }
                updateAdminPanelCounters();
                ensureAdminPanelEmptyState();
            } catch (error) {
                console.error(error);
                if (btn) btn.disabled = false;
            }
        });
    });

    if (adminPanelMarkAllForm) {
        adminPanelMarkAllForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const btn = adminPanelMarkAllForm.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;

            try {
                await postJson(adminPanelMarkAllForm.action);
                if (adminPanelNotificationsList) {
                    adminPanelNotificationsList.querySelectorAll('[data-admin-notification-item]').forEach((item) => item.remove());
                }
                updateAdminPanelCounters();
                ensureAdminPanelEmptyState();
            } catch (error) {
                console.error(error);
                if (btn) btn.disabled = false;
            }
        });
    }

    const aplicarFiltroPerfil = (seletor) => {
        const tabelaId = String(seletor.dataset.tabela || '').trim();
        const valorSelecionado = String(seletor.value || '').trim().toLowerCase();
        if (tabelaId === '') return;

        const tabela = document.getElementById(tabelaId);
        if (!tabela) return;

        tabela.querySelectorAll('tbody .linha-usuario').forEach((linha) => {
            const perfilLinha = String(linha.dataset.perfil || '').trim().toLowerCase();
            const mostrar = (valorSelecionado === '') || (perfilLinha === valorSelecionado);
            linha.classList.toggle('hidden', !mostrar);
        });
    };

    const inicializarFiltrosPerfil = (raiz = document) => {
        raiz.querySelectorAll('.filtro-perfil-usuarios').forEach((seletor) => {
            if (seletor.dataset.filtroInicializado === '1') {
                return;
            }
            seletor.addEventListener('change', () => aplicarFiltroPerfil(seletor));
            seletor.dataset.filtroInicializado = '1';
            aplicarFiltroPerfil(seletor);
        });
    };

    inicializarFiltrosPerfil();

    document.addEventListener('click', async (event) => {
        const linkPaginacao = event.target.closest('.js-admin-paginator-link');
        if (!linkPaginacao) return;

        const secaoPainel = linkPaginacao.closest('.admin-pane');
        if (!secaoPainel || !secaoPainel.id) return;

        event.preventDefault();
        const destino = linkPaginacao.getAttribute('href');
        if (!destino) return;

        try {
            secaoPainel.classList.add('opacity-60', 'pointer-events-none');
            const resposta = await fetch(destino, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html',
                },
                credentials: 'same-origin',
            });

            if (!resposta.ok) {
                throw new Error('Falha ao carregar página.');
            }

            const html = await resposta.text();
            const parser = new DOMParser();
            const documento = parser.parseFromString(html, 'text/html');
            const secaoNova = documento.getElementById(secaoPainel.id);
            if (!secaoNova) {
                throw new Error('Secao paginada nao encontrada.');
            }

            secaoPainel.innerHTML = secaoNova.innerHTML;
            inicializarFiltrosPerfil(secaoPainel);
            activateAdminPane(secaoPainel.id);
            window.history.replaceState({}, '', destino);
        } catch (erro) {
            console.error(erro);
            window.location.href = destino;
        } finally {
            secaoPainel.classList.remove('opacity-60', 'pointer-events-none');
        }
    });

    updateAdminPanelCounters();
    })();

</script>
@endpush
