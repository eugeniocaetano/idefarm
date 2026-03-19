<?php $__env->startSection('title', 'IdeFarm | Perfil do Administrador'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="painel-dashboard">
    <div class="painel-hero">
        <p class="painel-hero-kicker">Administrador</p>
        <h1 class="painel-hero-title">Perfil</h1>
        <p class="painel-hero-subtitle">Atualize seus dados de acesso e imagem de perfil.</p>
        <div class="mt-4">
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="inline-flex items-center justify-center border border-white/60 bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-white/30 transition">
                Voltar ao painel
            </a>
        </div>
    </div>

    <section class="painel-card p-6">
        <form method="POST" action="<?php echo e(route('admin.profile.update')); ?>" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php echo csrf_field(); ?>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">Imagem de perfil</label>
                <div class="flex items-center gap-4">
                    <?php
                        $avatarUrl = !empty($user->avatar_path)
                            ? \Illuminate\Support\Facades\Storage::url($user->avatar_path)
                            : null;
                    ?>
                    <?php if($avatarUrl): ?>
                        <img src="<?php echo e($avatarUrl); ?>" alt="Avatar do administrador" class="w-16 h-16 rounded-full object-cover border border-gray-200">
                    <?php else: ?>
                        <div class="w-16 h-16 rounded-full bg-ideBlueDark text-white flex items-center justify-center font-bold text-xl">
                            <?php echo e(strtoupper(substr((string) $user->name, 0, 1))); ?>

                        </div>
                    <?php endif; ?>
                    <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp"
                           class="block w-full text-sm text-gray-700 file:mr-3 file:px-3 file:py-2 file:rounded-md file:border-0 file:bg-ideBlue file:text-white hover:file:bg-ideBlueDark">
                </div>
                <p class="text-xs text-gray-500 mt-1">Formatos: JPG, PNG ou WEBP. Máximo: 3MB.</p>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Nome</label>
                <input name="name" type="text" value="<?php echo e(old('name', $user->name)); ?>" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Email</label>
                <input name="email" type="email" value="<?php echo e(old('email', $user->email)); ?>" required
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Telefone</label>
                <input name="phone" type="text" value="<?php echo e(old('phone', $user->phone)); ?>"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div></div>
            <div>
                <label class="block text-sm font-semibold mb-1">Nova senha</label>
                <input name="password" type="password"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Confirmar nova senha</label>
                <input name="password_confirmation" type="password"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-ideBlue">
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">
                    Guardar alterações
                </button>
            </div>
        </form>
    </section>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\profile.blade.php ENDPATH**/ ?>