
@extends('layouts.pharmacy')

@section('title', 'IdeFarm | Reservas da Farmacia')

@push('head')
    @include('pharmacy.partials.paper-styles')
@endpush

@section('content')
<div class="space-y-6">

    {{-- Mensagens de validação --}}
    @if ($errors->has('codigo_levantamento'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <div class="flex items-center gap-2 font-semibold">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Código de levantamento inválido
            </div>
            <p class="mt-1">
                {{ $errors->first('codigo_levantamento') }}
            </p>
        </div>
    @endif

    {{-- Mensagens de estado --}}
    @if (session('status'))
        <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-700">
            {{ session('status') }}
        </div>
    @endif

    <section class="paper-card paper-pane" data-aos="fade-up">
        <div class="space-y-3">
            <h2 class="paper-section-title">Reservas recebidas</h2>

            <div class="flex flex-wrap items-center gap-2"
                 data-pharmacy-table-filter
                 data-table-id="pharmacy-reservations-table">

                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           data-table-search
                           placeholder="Pesquisar reserva ou paciente"
                           class="h-10 w-64 rounded-lg border border-gray-200 bg-white pl-9 pr-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                </div>

                <select data-table-filter data-filter-key="status"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                    <option value="">Estado: todos</option>
                    <option value="pendente">Pendente</option>
                    <option value="confirmada">Confirmada</option>
                    <option value="levantada">Levantada</option>
                    <option value="cancelada">Cancelada</option>
                </select>

                <select data-table-filter data-filter-key="pagamento"
                        class="h-10 rounded-lg border border-gray-200 bg-white px-3 text-sm text-gray-700 shadow-theme-xs focus:border-ideBlue focus:outline-none">
                    <option value="">Pagamento: todos</option>
                    <option value="pago">Pago</option>
                    <option value="pendente">Pendente</option>
                    <option value="misto">Misto</option>
                    <option value="nao-informado">N/A</option>
                </select>
            </div>
        </div>

        @if ($reservas->isEmpty())
            <p class="text-gray-600">Nenhuma reserva recebida ate o momento.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm" id="pharmacy-reservations-table">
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
                                $totalReserva = $reserva->itens->sum(
                                    fn ($item) => (float) $item->preco * (int) $item->quantidade
                                );

                                $pagamentos = $reserva->itens->pluck('estado_pagamento')
                                    ->filter()
                                    ->map(fn ($status) => strtolower((string) $status))
                                    ->unique();

                                $estadoPagamento = $pagamentos->implode(', ');

                                $pagamentoStatus = $pagamentos->isEmpty()
                                    ? 'nao-informado'
                                    : ($pagamentos->count() === 1
                                        ? $pagamentos->first()
                                        : 'misto');

                                $highlightId = request('highlight');
                            @endphp

                            <tr data-highlight-id="reservation-{{ $reserva->id }}"
                                data-status="{{ strtolower((string) $reserva->estado) }}"
                                data-pagamento="{{ $pagamentoStatus }}"
                                data-filter-date="{{ optional($reserva->criado_em)->format('Y-m-d H:i:s') }}"
                                class="hover:bg-gray-50 align-top {{ $highlightId === 'reservation-'.$reserva->id ? 'paper-highlight' : '' }}">

                                <td class="px-3 py-3 font-semibold">
                                    #{{ $reserva->farmacia_reserva_id ?: $reserva->id }}
                                </td>

                                <td class="px-3 py-3">
                                    <div class="font-semibold">
                                        {{ $reserva->paciente?->name ?: 'Paciente nao identificado' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $reserva->paciente?->email }}
                                    </div>
                                </td>

                                <td class="px-3 py-3">
                                    <ul class="space-y-1">
                                        @foreach ($reserva->itens as $item)
                                            <li>
                                                {{ $item->medicamento?->nome ?: $item->medicamento?->name }}
                                                x{{ (int) $item->quantidade }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>

                                <td class="px-3 py-3 font-semibold text-ideBlueDark">
                                    MZN {{ number_format($totalReserva, 2, ',', '.') }}
                                </td>

                                <td class="px-3 py-3">
                                    @if ($reserva->estado === 'cancelada')

                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Cancelada
                                        </span>

                                    @elseif ($reserva->estado === 'pendente')

                                        {{-- Formulário para confirmar reserva --}}
                                        <form method="POST"
										  action="{{ route('pharmacy.reservations.status', $reserva) }}"
										  class="flex flex-wrap items-center gap-2"
										  data-no-ajax="1">

										@csrf
										@method('PATCH')

										<input type="hidden" name="estado" value="levantada">

										<input type="text"
											   id="pickup-code-{{ $reserva->id }}"
											   name="codigo_levantamento"
											   value="{{ old('codigo_levantamento') }}"
											   placeholder="QR code ou codigo de barras"
											   class="w-40 border {{ $errors->has('codigo_levantamento') ? 'border-red-500 bg-red-50' : 'border-gray-300' }} rounded-md px-2 py-1 text-xs uppercase tracking-wide focus:outline-none focus:ring-2 focus:ring-ideBlue"
											   required>

										<button type="button"
												data-open-qr-scanner="1"
												data-target-input-id="pickup-code-{{ $reserva->id }}">
											Ler QR
										</button>

										<button type="submit">
											Marcar como levantada
										</button>
									</form>

                                    @elseif ($reserva->estado === 'confirmada')

                                        {{-- Formulário para levantamento --}}
                                        {{-- IMPORTANTE: sem js-ajax-crud-form --}}
                                        <form method="POST"
                                              action="{{ route('pharmacy.reservations.status', $reserva) }}"
                                              class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="estado" value="levantada">

                                            <input type="text"
                                                   id="pickup-code-{{ $reserva->id }}"
                                                   name="codigo_levantamento"
                                                   value="{{ old('codigo_levantamento') }}"
                                                   placeholder="QR code ou codigo de barras"
                                                   autocomplete="off"
                                                   class="w-40 border {{ $errors->has('codigo_levantamento') ? 'border-red-500 bg-red-50' : 'border-gray-300' }} rounded-md px-2 py-1 text-xs uppercase tracking-wide focus:outline-none focus:ring-2 focus:ring-ideBlue"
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

                                <td class="px-3 py-3">
                                    {{ $estadoPagamento !== '' ? strtoupper($estadoPagamento) : 'N/A' }}
                                </td>

                                <td class="px-3 py-3">
                                    {{ optional($reserva->criado_em)->format('d/m/Y H:i') ?: 'N/A' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>

{{-- Modal do leitor QR Code --}}
<div id="pickupQrScannerModal"
     class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">
        <h3 class="text-lg font-bold text-ideBlueDark mb-2">
            Ler QR Code
        </h3>

        <p class="text-sm text-gray-600 mb-4">
            Aponte a camera para o QR do paciente para preencher o codigo automaticamente.
        </p>

        <div id="pickupQrScannerReader"
             class="rounded-lg overflow-hidden border border-gray-200 bg-gray-50">
        </div>

        <p id="pickupQrScannerError" class="text-xs text-red-600 mt-3 hidden"></p>

        <div class="mt-5 flex justify-end">
            <button type="button"
                    id="closePickupQrScannerModal"
                    class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                Fechar
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script data-ajax-exec src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script data-ajax-exec>
(function () {
    const pickupQrScannerModal = document.getElementById('pickupQrScannerModal');
    const closePickupQrScannerModal = document.getElementById('closePickupQrScannerModal');
    const pickupQrScannerError = document.getElementById('pickupQrScannerError');
    const pickupQrReaderElementId = 'pickupQrScannerReader';

    let pickupQrScanner = null;
    let pickupQrTargetInput = null;
    let pickupQrScannerRunning = false;

    const normalizePickupCode = (value) => {
        return String(value || '')
            .replace(/[^A-Za-z0-9]/g, '')
            .toUpperCase();
    };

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
            showPickupQrError(
                'Leitor de QR indisponivel no momento. Recarregue a pagina e tente novamente.'
            );
            return;
        }

        showPickupQrError('');

        pickupQrScanner = new Html5Qrcode(pickupQrReaderElementId);

        try {
            await pickupQrScanner.start(
                { facingMode: 'environment' },
                {
                    fps: 10,
                    qrbox: { width: 220, height: 220 }
                },
                async (decodedText) => {
                    const normalized = normalizePickupCode(decodedText);

                    if (!normalized) return;

                    pickupQrTargetInput.value = normalized;

                    pickupQrTargetInput.dispatchEvent(
                        new Event('input', { bubbles: true })
                    );

                    pickupQrTargetInput.dispatchEvent(
                        new Event('change', { bubbles: true })
                    );

                    await closePickupQrModal();
                }
            );

            pickupQrScannerRunning = true;

        } catch (error) {
            console.error(error);

            showPickupQrError(
                'Nao foi possivel acessar a camera. Permita o acesso e tente novamente.'
            );

            await stopPickupQrScanner();
        }
    };

    document.querySelectorAll('[data-open-qr-scanner="1"]').forEach((button) => {
        button.addEventListener('click', async () => {
            const targetInputId = String(
                button.getAttribute('data-target-input-id') || ''
            );

            const targetInput = targetInputId
                ? document.getElementById(targetInputId)
                : null;

            if (!targetInput) return;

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
})();
</script>
@endpush
