<?php $__env->startSection('title', 'IdeFarm | Configurações da Farmácia'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="painel-dashboard">
    <div class="painel-hero">
        <p class="painel-hero-kicker">Farmácia</p>
        <h1 class="painel-hero-title">Configurações</h1>
        <p class="painel-hero-subtitle">Defina preferências de notificações, tema e exibição.</p>
    </div>

    <section class="painel-card p-6">
        <form method="POST" action="<?php echo e(route('pharmacy.settings.update')); ?>">
            <?php echo csrf_field(); ?>
            <div class="space-y-4 mb-6">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="notificar_vencidos" value="1" <?php echo e(!empty($pharmacySettings['notificar_vencidos']) ? 'checked' : ''); ?> class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Alertar produtos vencidos</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="notificar_vencimento_proximo" value="1" <?php echo e(!empty($pharmacySettings['notificar_vencimento_proximo']) ? 'checked' : ''); ?> class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Alertar vencimento em até 30 dias</span>
                </label>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="dark_mode" value="1" <?php echo e(!empty($user->dark_mode) ? 'checked' : ''); ?> class="h-4 w-4 text-ideBlue rounded border-gray-300">
                    <span class="text-sm">Ativar modo escuro</span>
                </label>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">Salvar configurações</button>
            </div>
        </form>
    </section>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pharmacy\settings.blade.php ENDPATH**/ ?>