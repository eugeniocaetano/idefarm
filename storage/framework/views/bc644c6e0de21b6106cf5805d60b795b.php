

<?php $__env->startSection('title', 'IdeFarm | FAQ - Centro de Ajuda'); ?>

<?php $__env->startPush('head'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    .bg-main-green { background-color: #F2A93B; }
    .text-ideBlueDark { color: #0b2e5b; }
    .faq-shadow { box-shadow: 0 10px 30px -10px rgba(11, 46, 91, 0.1); }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="font-sans text-gray-700 bg-slate-50 min-h-screen">
    
    <header class="relative py-16 bg-[#0b2e5b] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1920&q=80" 
                 class="w-full h-full object-cover" alt="FAQ Background">
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <span class="text-[#F2A93B] font-bold uppercase tracking-widest text-sm mb-4 block">Centro de Ajuda</span>
            <h1 class="text-4xl lg:text-5xl font-black italic mb-6 tracking-tight">
                Como podemos <span class="text-[#F2A93B]">ajudar?</span>
            </h1>
            
            <div class="max-w-xl mx-auto relative group">
                <input type="text" placeholder="Pesquise sua dúvida aqui..." 
                       class="w-full py-4 px-6 rounded-full text-gray-800 focus:outline-none focus:ring-4 focus:ring-[#F2A93B]/30 transition-all shadow-2xl">
                <button class="absolute right-3 top-2 bg-[#F2A93B] p-2.5 rounded-full text-white hover:scale-105 transition">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </header>

    <div class="w-full overflow-hidden leading-none -mt-1">
        <svg class="relative block w-full h-[40px] lg:h-[60px]" viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,0 C480,100 720,0 1200,100 L1200,120 L0,120 Z" fill="#0b2e5b"></path>
        </svg>
    </div>

    <main class="max-w-5xl mx-auto px-6 py-12">
        <div class="grid lg:grid-cols-4 gap-8">
            
            <aside class="lg:col-span-1 space-y-2">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 px-4">Tópicos</h3>
                <button class="w-full flex items-center gap-3 px-4 py-3 bg-white text-[#0b2e5b] font-bold rounded-xl shadow-sm border-l-4 border-[#F2A93B]">
                    <i class="bi bi-search"></i> Pesquisa
                </button>
                <button class="w-full flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-white transition rounded-xl">
                    <i class="bi bi-wallet2"></i> Pagamentos
                </button>
                <button class="w-full flex items-center gap-3 px-4 py-3 text-gray-500 hover:bg-white transition rounded-xl">
                    <i class="bi bi-person-badge"></i> Conta
                </button>
            </aside>

            <div class="lg:col-span-3 space-y-4">
                
                <div class="bg-white rounded-2xl border border-gray-100 faq-shadow overflow-hidden">
                    <details class="group p-6" open>
                        <summary class="flex justify-between items-center cursor-pointer list-none">
                            <h3 class="text-lg font-bold text-[#0b2e5b]">Preciso de conta para pesquisar fármacos?</h3>
                            <span class="transition group-open:rotate-180 text-[#F2A93B]">
                                <i class="fas fa-chevron-down"></i>
                            </span>
                        </summary>
                        <div class="mt-4 text-gray-600 leading-relaxed border-t border-gray-50 pt-4">
                            Não. A pesquisa pública funciona sem autenticação. Qualquer cidadão pode localizar farmácias, verificar a disponibilidade de estoque e comparar preços sem a necessidade de login.
                        </div>
                    </details>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 faq-shadow overflow-hidden">
                    <details class="group p-6">
                        <summary class="flex justify-between items-center cursor-pointer list-none">
                            <h3 class="text-lg font-bold text-[#0b2e5b]">É obrigatório ter conta para realizar uma reserva?</h3>
                            <span class="transition group-open:rotate-180 text-[#F2A93B]">
                                <i class="fas fa-chevron-down"></i>
                            </span>
                        </summary>
                        <div class="mt-4 text-gray-600 leading-relaxed border-t border-gray-50 pt-4">
                            Sim. Para garantir a segurança da transação e o controle do levantamento, é necessário estar autenticado como <strong>Paciente</strong>. Isso permite que você receba o seu QR Code exclusivo de levantamento.
                        </div>
                    </details>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 faq-shadow overflow-hidden">
                    <details class="group p-6">
                        <summary class="flex justify-between items-center cursor-pointer list-none">
                            <h3 class="text-lg font-bold text-[#0b2e5b]">Como confirmar se a farmácia está aberta agora?</h3>
                            <span class="transition group-open:rotate-180 text-[#F2A93B]">
                                <i class="fas fa-chevron-down"></i>
                            </span>
                        </summary>
                        <div class="mt-4 text-gray-600 leading-relaxed border-t border-gray-50 pt-4">
                            Nos resultados da busca, cada farmácia exibe o seu horário de funcionamento atualizado. O sistema também exibe um selo de <span class="text-[#F2A93B] font-bold uppercase text-xs px-2 py-1 bg-[#F2A93B]/15 rounded">Aberto agora</span> para facilitar sua escolha.
                        </div>
                    </details>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 faq-shadow overflow-hidden">
                    <details class="group p-6">
                        <summary class="flex justify-between items-center cursor-pointer list-none">
                            <h3 class="text-lg font-bold text-[#0b2e5b]">Como funciona o cancelamento de reservas?</h3>
                            <span class="transition group-open:rotate-180 text-[#F2A93B]">
                                <i class="fas fa-chevron-down"></i>
                            </span>
                        </summary>
                        <div class="mt-4 text-gray-600 leading-relaxed border-t border-gray-50 pt-4">
                            Você pode cancelar uma reserva diretamente no seu painel de paciente enquanto o status for "Pendente". Caso já tenha sido efetuado um pagamento parcial, o reembolso seguirá as políticas específicas da farmácia parceira.
                        </div>
                    </details>
                </div>

                <div class="bg-[#0b2e5b] rounded-2xl p-6 text-white flex items-center gap-6 shadow-xl">
                    <div class="bg-amber-400 p-4 rounded-xl text-[#0b2e5b]">
                        <i class="bi bi-file-earmark-medical text-3xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold">Aviso sobre Receitas</h4>
                        <p class="text-sm text-blue-100">Medicamentos que exigem receita médica requerem o upload da foto da receita no momento da reserva.</p>
                    </div>
                </div>
        
            </div>
        </div>
    </main>

    <section class="py-16 bg-white border-t border-gray-100 mt-12">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h3 class="text-2xl font-bold text-[#0b2e5b] mb-4">Ainda não encontrou o que procura?</h3>
            <p class="text-gray-500 mb-8 max-w-xl mx-auto">Nossa equipa de suporte técnico e farmacêutico está pronta para lhe atender via canais digitais.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="mailto:suporte@idefarm.co.mz" class="flex items-center gap-2 bg-[#0b2e5b] text-white px-8 py-4 rounded-full font-bold hover:shadow-xl transition">
                    <i class="bi bi-envelope"></i> Enviar E-mail
                </a>
                
            </div>
        </div>
    </section>

    <a href="#" class="fixed bottom-6 right-6 bg-[#F2A93B] w-12 h-12 flex items-center justify-center rounded-full text-white shadow-lg hover:scale-110 transition">
        <i class="fas fa-arrow-up"></i>
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pages\help-faq.blade.php ENDPATH**/ ?>