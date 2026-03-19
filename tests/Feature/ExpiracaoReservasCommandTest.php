<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Reserva;
use App\Models\ReservaItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpiracaoReservasCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_expires_old_reservations_only(): void
    {
        [$pharmacyUser, $pharmacy] = $this->createPharmacy();
        $patient = User::factory()->create([
            'role' => 'patient',
            'address' => 'Rua Paciente',
            'latitude' => -19.81,
            'longitude' => 34.82,
        ]);

        $medicine = Medicine::create([
            'name' => 'Ibuprofeno 400mg',
            'nome' => 'Ibuprofeno 400mg',
            'active_ingredient' => 'Ibuprofeno',
            'dosage' => '400mg',
        ]);

        $oldReserva = Reserva::create([
            'paciente_id' => $patient->id,
            'farmacia_id' => $pharmacy->id,
            'farmacia_reserva_id' => 1,
            'estado' => 'confirmada',
            'codigo_levantamento' => 'OLD12345',
            'criado_em' => now()->subDays(5),
            'atualizado_em' => now()->subDays(5),
        ]);

        ReservaItem::create([
            'reserva_id' => $oldReserva->id,
            'medicamento_id' => $medicine->id,
            'quantidade' => 1,
            'preco' => 20,
            'estado_pagamento' => 'pago_paypal',
            'data_pagamento' => now()->subDays(5)->toDateString(),
        ]);

        $recentReserva = Reserva::create([
            'paciente_id' => $patient->id,
            'farmacia_id' => $pharmacy->id,
            'farmacia_reserva_id' => 2,
            'estado' => 'confirmada',
            'codigo_levantamento' => 'NEW12345',
            'criado_em' => now()->subHours(12),
            'atualizado_em' => now()->subHours(12),
        ]);

        ReservaItem::create([
            'reserva_id' => $recentReserva->id,
            'medicamento_id' => $medicine->id,
            'quantidade' => 1,
            'preco' => 20,
            'estado_pagamento' => 'pago_paypal',
            'data_pagamento' => now()->subHours(12)->toDateString(),
        ]);

        $this->artisan('reservas:expirar', ['--horas' => 72])
            ->assertSuccessful();

        $oldReserva->refresh();
        $recentReserva->refresh();

        $this->assertSame('cancelada', $oldReserva->estado);
        $this->assertSame('confirmada', $recentReserva->estado);

        $this->assertDatabaseHas('pharmacy_notifications', [
            'farmacia_id' => $pharmacy->id,
            'type' => 'reservation_expired',
        ]);

        $pharmacyUser->refresh();
        $this->assertSame('pharmacy', $pharmacyUser->role);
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
            'nome' => 'Farmacia Expiry',
            'numero_licenca' => 'LIC-'.$pharmacyUser->id,
            'trade_name' => 'Farmacia Expiry',
            'cnpj' => 'CNPJ-'.$pharmacyUser->id,
            'phone' => '258840000020',
            'email' => 'expiry'.$pharmacyUser->id.'@teste.com',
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
