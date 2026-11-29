

<?php $__env->startSection('title', 'IdeFarm | Perfil do Administrador'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $adminUser = $user ?? auth()->user();
    $adminName = (string) ($adminUser?->name ?? 'Administrador');
    $adminEmail = (string) ($adminUser?->email ?? 'admin@idefarm.local');
    $adminRoleRaw = strtolower((string) ($adminUser?->role ?? 'admin'));
    $adminRole = match ($adminRoleRaw) {
        'admin', 'administrador' => 'Administrador',
        'pharmacy', 'farmacia', 'farmácia' => 'Farmácia',
        default => 'Paciente',
    };
    $adminInitial = function_exists('mb_substr')
        ? strtoupper(mb_substr($adminName, 0, 1, 'UTF-8'))
        : strtoupper(substr($adminName, 0, 1));
    $adminSince = $adminUser?->created_at ? $adminUser->created_at->format('d/m/Y') : 'N/A';
    $avatarUrl = !empty($adminUser?->avatar_path)
        ? \Illuminate\Support\Facades\Storage::url($adminUser->avatar_path)
        : null;
?>

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Administrador</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">Perfil</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Atualize seus dados de acesso e personalize sua conta.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="inline-flex items-center justify-center rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-theme-xs hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800">
                Voltar ao painel
            </a>
            <a href="<?php echo e(route('admin.settings')); ?>"
               class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                Preferências
            </a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="lg:col-span-2 rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">Dados do perfil</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Informações usadas no login e nas comunicações.</p>
                </div>
                <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-300">
                    <?php echo e($adminRole); ?>

                </span>
            </div>

            <form method="POST" action="<?php echo e(route('admin.profile.update')); ?>" enctype="multipart/form-data" class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                <?php echo csrf_field(); ?>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Imagem de perfil</label>
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="flex items-center gap-4">
                            <div class="relative">
                                <?php if($avatarUrl): ?>
                                    <img id="admin-avatar-preview" src="<?php echo e($avatarUrl); ?>" alt="Avatar do administrador"
                                         class="h-16 w-16 rounded-full object-cover border border-gray-200 dark:border-gray-700">
                                <?php else: ?>
                                    <div id="admin-avatar-fallback" class="h-16 w-16 rounded-full bg-brand-500 text-white flex items-center justify-center font-bold text-xl">
                                        <?php echo e($adminInitial); ?>

                                    </div>
                                    <img id="admin-avatar-preview" src="" alt="Pré-visualização" class="hidden h-16 w-16 rounded-full object-cover border border-gray-200 dark:border-gray-700">
                                <?php endif; ?>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800 dark:text-white"><?php echo e($adminName); ?></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Conta criada em <?php echo e($adminSince); ?></p>
                            </div>
                        </div>
                        <div class="flex-1">
                            <input id="admin-avatar-input" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp"
                                   class="block w-full text-sm text-gray-700 file:mr-3 file:rounded-md file:border-0 file:bg-brand-500 file:px-3 file:py-2 file:text-white hover:file:bg-brand-600 dark:text-gray-200">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Formatos: JPG, PNG ou WEBP. Máximo: 3MB.</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Nome</label>
                    <input name="name" type="text" value="<?php echo e(old('name', $adminUser->name)); ?>" required
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Email</label>
                    <input name="email" type="email" value="<?php echo e(old('email', $adminUser->email)); ?>" required
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Telefone</label>
                    <input name="phone" type="text" value="<?php echo e(old('phone', $adminUser->phone)); ?>"
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>
                <div class="hidden md:block"></div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Nova senha</label>
                    <input name="password" type="password"
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Confirmar nova senha</label>
                    <input name="password_confirmation" type="password"
                           class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                </div>

                <div class="md:col-span-2 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Preencha a senha apenas se desejar alterá-la.</p>
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-semibold text-white shadow-theme-xs hover:bg-brand-600">
                        Guardar alterações
                    </button>
                </div>
            </form>
        </section>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Resumo da conta</h3>
                <div class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Perfil</span>
                        <span class="font-semibold text-gray-800 dark:text-white"><?php echo e($adminRole); ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Email</span>
                        <span class="font-semibold text-gray-800 dark:text-white"><?php echo e($adminEmail); ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Conta criada</span>
                        <span class="font-semibold text-gray-800 dark:text-white"><?php echo e($adminSince); ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Status</span>
                        <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                            <?php echo e((bool) ($adminUser?->is_active ?? true) ? 'Ativo' : 'Inativo'); ?>

                        </span>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Ações rápidas</h3>
                <div class="mt-4 space-y-2 text-sm">
                    <a href="<?php echo e(route('admin.access_control')); ?>" class="flex items-center justify-between rounded-xl border border-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-200 dark:hover:bg-gray-800">
                        Controle de acesso
                        <i class="bi bi-shield-lock text-gray-400"></i>
                    </a>
                    <a href="<?php echo e(route('admin.comunicados')); ?>" class="flex items-center justify-between rounded-xl border border-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:text-gray-200 dark:hover:bg-gray-800">
                        Comunicados
                        <i class="bi bi-megaphone text-gray-400"></i>
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full flex items-center justify-between rounded-xl border border-red-200 px-3 py-2 text-red-600 hover:bg-red-50 dark:border-red-500/40 dark:hover:bg-red-500/10">
                            Terminar sessão
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const input = document.getElementById('admin-avatar-input');
        const preview = document.getElementById('admin-avatar-preview');
        const fallback = document.getElementById('admin-avatar-fallback');

        if (!input || !preview) return;

        input.addEventListener('change', (event) => {
            const file = event.target.files && event.target.files[0];
            if (!file) return;

            const url = URL.createObjectURL(file);
            preview.src = url;
            preview.classList.remove('hidden');
            if (fallback) fallback.classList.add('hidden');
        });
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\admin\profile.blade.php ENDPATH**/ ?>