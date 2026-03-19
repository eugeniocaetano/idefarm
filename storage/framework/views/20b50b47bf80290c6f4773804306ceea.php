<?php $__env->startSection('title', 'IdeFarm | Contactos'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-12">
    <section class="page-hero" style="background-image: url('https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=2000&q=80');">
        <div class="page-hero-content">
            <span class="page-hero-kicker">IdeFarm</span>
            <h1 class="page-hero-title">Contactos</h1>
            <div class="page-hero-crumbs">
                <span>Home</span>
                <i class="bi bi-chevron-right"></i>
                <span>Contactos</span>
            </div>
        </div>
    </section>

    <section class="stats-strip">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="stat-card">
                <div class="stat-value">3</div>
                <p class="text-xs text-white/80">Passos para reservar</p>
            </div>
            <div class="stat-card">
                <div class="stat-value">1</div>
                <p class="text-xs text-white/80">Plataforma integrada</p>
            </div>
            <div class="stat-card">
                <div class="stat-value">2</div>
                <p class="text-xs text-white/80">Perfis principais</p>
            </div>
            <div class="stat-card">
                <div class="stat-value">0</div>
                <p class="text-xs text-white/80">Custo para pesquisar</p>
            </div>
        </div>
    </section>

    <section class="grid md:grid-cols-3 gap-6" data-aos="fade-up">
        <div class="soft-card">
            <div class="flex items-center gap-3 mb-3">
                <span class="w-11 h-11 rounded-full bg-ideBlue/10 text-ideBlue flex items-center justify-center"><i class="bi bi-telephone"></i></span>
                <h2 class="font-bold text-ideBlueDark">Atendimento geral</h2>
            </div>
            <p class="text-gray-600 text-sm">Telefone: (+258) 84 123 1234</p>
            <p class="text-gray-600 text-sm">Email: info@idefarm.co.mz</p>
            <p class="text-gray-600 text-sm mt-2">Horario: Segunda a Sabado, 08:00 - 18:00</p>
        </div>
        <div class="soft-card">
            <div class="flex items-center gap-3 mb-3">
                <span class="w-11 h-11 rounded-full bg-ideBlue/10 text-ideBlue flex items-center justify-center"><i class="bi bi-geo-alt"></i></span>
                <h2 class="font-bold text-ideBlueDark">Endereço</h2>
            </div>
            <p class="text-gray-600 text-sm">Beira, Província de Sofala, Moçambique.</p>
            <p class="text-gray-500 text-sm mt-2">Atendemos presencialmente mediante agendamento.</p>
        </div>
        <div class="soft-card">
            <div class="flex items-center gap-3 mb-3">
                <span class="w-11 h-11 rounded-full bg-ideBlue/10 text-ideBlue flex items-center justify-center"><i class="bi bi-info-circle"></i></span>
                <h2 class="font-bold text-ideBlueDark">Para que contactar-nos</h2>
            </div>
            <ul class="space-y-2 text-sm text-gray-600">
                <li>Duvidas sobre reservas, cancelamentos e devolucoes.</li>
                <li>Suporte a contas de farmácias e pacientes.</li>
                <li>Reportes tecnicos e solicitacoes institucionais.</li>
            </ul>
        </div>
    </section>

    <section class="card-pro p-6 lg:p-10" data-aos="fade-up">
        <div class="grid lg:grid-cols-2 gap-8 items-center">
            <div class="accent-frame">
                <img src="https://images.unsplash.com/photo-1502920514313-52581002a659?auto=format&fit=crop&w=1200&q=80" alt="Mapa de localização">
            </div>
            <div>
                <p class="section-kicker">Envie uma mensagem</p>
                <h2 class="section-title mt-2">Contacte a nossa equipa</h2>
                <p class="section-lede mt-3">Use os canais abaixo para suporte tecnico, operacional e comercial.</p>

                <div class="mt-6 space-y-3">
                    <div class="ghost-input">Seu nome</div>
                    <div class="ghost-input">Seu email</div>
                    <div class="ghost-input">Assunto</div>
                    <div class="ghost-input" style="min-height: 110px;">Mensagem</div>
                </div>

                <button type="button" disabled class="mt-5 bg-ideBlueDark text-white px-6 py-3 rounded-lg font-semibold opacity-70 cursor-not-allowed">
                    Enviar mensagem
                </button>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views/pages/contact.blade.php ENDPATH**/ ?>