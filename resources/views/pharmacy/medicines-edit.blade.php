@extends('layouts.pharmacy')

@section('title', 'IdeFarm | Editar Farmaco')

@push('head')
    @include('pharmacy.partials.paper-styles')
@endpush

@section('content')
@php
    $isExpiredForVisibility = $medicine->data_validade && $medicine->data_validade->lt(now()->startOfDay());
@endphp

<div class="space-y-6">
            <div class="paper-profile-grid">
                <div class="paper-card paper-profile-card">
                    <div class="paper-profile-cover"></div>
                    <div class="paper-profile-body">
                        <div class="paper-profile-avatar">
                            <i class="bi bi-capsule"></i>
                        </div>
                        <h3 class="text-lg font-bold text-ideBlueDark">Editar farmaco</h3>
                        <p class="text-sm text-gray-500">{{ $medicine->nome ?: $medicine->name }}</p>
                        <div class="mt-4 text-xs text-gray-500 space-y-2">
                            <p>Ajuste estoque e preco para reservas.</p>
                            <p>Revise visibilidade e dados de busca.</p>
                        </div>
                        <div class="mt-5">
                            <a href="{{ route('pharmacy.catalog') }}" class="paper-btn">
                                <i class="bi bi-arrow-left"></i>
                                Voltar ao catalogo
                            </a>
                        </div>
                    </div>
                </div>

                <div class="paper-card paper-form-card">
                    <h3>Dados do farmaco</h3>
                    <form method="POST" action="{{ route('pharmacy.medicines.update', $medicine) }}" class="grid md:grid-cols-2 gap-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="nome" class="block mb-2 font-semibold text-sm">Nome</label>
                            <input id="nome" name="nome" type="text" value="{{ old('nome', $medicine->nome ?: $medicine->name) }}" required
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                        </div>

                        <div>
                            <label for="nome_generico" class="block mb-2 font-semibold text-sm">Nome generico</label>
                            <input id="nome_generico" name="nome_generico" type="text" value="{{ old('nome_generico', $medicine->nome_generico ?: $medicine->active_ingredient) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                        </div>

                        <div>
                            <label for="categoria_id" class="block mb-2 font-semibold text-sm">Categoria</label>
                            <select id="categoria_id" name="categoria_id" required
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                                <option value="">Selecione</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('categoria_id', $medicine->categoria_id) === (string) $category->id)>
                                        {{ $category->nome }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="dosage" class="block mb-2 font-semibold text-sm">Dosagem</label>
                            <input id="dosage" name="dosage" type="text" value="{{ old('dosage', $medicine->dosage) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                        </div>

                        <div>
                            <label for="unidade_dosagem" class="block mb-2 font-semibold text-sm">Unidade da dosagem</label>
                            <select id="unidade_dosagem" name="unidade_dosagem"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                                <option value="">Selecione</option>
                                @foreach (($formOptions['unidades_dosagem'] ?? []) as $item)
                                    <option value="{{ $item }}" @selected(old('unidade_dosagem', $medicine->unidade_dosagem) === $item)>{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="concentracao" class="block mb-2 font-semibold text-sm">Concentracao</label>
                            <input id="concentracao" name="concentracao" type="text" value="{{ old('concentracao', $medicine->concentracao) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                        </div>

                        <div>
                            <label for="tipo_embalagem" class="block mb-2 font-semibold text-sm">Tipo de embalagem</label>
                            <select id="tipo_embalagem" name="tipo_embalagem"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                                <option value="">Selecione</option>
                                @foreach (($formOptions['tipos_embalagem'] ?? []) as $item)
                                    <option value="{{ $item }}" @selected(old('tipo_embalagem', $medicine->tipo_embalagem) === $item)>{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="quantidade_por_embalagem" class="block mb-2 font-semibold text-sm">Quantidade por embalagem</label>
                            <input id="quantidade_por_embalagem" name="quantidade_por_embalagem" type="text" value="{{ old('quantidade_por_embalagem', $medicine->quantidade_por_embalagem) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                        </div>

                        <div>
                            <label for="forma_farmaceutica" class="block mb-2 font-semibold text-sm">Forma farmaceutica</label>
                            <select id="forma_farmaceutica" name="forma_farmaceutica"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                                <option value="">Selecione</option>
                                @foreach (($formOptions['formas_farmaceuticas'] ?? []) as $item)
                                    <option value="{{ $item }}" @selected(old('forma_farmaceutica', $medicine->forma_farmaceutica) === $item)>{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="fabricante" class="block mb-2 font-semibold text-sm">Fabricante</label>
                            <input id="fabricante" name="fabricante" type="text" value="{{ old('fabricante', $medicine->fabricante) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                        </div>

                        <div>
                            <label for="pais_de_origem" class="block mb-2 font-semibold text-sm">Pais de origem</label>
                            <input id="pais_de_origem" name="pais_de_origem" type="text" value="{{ old('pais_de_origem', $medicine->pais_de_origem) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                        </div>

                        <div>
                            <label for="data_validade" class="block mb-2 font-semibold text-sm">Data de validade</label>
                            <input id="data_validade" name="data_validade" type="date" value="{{ old('data_validade', optional($medicine->data_validade)->format('Y-m-d')) }}" min="{{ now()->toDateString() }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                        </div>

                        <div>
                            <label for="codigo_fnm" class="block mb-2 font-semibold text-sm">Codigo FNM</label>
                            <input id="codigo_fnm" name="codigo_fnm" type="number" min="0" value="{{ old('codigo_fnm', $medicine->codigo_fnm) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                        </div>

                        <div>
                            <label for="presentation" class="block mb-2 font-semibold text-sm">Apresentacao</label>
                            <select id="presentation" name="presentation"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                                <option value="">Selecione</option>
                                @foreach (($formOptions['apresentacoes'] ?? []) as $item)
                                    <option value="{{ $item }}" @selected(old('presentation', $medicine->presentation) === $item)>{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="estoque" class="block mb-2 font-semibold text-sm">Estoque</label>
                            <input id="estoque" name="estoque" type="number" min="0" value="{{ old('estoque', $inventory->estoque) }}" required
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                        </div>

                        <div>
                            <label for="preco" class="block mb-2 font-semibold text-sm">Preco</label>
                            <input id="preco" name="preco" type="number" min="0" step="0.01" value="{{ old('preco', $inventory->preco) }}" required
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-ideBlue focus:outline-none">
                        </div>

                        <div class="md:col-span-2 grid md:grid-cols-4 gap-4 mt-2">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="exige_receita_estoque" value="1"
                                       @checked(old('exige_receita_estoque', $inventory->exige_receita))
                                       class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                                <span class="text-sm">Exige receita (estoque)</span>
                            </label>

                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="exige_receita" value="1"
                                       @checked(old('exige_receita', $medicine->exige_receita))
                                       class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                                <span class="text-sm">Exige receita (medicamento)</span>
                            </label>

                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="is_controlled" value="1"
                                       @checked(old('is_controlled', $medicine->is_controlled))
                                       class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                                <span class="text-sm">Medicamento controlado</span>
                            </label>

                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="ativo" value="1"
                                       @checked(old('ativo', $inventory->ativo))
                                       @disabled($isExpiredForVisibility)
                                       class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue disabled:opacity-50 disabled:cursor-not-allowed">
                                <span class="text-sm">Visivel na pesquisa</span>
                            </label>
                        </div>

                        <div class="md:col-span-2 rounded-xl border border-gray-200 bg-gray-50 p-4">
                            <p class="text-sm font-semibold text-ideBlueDark mb-3">Informacoes visiveis na pesquisa</p>
                            <div class="grid md:grid-cols-2 gap-3">
                                <input type="hidden" name="mostrar_nome_generico_busca" value="0">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="mostrar_nome_generico_busca" value="1"
                                           @checked(old('mostrar_nome_generico_busca', $inventory->mostrar_nome_generico_busca ?? true))
                                           class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                                    <span class="text-sm">Mostrar nome generico</span>
                                </label>
                                <input type="hidden" name="mostrar_dosagem_busca" value="0">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="mostrar_dosagem_busca" value="1"
                                           @checked(old('mostrar_dosagem_busca', $inventory->mostrar_dosagem_busca ?? true))
                                           class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                                    <span class="text-sm">Mostrar dosagem</span>
                                </label>
                                <input type="hidden" name="mostrar_preco_busca" value="0">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="mostrar_preco_busca" value="1"
                                           @checked(old('mostrar_preco_busca', $inventory->mostrar_preco_busca ?? true))
                                           class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                                    <span class="text-sm">Mostrar preco</span>
                                </label>
                                <input type="hidden" name="mostrar_receita_busca" value="0">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="mostrar_receita_busca" value="1"
                                           @checked(old('mostrar_receita_busca', $inventory->mostrar_receita_busca ?? true))
                                           class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                                    <span class="text-sm">Mostrar exigencia de receita</span>
                                </label>
                                <input type="hidden" name="mostrar_estoque_item_busca" value="0">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox" name="mostrar_estoque_item_busca" value="1"
                                           @checked(old('mostrar_estoque_item_busca', $inventory->mostrar_estoque_item_busca ?? true))
                                           class="h-4 w-4 text-ideBlue border-gray-300 rounded focus:ring-ideBlue">
                                    <span class="text-sm">Mostrar estoque</span>
                                </label>
                            </div>
                        </div>

                        @if ($isExpiredForVisibility)
                            <div class="md:col-span-2">
                                <p class="text-xs text-amber-700">Farmaco vencido nao pode ser exibido na busca.</p>
                            </div>
                        @endif

                        <div class="md:col-span-2 mt-4">
                            <button type="submit"
                                    class="bg-ideBlue text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-ideBlueDark transition">
                                Atualizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

@endsection
