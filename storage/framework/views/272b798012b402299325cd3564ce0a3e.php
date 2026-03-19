

<?php $__env->startSection('title', 'IdeFarm | Entrar'); ?>
<?php $__env->startSection('hide_layout_chrome', '1'); ?>

<?php $__env->startPush('head'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="min-h-[100dvh] flex items-center justify-center bg-white px-4 py-8 relative font-sans">

    <div class="w-full max-w-md relative z-10" data-aos="fade-up">

        <div class="bg-white rounded-[2.5rem] shadow-[0_10px_40px_-15px_rgba(0,0,0,0.1)] overflow-hidden border border-gray-100 p-4 md:p-10">

            <div class="text-center mb-10">
                <div class="inline-flex relative mb-4">

                    <img src="<?php echo e(asset('imagens/ideLogo.png')); ?>"
                        alt="IdeFarm Logo"
                        class="h-20 lg:h-16 w-auto object-contain transition-transform group-hover:scale-105 duration-300">
                </div>


                <div class="flex flex-col justify-center">
                    <span class="text-3xl lg:text-4xl font-black tracking-tight leading-none">
                        <span class="text-[#F2A93B]">iDe</span><span class="text-[#0F2F6B]">FaRm</span>
                    </span>
                    <span class="text-xs text-[#0F2F6B]/60 font-bold tracking-[0.2em] uppercase ml-1">
                        Moçambique
                    </span>
                </div>
                <p class="text-gray-400 text-sm font-medium mt-1">Bem-vindo de volta! Aceda à sua conta.</p>
            </div>

            <form method="POST" action="<?php echo e(route('login.submit')); ?>" class="space-y-5">
                <?php echo csrf_field(); ?>

                <div>
                    <label for="email" class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-widest mb-2 ml-1">Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#F2A93B] transition-colors">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                            placeholder="seu@email.com"
                            class="w-full bg-slate-50 border border-[#F2A93B] text-gray-700 rounded-2xl pl-11 pr-4 py-3.5 focus:outline-none  focus:bg-white focus:border-[#bb812b] transition-all">
                    </div>
                </div>

                <div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#26D48C] transition-colors">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <input id="password" type="password" name="password" required
                            placeholder="••••••••"
                            class="w-full bg-slate-50 border border-[#F2A93B] text-gray-700 rounded-2xl pl-11 pr-4 py-3.5 focus:outline-none  focus:bg-white focus:border-[#bb812b] transition-all">
                    </div>
                    <div class="flex justify-between items-center mb-2 ml-1">
                        <label for="password" class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-widest">Senha</label>
                        <a href="#" class="text-[14px] font-bold text-gray-400 hover:text-[#0b2e5b] transition">Esqueceu a senha?</a>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-[#0b2e5b] text-white font-black italic text-lg py-4 rounded-full hover:bg-[#F2A93B] hover:scale-[1.02] transition-all shadow-xl shadow-[#0b2e5b]/20 flex items-center justify-center gap-2 group">
                        Entrar
                        <i class="bi bi-arrow-right transition-transform group-hover:translate-x-1"></i>
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-8 border-t border-gray-50 text-center">
                <p class="text-sm text-gray-400">
                    Ainda não tem conta? <br class="md:hidden">
                    <?php if(!empty($registerAsPatient)): ?>
                    <a href="<?php echo e(route('register.patient', ['redirect' => $intendedUrl])); ?>"
                        class="inline-block mt-1 font-bold text-[#F2A93B] hover:text-[#0b2e5b] transition decoration-2 underline-offset-4 hover:underline">
                        Cadastre-se como paciente
                    </a>
                    <?php else: ?>
                    <a href="<?php echo e(route('register.pharmacy')); ?>"
                        class="inline-block mt-1 font-bold text-[#F2A93B] hover:text-[#0b2e5b] transition decoration-2 underline-offset-4 hover:underline">
                        Registar minha farmácia
                    </a>
                    <?php endif; ?>
                </p>
            </div>
            <a href="<?php echo e(route('home')); ?>" class="text-xs font-bold text-[#F2A93B] hover:text-[#0b2e5b] transition flex items-center justify-center gap-2 py-5">
                <i class="bi bi-house"></i> Voltar à página inicial
            </a>
        </div>
    </div>

    <div class="mt-8 text-center">
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/auth/login.blade.php ENDPATH**/ ?>