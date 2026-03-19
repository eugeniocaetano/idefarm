@extends('layouts.app')

@section('title', 'IdeFarm | Configurações do Sistema')
@section('navbar_avatar_menu', '1')
@section('hide_footer', '1')

@section('content')
<section class="painel-dashboard">
    <div class="painel-hero">
        <p class="painel-hero-kicker">Administrador</p>
        <h1 class="painel-hero-title">Configurações do Sistema</h1>
        <p class="painel-hero-subtitle">Defina preferências de monitoramento e interface administrativa.</p>
        <div class="mt-4">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Voltar ao painel
            </a>
        </div>
    </div>

    <section class="painel-card p-6">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="space-y-4 mb-6">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="notificar_estoque_baixo" value="1"
                           {{ !empty($adminSettings['notificar_estoque_baixo']) ? 'checked' : '' }}
                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Notificar baixo estoque</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="painel_compacto" value="1"
                           {{ !empty($adminSettings['painel_compacto']) ? 'checked' : '' }}
                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Usar modo compacto no dashboard</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="dark_mode" value="1"
                           {{ !empty($adminSettings['dark_mode']) ? 'checked' : '' }}
                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Ativar modo escuro</span>
                </label>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">
                    Salvar configurações
                </button>
            </div>
        </form>
    </section>

</section>
@endsection
