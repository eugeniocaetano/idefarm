@extends('layouts.app')

@section('title', 'IdeFarm | Controle de Acesso')
@section('navbar_avatar_menu', '1')
@section('hide_footer', '1')

@section('content')
<section class="painel-dashboard">
    <div class="painel-hero">
        <p class="painel-hero-kicker">Administrador</p>
        <h1 class="painel-hero-title">Controle de Acesso</h1>
        <p class="painel-hero-subtitle">Atribuição de papéis e permissões de todo o sistema por usuário.</p>
        <div class="mt-4">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Voltar ao painel
            </a>
        </div>
    </div>

    <section class="painel-card p-6">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Resumo por perfil</h2>
        <div class="grid md:grid-cols-3 gap-4 mb-6">
            <div class="metric-box p-4"><small class="text-gray-500">Administradores</small><h3 class="text-2xl font-bold">{{ (int) ($countsByRole['administradores'] ?? 0) }}</h3></div>
            <div class="metric-box p-4"><small class="text-gray-500">Farmácias</small><h3 class="text-2xl font-bold">{{ (int) ($countsByRole['farmacias'] ?? 0) }}</h3></div>
            <div class="metric-box p-4"><small class="text-gray-500">Pacientes</small><h3 class="text-2xl font-bold">{{ (int) ($countsByRole['pacientes'] ?? 0) }}</h3></div>
        </div>

        <h3 class="font-semibold text-ideBlueDark mb-2">Gerir acessos dos usuários</h3>
        <p class="text-xs text-gray-500 mb-3">Administrador possui todos os privilégios automaticamente.</p>

        @php
            $usuariosAcesso = $admins ?? $usuarios ?? collect();
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                    <tr>
                        <th class="px-3 py-3">Usuário</th>
                        <th class="px-3 py-3">Papel</th>
                        <th class="px-3 py-3">Estado</th>
                        <th class="px-3 py-3">Permissões do sistema</th>
                        <th class="px-3 py-3 text-right">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($usuariosAcesso as $usuario)
                        @php
                            $permissoesUsuario = is_array($usuario->permissions ?? null) ? $usuario->permissions : [];
                            $papelUsuario = strtolower((string) ($usuario->role ?? ''));
                            $ehAdmin = in_array($papelUsuario, ['admin', 'administrador'], true);
                            $idFormulario = 'form-acesso-' . $usuario->id;
                        @endphp

                        <tr class="js-acesso-row" data-form-id="{{ $idFormulario }}">
                            <td class="px-3 py-3 align-top">
                                <a href="{{ route('admin.users.show', $usuario) }}" class="font-semibold text-ideBlue hover:underline">
                                    {{ $usuario->name }}
                                </a>
                                <p class="text-xs text-gray-500">{{ $usuario->email }}</p>
                            </td>

                            <td class="px-3 py-3 align-top">
                                <select name="role"
                                        form="{{ $idFormulario }}"
                                        class="w-full border border-gray-300 rounded-md px-2 py-1 js-seletor-papel">
                                    <option value="admin" @selected(in_array(strtolower((string) ($usuario->role ?? '')), ['admin', 'administrador'], true))>Admin</option>
                                    <option value="pharmacy" @selected(in_array(strtolower((string) ($usuario->role ?? '')), ['pharmacy', 'farmacia'], true))>Farmácia</option>
                                    <option value="patient" @selected(in_array(strtolower((string) ($usuario->role ?? '')), ['patient', 'paciente'], true))>Paciente</option>
                                </select>
                            </td>

                            <td class="px-3 py-3 align-top">
                                <label class="inline-flex items-center gap-2">
                                    <input type="hidden" name="is_active" value="0" form="{{ $idFormulario }}">
                                    <input type="checkbox"
                                           name="is_active"
                                           value="1"
                                           form="{{ $idFormulario }}"
                                           @checked((bool) ($usuario->is_active ?? true))
                                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                    <span>{{ (bool) ($usuario->is_active ?? true) ? 'Ativo' : 'Inativo' }}</span>
                                </label>
                            </td>

                            <td class="px-3 py-3 align-top">
                                <p class="text-xs font-semibold text-green-700 js-admin-acesso-total {{ $ehAdmin ? '' : 'hidden' }}">Acesso total ao sistema</p>
                                <div class="grid gap-1 js-lista-permissoes {{ $ehAdmin ? 'hidden' : '' }}">
                                    @foreach (($permissoesSistema ?? []) as $codigoPermissao => $rotuloPermissao)
                                        @php
                                            $escopoPermissao = str_starts_with($codigoPermissao, 'patient_')
                                                ? 'patient'
                                                : (str_starts_with($codigoPermissao, 'pharmacy_') ? 'pharmacy' : 'admin');

                                            $mostrarPermissao = ($papelUsuario === 'patient' || $papelUsuario === 'paciente')
                                                ? $escopoPermissao === 'patient'
                                                : (($papelUsuario === 'pharmacy' || $papelUsuario === 'farmacia')
                                                    ? $escopoPermissao === 'pharmacy'
                                                    : false);
                                        @endphp

                                        <label class="inline-flex items-center gap-2 text-xs {{ $mostrarPermissao ? '' : 'hidden' }}">
                                            <input type="checkbox"
                                                   name="permissions[]"
                                                   value="{{ $codigoPermissao }}"
                                                   form="{{ $idFormulario }}"
                                                   @checked(in_array($codigoPermissao, $permissoesUsuario, true))
                                                   class="h-3.5 w-3.5 js-checkbox-permissao"
                                                   data-escopo-permissao="{{ $escopoPermissao }}"
                                                   @disabled(! $mostrarPermissao)>
                                            {{ $rotuloPermissao }}
                                        </label>
                                    @endforeach
                                </div>
                            </td>

                            <td class="px-3 py-3 text-right align-top">
                                <form id="{{ $idFormulario }}"
                                      method="POST"
                                      action="{{ route('admin.access_control.update_user', $usuario) }}"
                                      class="js-form-acesso inline">
                                    @csrf
                                </form>

                                <button type="submit"
                                        form="{{ $idFormulario }}"
                                        class="bg-ideBlue text-white px-3 py-1.5 rounded-md text-xs hover:bg-ideBlueDark transition">
                                    Atualizar acesso
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-8 text-center text-sm text-gray-500">
                                Nenhum usuário encontrado para controle de acesso.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</section>
