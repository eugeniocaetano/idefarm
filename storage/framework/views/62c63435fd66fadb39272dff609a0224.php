<?php $__env->startSection('title', 'IdeFarm | Cadastro da Farmacia'); ?>
<?php $__env->startSection('hide_layout_chrome', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="min-h-[100dvh] flex items-center justify-center bg-[#fff] px-4 py-8">
    <div class="w-full max-w-xl">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-7 md:p-8">
            <h1 class="text-2xl font-extrabold text-ideBlueDark mb-2">Cadastro concluido</h1>
            <p class="text-gray-600 mb-6">
                A farmácia <strong><?php echo e($pharmacy->nome); ?></strong> foi cadastrada e aguarda aprovação do administrador.
            </p>

            <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 mb-5">
                <p class="text-sm text-amber-900 mb-2">Guarde estes dados de acesso:</p>
                <p class="text-sm text-gray-800"><strong>Email:</strong> <?php echo e($loginEmail); ?></p>
                <p class="text-sm text-gray-800"><strong>Senha provisoria:</strong> <span class="font-mono"><?php echo e($temporaryPassword); ?></span></p>
                <p class="text-xs text-amber-900 mt-2">No primeiro login, sera obrigatorio alterar a senha.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="<?php echo e(route('login')); ?>"
                   class="inline-flex items-center justify-center bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">
                    Ir para login
                </a>
                <a href="<?php echo e(route('home')); ?>"
                   class="inline-flex items-center justify-center border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                    Voltar ao inicio
                </a>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\auth\register-pharmacy-success.blade.php ENDPATH**/ ?>