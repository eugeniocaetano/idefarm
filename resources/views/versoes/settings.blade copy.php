@extends('layouts.app')

@section('title', 'IdeFarm | Configurações da Farmácia')
@section('navbar_avatar_menu', '1')
@section('hide_footer', '1')

@section('content')
<section class="painel-dashboard">
    <div class="painel-hero">
        <p class="painel-hero-kicker">Farmácia</p>
        <h1 class="painel-hero-title">Configurações</h1>
        <p class="painel-hero-subtitle">Defina preferências de notificações, tema e exibição.</p>
    </div>

    <section class="painel-card p-6">
        <form method="POST" action="{{ route('pharmacy.settings.update') }}">
            @csrf
            <div class="space-y-4 mb-6">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="notificar_vencidos" value="1" {{ !empty($pharmacySettings['notificar_vencidos']) ? 'checked' : '' }} class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Alertar produtos vencidos</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="notificar_vencimento_proximo" value="1" {{ !empty($pharmacySettings['notificar_vencimento_proximo']) ? 'checked' : '' }} class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Alertar vencimento em até 30 dias</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="dark_mode" value="1" {{ !empty($user->dark_mode) ? 'checked' : '' }} class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Ativar modo escuro</span>
                </label>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">Salvar configurações</button>
            </div>
        </form>
    </section>
</section>
@endsection
