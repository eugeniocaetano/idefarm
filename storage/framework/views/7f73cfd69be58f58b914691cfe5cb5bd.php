<?php $__env->startSection('title', 'IdeFarm | Perfil do Paciente'); ?>
<?php $__env->startSection('navbar_avatar_menu', '1'); ?>
<?php $__env->startSection('hide_footer', '1'); ?>

<?php $__env->startPush('head'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    /* Estilo customizado para o input de arquivo */
    input[type="file"]::file-selector-button {
        border: none;
        background: #0b2e5b;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s;
        margin-right: 1rem;
    }
    input[type="file"]::file-selector-button:hover {
        background: #1D4E89;
    }
</style>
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

        <div class="relative z-10 max-w-4xl mx-auto px-6">
            <div class="flex items-center gap-3 text-ideYellow font-bold uppercase tracking-widest text-xs mb-2">
                <i class="bi bi-person-badge"></i> Conta
            </div>
            <h1 class="text-3xl lg:text-4xl font-black italic tracking-tight">Meu <span class="text-ideYellow">Perfil</span></h1>
            <p class="text-blue-100 text-sm mt-2 font-light">Mantenha as suas informações atualizadas para um atendimento mais rápido nas farmácias.</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6">
        <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm p-8 lg:p-10">
            
            <form method="POST" action="<?php echo e(route('patient.profile.update')); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                
                <div class="flex flex-col sm:flex-row items-center gap-6 pb-8 border-b border-gray-100 mb-8">
                    <div class="relative group">
                        <?php
                            $avatarUrl = !empty($user->avatar_path) ? \Illuminate\Support\Facades\Storage::url($user->avatar_path) : null;
                        ?>
                        
                        <?php if($avatarUrl): ?>
                            <img src="<?php echo e($avatarUrl); ?>" alt="Avatar do paciente" class="w-28 h-28 rounded-full object-cover border-4 border-slate-50 shadow-md">
                        <?php else: ?>
                            <div class="w-28 h-28 rounded-full bg-gradient-to-br from-[#0b2e5b] to-[#1D4E89] text-white flex items-center justify-center font-black text-4xl shadow-md border-4 border-slate-50">
                                <?php echo e(strtoupper(substr((string) $user->name, 0, 1))); ?>

                            </div>
                        <?php endif; ?>
                        
                        <div class="absolute bottom-0 right-0 bg-ideYellow text-[#0b2e5b] w-8 h-8 rounded-full flex items-center justify-center border-2 border-white shadow-sm">
                            <i class="bi bi-camera-fill text-sm"></i>
                        </div>
                    </div>
                    
                    <div class="flex-1 w-full text-center sm:text-left">
                        <h3 class="font-bold text-[#0b2e5b] text-lg mb-1">Foto de Perfil</h3>
                        <p class="text-xs text-gray-400 mb-3">JPG, JPEG ou PNG. Tamanho máximo de 2MB.</p>
                        <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-sm text-gray-500">
                    </div>
                </div>

                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Informações Pessoais</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2">Nome Completo</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="bi bi-person"></i>
                            </div>
                            <input name="name" type="text" value="<?php echo e(old('name', $user->name)); ?>" required 
                                   class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-xl pl-10 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2">Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <input name="email" type="email" value="<?php echo e(old('email', $user->email)); ?>" required 
                                   class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-xl pl-10 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2">Telefone</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <input name="phone" type="text" value="<?php echo e(old('phone', $user->phone)); ?>" placeholder="+258..."
                                   class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-xl pl-10 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2">Endereço</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <input name="address" type="text" value="<?php echo e(old('address', $user->address)); ?>" placeholder="Ex: Av. Eduardo Mondlane..."
                                   class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-xl pl-10 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                        </div>
                    </div>
                </div>

                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6 pt-4 border-t border-gray-100">Segurança da Conta</h3>
                
                <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4 mb-6 text-sm text-amber-800 flex items-start gap-3">
                    <i class="bi bi-shield-lock-fill text-amber-500 mt-0.5"></i>
                    <p>Só preencha os campos abaixo se desejar alterar a sua palavra-passe. Caso contrário, deixe-os em branco.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                    <div>
                        <label class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2">Nova Palavra-passe</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="bi bi-key"></i>
                            </div>
                            <input name="password" type="password" placeholder="••••••••"
                                   class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-xl pl-10 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#0b2e5b] uppercase tracking-wide mb-2">Confirmar Nova Palavra-passe</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="bi bi-key-fill"></i>
                            </div>
                            <input name="password_confirmation" type="password" placeholder="••••••••"
                                   class="w-full bg-slate-50 border border-gray-200 text-gray-700 rounded-xl pl-10 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#26D48C]/50 focus:border-[#26D48C] transition-all">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-gray-100">
                    <a href="<?php echo e(route('patient.dashboard')); ?>" class="text-sm font-bold text-gray-400 hover:text-gray-600 transition">
                        Cancelar
                    </a>
                    <button type="submit" class="w-full sm:w-auto bg-[#eeb448] text-[#0b2e5b] px-8 py-3.5 rounded-full font-black italic hover:scale-105 transition shadow-lg flex items-center hover:bg-[#0b2e5b] hover:text-white justify-center gap-2">
                        <i class="bi bi-save"></i> Guardar Alterações
                    </button>
                </div>

            </form>
        </div>
    </main>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\patient\profile.blade.php ENDPATH**/ ?>