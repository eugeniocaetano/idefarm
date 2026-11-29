<?php $__env->startSection('title', 'IdeFarm | Cadastro Concluído'); ?>
<?php $__env->startSection('hide_layout_chrome', '1'); ?>

<?php $__env->startPush('head'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@700;800&display=swap');
    
    .font-mono-custom { font-family: 'JetBrains Mono', monospace; }
    
    .ticket-cut {
        position: relative;
    }
    .ticket-cut::before, .ticket-cut::after {
        content: '';
        position: absolute;
        top: 50%;
        width: 20px;
        height: 20px;
        background-color: #f8fafc; /* Mesma cor do fundo da section */
        border-radius: 50%;
        transform: translateY(-50%);
        z-index: 10;
    }
    .ticket-cut::before { left: -11px; box-shadow: inset -3px 0 5px rgba(0,0,0,0.03); }
    .ticket-cut::after { right: -11px; box-shadow: inset 3px 0 5px rgba(0,0,0,0.03); }

    @media print {
        .no-print { display: none; }
        .print-only { display: block !important; }
        body { background: white; }
        .ticket-box { border: 1px solid #eee; shadow: none; }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="min-h-screen flex items-center justify-center bg-[#f8fafc] px-4 py-12 relative overflow-hidden font-sans">
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#26D48C]/10 rounded-full blur-3xl opacity-50"></div>
    <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#0b2e5b]/10 rounded-full blur-3xl opacity-50"></div>

    <div class="w-full max-w-xl relative z-10" data-aos="zoom-in">
        
        <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_-12px_rgba(11,46,91,0.12)] overflow-hidden border border-gray-100 ticket-box">
            
            <div class="pt-12 pb-6 px-8 text-center">
                <div class="relative inline-flex mb-6">
                    <div class="absolute inset-0 bg-ideYellow rounded-full blur-xl opacity-20 animate-pulse"></div>
                    <div class="relative w-20 h-20 bg-ideYellow rounded-full flex items-center justify-center shadow-lg shadow-ideYellow/30">
                        <i class="bi bi-check-lg text-[#0b2e5b] text-4xl"></i>
                    </div>
                </div>
                <h1 class="text-3xl font-black text-[#0b2e5b] tracking-tight mb-2 italic">Cadastro <span class="text-ideYellow">Concluído!</span></h1>
                <p class="text-gray-500 text-sm font-medium">A sua conta foi configurada e está pronta para uso.</p>
            </div>

            <div class="px-8 pb-10 md:px-12">
                <div class="bg-slate-50 rounded-2xl p-5 text-center mb-8 border border-slate-100">
                    <p class="text-gray-600 text-sm leading-relaxed">
                        A farmácia <span class="text-[#0b2e5b] font-black italic"><?php echo e($pharmacy->nome); ?></span> foi registada. Enquanto aguarda a validação administrativa, guarde os seus dados de acesso:
                    </p>
                </div>

                <div class="ticket-cut mb-8">
                    <div class="bg-white border-2 border-dashed border-gray-200 rounded-3xl p-8 relative">
                        <div class="flex items-center justify-center gap-2 mb-6">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Credenciais de Acesso</span>
                        </div>
                        
                        <div class="space-y-6">
                            <div class="flex justify-between items-center border-b border-gray-50 pb-4">
                                <div>
                                    <span class="text-[10px] text-gray-400 uppercase font-bold block mb-1">E-mail de Login</span>
                                    <span class="text-[#0b2e5b] font-bold tracking-tight"><?php echo e($loginEmail); ?></span>
                                </div>
                                <div class="w-10 h-10 bg-slate-50 rounded-full flex items-center justify-center text-slate-300">
                                    <i class="bi bi-envelope-fill"></i>
                                </div>
                            </div>
                            
                            <div class="flex justify-between items-center">
                                <div>
                                    <span class="text-[10px] text-gray-400 uppercase font-bold block mb-1">Senha Temporária</span>
                                    <code class="text-2xl font-mono-custom font-black text-[#0b2e5b] tracking-tighter"><?php echo e($temporaryPassword); ?></code>
                                </div>
                                <button onclick="copyToClipboard('<?php echo e($temporaryPassword); ?>', this)" 
                                        class="group relative flex items-center justify-center w-12 h-12 bg-[#0b2e5b] text-white rounded-2xl hover:bg-[#1D4E89] transition-all shadow-md active:scale-95">
                                    <i class="bi bi-clipboard group-hover:scale-110 transition-transform"></i>
                                    <span id="copyTooltip" class="absolute -top-10 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] px-3 py-1.5 rounded-lg opacity-0 transition-opacity pointer-events-none">Copiado!</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <a href="<?php echo e(route('login')); ?>"
                       class="flex items-center justify-center gap-3 bg-[#0b2e5b] text-white w-full py-4 rounded-full font-black italic text-lg hover:bg-[#1D4E89] transition-all shadow-xl shadow-[#0b2e5b]/20 group">
                        Aceder à Minha Conta
                        <i class="bi bi-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    
                    <div class="grid grid-cols-2 gap-3 no-print">
                        <button onclick="window.print()" class="flex items-center justify-center gap-2 bg-white text-gray-600 border border-gray-200 py-3.5 rounded-full font-bold text-xs hover:bg-gray-50 transition-all">
                            <i class="bi bi-printer"></i> Imprimir
                        </button>
                        <a href="<?php echo e(route('home')); ?>" class="flex items-center justify-center gap-2 bg-white text-gray-600 border border-gray-200 py-3.5 rounded-full font-bold text-xs hover:bg-gray-50 transition-all">
                            <i class="bi bi-house"></i> Início
                        </a>
                    </div>
                </div>

                <div class="mt-8 flex items-start gap-4 p-4 bg-amber-50 rounded-2xl border border-amber-100">
                    <div class="bg-amber-100 p-2 rounded-lg text-amber-600">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <p class="text-[11px] text-amber-900 leading-tight font-medium">
                        <span class="font-bold block uppercase mb-1">Ação Requerida</span>
                        Esta é uma senha provisória gerada pelo sistema. Para sua segurança, será solicitado que a altere assim que efetuar o seu primeiro login.
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-10 text-center no-print">
            <p class="text-gray-400 text-sm">
                Alguma dúvida? <a href="#" class="text-[#0b2e5b] font-bold hover:underline">Contactar Suporte</a>
            </p>
        </div>
    </div>
</section>

<script>
    function copyToClipboard(text, btn) {
        navigator.clipboard.writeText(text).then(() => {
            const tooltip = document.getElementById('copyTooltip');
            const icon = btn.querySelector('i');
            
            tooltip.classList.replace('opacity-0', 'opacity-100');
            icon.classList.replace('bi-clipboard', 'bi-check2');
            btn.classList.add('bg-[#26D48C]');

            setTimeout(() => {
                tooltip.classList.replace('opacity-100', 'opacity-0');
                icon.classList.replace('bi-check2', 'bi-clipboard');
                btn.classList.remove('bg-[#26D48C]');
            }, 2000);
        });
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\auth\register-pharmacy-success.blade.php ENDPATH**/ ?>