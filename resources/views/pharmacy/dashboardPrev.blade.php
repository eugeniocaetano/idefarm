@extends('layouts.app')

@section('title', 'IdeFarm | Painel da Farmácia')
@section('navbar_avatar_menu', '1')
@section('hide_footer', '1')
@section('basic_footer', '1')

@section('content')
@php
    $visibleCount = $medicines->where('pivot.ativo', true)->count();
    $stockSum = $medicines->sum(fn ($m) => (int) $m->pivot->estoque);
    $avgPrice = $medicines->count() ? $medicines->avg(fn ($m) => (float) $m->pivot->preco) : 0;
    $reservationsCount = $reservas->count();
@endphp

<section class="painel-dashboard">
    @if (!empty($comunicadoAtivo))
        <div id="pharmacySystemComunicadoCard"
             class="painel-card p-4 border border-amber-200 bg-amber-50"
             data-aos="fade-up"
             data-comunicado-id="{{ (int) ($comunicadoAtivo->id ?? 0) }}">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs uppercase tracking-wide font-semibold text-amber-700">Comunicado do sistema</p>
                <button type="button"
                        id="pharmacyCloseComunicadoCard"
                        class="text-xs font-semibold text-amber-700 hover:text-amber-900"
                        title="Remover da tela">
                    Remover
                </button>
            </div>
            <p class="text-base font-bold text-amber-900 mt-1">{{ $comunicadoAtivo->titulo }}</p>
            <p class="text-sm text-amber-800 mt-1">{{ $comunicadoAtivo->mensagem }}</p>
        </div>
    @endif
    <div class="painel-hero" data-aos="fade-up">
        <p class="painel-hero-kicker">Farmácia</p>
        <h1 class="painel-hero-title">Painel da Farmácia</h1>
        <p class="painel-hero-subtitle">{{ $pharmacy->nome }} | {{ $pharmacy->endereco ?: $pharmacy->address }}</p>
        <div class="mt-4">
            <a href="{{ route('pharmacy.medicines.create') }}"
               class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Novo fármaco
            </a>
        </div>
    </div>

    <div class="painel-card p-6" data-aos="fade-up">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="metric-box p-4">
                <small class="text-gray-500">Visíveis na pesquisa</small>
                <h3 class="text-2xl font-bold text-ideBlueDark">{{ $visibleCount }}</h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Estoque total</small>
                <h3 class="text-2xl font-bold text-ideBlueDark">{{ $stockSum }}</h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Preço médio</small>
                <h3 class="text-2xl font-bold text-ideBlueDark">MZN {{ number_format($avgPrice, 2, ',', '.') }}</h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Reservas recebidas</small>
                <h3 class="text-2xl font-bold text-ideBlueDark">{{ $reservationsCount }}</h3>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-2">
        <button class="pharmacy-tab px-4 py-2.5 rounded-lg bg-ideBlueDark text-white" data-target="pharm-overview">Visão geral</button>
        <button class="pharmacy-tab px-4 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50" data-target="pharm-catalog">Tabela de fármacos</button>
        <button class="pharmacy-tab px-4 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50" data-target="pharm-reservations">Reservas</button>
        <button class="pharmacy-tab px-4 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50" data-target="pharm-notifications">Histórico de atividades</button>
    </div>

    <section id="pharm-overview" class="pharmacy-pane card-pro p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Distribuição de estoque</h2>
        <canvas id="stockChart" height="110"></canvas>
        <div id="stockChartLegend" class="mt-4 grid sm:grid-cols-2 gap-2 text-sm"></div>
    </section>

    <section id="pharm-catalog" class="pharmacy-pane card-pro p-6 hidden" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Todos os itens cadastrados</h2>

        @if ($medicines->isEmpty())
            <p class="text-gray-600">Nenhum fármaco cadastrado ainda.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                        <tr>
                            <th class="px-3 py-3">Nome</th>
                            <th class="px-3 py-3">Nome genérico</th>
                            <th class="px-3 py-3">Categoria</th>
                            <th class="px-3 py-3">Dosagem</th>
                            <th class="px-3 py-3">Unidade</th>
                            <th class="px-3 py-3">Concentração</th>
                            <th class="px-3 py-3">Forma</th>
                            <th class="px-3 py-3">Apresentação</th>
                            <th class="px-3 py-3">Tipo embalagem</th>
                            <th class="px-3 py-3">Qtd/embalagem</th>
                            <th class="px-3 py-3">Fabricante</th>
                            <th class="px-3 py-3">País origem</th>
                            <th class="px-3 py-3">FNM</th>
                            <th class="px-3 py-3">Validade</th>
                            <th class="px-3 py-3">Exige receita</th>
                            <th class="px-3 py-3">Estoque</th>
                            <th class="px-3 py-3">Preço</th>
                            <th class="px-3 py-3">Visibilidade</th>
                            <th class="px-3 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @foreach ($medicines as $medicine)
                        @php
                            $today = now()->startOfDay();
                            $isExpired = $medicine->data_validade && $medicine->data_validade->lt($today);
                            $isExpiringSoon = $medicine->data_validade
                                && $medicine->data_validade->gte($today)
                                && $medicine->data_validade->lte($today->copy()->addDays(30));
                            $isActive = (bool) $medicine->pivot->ativo;
                            $medicineNameRaw = (string) ($medicine->nome ?: $medicine->name);
                            $medicineName = preg_replace('/\s*\((?:Lote\s*Teste\s*)?(?:Vencido|Vence (?:em|dentro de) 30 dias)\)\s*$/iu', '', $medicineNameRaw) ?: $medicineNameRaw;
                        @endphp
                        <tr class="{{ $isExpiringSoon ? 'bg-orange-50 hover:bg-orange-100' : 'hover:bg-gray-50' }}">
                            <td class="px-3 py-3 font-semibold">
                                {{ $medicineName }}
                                @if ($isExpired)
                                    <span class="text-xs font-semibold text-red-600">(Vencido)</span>
                                @elseif ($isExpiringSoon)
                                    <span class="text-xs font-semibold text-amber-500">(Vence dentro de 30 dias)</span>
                                @endif
                            </td>
                            <td class="px-3 py-3">{{ $medicine->nome_generico ?: $medicine->active_ingredient ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $medicine->categoria?->nome ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $medicine->dosage ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $medicine->unidade_dosagem ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $medicine->concentracao ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $medicine->forma_farmaceutica ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $medicine->presentation ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $medicine->tipo_embalagem ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $medicine->quantidade_por_embalagem ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $medicine->fabricante ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $medicine->pais_de_origem ?: 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $medicine->codigo_fnm ?: 'N/A' }}</td>
                            <td class="px-3 py-3">
                                @if ($medicine->data_validade)
                                    <span class="{{ $isExpired ? 'text-red-600 font-semibold' : ($isExpiringSoon ? 'text-amber-500 font-semibold' : '') }}">
                                        {{ $medicine->data_validade->format('d/m/Y') }}
                                    </span>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="px-3 py-3">{{ $medicine->exige_receita ? 'Sim' : 'Não' }}</td>
                            <td class="px-3 py-3">{{ $medicine->pivot->estoque }}</td>
                            <td class="px-3 py-3">MZN {{ number_format($medicine->pivot->preco, 2, ',', '.') }}</td>
                            <td class="px-3 py-3">
                                @if ($isExpired && ! $isActive)
                                    <button type="button"
                                            data-expired-visibility-trigger="1"
                                            class="inline-flex items-center px-2 py-1 text-xs rounded-full bg-gray-200 text-gray-500 cursor-not-allowed opacity-70"
                                            title="Fármaco vencido não pode ser exibido na busca.">
                                        Oculto
                                    </button>
                                @else
                                    <form method="POST" action="{{ route('pharmacy.medicines.visibility', $medicine) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="ativo" value="{{ $isActive ? 0 : 1 }}">
                                        <button type="submit"
                                                class="inline-flex items-center px-2 py-1 text-xs rounded-full {{ $isActive ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                                            {{ $isActive ? 'Visível' : 'Oculto' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td class="px-3 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('pharmacy.medicines.edit', $medicine) }}"
                                       class="inline-flex items-center justify-center w-8 h-8 border border-ideBlue text-ideBlue rounded-md hover:bg-ideBlue hover:text-white transition"
                                       title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form method="POST"
                                          action="{{ route('pharmacy.medicines.destroy', $medicine) }}"
                                          onsubmit="return confirm('Deseja remover este fármaco do catálogo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center w-8 h-8 border border-red-500 text-red-500 rounded-md hover:bg-red-500 hover:text-white transition"
                                                title="Remover">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section id="pharm-reservations" class="pharmacy-pane card-pro p-6 hidden" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Reservas recebidas</h2>

        @if ($reservas->isEmpty())
            <p class="text-gray-600">Nenhuma reserva recebida até o momento.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                        <tr>
                            <th class="px-3 py-3">#</th>
                            <th class="px-3 py-3">Paciente</th>
                            <th class="px-3 py-3">Itens</th>
                            <th class="px-3 py-3">Total</th>
                            <th class="px-3 py-3">Estado reserva</th>
                            <th class="px-3 py-3">Pagamento</th>
                            <th class="px-3 py-3">Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($reservas as $reserva)
                            @php
                                $totalReserva = $reserva->itens->sum(fn ($item) => (float) $item->preco * (int) $item->quantidade);
                                $estadoPagamento = $reserva->itens->pluck('estado_pagamento')->filter()->implode(', ');
                            @endphp
                            <tr class="hover:bg-gray-50 align-top">
                                <td class="px-3 py-3 font-semibold">#{{ $reserva->farmacia_reserva_id ?: $reserva->id }}</td>
                                <td class="px-3 py-3">
                                    <div class="font-semibold">{{ $reserva->paciente?->name ?: 'Paciente não identificado' }}</div>
                                    <div class="text-xs text-gray-500">{{ $reserva->paciente?->email }}</div>
                                </td>
                                <td class="px-3 py-3">
                                    <ul class="space-y-1">
                                        @foreach ($reserva->itens as $item)
                                            <li>{{ $item->medicamento?->nome ?: $item->medicamento?->name }} x{{ (int) $item->quantidade }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="px-3 py-3 font-semibold text-ideBlueDark">MZN {{ number_format($totalReserva, 2, ',', '.') }}</td>
                                <td class="px-3 py-3">
                                    @if ($reserva->estado === 'cancelada')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Cancelada
                                        </span>
                                    @elseif ($reserva->estado === 'pendente')
                                        <form method="POST" action="{{ route('pharmacy.reservations.status', $reserva) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="estado" value="confirmada">
                                            <button type="submit"
                                                    class="inline-flex items-center px-2.5 py-1 text-xs rounded-md border border-blue-600 text-blue-700 hover:bg-blue-600 hover:text-white transition">
                                                Confirmar reserva
                                            </button>
                                        </form>
                                    @elseif ($reserva->estado === 'confirmada')
                                        <form method="POST" action="{{ route('pharmacy.reservations.status', $reserva) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="estado" value="levantada">
                                            <input type="text"
                                                   id="pickup-code-{{ $reserva->id }}"
                                                   name="codigo_levantamento"
                                                   value="{{ old('codigo_levantamento') }}"
                                                   placeholder="QR code ou código de barras"
                                                   class="w-40 border border-gray-300 rounded-md px-2 py-1 text-xs uppercase tracking-wide focus:outline-none focus:ring-2 focus:ring-ideBlue"
                                                   required>
                                            <button type="button"
                                                    data-open-qr-scanner="1"
                                                    data-target-input-id="pickup-code-{{ $reserva->id }}"
                                                    class="inline-flex items-center px-2.5 py-1 text-xs rounded-md border border-ideBlue text-ideBlue hover:bg-ideBlue hover:text-white transition">
                                                Ler QR
                                            </button>
                                            <button type="submit"
                                                    class="inline-flex items-center px-2.5 py-1 text-xs rounded-md border border-green-600 text-green-700 hover:bg-green-600 hover:text-white transition">
                                                Marcar como levantada
                                            </button>
                                        </form>
                                    @elseif ($reserva->estado === 'levantada')
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Levantada
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                            {{ ucfirst((string) $reserva->estado) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 py-3">{{ $estadoPagamento !== '' ? strtoupper($estadoPagamento) : 'N/A' }}</td>
                                <td class="px-3 py-3">{{ optional($reserva->criado_em)->format('d/m/Y H:i') ?: 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section id="pharm-notifications" class="pharmacy-pane card-pro p-6 hidden" data-aos="fade-up">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 class="text-lg font-bold text-ideBlueDark">Histórico de atividades e notificações</h2>
            <form method="POST" action="{{ route('pharmacy.notifications.read_all') }}">
                @csrf
                <button type="submit" class="text-sm text-ideBlue hover:underline">Marcar todas como lidas</button>
            </form>
        </div>

        <div class="mb-6">
            <h3 class="font-semibold text-gray-700 mb-2">Lidas ({{ $oldNotifications->count() }})</h3>
            @if ($oldNotifications->isEmpty())
                <p class="text-sm text-gray-600">Ainda não existem notificações lidas.</p>
            @else
                <ul class="space-y-2">
                    @foreach ($oldNotifications as $notification)
                        <li class="text-sm p-3 rounded-lg border border-gray-200 bg-gray-50">
                            <p class="font-semibold">{{ $notification->title }}</p>
                            <p class="text-gray-700">{{ $notification->message }}</p>
                            <span class="text-xs text-gray-500">
                                Lida em: {{ $notification->read_at?->format('d/m/Y H:i') ?: $notification->created_at?->format('d/m/Y H:i') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

    </section>
</section>

<div id="pharmacyProfileModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-3xl rounded-2xl shadow-2xl p-6">
        <h3 class="text-lg font-bold text-ideBlueDark mb-4">Alterar dados do perfil</h3>
        <form method="POST" action="{{ route('pharmacy.profile.update') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold mb-1">Nome do gestor</label>
                <input name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Telefone</label>
                <input name="phone" type="text" value="{{ old('phone', auth()->user()->phone ?: $pharmacy->phone) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Nome da farmácia</label>
                <input name="nome" type="text" value="{{ old('nome', $pharmacy->nome) }}" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Número da licença</label>
                <input name="numero_licenca" type="text" value="{{ old('numero_licenca', $pharmacy->numero_licenca ?: $pharmacy->cnpj) }}" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Endereço</label>
                <input name="endereco" type="text" value="{{ old('endereco', $pharmacy->endereco ?: $pharmacy->address) }}" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Cidade</label>
                <input name="cidade" type="text" value="{{ old('cidade', $pharmacy->cidade) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Província</label>
                <input name="provincia" type="text" value="{{ old('provincia', $pharmacy->provincia) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Horario de funcionamento</label>
                <input name="horario_funcionamento" type="text" value="{{ old('horario_funcionamento', $pharmacy->horario_funcionamento) }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
                <label class="mt-2 inline-flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" id="pharmacyProfile24h" name="atendimento_24h" value="1"
                           @checked(old('atendimento_24h', strtolower((string) ($pharmacy->horario_funcionamento ?? '')) === '24h'))
                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    Atendimento 24h (dia todo)
                </label>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Exibição na busca</label>
                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="mostrar_estoque_busca" value="1"
                           @checked(old('mostrar_estoque_busca', $pharmacy->mostrar_estoque_busca ?? true))
                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    Mostrar quantidade de estoque para pacientes
                </label>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Nova senha</label>
                <input name="password" type="password"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Confirmar nova senha</label>
                <input name="password_confirmation" type="password"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div class="md:col-span-2 flex justify-end gap-2 mt-2">
                <button type="button" id="closePharmacyProfileModal"
                        class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                    Cancelar
                </button>
                <button type="submit"
                        class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">
                    Guardar
                </button>
            </div>
        </form>
    </div>
</div>

<div id="pickupQrScannerModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">
        <h3 class="text-lg font-bold text-ideBlueDark mb-2">Ler QR Code</h3>
        <p class="text-sm text-gray-600 mb-4">Aponte a câmera para o QR do paciente para preencher o código automaticamente.</p>
        <div id="pickupQrScannerReader" class="rounded-lg overflow-hidden border border-gray-200 bg-gray-50"></div>
        <p id="pickupQrScannerError" class="text-xs text-red-600 mt-3 hidden"></p>
        <div class="mt-5 flex justify-end">
            <button type="button" id="closePickupQrScannerModal"
                    class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                Fechar
            </button>
        </div>
    </div>
</div>

<div id="expiredMedicineVisibilityModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl p-6">
        <h3 class="text-lg font-bold text-ideBlueDark mb-2">Ação não permitida</h3>
        <p class="text-sm text-gray-700">Fármaco vencido não pode ser exibido na busca.</p>
        <div class="mt-5 flex justify-end">
            <button type="button" id="closeExpiredMedicineVisibilityModal"
                    class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">
                Fechar
            </button>
        </div>
    </div>
</div>

<div id="pharmacySystemModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">
        <h3 class="text-lg font-bold text-ideBlueDark mb-4">Configurar notificações</h3>
        <form method="POST" action="{{ route('pharmacy.settings.update') }}">
            @csrf
            <div class="space-y-3 mb-5">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="notificar_vencidos" value="1" {{ !empty($pharmacySettings['notificar_vencidos']) ? 'checked' : '' }}
                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Alertar produtos vencidos</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="notificar_vencimento_proximo" value="1" {{ !empty($pharmacySettings['notificar_vencimento_proximo']) ? 'checked' : '' }}
                           class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Alertar vencimento em até 30 dias</span>
                </label>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" id="closePharmacySystemModal"
                        class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                    Cancelar
                </button>
                <button type="submit"
                        class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">
                    Salvar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script id="pharmacy-stock-chart-data" type="application/json">
{!! json_encode([
    'labels' => $medicines->map(function ($m) {
        $today = now()->startOfDay();
        $nome = (string) ($m->nome ?: $m->name);
        $nomeLimpo = preg_replace('/\s*\((?:Lote\s*Teste\s*)?(?:Vencido|Vence (?:em|dentro de) 30 dias)\)\s*$/iu', '', $nome) ?: $nome;

        if ($m->data_validade && $m->data_validade->lt($today)) {
            return "{$nomeLimpo} (Vencido)";
        }
        if ($m->data_validade && $m->data_validade->gte($today) && $m->data_validade->lte($today->copy()->addDays(30))) {
            return "{$nomeLimpo} (Vence dentro de 30 dias)";
        }

        return $nomeLimpo;
    })->take(8)->values(),
    'data' => $medicines->map(fn ($m) => (int) $m->pivot->estoque)->take(8)->values(),
    'statuses' => $medicines->map(function ($m) {
        $today = now()->startOfDay();
        if ($m->data_validade && $m->data_validade->lt($today)) {
            return 'expired';
        }
        if ($m->data_validade && $m->data_validade->gte($today) && $m->data_validade->lte($today->copy()->addDays(30))) {
            return 'expiring_soon';
        }

        return 'normal';
    })->take(8)->values(),
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
</script>
<script>
    const pTabs = document.querySelectorAll('.pharmacy-tab');
    const pPanes = document.querySelectorAll('.pharmacy-pane');

    pTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            pTabs.forEach((item) => item.className = 'pharmacy-tab px-4 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50');
            tab.className = 'pharmacy-tab px-4 py-2.5 rounded-lg bg-ideBlueDark text-white';

            pPanes.forEach((pane) => pane.classList.add('hidden'));
            document.getElementById(tab.dataset.target).classList.remove('hidden');
        });
    });

    const stockCtx = document.getElementById('stockChart');
    const stockLegend = document.getElementById('stockChartLegend');
    if (stockCtx) {
        const stockChartData = JSON.parse(
            document.getElementById('pharmacy-stock-chart-data')?.textContent || '{"labels":[],"data":[],"statuses":[]}'
        );
        const colorByStatus = {
            normal: '#168f44',
            expiring_soon: '#F59E0B',
            expired: '#DC2626',
        };
        const textColorByStatus = {
            normal: 'text-ideBlueDark',
            expiring_soon: 'text-amber-500',
            expired: 'text-red-600',
        };
        const barColors = (stockChartData.statuses || []).map((status) => colorByStatus[status] || colorByStatus.normal);

        new Chart(stockCtx, {
            type: 'bar',
            data: {
                labels: stockChartData.labels,
                datasets: [{
                    label: 'Estoque',
                    data: stockChartData.data,
                    backgroundColor: barColors
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true },
                    x: {
                        ticks: {
                            color: (context) => {
                                const status = stockChartData.statuses?.[context.index] || 'normal';
                                return colorByStatus[status] || colorByStatus.normal;
                            }
                        }
                    }
                }
            }
        });

        if (stockLegend) {
            stockLegend.innerHTML = '';
            stockChartData.labels.forEach((label, index) => {
                const status = stockChartData.statuses?.[index] || 'normal';
                const item = document.createElement('div');
                item.className = `rounded-md border border-gray-200 bg-gray-50 px-3 py-2 ${textColorByStatus[status] || textColorByStatus.normal}`;
                item.textContent = label;
                stockLegend.appendChild(item);
            });
        }
    }

    const profileModal = document.getElementById('pharmacyProfileModal');
    const systemModal = document.getElementById('pharmacySystemModal');
    const comunicadoCard = document.getElementById('pharmacySystemComunicadoCard');
    const fecharComunicadoCardBtn = document.getElementById('pharmacyCloseComunicadoCard');
    const expiredMedicineVisibilityModal = document.getElementById('expiredMedicineVisibilityModal');
    const closeExpiredMedicineVisibilityModal = document.getElementById('closeExpiredMedicineVisibilityModal');
    const pharmacyProfile24h = document.getElementById('pharmacyProfile24h');
    const pharmacyProfileSchedule = profileModal?.querySelector('input[name="horario_funcionamento"]');
    const pickupQrScannerModal = document.getElementById('pickupQrScannerModal');
    const closePickupQrScannerModal = document.getElementById('closePickupQrScannerModal');
    const pickupQrScannerError = document.getElementById('pickupQrScannerError');
    const pickupQrReaderElementId = 'pickupQrScannerReader';
    let pickupQrScanner = null;
    let pickupQrTargetInput = null;
    let pickupQrScannerRunning = false;

    const comunicadoDispensadoKey = 'pharmacy_comunicado_dispensado_id';
    if (comunicadoCard) {
        const comunicadoId = String(comunicadoCard.dataset.comunicadoId || '');
        const comunicadoDispensado = localStorage.getItem(comunicadoDispensadoKey);
        if (comunicadoId !== '' && comunicadoDispensado === comunicadoId) {
            comunicadoCard.classList.add('hidden');
        }

        fecharComunicadoCardBtn?.addEventListener('click', () => {
            if (comunicadoId !== '') {
                localStorage.setItem(comunicadoDispensadoKey, comunicadoId);
            }
            comunicadoCard.classList.add('hidden');
        });
    }

    document.querySelectorAll('[data-expired-visibility-trigger="1"]').forEach((button) => {
        button.addEventListener('click', () => {
            expiredMedicineVisibilityModal?.classList.remove('hidden');
            expiredMedicineVisibilityModal?.classList.add('flex');
        });
    });
    closeExpiredMedicineVisibilityModal?.addEventListener('click', () => {
        expiredMedicineVisibilityModal?.classList.add('hidden');
        expiredMedicineVisibilityModal?.classList.remove('flex');
    });
    expiredMedicineVisibilityModal?.addEventListener('click', (event) => {
        if (event.target === expiredMedicineVisibilityModal) {
            expiredMedicineVisibilityModal.classList.add('hidden');
            expiredMedicineVisibilityModal.classList.remove('flex');
        }
    });

    document.getElementById('openAdminProfileModal')?.addEventListener('click', () => {
        document.getElementById('navbarProfileMenu')?.classList.add('hidden');
        profileModal?.classList.remove('hidden');
        profileModal?.classList.add('flex');
    });
    document.getElementById('closePharmacyProfileModal')?.addEventListener('click', () => {
        profileModal?.classList.add('hidden');
    });

    pharmacyProfile24h?.addEventListener('change', () => {
        if (!pharmacyProfileSchedule) return;
        if (pharmacyProfile24h.checked) {
            pharmacyProfileSchedule.value = '24h';
            pharmacyProfileSchedule.readOnly = true;
        } else {
            pharmacyProfileSchedule.readOnly = false;
            if (pharmacyProfileSchedule.value.trim().toLowerCase() === '24h') {
                pharmacyProfileSchedule.value = '08:00 - 20:00';
            }
        }
    });
    if (pharmacyProfile24h?.checked && pharmacyProfileSchedule) {
        pharmacyProfileSchedule.value = '24h';
        pharmacyProfileSchedule.readOnly = true;
    }

    document.getElementById('openAdminSystemModal')?.addEventListener('click', () => {
        document.getElementById('navbarProfileMenu')?.classList.add('hidden');
        systemModal?.classList.remove('hidden');
        systemModal?.classList.add('flex');
    });
    document.getElementById('closePharmacySystemModal')?.addEventListener('click', () => {
        systemModal?.classList.add('hidden');
    });

    const normalizePickupCode = (value) => String(value || '').replace(/[^A-Za-z0-9]/g, '').toUpperCase();
    const showPickupQrError = (message) => {
        if (!pickupQrScannerError) return;
        if (!message) {
            pickupQrScannerError.textContent = '';
            pickupQrScannerError.classList.add('hidden');
            return;
        }

        pickupQrScannerError.textContent = message;
        pickupQrScannerError.classList.remove('hidden');
    };
    const stopPickupQrScanner = async () => {
        if (!pickupQrScanner) return;
        if (pickupQrScannerRunning) {
            try {
                await pickupQrScanner.stop();
            } catch (error) {
                console.error(error);
            }
        }
        try {
            await pickupQrScanner.clear();
        } catch (error) {
            console.error(error);
        }
        pickupQrScanner = null;
        pickupQrScannerRunning = false;
    };
    const closePickupQrModal = async () => {
        await stopPickupQrScanner();
        pickupQrTargetInput = null;
        pickupQrScannerModal?.classList.add('hidden');
        pickupQrScannerModal?.classList.remove('flex');
        showPickupQrError('');
    };
    const startPickupQrScanner = async () => {
        if (!pickupQrTargetInput) return;
        if (typeof window.Html5Qrcode === 'undefined') {
            showPickupQrError('Leitor de QR indisponível no momento. Recarregue a página e tente novamente.');
            return;
        }

        showPickupQrError('');
        pickupQrScanner = new Html5Qrcode(pickupQrReaderElementId);

        try {
            await pickupQrScanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                async (decodedText) => {
                    const normalized = normalizePickupCode(decodedText);
                    if (!normalized) return;
                    pickupQrTargetInput.value = normalized;
                    pickupQrTargetInput.dispatchEvent(new Event('input', { bubbles: true }));
                    pickupQrTargetInput.dispatchEvent(new Event('change', { bubbles: true }));
                    await closePickupQrModal();
                }
            );
            pickupQrScannerRunning = true;
        } catch (error) {
            console.error(error);
            showPickupQrError('Não foi possível acessar a câmera. Permita o acesso e tente novamente.');
            await stopPickupQrScanner();
        }
    };

    document.querySelectorAll('[data-open-qr-scanner="1"]').forEach((button) => {
        button.addEventListener('click', async () => {
            const targetInputId = String(button.getAttribute('data-target-input-id') || '');
            const targetInput = targetInputId ? document.getElementById(targetInputId) : null;
            if (!targetInput) {
                return;
            }

            pickupQrTargetInput = targetInput;
            pickupQrScannerModal?.classList.remove('hidden');
            pickupQrScannerModal?.classList.add('flex');
            await startPickupQrScanner();
        });
    });

    closePickupQrScannerModal?.addEventListener('click', async () => {
        await closePickupQrModal();
    });
    pickupQrScannerModal?.addEventListener('click', async (event) => {
        if (event.target === pickupQrScannerModal) {
            await closePickupQrModal();
        }
    });
</script>
@endpush



