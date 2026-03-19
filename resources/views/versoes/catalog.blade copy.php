@extends('layouts.app')

@section('title', 'IdeFarm | Catalogo da Farmacia')
@section('navbar_avatar_menu', '1')
@section('hide_layout_chrome', '1')
@section('full_width', '1')
@section('hide_footer', '1')
@section('basic_footer', '1')

@push('head')
    @include('pharmacy.partials.paper-styles')
@endpush

@section('content')
<div class="pharmacy-dashboard">
    @include('pharmacy.partials.paper-sidebar', ['active' => 'catalog'])

    <div class="paper-main">
        @include('pharmacy.partials.paper-topbar', [
            'title' => 'Catalogo',
            'subtitle' => 'Itens cadastrados na farmacia',
            'pharmacyUnreadNotificationsCount' => $pharmacyUnreadNotificationsCount ?? 0,
            'topbarNotifications' => $topbarNotifications ?? collect(),
            'searchQuery' => $searchQuery ?? '',
        ])

        <div class="paper-content">
            <section class="paper-card paper-pane" data-aos="fade-up">
                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="paper-section-title">Todos os itens cadastrados</h2>
                        <p class="text-sm text-gray-500">Gerencie farmacos, visibilidade e validade.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('pharmacy.medicines.create') }}"
                           class="inline-flex items-center gap-2 rounded-lg bg-ideBlue px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-ideBlueDark transition">
                            <i class="bi bi-plus-lg"></i>
                            <span>Novo farmaco</span>
                        </a>
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap items-center gap-2" data-pharmacy-table-filter data-table-id="pharmacy-catalog-table">
                    <div class="relative">
                        <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text"
                               data-table-search
                                   placeholder="Pesquisar fármaco"
                                   class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                        </div>
                        <select data-table-filter data-filter-key="visibility"
                                class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                            <option value="">Visibilidade: todas</option>
                            <option value="visivel">Visível</option>
                            <option value="oculto">Oculto</option>
                        </select>
                        <select data-table-filter data-filter-key="validade"
                                class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                            <option value="">Validade: todas</option>
                            <option value="valido">Válido</option>
                            <option value="a-vencer">Vence em 30 dias</option>
                            <option value="vencido">Vencido</option>
                        </select>
                        <select data-table-filter data-filter-key="receita"
                                class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                            <option value="">Receita: todas</option>
                            <option value="sim">Exige receita</option>
                            <option value="nao">Sem receita</option>
                        </select>
                </div>
                @if (!empty($searchQuery))
                    <p class="text-sm text-gray-500 mb-3">
                        Resultados para <span class="font-semibold text-ideBlueDark">"{{ $searchQuery }}"</span>
                        <a href="{{ route('pharmacy.catalog') }}" class="ml-2 text-ideBlue hover:underline">Limpar</a>
                    </p>
                @endif

                @if ($medicines->isEmpty())
                    <p class="text-gray-600">
                        {{ !empty($searchQuery) ? 'Nenhum resultado encontrado para a pesquisa.' : 'Nenhum farmaco cadastrado ainda.' }}
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm" id="pharmacy-catalog-table">
                            <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                                <tr>
                                    <th class="px-3 py-3">Acoes</th>
                                    <th class="px-3 py-3">Nome</th>
                                    <th class="px-3 py-3">Nome generico</th>
                                    <th class="px-3 py-3">Categoria</th>
                                    <th class="px-3 py-3">Dosagem</th>
                                    <th class="px-3 py-3">Unidade</th>
                                    <th class="px-3 py-3">Concentracao</th>
                                    <th class="px-3 py-3">Forma</th>
                                    <th class="px-3 py-3">Apresentacao</th>
                                    <th class="px-3 py-3">Tipo embalagem</th>
                                    <th class="px-3 py-3">Qtd/embalagem</th>
                                    <th class="px-3 py-3">Fabricante</th>
                                    <th class="px-3 py-3">Pais origem</th>
                                    <th class="px-3 py-3">FNM</th>
                                    <th class="px-3 py-3">Validade</th>
                                    <th class="px-3 py-3">Exige receita</th>
                                    <th class="px-3 py-3">Estoque</th>
                                    <th class="px-3 py-3">Preco</th>
                                    <th class="px-3 py-3">Visibilidade</th>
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
                                        $highlightId = request('highlight');
                                    @endphp
                                    <tr data-highlight-id="medicine-{{ $medicine->id }}"
                                        data-visibility="{{ $isActive ? 'visivel' : 'oculto' }}"
                                        data-validade="{{ $isExpired ? 'vencido' : ($isExpiringSoon ? 'a-vencer' : 'valido') }}"
                                        data-receita="{{ $medicine->exige_receita ? 'sim' : 'nao' }}"
                                        class="{{ $isExpiringSoon ? 'bg-orange-50 hover:bg-orange-100 pharm-expiring-row' : 'hover:bg-gray-50' }} {{ $highlightId === 'medicine-'.$medicine->id ? 'paper-highlight' : '' }}">
                                        <td class="px-3 py-3">
                                            <div class="flex gap-2">
                                                <a href="{{ route('pharmacy.medicines.edit', $medicine) }}"
                                                   class="inline-flex items-center justify-center w-8 h-8 border border-ideBlue text-ideBlue rounded-md hover:bg-ideBlue hover:text-white transition"
                                                   title="Editar">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <form method="POST"
                                                      action="{{ route('pharmacy.medicines.destroy', $medicine) }}"
                                                      onsubmit="return confirm('Deseja remover este farmaco do catalogo?')">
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
                                        <td class="px-3 py-3">{{ $medicine->exige_receita ? 'Sim' : 'Nao' }}</td>
                                        <td class="px-3 py-3">{{ $medicine->pivot->estoque }}</td>
                                        <td class="px-3 py-3">MZN {{ number_format($medicine->pivot->preco, 2, ',', '.') }}</td>
                                        <td class="px-3 py-3">
                                            @if ($isExpired && ! $isActive)
                                                <button type="button"
                                                        data-expired-visibility-trigger="1"
                                                        class="inline-flex items-center px-2 py-1 text-xs rounded-full bg-gray-200 text-gray-500 cursor-not-allowed opacity-70"
                                                        title="Farmaco vencido nao pode ser exibido na busca.">
                                                    Oculto
                                                </button>
                                            @else
                                                <form method="POST" action="{{ route('pharmacy.medicines.visibility', $medicine) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="ativo" value="{{ $isActive ? 0 : 1 }}">
                                                    <button type="submit"
                                                            class="inline-flex items-center px-2 py-1 text-xs rounded-full {{ $isActive ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                                                        {{ $isActive ? 'Visivel' : 'Oculto' }}
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>
</div>
@endsection
