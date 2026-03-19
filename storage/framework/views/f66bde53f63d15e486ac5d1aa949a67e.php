<?php $__env->startSection('title', 'IdeFarm | Alterar senha inicial'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>
<?php $__env->startSection('basic_footer', '1'); ?>
<?php $__env->startSection('hide_guest_login_button', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="mx-auto w-full max-w-xl rounded-2xl border border-gray-200 bg-white p-6 shadow-sm lg:p-8">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-900">Alterar senha inicial</h1>
        <p class="mt-2 text-sm text-gray-600">
            Para continuar, defina uma nova senha para a sua conta.
        </p>
    </div>

    <form method="POST" action="<?php echo e(route('password.force.update')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?>

        <div>
            <label for="password" class="mb-1 block text-sm font-semibold text-gray-700">Nova senha</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                minlength="8"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 outline-none ring-0 transition focus:border-ideBlue focus:ring-2 focus:ring-ideBlue/20"
            >
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-semibold text-gray-700">Confirmar senha</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
                minlength="8"
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 outline-none ring-0 transition focus:border-ideBlue focus:ring-2 focus:ring-ideBlue/20"
            >
        </div>

        <button
            type="submit"
            class="inline-flex w-full items-center justify-center rounded-lg bg-ideBlue px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-ideBlueDark"
        >
            Guardar nova senha
        </button>
    </form>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/auth/force-password-change.blade.php ENDPATH**/ ?>