

<?php $__env->startSection('title', 'IdeFarm | Rastreamento da Reserva'); ?>

<?php $__env->startPush('head'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    .bg-main-green { background-color: #F2A93B; }
    .text-ideBlueDark { color: #0b2e5b; }
    .step-line::before {
        content: "";
        position: absolute;
        top: 0;
        left: 28px;
        height: 100%;
        width: 2px;
        background: #e2e8f0;
        z-index: 0;
    }
    .step-item:last-child .step-line::before { display: none; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="font-sans text-gray-700 bg-white">
    
    <header class="relative py-20 bg-[#0b2e5b] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <img src="https://images.unsplash.com/photo-1586769852044-692d6e3703f0?auto=format&fit=crop&w=1920&q=80" 
                 class="w-full h-full object-cover" alt="Rastreamento">
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-4xl lg:text-6xl font-black italic mb-4 tracking-tight">
                Acompanhe a sua <span class="text-[#F2A93B]" >Reserva</span>
            </h1>
            <p class="text-blue-100 text-lg max-w-2xl mx-auto font-light">
                Transparência total: saiba exatamente em que fase se encontra a sua reserva de medicamentos.
            </p>
        </div>
    </header>

    <div class="w-full overflow-hidden leading-none -mt-1">
        <svg class="relative block w-full h-[50px] lg:h-[80px]" viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,0 C480,100 720,0 1200,100 L1200,120 L0,120 Z" fill="#0b2e5b"></path>
        </svg>
    </div>

    <main class="max-w-4xl mx-auto px-6 py-16">
        
        <div class="grid md:grid-cols-3 gap-12">
            
            <div class="md:col-span-2">
                <h2 class="text-2xl font-black text-[#F2A93B] uppercase italic mb-10 tracking-wide">Estados da Reserva</h2>
                
                <div class="space-y-0 relative">
                    <div class="flex gap-6 pb-10 step-item relative">
                        <div class="step-line"></div>
                        <div class="z-10 w-14 h-14 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 border-4 border-white shadow-sm">
                            <i class="bi bi-clock-history text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#0b2e5b] text-lg">Pendente</h3>
                            <p class="text-sm text-gray-500 mt-1">Sua reserva foi enviada com sucesso e está aguardando a validação de estoque pela farmácia escolhida.</p>
                        </div>
                    </div>

                    <div class="flex gap-6 pb-10 step-item relative">
                        <div class="step-line"></div>
                        <div class="z-10 w-14 h-14 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0 border-4 border-white shadow-sm">
                            <i class="bi bi-check-circle-fill text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#0b2e5b] text-lg">Confirmada</h3>
                            <p class="text-sm text-gray-500 mt-1">A farmácia confirmou a disponibilidade. Seu código de levantamento já está ativo no seu painel.</p>
                        </div>
                    </div>

                    <div class="flex gap-6 pb-10 step-item relative">
                        <div class="step-line"></div>
                        <div class="z-10 w-14 h-14 rounded-full bg-[#F2A93B]/15 text-[#F2A93B] flex items-center justify-center shrink-0 border-4 border-white shadow-sm">
                            <i class="bi bi-bag-check-fill text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#0b2e5b] text-lg">Levantada</h3>
                            <p class="text-sm text-gray-500 mt-1">Processo concluído! O medicamento foi entregue e o QR Code validado presencialmente.</p>
                        </div>
                    </div>

                    <div class="flex gap-6 step-item relative">
                        <div class="z-10 w-14 h-14 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0 border-4 border-white shadow-sm">
                            <i class="bi bi-x-circle-fill text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#0b2e5b] text-lg">Cancelada</h3>
                            <p class="text-sm text-gray-500 mt-1">A reserva foi encerrada. Isso pode ocorrer por solicitação sua ou por falta de levantamento no prazo estipulado.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-slate-50 p-6 rounded-3xl border border-gray-100">
                    <h4 class="font-bold text-[#F2A93B] mb-4 flex items-center gap-2">
                        <i class="bi bi-geo-alt-fill text-[#F2A93B]"></i> Onde acompanhar?
                    </h4>
                    <p class="text-xs leading-relaxed text-gray-600">
                        Após fazer o login, aceda ao seu <strong>Painel do Paciente</strong> e clique em "Minhas Reservas". Lá encontrará o histórico completo em tempo real.
                    </p>
                </div>

                <div class="bg-[#0b2e5b] p-6 rounded-3xl text-white shadow-xl">
                    <h4 class="font-bold text-[#F2A93B] mb-4 flex items-center gap-2">
                        <i class="bi bi-bell-fill"></i> Notificações
                    </h4>
                    <p class="text-xs leading-relaxed text-blue-100">
                        O sistema atualiza os estados automaticamente conforme a farmácia processa o atendimento. Fique atento ao seu e-mail para alertas de confirmação.
                    </p>
                </div>
            </div>

        </div>
    </main>

    <section class="py-16 bg-gray-50 border-t border-gray-100 text-center">
        <div class="max-w-7xl mx-auto px-6">
            <h3 class="text-xl font-bold text-[#0b2e5b] mb-6">TEM UMA RESERVA ATIVA AGORA?</h3>
            <a href="/dashboard" class="inline-flex items-center gap-2 bg-[#F2A93B] text-white px-10 py-4 rounded-full font-black italic hover:scale-105 transition shadow-lg">
                IR PARA MEU PAINEL <i class="bi bi-arrow-right-short text-2xl"></i>
            </a>
        </div>
    </section>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pages\help-tracking.blade.php ENDPATH**/ ?>