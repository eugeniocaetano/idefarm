@extends('layouts.app')

@section('title', 'IdeFarm | Detalhes do Usuário')
@section('navbar_avatar_menu', '1')
@section('hide_footer', '1')

@section('content')
<section class="painel-dashboard">
    <div class="painel-hero" data-aos="fade-up">
        <p class="painel-hero-kicker">Administrador</p>
        <h1 class="painel-hero-title">Detalhes do Usuário</h1>
        <p class="painel-hero-subtitle">{{ $user->name }} | {{ $perfil }}</p>
        <div class="mt-4 flex gap-2">
            <a href="{{ route('admin.dashboard', ['aba' => 'admin-users']) }}"
               class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Voltar ao painel
            </a>
        </div>
    </div>

    <section class="card-pro p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Informações gerais</h2>
        <div class="grid md:grid-cols-3 gap-4">
            <div class="metric-box p-4">
                <small class="text-gray-500">Perfil</small>
                <h3 class="text-xl font-bold text-ideBlueDark">{{ $perfil }}</h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Estado da conta</small>
                <h3 class="text-xl font-bold {{ (bool) ($user->is_active ?? true) ? 'text-green-700' : 'text-red-700' }}">
                    {{ (bool) ($user->is_active ?? true) ? 'Ativa' : 'Inativa' }}
                </h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Cadastro</small>
                <h3 class="text-xl font-bold text-ideBlueDark">{{ $user->created_at?->format('d/m/Y H:i') ?: 'N/A' }}</h3>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4 mt-4 text-sm">
            <div class="card-pro p-4">
                <p><strong>Nome:</strong> {{ $user->name }}</p>
                <p class="mt-1"><strong>Email:</strong> {{ $user->email }}</p>
                <p class="mt-1"><strong>Telefone:</strong> {{ $user->phone ?: 'N/A' }}</p>
            </div>
            <div class="card-pro p-4">
                <p class="mt-1"><strong>Endereço:</strong> {{ $user->address ?: 'N/A' }}</p>
                <!-- <p><strong>ID:</strong> {{-- $user->id --}}</p> -->
                <p class="mt-1"><strong>Última atualização:</strong> {{ $user->updated_at?->format('d/m/Y H:i') ?: 'N/A' }}</p>
            </div>
        </div>
    </section>

    @if ($papelNormalizado === 'admin')
        <section class="card-pro p-6" data-aos="fade-up">
            <h2 class="text-lg font-bold text-ideBlueDark mb-4">Permissões administrativas</h2>
            @php
                $permissoes = is_array($user->permissions) ? $user->permissions : [];
            @endphp
            @if (empty($permissoes))
                <p class="text-sm text-gray-600">Sem permissões específicas. Usa permissões padrão de administrador.</p>
            @else
                <ul class="grid sm:grid-cols-2 gap-2 text-sm">
                    @foreach ($permissoes as $permissao)
                        <li class="border border-gray-200 rounded-lg px-3 py-2">{{ $permissao }}</li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    @if ($farmaciaPrincipal)
        <section class="card-pro p-6" data-aos="fade-up">
            <h2 class="text-lg font-bold text-ideBlueDark mb-4">Farmácia principal do usuário</h2>
            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div class="card-pro p-4">
                    <p><strong>Nome:</strong> {{ $farmaciaPrincipal->nome }}</p>
                    <p class="mt-1"><strong>Licença:</strong> {{ $farmaciaPrincipal->numero_licenca ?: $farmaciaPrincipal->cnpj ?: 'N/A' }}</p>
                    <p class="mt-1"><strong>Email:</strong> {{ $farmaciaPrincipal->email ?: 'N/A' }}</p>
                    <p class="mt-1"><strong>Telefone:</strong> {{ $farmaciaPrincipal->phone ?: 'N/A' }}</p>
                    <p class="mt-1"><strong>Estado:</strong> {{ ucfirst((string) ($farmaciaPrincipal->estado ?: 'N/A')) }}</p>
                </div>
                <div class="card-pro p-4">
                    <p><strong>Endereço:</strong> {{ $farmaciaPrincipal->endereco ?: $farmaciaPrincipal->address ?: 'N/A' }}</p>
                    <p class="mt-1"><strong>Cidade:</strong> {{ $farmaciaPrincipal->cidade ?: 'N/A' }}</p>
                    <p class="mt-1"><strong>Província:</strong> {{ $farmaciaPrincipal->provincia ?: 'N/A' }}</p>
                    <p class="mt-1"><strong>Horário:</strong> {{ $farmaciaPrincipal->horario_funcionamento ?: 'N/A' }}</p>
                    <p class="mt-1"><strong>Localização:</strong> {{ $farmaciaPrincipal->latitude && $farmaciaPrincipal->longitude ? $farmaciaPrincipal->latitude.', '.$farmaciaPrincipal->longitude : 'N/A' }}</p>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4 mt-4">
                <div class="metric-box p-4">
                    <small class="text-gray-500">Reservas vendidas</small>
                    <h3 class="text-2xl font-bold text-ideBlueDark">{{ (int) ($resumoFarmacia->total_reservas ?? 0) }}</h3>
                </div>
                <div class="metric-box p-4">
                    <small class="text-gray-500">Itens vendidos</small>
                    <h3 class="text-2xl font-bold text-ideBlueDark">{{ (int) ($resumoFarmacia->total_itens ?? 0) }}</h3>
                </div>
                <div class="metric-box p-4">
                    <small class="text-gray-500">Total vendido</small>
                    <h3 class="text-2xl font-bold text-ideBlueDark">MZN {{ number_format((float) ($resumoFarmacia->total_vendas ?? 0), 2, ',', '.') }}</h3>
                </div>
            </div>
        </section>
    @endif

    @if ($farmaciasComoGestor->isNotEmpty())
        <section class="card-pro p-6" data-aos="fade-up">
            <h2 class="text-lg font-bold text-ideBlueDark mb-4">Farmácias relacionadas como gestor</h2>
            <ul class="grid md:grid-cols-2 gap-2 text-sm">
                @foreach ($farmaciasComoGestor as $farmaciaGestao)
                    <li class="border border-gray-200 rounded-lg px-3 py-2">
                        <strong>{{ $farmaciaGestao->nome }}</strong>
                        <span class="text-gray-600">({{ $farmaciaGestao->cidade ?: 'Cidade N/A' }})</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="card-pro p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Histórico de reservas do paciente</h2>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <div class="metric-box p-4">
                <small class="text-gray-500">Total de reservas</small>
                <h3 class="text-2xl font-bold text-ideBlueDark">{{ (int) ($resumoPaciente->total_reservas ?? 0) }}</h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Reservas levantadas</small>
                <h3 class="text-2xl font-bold text-ideBlueDark">{{ (int) ($resumoPaciente->total_levantadas ?? 0) }}</h3>
            </div>
        </div>

        @if ($reservasRecentesPaciente->isEmpty())
            <p class="text-sm text-gray-600">Sem reservas como paciente.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                        <tr>
                            <th class="px-3 py-2">Reserva</th>
                            <th class="px-3 py-2">Farmácia</th>
                            <th class="px-3 py-2">Estado</th>
                            <th class="px-3 py-2">Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($reservasRecentesPaciente as $reservaPaciente)
                            <tr>
                                <td class="px-3 py-2">#{{ $reservaPaciente->farmacia_reserva_id ?: $reservaPaciente->id }}</td>
                                <td class="px-3 py-2">{{ $reservaPaciente->farmacia?->nome ?: 'N/A' }}</td>
                                <td class="px-3 py-2">{{ ucfirst((string) $reservaPaciente->estado) }}</td>
                                <td class="px-3 py-2">{{ $reservaPaciente->criado_em?->format('d/m/Y H:i') ?: 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if ($farmaciaPrincipal)
        <section class="card-pro p-6" data-aos="fade-up">
            <h2 class="text-lg font-bold text-ideBlueDark mb-4">Últimas reservas da farmácia</h2>
            @if ($reservasRecentesFarmacia->isEmpty())
                <p class="text-sm text-gray-600">Sem reservas recebidas para esta farmácia.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                            <tr>
                                <th class="px-3 py-2">Reserva</th>
                                <th class="px-3 py-2">Paciente</th>
                                <th class="px-3 py-2">Estado</th>
                                <th class="px-3 py-2">Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($reservasRecentesFarmacia as $reservaFarmacia)
                                <tr>
                                    <td class="px-3 py-2">#{{ $reservaFarmacia->farmacia_reserva_id ?: $reservaFarmacia->id }}</td>
                                    <td class="px-3 py-2">{{ $reservaFarmacia->paciente?->name ?: 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ ucfirst((string) $reservaFarmacia->estado) }}</td>
                                    <td class="px-3 py-2">{{ $reservaFarmacia->criado_em?->format('d/m/Y H:i') ?: 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif
</section>
@endsection
