

<?php $__env->startSection('title', 'IdeFarm | Cadastro Paciente'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>
<?php $__env->startSection('basic_footer', '1'); ?>

<?php $__env->startPush('head'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="font-sans text-gray-700 bg-slate-50 min-h-screen pb-20">

    <header class="relative py-12 bg-[#0b2e5b] text-white rounded-b-[2.5rem] shadow-xl mb-10 overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                <defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="2" fill="currentColor"/></pattern></defs>
                <rect width="100%" height="100%" fill="url(#dots)"/>
            </svg>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
            <span class="inline-block bg-[#26D48C] text-[#0b2e5b] text-[10px] font-black uppercase tracking-[0.2em] px-3 py-1 rounded-full mb-4">
                Novo Registro
            </span>
            <h1 class="text-3xl lg:text-4xl font-black italic tracking-tight">Criar Conta de <span class="text-[#26D48C]">Paciente</span></h1>
            <p class="text-blue-100 text-sm mt-2 font-light max-w-md mx-auto">Junte-se ao IdeFarm para localizar medicamentos e gerir as suas reservas com facilidade.</p>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-6" data-aos="fade-up">
        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm p-8 lg:p-12">
            
            <form method="POST" action="<?php echo e(route('register.patient.submit')); ?>" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php echo csrf_field(); ?>

                <div class="md:col-span-2">
                    <label for="name" class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2 ml-1">Nome Completo</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="bi bi-person"></i>
                        </div>
                        <input id="name" name="name" type="text" value="<?php echo e(old('name')); ?>" required placeholder="Como gostaria de ser chamado?"
                            class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-2xl pl-11 pr-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                    </div>
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2 ml-1">Telefone</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <input id="phone" name="phone" type="text" value="<?php echo e(old('phone')); ?>" placeholder="+258..."
                            class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-2xl pl-11 pr-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2 ml-1">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required placeholder="exemplo@email.com"
                            class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-2xl pl-11 pr-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label for="address" class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2 ml-1">Endereço Residencial</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <input id="address" name="address" type="text" value="<?php echo e(old('address')); ?>" required placeholder="Cidade, Bairro, Rua..."
                            class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-2xl pl-11 pr-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2 ml-1">Senha</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="bi bi-lock"></i>
                        </div>
                        <input id="password" name="password" type="password" required placeholder="••••••••"
                            class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-2xl pl-11 pr-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2 ml-1">Confirmar Senha</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <input id="password_confirmation" name="password_confirmation" type="password" required placeholder="••••••••"
                            class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-2xl pl-11 pr-4 py-3.5 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                    </div>
                </div>

                <div class="md:col-span-2 flex flex-col items-center gap-6 mt-6">
                    <button type="submit"
                        class="w-full bg-[#0b2e5b] text-white px-8 py-4 rounded-full font-black italic hover:bg-[#1D4E89] hover:scale-[1.02] transition shadow-lg flex items-center justify-center gap-2 group">
                        Criar Conta de Paciente
                        <i class="bi bi-arrow-right transition-transform group-hover:translate-x-1"></i>
                    </button>
                    
                    <p class="text-sm text-gray-400">
                        Já possui uma conta? 
                        <a href="<?php echo e(route('login')); ?>" class="text-[#0b2e5b] font-bold hover:underline">Iniciar Sessão</a>
                    </p>
                </div>
            </form>
        </div>
    </main>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\auth\register-patient.blade.php ENDPATH**/ ?>