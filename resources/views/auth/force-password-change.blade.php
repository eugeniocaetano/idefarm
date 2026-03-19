@extends('layouts.app')

@section('title', 'IdeFarm | Alterar senha inicial')
@section('hide_footer', '1')
@section('basic_footer', '1')
@section('hide_guest_login_button', '1')

@section('content')
<section class="mx-auto w-full max-w-xl rounded-2xl border border-gray-200 bg-white p-6 shadow-sm lg:p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-900">Alterar senha inicial</h1>
        <p class="mt-2 text-sm text-gray-600">
            Para continuar, defina uma nova senha para a sua conta.
        </p>
    </div>

    <form method="POST" action="{{ route('password.force.update') }}" class="space-y-4">
        @csrf

        <div>
            <label for="password" class="mb-1 block text-sm font-semibold text-gray-700">Nova senha</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                minlength="8"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 outline-none ring-0 transition focus:border-ideBlue focus:ring-2 focus:ring-ideBlue/20"
            >
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-semibold text-gray-700">Confirmar senha</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
                minlength="8"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 outline-none ring-0 transition focus:border-ideBlue focus:ring-2 focus:ring-ideBlue/20"
            >
        </div>

        <button
            type="submit"
            class="inline-flex w-full items-center justify-center rounded-lg bg-ideBlue px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-ideBlueDark"
        >
            Guardar nova senha
        </button>
    </form>
</section>
@endsection
