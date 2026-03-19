<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\FarmaciaMedicamento;
use App\Models\Reserva;
use App\Models\ReservaItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FluxoReservaTest extends TestCase
{
    use RefreshDatabase;

    public function test_reservation_moves_through_confirmed_and_collected_states(): void
    {
        [$pharmacyUser, $pharmacy] = $this->createPharmacy();
        $patient = User::factory()->create([
            'role' => 'patient',
            'address' => 'Rua Paciente',
            'latitude' => -19.85,
            'longitude' => 34.85,
        ]);

        $medicine = Medicine::create([
            'name' => 'Paracetamol 500mg',
            'nome' => 'Paracetamol 500mg',
            'active_ingredient' => 'Paracetamol',
            'dosage' => '500mg',
        ]);

        FarmaciaMedicamento::query()->create([
            'farmacia_id' => $pharmacy->id,
            'medicamento_id' => $medicine->id,
            'estoque' => 10,
            'preco' => 10,
            'exige_receita' => false,
            'ativo' => true,
        ]);

        $reserva = Reserva::create([
            'paciente_id' => $patient->id,
            'farmacia_id' => $pharmacy->id,
            'farmacia_reserva_id' => 1,
            'estado' => 'pendente',
            'codigo_levantamento' => 'ABCD1234',
        ]);

        ReservaItem::create([
            'reserva_id' => $reserva->id,
            'medicamento_id' => $medicine->id,
            'quantidade' => 2,
            'preco' => 10,
            'estado_pagamento' => 'pago_paypal',
            'data_pagamento' => now()->toDateString(),
            'stock_baixado_em' => null,
        ]);

        $this->actingAs($pharmacyUser)
            ->patch(route('pharmacy.reservations.status', $reserva), [
                'estado' => 'confirmada',
            ])
            ->assertRedirect();

        $reserva->refresh();
        $this->assertSame('confirmada', $reserva->estado);

        $this->actingAs($pharmacyUser)
            ->patch(route('pharmacy.reservations.status', $reserva), [
                'estado' => 'levantada',
                'codigo_levantamento' => 'INVALIDO',
            ])
            ->assertSessionHasErrors('codigo_levantamento');

        $this->actingAs($pharmacyUser)
            ->patch(route('pharmacy.reservations.status', $reserva), [
                'estado' => 'levantada',
                'codigo_levantamento' => 'ABCD1234',
            ])
            ->assertRedirect();

        $reserva->refresh();
        $this->assertSame('levantada', $reserva->estado);

        $pivot = FarmaciaMedicamento::query()
            ->where('farmacia_id', $pharmacy->id)
            ->where('medicamento_id', $medicine->id)
            ->first();
        $this->assertSame(8, (int) $pivot?->estoque);

        $item = ReservaItem::query()->where('reserva_id', $reserva->id)->first();
        $this->assertNotNull($item?->stock_baixado_em);
    }

    private function createPharmacy(): array
    {
        $pharmacyUser = User::factory()->create([
            'role' => 'pharmacy',
            'address' => 'Rua Farmacia',
            'latitude' => -19.83,
            'longitude' => 34.84,
        ]);

        $pharmacy = Pharmacy::create([
            'user_id' => $pharmacyUser->id,
            'nome' => 'Farmacia Fluxo',
            'numero_licenca' => 'LIC-'.$pharmacyUser->id,
            'trade_name' => 'Farmacia Fluxo',
            'cnpj' => 'CNPJ-'.$pharmacyUser->id,
            'phone' => '258840000010',
            'email' => 'fluxo'.$pharmacyUser->id.'@teste.com',
            'endereco' => 'Rua Farmacia',
            'address' => 'Rua Farmacia',
            'cidade' => 'Beira',
            'provincia' => 'Sofala',
            'latitude' => -19.83,
            'longitude' => 34.84,
            'opening_time' => '08:00:00',
            'closing_time' => '20:00:00',
            'horario_funcionamento' => '08:00 - 20:00',
            'estado' => 'aprovada',
            'notificar_vencidos' => true,
            'notificar_vencimento_proximo' => true,
            'criado_em' => now(),
            'atualizado_em' => now(),
        ]);

        return [$pharmacyUser, $pharmacy];
    }
}
