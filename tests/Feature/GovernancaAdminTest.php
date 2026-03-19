<?php

namespace Tests\Feature;

use App\Models\Pharmacy;
use App\Models\HistoricoEstadoFarmacia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GovernancaAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_reject_and_unblock_pharmacy_with_audit_trail(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'notificar_estoque_baixo' => true,
            'painel_compacto' => false,
        ]);

        [$pharmacyUser, $pharmacy] = $this->createPharmacy('pendente');

        $this->actingAs($admin)
            ->post(route('admin.pharmacies.reject', $pharmacy), [
                'motivo' => 'Licenca invalida',
            ])
            ->assertRedirect(route('admin.dashboard'));

        $pharmacy->refresh();
        $this->assertSame('bloqueada', $pharmacy->estado);
        $this->assertSame('Licenca invalida', $pharmacy->motivo_estado);
        $this->assertDatabaseCount('historico_estados_farmacias', 1);

        $this->actingAs($admin)
            ->post(route('admin.pharmacies.unblock', $pharmacy))
            ->assertRedirect(route('admin.dashboard'));

        $pharmacy->refresh();
        $this->assertSame('aprovada', $pharmacy->estado);
        $this->assertNull($pharmacy->motivo_estado);
        $this->assertDatabaseCount('historico_estados_farmacias', 2);

        $ultimoHistorico = HistoricoEstadoFarmacia::query()->latest()->first();
        $this->assertSame('aprovada', $ultimoHistorico?->estado_novo);
        $this->assertSame((int) $admin->id, (int) $ultimoHistorico?->administrador_id);

        $pharmacyUser->refresh();
        $this->assertSame('pharmacy', $pharmacyUser->role);
    }

    public function test_settings_are_persisted_for_admin_and_pharmacy(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'notificar_estoque_baixo' => true,
            'painel_compacto' => false,
        ]);

        [$pharmacyUser, $pharmacy] = $this->createPharmacy('aprovada');

        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'painel_compacto' => '1',
            ])
            ->assertRedirect(route('admin.dashboard'));

        $admin->refresh();
        $this->assertFalse((bool) $admin->notificar_estoque_baixo);
        $this->assertTrue((bool) $admin->painel_compacto);

        $this->actingAs($pharmacyUser)
            ->post(route('pharmacy.settings.update'), [
                'notificar_vencidos' => '1',
            ])
            ->assertRedirect(route('pharmacy.dashboard'));

        $pharmacy->refresh();
        $this->assertTrue((bool) $pharmacy->notificar_vencidos);
        $this->assertFalse((bool) $pharmacy->notificar_vencimento_proximo);
    }

    private function createPharmacy(string $status): array
    {
        $pharmacyUser = User::factory()->create([
            'role' => 'pharmacy',
            'address' => 'Rua 1',
            'latitude' => -19.83,
            'longitude' => 34.84,
        ]);

        $pharmacy = Pharmacy::create([
            'user_id' => $pharmacyUser->id,
            'nome' => 'Farmacia Teste',
            'numero_licenca' => 'LIC-'.$pharmacyUser->id,
            'trade_name' => 'Farmacia Teste',
            'cnpj' => 'CNPJ-'.$pharmacyUser->id,
            'phone' => '258840000000',
            'email' => 'farmacia'.$pharmacyUser->id.'@teste.com',
            'endereco' => 'Rua 1',
            'address' => 'Rua 1',
            'cidade' => 'Beira',
            'provincia' => 'Sofala',
            'latitude' => -19.83,
            'longitude' => 34.84,
            'opening_time' => '08:00:00',
            'closing_time' => '20:00:00',
            'horario_funcionamento' => '08:00 - 20:00',
            'estado' => $status,
            'motivo_estado' => null,
            'notificar_vencidos' => true,
            'notificar_vencimento_proximo' => true,
            'criado_em' => now(),
            'atualizado_em' => now(),
        ]);

        return [$pharmacyUser, $pharmacy];
    }
}
