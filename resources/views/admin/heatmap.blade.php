@extends('layouts.admin')

@section('title', 'IdeFarm | Mapa de Calor de Demanda')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Inteligência</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Mapa de Calor de Demanda</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Regiões com buscas sem resultado nos últimos 30 dias.</p>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-xs text-gray-500 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
            Período analisado: {{ $since->format('d/m/Y') }} até hoje
        </div>
    </div>

    <section class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Hotspots de demanda</h2>
            <div class="mt-4 space-y-3">
                @forelse ($hotspots as $spot)
                    @php
                        $intensity = $maxTotal > 0 ? ($spot->total / $maxTotal) : 0;
                        $width = max(10, (int) round($intensity * 100));
                    @endphp
                    <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-gray-800 dark:text-white">Lat {{ $spot->lat_bucket }}, Lng {{ $spot->lng_bucket }}</p>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $spot->total }} buscas sem resultado</span>
                        </div>
                        <div class="mt-3 h-2 w-full rounded-full bg-gray-100 dark:bg-gray-800">
                            <div class="h-2 rounded-full bg-brand-500" style="width: {{ $width }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">Sem dados suficientes para gerar o mapa de calor.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-bold text-gray-800 dark:text-white">Medicamentos mais procurados</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Termos com maior número de buscas sem estoque.</p>
            <div class="mt-4 space-y-3">
                @forelse ($topTerms as $term)
                    <div class="flex items-center justify-between rounded-xl border border-gray-200 px-3 py-2 dark:border-gray-800">
                        <span class="text-sm font-semibold text-gray-800 dark:text-white">{{ $term->term }}</span>
                        <span class="text-xs font-semibold text-amber-600">{{ $term->total }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">Sem buscas registradas.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
