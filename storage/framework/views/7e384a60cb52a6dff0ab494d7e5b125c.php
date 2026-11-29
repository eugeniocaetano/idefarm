

<?php $__env->startSection('title', 'IdeFarm | Segurança e Privacidade'); ?>

<?php $__env->startPush('head'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
    .bg-main-green { background-color: #F2A93B; }
    .text-ideBlueDark { color: #0b2e5b; }
    .card-hover:hover { transform: translateY(-5px); transition: all 0.3s ease; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="font-sans text-gray-700 bg-white">
    
    <header class="relative py-20 bg-[#0b2e5b] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-15">
            <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=1920&q=80" 
                 class="w-full h-full object-cover" alt="Segurança Digital">
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-4xl lg:text-6xl font-black italic mb-4 tracking-tight">
                Sua Confiança é o nosso <span class="text-[#F2A93B]">Ativo</span>
            </h1>
            <p class="text-blue-100 text-lg max-w-2xl mx-auto font-light leading-relaxed">
                Na IdeFarm, aplicamos protocolos rigorosos para garantir que cada reserva e cada dado pessoal esteja sob proteção total.
            </p>
        </div>
    </header>

    <div class="w-full overflow-hidden leading-none -mt-1">
        <svg class="relative block w-full h-[50px] lg:h-[80px]" viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,0 C480,100 720,0 1200,100 L1200,120 L0,120 Z" fill="#0b2e5b"></path>
        </svg>
    </div>

    <main class="max-w-6xl mx-auto px-6 py-16">
        
        <div class="grid md:grid-cols-3 gap-8 mb-20">
            
            <div class="p-8 bg-slate-50 rounded-3xl border border-gray-100 card-hover shadow-sm">
                <div class="w-14 h-14 bg-white rounded-2xl shadow-md flex items-center justify-center mb-6 text-[#F2A93B]">
                    <i class="bi bi-shield-lock-fill text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-[#0b2e5b] mb-4">Proteção de Dados</h3>
                <ul class="space-y-3 text-sm text-gray-600">
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check2-circle text-[#F2A93B] mt-1"></i>
                        <span>Controle de acesso restrito por perfil (RBAC).</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check2-circle text-[#F2A93B] mt-1"></i>
                        <span>Criptografia de ponta a ponta em informações sensíveis.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check2-circle text-[#F2A93B] mt-1"></i>
                        <span>Uso exclusivo para finalidades operacionais de saúde.</span>
                    </li>
                </ul>
            </div>

            <div class="p-8 bg-slate-50 rounded-3xl border border-gray-100 card-hover shadow-sm text-white bg-[#0b2e5b]">
                <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center mb-6 text-[#F2A93B]">
                    <i class="bi bi-key-fill text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 text-[#0b2e5b]">Segurança da Conta</h3>
                <ul class="space-y-3 text-sm text-blue-100">
                    <li class="flex items-start gap-2">
                        <i class="bi bi-shield-check text-gray-600  mt-1"></i>
                        <span class="text-gray-600 ">Utilize palavras-passe fortes e exclusivas.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-shield-check text-gray-600  mt-1"></i>
                        <span class="text-gray-600 ">Jamais partilhe as suas credenciais de acesso.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-shield-check text-gray-600  mt-1"></i>
                        <span class="text-gray-600 ">Sempre termine a sessão em dispositivos públicos.</span>
                    </li>
                </ul>
            </div>

            <div class="p-8 bg-slate-50 rounded-3xl border border-gray-100 card-hover shadow-sm">
                <div class="w-14 h-14 bg-white rounded-2xl shadow-md flex items-center justify-center mb-6 text-red-500">
                    <i class="bi bi-exclamation-triangle-fill text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-[#0b2e5b] mb-4">Incidentes</h3>
                <p class="text-sm text-gray-600 leading-relaxed mb-4">
                    Monitoramos o sistema 24/7. Se identificar qualquer atividade suspeita ou tentativa de acesso não autorizado:
                </p>
                <a href="/contactos" class="text-sm font-bold text-[#0b2e5b] hover:underline flex items-center gap-2">
                    Contactar Suporte Imediato <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="bg-gray-50 rounded-3xl p-8 border border-dashed border-gray-300 flex flex-col md:flex-row items-center gap-8">
            <div class="hidden md:block">
                <i class="bi bi-info-square text-5xl text-[#0b2e5b]"></i>
            </div>
            <div>
                <h4 class="font-bold text-[#0b2e5b]">Compromisso com a Lei</h4>
                <p class="text-sm text-gray-500">
                    O IdeFarm opera em total conformidade com as regulamentações de proteção de dados e privacidade em vigor, garantindo que o tratamento de dados de saúde siga os padrões éticos e legais necessários.
                </p>
            </div>
        </div>

    </main>

    <section class="py-12 bg-[#f8fafc] text-center">
        <p class="text-sm text-gray-400 italic mb-0">
            Última atualização de segurança: <strong>15 de Março de 2026</strong>.
        </p>
    </section>

</div>
<?php $__env->stopSection(); ?> 

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pages\help-security.blade.php ENDPATH**/ ?>