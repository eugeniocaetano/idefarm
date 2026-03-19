

<?php $__env->startSection('title', 'IdeFarm | Entrar'); ?>
<?php $__env->startSection('hide_layout_chrome', '1'); ?>

<?php $__env->startSection('content'); ?>
<section class="min-h-[100dvh] flex items-center justify-center bg-[#fff] px-4 py-8">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-7 md:p-8">
        <div class="flex justify-center mb-3">
            <img src="<?php echo e(asset('imagens/logo.jpg')); ?>" alt="IdeFarm logo" class="w-16 h-16 rounded-full object-cover ring-2 ring-ideYellow/60 shadow">
        </div>

        <h1 class="text-4xl font-extrabold text-center mb-2">
            <span class="text-ideYellow">Ide</span><span class="text-ideBlueDark">Farm</span>
        </h1>
        <p class="text-center text-gray-500 mb-7">Aceda a sua conta</p>

        <form method="POST" action="<?php echo e(route('login.submit')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <i class="bi bi-person-fill"></i>
                    </span>
                    <input id="email"
                           type="email"
                           name="email"
                           value="<?php echo e(old('email')); ?>"
                           required
                           autofocus
                           placeholder="Email"
                           class="w-full border border-gray-300 rounded-md pl-10 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-ideBlue/30 focus:border-ideBlue">
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Senha</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                        <i class="bi bi-lock-fill"></i>
                    </span>
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           placeholder="Senha"
                           class="w-full border border-gray-300 rounded-md pl-10 pr-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-ideBlue/30 focus:border-ideBlue">
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-ideBlue text-white font-semibold py-2.5 rounded-md hover:bg-ideYellow transition mt-1">
                Entrar
            </button>
        </form>

        <div class="mt-5 text-sm text-center text-gray-600">
            Não tem conta?
            <?php if(!empty($registerAsPatient)): ?>
                <a href="<?php echo e(route('register.patient', ['redirect' => $intendedUrl])); ?>" class="font-semibold text-ideYellow hover:underline">Cadastre-se como paciente</a>
            <?php else: ?>
                <a href="<?php echo e(route('register.pharmacy')); ?>" class="font-semibold text-ideYellow hover:underline">Cadastre-se como farmácia</a>
            <?php endif; ?>
        </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\auth\login.blade.php ENDPATH**/ ?>