@extends('layouts.app')

@section('title', 'IdeFarm | Contactos')

@section('content')
<section class="card-pro p-6 lg:p-10" data-aos="fade-up">
    <h1 class="text-3xl font-extrabold text-ideBlueDark mb-4">Contactos</h1>
    <p class="text-gray-600 mb-6">Use os canais abaixo para suporte tecnico, operacional e comercial.</p>

    <div class="space-y-5 text-gray-700">
        <div>
            <h2 class="font-bold text-lg mb-2">1. Atendimento geral:</h2>
            <ul class="list-disc list-inside space-y-1">
                <li><strong>Telefone:</strong> (+258) 84 123 1234</li>
                <li><strong>Email:</strong> info@idefarm.co.mz</li>
                <li><strong>Horario:</strong> Segunda a Sabado, 08:00 - 18:00</li>
            </ul>
        </div>

        <div>
            <h2 class="font-bold text-lg mb-2">2. Endereço:</h2>
            <p>Beira, Província de Sofala, Moçambique.</p>
        </div>

        <div>
            <h2 class="font-bold text-lg mb-2">3. Para que contactar-nos:</h2>
            <ul class="list-disc list-inside space-y-1">
                <li>Duvidas sobre reservas, cancelamentos e devolucoes.</li>
                <li>Suporte a contas de farmácias e pacientes.</li>
                <li>Reportes tecnicos e solicitacoes institucionais.</li>
            </ul>
        </div>
    </div>
</section>
@endsection
