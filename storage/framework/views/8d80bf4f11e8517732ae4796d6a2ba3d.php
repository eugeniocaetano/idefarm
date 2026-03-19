

<?php $__env->startSection('title', 'IdeFarm | Sobre Nos'); ?>

<?php $__env->startSection('content'); ?>

<section class="card-pro p-6 lg:p-10" data-aos="fade-up">

    <div class="grid lg:grid-cols-2 gap-8 items-center">

        <!-- TEXTO -->
        <div>
            <h1 class="text-3xl lg:text-4xl font-extrabold mb-4 text-ideBlueDark">
                Sobre o IdeFarm
            </h1>

            <p class="text-gray-600 leading-relaxed mb-4">
                O IdeFarm foi criado para reduzir o tempo entre a prescricao e a aquisicao do medicamento,
                conectando paciente, farmácia e gestao central em uma unica jornada digital.
            </p>

            <p class="text-gray-600 leading-relaxed">
                Nossa proposta combina experiencia de uso moderna, dados geograficos e controle operacional
                para tornar a localização de fármacos mais eficiente.
            </p>
        </div>

        <!-- IMAGEM -->
        <div>
            <img 
                src="https://images.unsplash.com/photo-1579165466741-7f35e4755660?auto=format&fit=crop&w=900&q=80"
                alt="Profissionais de saúde"
                class="w-full rounded-2xl shadow-xl"
            >
        </div>

    </div>

</section>

<?php $__env->stopSection(); ?>




<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pages\about.blade.php ENDPATH**/ ?>