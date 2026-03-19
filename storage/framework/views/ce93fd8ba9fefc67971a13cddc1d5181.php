<?php $__env->startSection('title', 'IdeFarm | Perfil da Farmácia'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="painel-dashboard">
    <div class="painel-hero">
        <p class="painel-hero-kicker">Farmácia</p>
        <h1 class="painel-hero-title">Perfil da Farmácia</h1>
        <p class="painel-hero-subtitle">Atualize dados do gestor e informações institucionais.</p>
    </div>

    <section class="painel-card p-6">
        <form method="POST" action="<?php echo e(route('pharmacy.profile.update')); ?>" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php echo csrf_field(); ?>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">Imagem de perfil</label>
                <div class="flex items-center gap-4">
                    <?php
                        $avatarUrl = !empty($user->avatar_path) ? \Illuminate\Support\Facades\Storage::url($user->avatar_path) : null;
                    ?>
                    <?php if($avatarUrl): ?>
                        <img src="<?php echo e($avatarUrl); ?>" alt="Avatar do gestor" class="w-16 h-16 rounded-full object-cover border border-gray-200">
                    <?php else: ?>
                        <div class="w-16 h-16 rounded-full bg-ideBlueDark text-white flex items-center justify-center font-bold text-xl">
                            <?php echo e(strtoupper(substr((string) $user->name, 0, 1))); ?>

                        </div>
                    <?php endif; ?>
                    <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp"
                           class="block w-full text-sm text-gray-700 file:mr-3 file:px-3 file:py-2 file:rounded-md file:border-0 file:bg-ideBlue file:text-white hover:file:bg-ideBlueDark">
                </div>
            </div>

            <div><label class="block text-sm font-semibold mb-1">Nome do gestor</label><input name="name" type="text" value="<?php echo e(old('name', $user->name)); ?>" required class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div><label class="block text-sm font-semibold mb-1">Email</label><input name="email" type="email" value="<?php echo e(old('email', $user->email)); ?>" required class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div><label class="block text-sm font-semibold mb-1">Telefone</label><input name="phone" type="text" value="<?php echo e(old('phone', $user->phone ?: $pharmacy->phone)); ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div><label class="block text-sm font-semibold mb-1">Nome da farmácia</label><input name="nome" type="text" value="<?php echo e(old('nome', $pharmacy->nome)); ?>" required class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div><label class="block text-sm font-semibold mb-1">Número da licença</label><input name="numero_licenca" type="text" value="<?php echo e(old('numero_licenca', $pharmacy->numero_licenca ?: $pharmacy->cnpj)); ?>" required class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div><label class="block text-sm font-semibold mb-1">Endereço</label><input name="endereco" type="text" value="<?php echo e(old('endereco', $pharmacy->endereco ?: $pharmacy->address)); ?>" required class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div><label class="block text-sm font-semibold mb-1">Cidade</label><input name="cidade" type="text" value="<?php echo e(old('cidade', $pharmacy->cidade)); ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div><label class="block text-sm font-semibold mb-1">Província</label><input name="provincia" type="text" value="<?php echo e(old('provincia', $pharmacy->provincia)); ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div><label class="block text-sm font-semibold mb-1">Horário de funcionamento</label><input name="horario_funcionamento" type="text" value="<?php echo e(old('horario_funcionamento', $pharmacy->horario_funcionamento)); ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <label class="flex items-center gap-2 text-sm mt-7">
                <input type="checkbox" name="atendimento_24h" value="1" <?php if(old('atendimento_24h', strtolower((string) ($pharmacy->horario_funcionamento ?? '')) === '24h')): echo 'checked'; endif; ?> class="h-4 w-4 text-ideBlue rounded border-gray-300">
                Atendimento 24h
            </label>
            <div><label class="block text-sm font-semibold mb-1">Nova senha</label><input name="password" type="password" class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div><label class="block text-sm font-semibold mb-1">Confirmar nova senha</label><input name="password_confirmation" type="password" class="w-full border border-gray-300 rounded-lg px-3 py-2"></div>
            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="bg-ideBlue text-white px-4 py-2 rounded-lg hover:bg-ideBlueDark transition">Guardar alterações</button>
            </div>
        </form>
    </section>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pharmacy\profile.blade.php ENDPATH**/ ?>