@endsection

@push('scripts')
<script>
    (() => {
        const normalizarPapel = (valor) => {
            const papel = String(valor || '').toLowerCase().trim();
            if (papel === 'administrador') return 'admin';
            if (papel === 'farmacia') return 'pharmacy';
            if (papel === 'paciente') return 'patient';
            return papel;
        };

        const atualizarPermissoesPorLinha = (linha) => {
            const seletor = linha.querySelector('.js-seletor-papel');
            const papel = normalizarPapel(seletor ? seletor.value : '');
            const acessoTotal = linha.querySelector('.js-admin-acesso-total');
            const listaPermissoes = linha.querySelector('.js-lista-permissoes');
            const checkboxes = Array.from(linha.querySelectorAll('.js-checkbox-permissao'));

            if (papel === 'admin') {
                if (acessoTotal) acessoTotal.classList.remove('hidden');
                if (listaPermissoes) listaPermissoes.classList.add('hidden');
                checkboxes.forEach((checkbox) => {
                    checkbox.checked = false;
                    checkbox.disabled = true;
                    const label = checkbox.closest('label');
                    if (label) label.classList.add('hidden');
                });
                return;
            }

            if (acessoTotal) acessoTotal.classList.add('hidden');
            if (listaPermissoes) listaPermissoes.classList.remove('hidden');

            checkboxes.forEach((checkbox) => {
                const escopo = String(checkbox.dataset.escopoPermissao || '');
                const mostrar = escopo === papel;
                checkbox.disabled = !mostrar;
                if (!mostrar) checkbox.checked = false;
                const label = checkbox.closest('label');
                if (label) label.classList.toggle('hidden', !mostrar);
            });
        };

        document.querySelectorAll('.js-acesso-row').forEach((linha) => {
            const seletor = linha.querySelector('.js-seletor-papel');
            if (seletor) {
                seletor.addEventListener('change', () => atualizarPermissoesPorLinha(linha));
            }
            atualizarPermissoesPorLinha(linha);
        });
    })();
</script>
@endpush