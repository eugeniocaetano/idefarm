@extends('layouts.app')

@section('title', 'IdeFarm | Saúde do Sistema')
@section('navbar_avatar_menu', '1')
@section('hide_footer', '1')

@section('content')
<section class="painel-dashboard">
    <div class="painel-hero" data-aos="fade-up">
        <p class="painel-hero-kicker">Governança</p>
        <h1 class="painel-hero-title">Saúde do Sistema</h1>
        <p class="painel-hero-subtitle">Indicadores de qualidade de dados e pendências administrativas.</p>
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Voltar ao painel
            </a>
            <a href="{{ route('admin.saude.exportar_csv') }}" class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Exportar CSV
            </a>
        </div>
    </div>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Resumo</h2>
        <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach ($resumoSaude as $titulo => $quantidade)
                <div class="metric-box p-4">
                    <small class="text-gray-500">{{ $titulo }}</small>
                    <h3 class="text-2xl font-bold text-ideBlueDark">{{ $quantidade }}</h3>
                </div>
            @endforeach
        </div>
    </section>

    @php
        $totalPendenciasCriticas =
            (int) $farmaciasPendentesAntigas->count()
            + (int) $farmaciasSemLocalizacao->count()
            + (int) $farmaciasSemHorario->count();
        $totalPendenciasCatalogo =
            (int) $farmacosSemCategoria->count()
            + (int) $farmacosSemValidade->count()
            + (int) $farmacosPossivelmenteDuplicados->count();
        $nivelRisco = $totalPendenciasCriticas >= 15
            ? 'Alto'
            : ($totalPendenciasCriticas >= 5 ? 'Médio' : 'Baixo');
    @endphp

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Informações relevantes</h2>
        <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="metric-box p-4">
                <small class="text-gray-500">Pendências críticas (farmácias)</small>
                <h3 class="text-2xl font-bold text-red-600">{{ $totalPendenciasCriticas }}</h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Pendências de catálogo</small>
                <h3 class="text-2xl font-bold text-amber-600">{{ $totalPendenciasCatalogo }}</h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Risco operacional</small>
                <h3 class="text-2xl font-bold {{ $nivelRisco === 'Alto' ? 'text-red-600' : ($nivelRisco === 'Médio' ? 'text-amber-600' : 'text-green-600') }}">
                    {{ $nivelRisco }}
                </h3>
            </div>
            <div class="metric-box p-4">
                <small class="text-gray-500">Ação recomendada</small>
                <p class="text-sm font-semibold text-ideBlueDark mt-2">
                    {{ $farmaciasPendentesAntigas->count() > 0 ? 'Priorizar aprovação/bloqueio de farmácias pendentes.' : 'Manter monitoramento e saneamento de catálogo.' }}
                </p>
            </div>
        </div>
    </section>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Farmácias pendentes há mais de 3 dias</h2>
        @if ($farmaciasPendentesAntigas->isEmpty())
            <p class="text-sm text-gray-600">Sem pendências antigas de aprovação.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                    <tr>
                        <th class="px-3 py-3">Farmácia</th>
                        <th class="px-3 py-3">Licença</th>
                        <th class="px-3 py-3">Dias pendente</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @foreach ($farmaciasPendentesAntigas as $farmacia)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3">{{ $farmacia->nome }}</td>
                            <td class="px-3 py-3">{{ $farmacia->numero_licenca ?: $farmacia->cnpj ?: 'N/A' }}</td>
                            <td class="px-3 py-3 font-semibold text-amber-600">{{ $farmacia->dias_pendente }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="grid lg:grid-cols-2 gap-6">
        <div class="painel-card p-6" data-aos="fade-up">
            <h3 class="text-lg font-bold text-ideBlueDark mb-4">Farmácias sem geolocalização</h3>
            @if ($farmaciasSemLocalizacao->isEmpty())
                <p class="text-sm text-gray-600">Todas as farmácias possuem coordenadas.</p>
            @else
                <ul class="space-y-2 text-sm text-gray-700">
                    @foreach ($farmaciasSemLocalizacao as $farmacia)
                        <li class="p-2 rounded border border-gray-200 bg-gray-50">
                            {{ $farmacia->nome }} ({{ $farmacia->numero_licenca ?: 'Sem licença' }})
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="painel-card p-6" data-aos="fade-up">
            <h3 class="text-lg font-bold text-ideBlueDark mb-4">Farmácias sem horário completo</h3>
            @if ($farmaciasSemHorario->isEmpty())
                <p class="text-sm text-gray-600">Todas as farmácias possuem horário completo.</p>
            @else
                <ul class="space-y-2 text-sm text-gray-700">
                    @foreach ($farmaciasSemHorario as $farmacia)
                        <li class="p-2 rounded border border-gray-200 bg-gray-50">
                            {{ $farmacia->nome }} ({{ $farmacia->numero_licenca ?: 'Sem licença' }})
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section class="grid lg:grid-cols-2 gap-6">
        <div class="painel-card p-6" data-aos="fade-up">
            <h3 class="text-lg font-bold text-ideBlueDark mb-4">Fármacos sem categoria</h3>
            @if ($farmacosSemCategoria->isEmpty())
                <p class="text-sm text-gray-600">Todos os fármacos possuem categoria.</p>
            @else
                <ul class="space-y-2 text-sm text-gray-700">
                    @foreach ($farmacosSemCategoria as $farmaco)
                        <li class="p-2 rounded border border-gray-200 bg-gray-50">
                            {{ $farmaco->nome ?: $farmaco->name }} (ID {{ $farmaco->id }})
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="painel-card p-6" data-aos="fade-up">
            <h3 class="text-lg font-bold text-ideBlueDark mb-4">Fármacos sem validade</h3>
            @if ($farmacosSemValidade->isEmpty())
                <p class="text-sm text-gray-600">Todos os fármacos possuem validade.</p>
            @else
                <ul class="space-y-2 text-sm text-gray-700">
                    @foreach ($farmacosSemValidade as $farmaco)
                        <li class="p-2 rounded border border-gray-200 bg-gray-50">
                            {{ $farmaco->nome ?: $farmaco->name }} (ID {{ $farmaco->id }})
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Nomes de fármacos possivelmente duplicados</h2>
        @if ($farmacosPossivelmenteDuplicados->isEmpty())
            <p class="text-sm text-gray-600">Nenhuma duplicidade aparente encontrada.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                    <tr>
                        <th class="px-3 py-3">Nome normalizado</th>
                        <th class="px-3 py-3">Ocorrências</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @foreach ($farmacosPossivelmenteDuplicados as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3">{{ $item->chave }}</td>
                            <td class="px-3 py-3 font-semibold text-amber-600">{{ $item->quantidade }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</section>
@endsection
