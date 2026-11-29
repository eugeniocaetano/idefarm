<?php

namespace Tests\Feature;

use App\Models\CarrinhoReserva;
use App\Models\CarrinhoReservaItem;
use App\Models\FarmaciaMedicamento;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\Reserva;
use App\Models\ReservaItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarrinhoReservaTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_checkout_only_selected_cart_items_and_keep_the_rest(): void
    {
        $patient = User::factory()->create([
            'role' => 'patient',
        ]);

        [$pharmacyUserA, $pharmacyA] = $this->createPharmacy('A');
        [$pharmacyUserB, $pharmacyB] = $this->createPharmacy('B');
        unset($pharmacyUserA, $pharmacyUserB);

        $medicineA = $this->createMedicine('Paracetamol 500mg');
        $medicineB = $this->createMedicine('Ibuprofeno 400mg');
        $medicineC = $this->createMedicine('Amoxicilina 500mg');

        $this->attachMedicineToPharmacy($pharmacyA, $medicineA, 10, 15);
        $this->attachMedicineToPharmacy($pharmacyB, $medicineB, 8, 25);
        $this->attachMedicineToPharmacy($pharmacyA, $medicineC, 6, 35, true);

        $this->actingAs($patient)->post(route('patient.cart.add'), [
            'farmacia_id' => $pharmacyA->id,
            'medicamento_id' => $medicineA->id,
            'quantidade' => 2,
            'q' => 'analgesico',
        ])->assertRedirect(route('patient.cart.show'));

        $this->actingAs($patient)->post(route('patient.cart.add'), [
            'farmacia_id' => $pharmacyB->id,
            'medicamento_id' => $medicineB->id,
            'quantidade' => 1,
        ])->assertRedirect(route('patient.cart.show'));

        $this->actingAs($patient)->post(route('patient.cart.add'), [
            'farmacia_id' => $pharmacyA->id,
            'medicamento_id' => $medicineC->id,
            'quantidade' => 1,
        ])->assertRedirect(route('patient.cart.show'));

        $cart = CarrinhoReserva::query()->where('paciente_id', $patient->id)->firstOrFail();
        $selectedIds = $cart->itens()
            ->whereIn('medicamento_id', [$medicineA->id, $medicineB->id])
            ->pluck('id')
            ->all();

        $this->actingAs($patient)->post(route('patient.reservations.store'), [
            'selected_item_ids' => $selectedIds,
            'metodo_pagamento' => 'paypal',
            'referencia_pagamento' => 'CAPTURE123',
            'q' => 'analgesico',
        ])->assertRedirect(route('patient.dashboard').'#patient-reservations');

        $this->assertSame(2, Reserva::query()->where('paciente_id', $patient->id)->count());
        $this->assertSame(2, ReservaItem::query()->where('estado_pagamento', 'pago_paypal_CAPTURE123')->count());
        $this->assertSame(1, CarrinhoReservaItem::query()->where('carrinho_reserva_id', $cart->id)->count());
        $this->assertTrue(
            CarrinhoReservaItem::query()
                ->where('carrinho_reserva_id', $cart->id)
                ->where('medicamento_id', $medicineC->id)
                ->exists()
        );

        $pivotA = FarmaciaMedicamento::query()
            ->where('farmacia_id', $pharmacyA->id)
            ->where('medicamento_id', $medicineA->id)
            ->firstOrFail();
        $pivotB = FarmaciaMedicamento::query()
            ->where('farmacia_id', $pharmacyB->id)
            ->where('medicamento_id', $medicineB->id)
            ->firstOrFail();

        $this->assertSame(8, (int) $pivotA->estoque);
        $this->assertSame(7, (int) $pivotB->estoque);
    }

    public function test_patient_can_reorder_previous_reservation_into_cart(): void
    {
        $patient = User::factory()->create([
            'role' => 'patient',
        ]);

        [$pharmacyUser, $pharmacy] = $this->createPharmacy('R');
        unset($pharmacyUser);

        $medicine = $this->createMedicine('Vitamina C');
        $this->attachMedicineToPharmacy($pharmacy, $medicine, 10, 12);

        $reserva = Reserva::create([
            'paciente_id' => $patient->id,
            'farmacia_id' => $pharmacy->id,
            'farmacia_reserva_id' => 1,
            'estado' => 'levantada',
            'codigo_levantamento' => 'RETESTE1',
        ]);

        ReservaItem::create([
            'reserva_id' => $reserva->id,
            'medicamento_id' => $medicine->id,
            'quantidade' => 3,
            'preco' => 12,
            'estado_pagamento' => 'pago_paypal_OLD123',
            'data_pagamento' => now()->toDateString(),
            'stock_baixado_em' => now(),
        ]);

        $this->actingAs($patient)
            ->post(route('patient.reservations.reorder', $reserva))
            ->assertRedirect(route('patient.cart.show'));

        $cart = CarrinhoReserva::query()->where('paciente_id', $patient->id)->firstOrFail();
        $cartItem = CarrinhoReservaItem::query()
            ->where('carrinho_reserva_id', $cart->id)
            ->where('medicamento_id', $medicine->id)
            ->first();

        $this->assertNotNull($cartItem);
        $this->assertSame(3, (int) $cartItem->quantidade);
        $this->assertTrue((bool) $cartItem->selecionado);
    }

    private function createPharmacy(string $suffix): array
    {
        $pharmacyUser = User::factory()->create([
            'role' => 'pharmacy',
            'address' => 'Rua Farmacia '.$suffix,
            'latitude' => -19.83,
            'longitude' => 34.84,
        ]);

        $pharmacy = Pharmacy::create([
            'user_id' => $pharmacyUser->id,
            'nome' => 'Farmacia '.$suffix,
            'numero_licenca' => 'LIC-'.$suffix.'-'.$pharmacyUser->id,
            'trade_name' => 'Farmacia '.$suffix,
            'cnpj' => 'CNPJ-'.$suffix.'-'.$pharmacyUser->id,
            'phone' => '2588400000'.$pharmacyUser->id,
            'email' => 'farmacia'.$suffix.$pharmacyUser->id.'@teste.com',
            'endereco' => 'Rua Farmacia '.$suffix,
            'address' => 'Rua Farmacia '.$suffix,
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

    private function createMedicine(string $name): Medicine
    {
        return Medicine::create([
            'name' => $name,
            'nome' => $name,
            'active_ingredient' => $name,
            'dosage' => '500mg',
        ]);
    }

    private function attachMedicineToPharmacy(
        Pharmacy $pharmacy,
        Medicine $medicine,
        int $stock,
        float $price,
        bool $requiresPrescription = false
    ): void {
        FarmaciaMedicamento::query()->create([
            'farmacia_id' => $pharmacy->id,
            'medicamento_id' => $medicine->id,
            'estoque' => $stock,
            'preco' => $price,
            'exige_receita' => $requiresPrescription,
            'ativo' => true,
        ]);
    }
}
