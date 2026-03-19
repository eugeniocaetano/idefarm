

<?php $__env->startSection('title', 'IdeFarm | Painel do Paciente'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $lastSearch = is_array($lastSearch ?? null) ? $lastSearch : [];
    $lastPublicQuery = trim((string) session('patient_last_public_query', (string) ($lastSearch['query'] ?? '')));
    $hasLastSearch = $lastPublicQuery !== '';
    $searchBackUrl = $hasLastSearch
        ? route('public.search', ['q' => $lastPublicQuery])
        : route('home');
?>
<section class="painel-dashboard mb-8">
    <?php if(!empty($comunicadoAtivo)): ?>
        <div class="painel-card p-4 border border-amber-200 bg-amber-50" data-aos="fade-up">
            <p class="text-xs uppercase tracking-wide font-semibold text-amber-700">Comunicado do sistema</p>
            <p class="text-base font-bold text-amber-900 mt-1"><?php echo e($comunicadoAtivo->titulo); ?></p>
            <p class="text-sm text-amber-800 mt-1"><?php echo e($comunicadoAtivo->mensagem); ?></p>
        </div>
    <?php endif; ?>
    <div class="painel-hero" data-aos="fade-up">
        <p class="painel-hero-kicker">Paciente</p>
        <h1 class="painel-hero-title">Painel do Paciente</h1>
        <p class="painel-hero-subtitle">Acompanhe o estado das suas reservas e use o QR code ou código de barras para levantamento.</p>
        <div class="mt-4">
            <a href="<?php echo e($searchBackUrl); ?>"
               class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Voltar às farmácias com o fármaco
            </a>
        </div>
    </div>
</section>

<section id="patient-reservations" class="card-pro p-6 lg:p-10 mb-8" data-aos="fade-up">
    <h2 class="text-xl font-bold mb-4 text-ideBlueDark">Minhas reservas</h2>

    <?php if($reservas->isEmpty()): ?>
        <p class="text-gray-600">Você ainda não possui reservas confirmadas.</p>
    <?php else: ?>
        <div class="space-y-4">
            <?php $__currentLoopData = $reservas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reserva): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $reservaTotal = $reserva->itens->sum(fn ($item) => (float) $item->preco * (int) $item->quantidade);
                    $codigoLevantamento = trim((string) ($reserva->codigo_levantamento ?? ''));
                    $codigoFormatado = $codigoLevantamento !== '' && strlen($codigoLevantamento) === 8
                        ? substr($codigoLevantamento, 0, 4).'-'.substr($codigoLevantamento, 4)
                        : $codigoLevantamento;
                ?>
                <article class="border border-gray-200 rounded-xl p-4">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-3">
                        <div>
                            <p class="font-semibold text-ideBlueDark"><?php echo e($reserva->farmacia?->nome); ?></p>
                            <p class="text-sm text-gray-600">
                                Reserva #<?php echo e($reserva->farmacia_reserva_id ?: $reserva->id); ?> |
                                <?php echo e(optional($reserva->criado_em)->format('d/m/Y H:i') ?: 'Data não informada'); ?>

                            </p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                <?php echo e(ucfirst((string) $reserva->estado)); ?>

                            </span>
                            <p class="text-sm font-bold text-ideBlueDark mt-1">Total: MZN <?php echo e(number_format($reservaTotal, 2, ',', '.')); ?></p>
                        </div>
                    </div>

                    <ul class="space-y-1 text-sm text-gray-700">
                        <?php $__currentLoopData = $reserva->itens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <?php echo e($item->medicamento?->nome ?: $item->medicamento?->name); ?> |
                                Qtd: <?php echo e((int) $item->quantidade); ?> |
                                Pago: <?php echo e(strtoupper((string) ($item->estado_pagamento ?? 'N/A'))); ?>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>

                    <?php if($codigoLevantamento !== ''): ?>
                        <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2">
                            <p class="text-xs text-amber-800 font-semibold">Código para levantamento na farmácia (QR code ou código de barras)</p>
                            <p class="text-sm font-bold text-amber-900 tracking-wide"><?php echo e($codigoFormatado); ?></p>
                            <div class="mt-3 grid md:grid-cols-2 gap-3">
                                <div>
                                    <p class="text-[11px] text-amber-900 mb-1">QR code</p>
                                    <div id="qr-code-<?php echo e($reserva->id); ?>" class="bg-white border border-amber-200 rounded p-2 inline-block"></div>
                                </div>
                                <div>
                                    <p class="text-[11px] text-amber-900 mb-1">Código de barras</p>
                                    <svg id="barcode-code-<?php echo e($reserva->id); ?>" class="bg-white border border-amber-200 rounded px-2 py-1"></svg>
                                </div>
                            </div>
                            <span class="hidden pickup-code-value"
                                  data-qr-target="qr-code-<?php echo e($reserva->id); ?>"
                                  data-barcode-target="barcode-code-<?php echo e($reserva->id); ?>"><?php echo e($codigoLevantamento); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if(in_array((string) $reserva->estado, ['pendente', 'confirmada'], true)): ?>
                        <div class="mt-3">
                            <form method="POST" action="<?php echo e(route('patient.reservations.cancel', $reserva)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit"
                                        onclick="return confirm('Deseja cancelar esta reserva?')"
                                        class="inline-flex items-center px-3 py-1.5 text-xs rounded-md border border-red-500 text-red-600 hover:bg-red-500 hover:text-white transition">
                                    Cancelar reserva
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    document.querySelectorAll('.pickup-code-value').forEach((el) => {
        const code = (el.textContent || '').trim();
        if (!code) return;

        const qrTargetId = el.dataset.qrTarget;
        const barcodeTargetId = el.dataset.barcodeTarget;
        const qrTarget = qrTargetId ? document.getElementById(qrTargetId) : null;
        const barcodeTarget = barcodeTargetId ? document.getElementById(barcodeTargetId) : null;

        if (qrTarget && typeof QRCode !== 'undefined') {
            qrTarget.innerHTML = '';
            new QRCode(qrTarget, {
                text: code,
                width: 108,
                height: 108,
            });
        }

        if (barcodeTarget && typeof JsBarcode !== 'undefined') {
            JsBarcode(barcodeTarget, code, {
                format: 'CODE128',
                width: 1.7,
                height: 42,
                fontSize: 12,
                margin: 4,
                displayValue: false,
            });
        }
    });
</script>
<?php $__env->stopPush(); ?>






<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\patient\dashboard.blade.php ENDPATH**/ ?>