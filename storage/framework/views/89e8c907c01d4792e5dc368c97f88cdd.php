<?php $__env->startSection('title', 'IdeFarm | Pagamento M-Pesa'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>
<?php $__env->startSection('basic_footer', '1'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>

<?php $__env->startSection('content'); ?>
<main class="min-h-screen bg-slate-50 px-4 py-10 text-slate-700 sm:px-6">
    <div class="mx-auto max-w-3xl">
        <a href="<?php echo e(route('patient.reservations.checkout', ['q' => $query])); ?>" class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-[#0b2e5b] hover:underline">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar aos métodos de pagamento
        </a>

        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <header class="bg-emerald-50 px-6 py-8 text-slate-900 sm:px-10">
                <div class="flex items-center gap-4">
                    <img src="<?php echo e(asset('imagens/mpesa-logo.png')); ?>" alt="M-Pesa" class="h-14 w-20 rounded-lg bg-white object-contain p-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.22em] text-emerald-800">Pagamento seguro</p>
                        <h1 class="mt-1 text-2xl font-black sm:text-3xl">Pagar com M-Pesa</h1>
                    </div>
                </div>
                <p class="mt-4 max-w-xl text-sm text-slate-700">Indique o número associado à sua carteira. O pedido de pagamento será enviado para esse telefone.</p>
            </header>

            <div class="grid gap-8 p-6 sm:p-10 md:grid-cols-[1fr_280px]">
                <form id="mpesa-form" class="space-y-5">
                    <?php echo csrf_field(); ?>
                    <label class="block text-sm font-bold !text-slate-900">Número M-Pesa
                        <input name="phone" type="tel" required inputmode="tel" autocomplete="tel" placeholder="841234567" pattern="(\+?258)?8[45][0-9]{7}" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base font-normal !text-slate-900 placeholder:!text-slate-500 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                        <span class="mt-1 block text-xs font-normal !text-slate-700">Aceita 84 ou 85, seguido de sete dígitos, com ou sem indicativo 258.</span>
                    </label>
                    <label class="block text-sm font-bold !text-slate-900">Nome do titular <span class="font-normal !text-slate-600">(opcional)</span>
                        <input name="customer_name" type="text" maxlength="120" autocomplete="name" value="<?php echo e($patient->name); ?>" class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base font-normal !text-slate-900 placeholder:!text-slate-500 outline-none transition focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    </label>
                    <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <input type="hidden" name="selected_item_ids[]" value="<?php echo e((int) $item['cart_item_id']); ?>">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <input type="hidden" name="q" value="<?php echo e($query); ?>">

                    <p id="mpesa-message" class="hidden rounded-xl p-3 text-sm font-semibold" aria-live="polite"></p>
                    <button id="mpesa-submit" type="submit" class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border-2 border-[#D9A441] bg-amber-300 px-5 py-4 font-black !text-[#0b2e5b] transition hover:bg-amber-400 disabled:cursor-wait disabled:opacity-60">
                        <i class="bi bi-shield-lock-fill !text-[#0b2e5b]" aria-hidden="true"></i>
                        <span>Pagar agora — MZN <?php echo e(number_format((float) ($checkoutData['valor_entrada_total'] ?? 0), 2, ',', '.')); ?></span>
                    </button>
                </form>

                <aside class="h-fit rounded-2xl bg-slate-50 p-5">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Valor calculado</p>
                    <p class="mt-2 text-3xl font-black text-[#0b2e5b]">MZN <?php echo e(number_format((float) ($checkoutData['valor_entrada_total'] ?? 0), 2, ',', '.')); ?></p>
                    <div class="my-5 border-t border-slate-200"></div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Itens selecionados</p>
                    <ul class="mt-3 space-y-2">
                        <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex justify-between gap-3 text-sm">
                                <span class="text-slate-600"><?php echo e($item['nome_medicamento']); ?> × <?php echo e((int) $item['quantidade']); ?></span>
                                <span class="whitespace-nowrap font-bold text-slate-800">MZN <?php echo e(number_format((float) $item['valor_entrada'], 2, ',', '.')); ?></span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </aside>
            </div>
        </section>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(() => {
    const form = document.getElementById('mpesa-form');
    const button = document.getElementById('mpesa-submit');
    const message = document.getElementById('mpesa-message');
    if (!form || !button || !message) return;

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        button.disabled = true;
            button.querySelector('span').textContent = 'A enviar pedido…';
        message.className = 'rounded-xl bg-slate-100 p-3 text-sm font-semibold text-slate-700';
        message.textContent = 'A contactar o serviço de pagamento…';
        message.classList.remove('hidden');

        const values = new FormData(form);
        const payload = {
            phone: String(values.get('phone') || ''),
            customer_name: String(values.get('customer_name') || ''),
            q: String(values.get('q') || ''),
            selected_item_ids: values.getAll('selected_item_ids[]').map(Number),
        };

        try {
            const response = await fetch(<?php echo json_encode(route('patient.reservations.mpesa.pay'), 15, 512) ?>, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            });
            const result = await response.json().catch(() => ({}));
            if (!response.ok) throw new Error(result.message || 'Não foi possível iniciar o pagamento.');

            if (result.status === 'pending') {
                message.className = 'rounded-xl bg-amber-50 p-3 text-sm font-semibold text-amber-800';
                message.textContent = `${result.message} Referência: ${result.reference}`;
                button.querySelector('span').textContent = 'Pedido enviado';
                return;
            }

            message.className = 'rounded-xl bg-emerald-50 p-3 text-sm font-semibold text-emerald-800';
            message.textContent = result.message || 'Pagamento confirmado.';
            if (result.redirect_url || result.success_url) {
                window.location.assign(result.redirect_url || result.success_url);
            }
        } catch (error) {
            message.className = 'rounded-xl bg-red-50 p-3 text-sm font-semibold text-red-700';
            message.textContent = error.message || 'Falha ao comunicar com o serviço M-Pesa.';
            button.disabled = false;
            button.querySelector('span').textContent = 'Tentar novamente';
        }
    });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/patient/mpesa-payment.blade.php ENDPATH**/ ?>