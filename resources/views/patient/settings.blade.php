@extends('layouts.app')

@section('title', 'IdeFarm | Configurações do Paciente')
@section('navbar_avatar_menu', '1')
@section('hide_footer', '1')

@section('content')
<section class="painel-dashboard">
    <div class="painel-hero">
        <p class="painel-hero-kicker">Paciente</p>
        <h1 class="painel-hero-title">Configurações</h1>
        <p class="painel-hero-subtitle">Personalize preferências visuais e de uso.</p>
    </div>

    <section class="painel-card p-6">
        <form method="POST" action="{{ route('patient.settings.update') }}">
            @csrf
            <label class="flex items-center gap-3 mb-6">
                <input type="checkbox" name="dark_mode" value="1" {{ !empty($user->dark_mode) ? 'checked' : '' }}
                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                <span class="text-sm">Ativar modo escuro</span>
            </label>
            <div class="flex justify-end">
                <button type="submit" class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">Salvar configurações</button>
            </div>
        </form>
    </section>
</section>
@endsection
