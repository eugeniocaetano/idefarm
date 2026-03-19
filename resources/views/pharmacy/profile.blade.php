@extends('layouts.pharmacy')

@section('title', 'IdeFarm | Perfil da Farmacia')

@push('head')
    @include('pharmacy.partials.paper-styles')
@endpush

@section('content')
@php
    $avatarUrl = !empty($user->avatar_path) ? \Illuminate\Support\Facades\Storage::url($user->avatar_path) : null;
    $userInitial = strtoupper(substr((string) $user->name, 0, 1));
@endphp

<div class="space-y-6">
            @php
                $highlightId = request('highlight');
            @endphp
            <div class="paper-profile-grid">
                <div data-highlight-id="profile"
                     class="paper-card paper-profile-card {{ $highlightId === 'profile' ? 'paper-highlight' : '' }}">
                    <div class="paper-profile-cover"></div>
                    <div class="paper-profile-body">
                        <div class="paper-profile-avatar">
                            @if ($avatarUrl)
                                <img src="{{ $avatarUrl }}" alt="Avatar do gestor">
                            @else
                                {{ $userInitial }}
                            @endif
                        </div>
                        <h3 class="text-lg font-bold text-ideBlueDark">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        <p class="text-xs text-gray-400 mt-1">Gestor da {{ $pharmacy->nome }}</p>
                        <div class="mt-4 grid grid-cols-3 gap-3 text-xs text-gray-500">
                            <div>
                                <span class="block text-ideBlueDark font-bold">{{ $pharmacy->cidade ?: '---' }}</span>
                                <span>Cidade</span>
                            </div>
                            <div>
                                <span class="block text-ideBlueDark font-bold">{{ $pharmacy->provincia ?: '---' }}</span>
                                <span>Provincia</span>
                            </div>
                            <div>
                                <span class="block text-ideBlueDark font-bold">{{ $pharmacy->numero_licenca ?: $pharmacy->cnpj ?: '---' }}</span>
                                <span>Licenca</span>
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('pharmacy.profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    <div class="paper-card paper-form-card">
                        <h3>Editar perfil</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold mb-2">Imagem de perfil</label>
                                <div class="flex items-center gap-4">
                                    @if ($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="Avatar do gestor" class="w-16 h-16 rounded-full object-cover border border-gray-200">
                                    @else
                                        <div class="w-16 h-16 rounded-full bg-ideBlueDark text-white flex items-center justify-center font-bold text-xl">
                                            {{ $userInitial }}
                                        </div>
                                    @endif
                                    <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp"
                                           class="block w-full text-sm text-gray-700 file:mr-3 file:px-3 file:py-2 file:rounded-md file:border-0 file:bg-ideBlue file:text-white hover:file:bg-ideBlueDark">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-1">Nome do gestor</label>
                                <input name="name" type="text" value="{{ old('name', $user->name) }}" required
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-1">Email</label>
                                <input name="email" type="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-1">Telefone</label>
                                <input name="phone" type="text" value="{{ old('phone', $user->phone ?: $pharmacy->phone) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-1">Nome da farmacia</label>
                                <input name="nome" type="text" value="{{ old('nome', $pharmacy->nome) }}" required
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-1">Numero da licenca</label>
                                <input name="numero_licenca" type="text" value="{{ old('numero_licenca', $pharmacy->numero_licenca ?: $pharmacy->cnpj) }}" required
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-1">Endereco</label>
                                <input name="endereco" type="text" value="{{ old('endereco', $pharmacy->endereco ?: $pharmacy->address) }}" required
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-1">Cidade</label>
                                <input name="cidade" type="text" value="{{ old('cidade', $pharmacy->cidade) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-1">Provincia</label>
                                <input name="provincia" type="text" value="{{ old('provincia', $pharmacy->provincia) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-1">Horario de funcionamento</label>
                                <input name="horario_funcionamento" type="text" value="{{ old('horario_funcionamento', $pharmacy->horario_funcionamento) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                            </div>
                            <label class="flex items-center gap-2 text-sm mt-7">
                                <input type="checkbox" name="atendimento_24h" value="1"
                                       @checked(old('atendimento_24h', strtolower((string) ($pharmacy->horario_funcionamento ?? '')) === '24h'))
                                       class="h-4 w-4 text-ideBlue rounded border-gray-300">
                                Atendimento 24h
                            </label>
                        </div>
                    </div>

                    <div class="paper-card paper-form-card">
                        <h3>Alterar senha</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold mb-1">Nova senha</label>
                                <input name="password" type="password"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-1">Confirmar nova senha</label>
                                <input name="password_confirmation" type="password"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">
                            Guardar alteracoes
                        </button>
                    </div>
                </form>
            </div>
        </div>

@endsection
