<?php

namespace Tests\Feature;

use App\Models\ComunicadoSistema;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminComunicadosSaudeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_acessa_telas_de_saude_e_comunicados(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.saude'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.comunicados'))
            ->assertOk();
    }

    public function test_admin_cria_ativa_desativa_e_remove_comunicado(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.comunicados.store'), [
                'titulo' => 'Manutencao programada',
                'mensagem' => 'Atualizacao de infraestrutura no periodo da madrugada.',
                'ativo' => '1',
            ])
            ->assertRedirect(route('admin.comunicados'));

        $comunicado = ComunicadoSistema::query()->first();
        $this->assertNotNull($comunicado);
        $this->assertSame('Manutencao programada', $comunicado?->titulo);
        $this->assertTrue((bool) $comunicado?->ativo);

        $this->get(route('home'))
            ->assertSee('Manutencao programada');

        $this->actingAs($admin)
            ->patch(route('admin.comunicados.alternar', $comunicado), [
                'ativo' => 0,
            ])
            ->assertRedirect(route('admin.comunicados'));

        $comunicado?->refresh();
        $this->assertFalse((bool) $comunicado?->ativo);

        $this->actingAs($admin)
            ->delete(route('admin.comunicados.remover', $comunicado))
            ->assertRedirect(route('admin.comunicados'));

        $this->assertDatabaseMissing('comunicados_sistema', [
            'id' => $comunicado?->id,
        ]);
    }
}
