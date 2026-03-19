@extends('layouts.app')

@section('title', 'IdeFarm | Detalhe da Farmacia')
@section('navbar_avatar_menu', '1')
@section('hide_footer', '1')

@section('content')
<section class="painel-dashboard">
    <div class="painel-hero" data-aos="fade-up">
        <p class="painel-hero-kicker">Administracao</p>
        <h1 class="painel-hero-title">Detalhes da Farmacia</h1>
        <p class="painel-hero-subtitle">{{ $pharmacy->nome }} | {{ $pharmacy->cidade ?: 'Cidade N/A' }}</p>
        <div class="mt-4">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Voltar ao painel
            </a>
        </div>
    </div>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Informações gerais</h2>
        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div><strong>Nome:</strong> {{ $pharmacy->nome }}</div>
            <div><strong>Estado:</strong> {{ ucfirst((string) $pharmacy->estado) }}</div>
            <div><strong>Licença:</strong> {{ $pharmacy->numero_licenca ?: $pharmacy->cnpj ?: 'N/A' }}</div>
            <div><strong>Email:</strong> {{ $pharmacy->email ?: ($pharmacy->user?->email ?: 'N/A') }}</div>
            <div><strong>Telefone:</strong> {{ $pharmacy->phone ?: ($pharmacy->user?->phone ?: 'N/A') }}</div>
            <div><strong>Gestor:</strong> {{ $pharmacy->user?->name ?: 'N/A' }}</div>
            <div class="md:col-span-2"><strong>Endereço:</strong> {{ $pharmacy->endereco ?: $pharmacy->address ?: 'N/A' }}</div>
            <div><strong>Cidade/Província:</strong> {{ $pharmacy->cidade ?: 'N/A' }}{{ $pharmacy->provincia ? ' / '.$pharmacy->provincia : '' }}</div>
            <div><strong>Horário:</strong> {{ $pharmacy->horario_funcionamento ?: 'N/A' }}</div>
            <div><strong>Latitude:</strong> {{ $pharmacy->latitude ?? 'N/A' }}</div>
            <div><strong>Longitude:</strong> {{ $pharmacy->longitude ?? 'N/A' }}</div>
            <div><strong>Motivo estado:</strong> {{ $pharmacy->motivo_estado ?: 'N/A' }}</div>
            <div><strong>Criado em:</strong> {{ optional($pharmacy->criado_em ?: $pharmacy->created_at)->format('d/m/Y H:i') ?: 'N/A' }}</div>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-4" data-aos="fade-up">
        <div class="metric-box p-4">
            <small class="text-gray-500">Reservas</small>
            <h3 class="text-2xl font-bold">{{ (int) ($salesSummary->total_reservas ?? 0) }}</h3>
        </div>
        <div class="metric-box p-4">
            <small class="text-gray-500">Itens vendidos</small>
            <h3 class="text-2xl font-bold">{{ (int) ($salesSummary->total_itens ?? 0) }}</h3>
        </div>
        <div class="metric-box p-4">
            <small class="text-gray-500">Total vendido</small>
            <h3 class="text-2xl font-bold">MZN {{ number_format((float) ($salesSummary->total_vendas ?? 0), 2, ',', '.') }}</h3>
        </div>
    </section>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Localização da farmácia</h2>
        <div id="admin-pharmacy-map"
             class="w-full rounded-xl border border-gray-200"
             style="height: 340px;"
             data-lat="{{ $pharmacy->latitude }}"
             data-lng="{{ $pharmacy->longitude }}"
             data-name="{{ e((string) ($pharmacy->nome ?? 'Farmacia')) }}"
             data-address="{{ e((string) ($pharmacy->endereco ?: $pharmacy->address ?: '')) }}"></div>
        <p id="admin-pharmacy-map-status" class="text-xs text-gray-500 mt-2"></p>
    </section>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Catálogo de fármacos</h2>
        @if ($medicines->isEmpty())
            <p class="text-sm text-gray-600">Sem fármacos cadastrados.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                        <tr>
                            <th class="px-3 py-3">Fármaco</th>
                            <th class="px-3 py-3">Categoria</th>
                            <th class="px-3 py-3">Preço</th>
                            <th class="px-3 py-3">Estoque</th>
                            <th class="px-3 py-3">Visível</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($medicines as $medicine)
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-3">{{ $medicine->nome ?: $medicine->name }}</td>
                                <td class="px-3 py-3">{{ $medicine->categoria?->nome ?: 'N/A' }}</td>
                                <td class="px-3 py-3">MZN {{ number_format((float) $medicine->pivot->preco, 2, ',', '.') }}</td>
                                <td class="px-3 py-3">{{ (int) $medicine->pivot->estoque }}</td>
                                <td class="px-3 py-3">{{ (bool) $medicine->pivot->ativo ? 'Sim' : 'Não' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="painel-card p-6" data-aos="fade-up">
        <h2 class="text-lg font-bold text-ideBlueDark mb-4">Últimas reservas</h2>
        @if ($reservas->isEmpty())
            <p class="text-sm text-gray-600">Sem reservas registradas.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-y border-gray-200 text-left text-gray-600">
                        <tr>
                            <th class="px-3 py-3">Reserva</th>
                            <th class="px-3 py-3">Paciente</th>
                            <th class="px-3 py-3">Estado</th>
                            <th class="px-3 py-3">Total</th>
                            <th class="px-3 py-3">Data</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($reservas as $reserva)
                            @php($total = $reserva->itens->sum(fn ($item) => (float) $item->preco * (int) $item->quantidade))
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-3">#{{ $reserva->farmacia_reserva_id ?: $reserva->id }}</td>
                                <td class="px-3 py-3">{{ $reserva->paciente?->name ?: 'N/A' }}</td>
                                <td class="px-3 py-3">{{ ucfirst((string) $reserva->estado) }}</td>
                                <td class="px-3 py-3">MZN {{ number_format($total, 2, ',', '.') }}</td>
                                <td class="px-3 py-3">{{ optional($reserva->criado_em)->format('d/m/Y H:i') ?: 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</section>
@endsection

@push('scripts')
<script>
    (() => {
        const mapContainer = document.getElementById('admin-pharmacy-map');
        const mapStatus = document.getElementById('admin-pharmacy-map-status');
        const lat = Number(mapContainer ? mapContainer.dataset.lat : '');
        const lng = Number(mapContainer ? mapContainer.dataset.lng : '');
        const pharmacyName = mapContainer ? String(mapContainer.dataset.name || 'Farmacia') : 'Farmacia';
        const address = mapContainer ? String(mapContainer.dataset.address || '') : '';

        if (!mapContainer) {
            return;
        }

        if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
            mapStatus.textContent = 'Coordenadas da farmácia não disponíveis.';
            return;
        }

        if (!window.L || typeof window.L.map !== 'function') {
            mapStatus.textContent = 'Mapa indisponível no momento.';
            return;
        }

        const map = L.map('admin-pharmacy-map').setView([lat, lng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const marker = L.marker([lat, lng]).addTo(map);
        marker.bindPopup(`<strong>${pharmacyName}</strong><br>${address}`).openPopup();
        mapStatus.textContent = `Latitude: ${lat.toFixed(6)} | Longitude: ${lng.toFixed(6)}`;
    })();
</script>
@endpush
