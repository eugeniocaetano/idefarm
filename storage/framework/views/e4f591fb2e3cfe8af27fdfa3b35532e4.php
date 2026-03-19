

<?php $__env->startSection('title', 'IdeFarm | Rastreamento da Reserva'); ?>

<?php $__env->startSection('content'); ?>
<section class="card-pro p-6 lg:p-10" data-aos="fade-up">
    <h1 class="text-3xl font-extrabold text-ideBlueDark mb-4">Rastreamento da Reserva</h1>
    <p class="text-gray-600 mb-6">Saiba como acompanhar cada etapa da sua reserva até a conclusao.</p>

    <div class="space-y-5 text-gray-700">
        <div>
            <h2 class="font-bold text-lg mb-2">1. Estados da reserva:</h2>
            <ul class="list-disc list-inside space-y-1">
                <li><strong>Pendente:</strong> reserva enviada e aguardando validação da farmácia.</li>
                <li><strong>Confirmada:</strong> farmácia confirmou disponibilidade para levantamento.</li>
                <li><strong>Levantada:</strong> reserva concluída com retirada do produto.</li>
                <li><strong>Cancelada:</strong> reserva encerrada por solicitacao do paciente ou da farmácia.</li>
            </ul>
        </div>

        <div>
            <h2 class="font-bold text-lg mb-2">2. Onde acompanhar:</h2>
            <p>Depois do login, o paciente pode consultar o histórico e o estado atual no painel da conta.</p>
        </div>

        <div>
            <h2 class="font-bold text-lg mb-2">3. Atualizacao de status:</h2>
            <p>Os estados sao atualizados pela farmácia conforme a evolucao do aténdimento.</p>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Documentos\Programacao\Projetos\IdeFarm\IdeFarm\resources\views\pages\help-tracking.blade.php ENDPATH**/ ?>