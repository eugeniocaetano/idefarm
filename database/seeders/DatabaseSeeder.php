<?php

namespace Database\Seeders;

use App\Models\CategoriaMedicamento;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $validade20Dias = now()->addDays(20)->toDateString();
        $validade30Dias = now()->addDays(30)->toDateString();

        User::updateOrCreate(
            ['email' => 'admin@idefarm.com'],
            [
                'name' => 'Administrador IdeFarm',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'phone' => '258840000001',
                'address' => 'Avenida 25 de Setembro, Beira, Sofala',
                'latitude' => -19.833300,
                'longitude' => 34.850000,
            ]
        );

        User::updateOrCreate(
            ['email' => 'paciente@idefarm.com'],
            [
                'name' => 'Paciente Demo',
                'password' => Hash::make('paciente123'),
                'role' => 'patient',
                'phone' => '258840000002',
                'address' => 'Bairro Matacuane, Beira, Sofala',
                'latitude' => -19.843100,
                'longitude' => 34.859500,
            ]
        );

        $analgesico = CategoriaMedicamento::updateOrCreate(
            ['nome' => 'Analgesico'],
            []
        );

        $antibiotico = CategoriaMedicamento::updateOrCreate(
            ['nome' => 'Antibiotico'],
            []
        );

        $antiInflamatorio = CategoriaMedicamento::updateOrCreate(
            ['nome' => 'Anti-inflamatorio'],
            []
        );

        $gastro = CategoriaMedicamento::updateOrCreate(
            ['nome' => 'Gastrointestinal'],
            []
        );

        $cardio = CategoriaMedicamento::updateOrCreate(
            ['nome' => 'Cardiovascular'],
            []
        );

        $diabetes = CategoriaMedicamento::updateOrCreate(
            ['nome' => 'Antidiabetico'],
            []
        );

        $medicinesCatalog = [
            'paracetamol_500' => [
                'name' => 'Paracetamol 500mg',
                'nome' => 'Paracetamol 500mg',
                'active_ingredient' => 'Paracetamol',
                'nome_generico' => 'Paracetamol',
                'dosage' => '500mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '500',
                'tipo_embalagem' => 'Caixa',
                'quantidade_por_embalagem' => '20 comprimidos',
                'forma_farmaceutica' => 'Comprimido',
                'fabricante' => 'FarmacoMZ',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => false,
                'categoria_id' => $analgesico->id,
                'codigo_fnm' => 3001,
                'presentation' => 'Comprimidos',
                'is_controlled' => false,
            ],
            'paracetamol_750' => [
                'name' => 'Paracetamol 750mg',
                'nome' => 'Paracetamol 750mg',
                'active_ingredient' => 'Paracetamol',
                'nome_generico' => 'Paracetamol',
                'dosage' => '750mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '750',
                'tipo_embalagem' => 'Caixa',
                'quantidade_por_embalagem' => '16 comprimidos',
                'forma_farmaceutica' => 'Comprimido',
                'fabricante' => 'FarmacoMZ',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => false,
                'categoria_id' => $analgesico->id,
                'codigo_fnm' => 3002,
                'presentation' => 'Comprimidos',
                'is_controlled' => false,
            ],
            'amoxicilina_500' => [
                'name' => 'Amoxicilina 500mg',
                'nome' => 'Amoxicilina 500mg',
                'active_ingredient' => 'Amoxicilina',
                'nome_generico' => 'Amoxicilina',
                'dosage' => '500mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '500',
                'tipo_embalagem' => 'Caixa',
                'quantidade_por_embalagem' => '21 capsulas',
                'forma_farmaceutica' => 'Capsula',
                'fabricante' => 'BioSaude',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => true,
                'categoria_id' => $antibiotico->id,
                'codigo_fnm' => 4001,
                'presentation' => 'Capsulas',
                'is_controlled' => true,
            ],
            'ibuprofeno_400' => [
                'name' => 'Ibuprofeno 400mg',
                'nome' => 'Ibuprofeno 400mg',
                'active_ingredient' => 'Ibuprofeno',
                'nome_generico' => 'Ibuprofeno',
                'dosage' => '400mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '400',
                'tipo_embalagem' => 'Caixa',
                'quantidade_por_embalagem' => '12 comprimidos',
                'forma_farmaceutica' => 'Comprimido',
                'fabricante' => 'BioSaude',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => false,
                'categoria_id' => $antiInflamatorio->id,
                'codigo_fnm' => 5001,
                'presentation' => 'Comprimidos',
                'is_controlled' => false,
            ],
            'omeprazol_20' => [
                'name' => 'Omeprazol 20mg',
                'nome' => 'Omeprazol 20mg',
                'active_ingredient' => 'Omeprazol',
                'nome_generico' => 'Omeprazol',
                'dosage' => '20mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '20',
                'tipo_embalagem' => 'Caixa',
                'quantidade_por_embalagem' => '14 capsulas',
                'forma_farmaceutica' => 'Capsula',
                'fabricante' => 'Maputo Pharma',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => false,
                'categoria_id' => $gastro->id,
                'codigo_fnm' => 6001,
                'presentation' => 'Capsulas',
                'is_controlled' => false,
            ],
            'losartana_50' => [
                'name' => 'Losartana 50mg',
                'nome' => 'Losartana 50mg',
                'active_ingredient' => 'Losartana Potassica',
                'nome_generico' => 'Losartana Potassica',
                'dosage' => '50mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '50',
                'tipo_embalagem' => 'Caixa',
                'quantidade_por_embalagem' => '30 comprimidos',
                'forma_farmaceutica' => 'Comprimido',
                'fabricante' => 'Maputo Pharma',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => true,
                'categoria_id' => $cardio->id,
                'codigo_fnm' => 7001,
                'presentation' => 'Comprimidos',
                'is_controlled' => false,
            ],
            'metformina_850' => [
                'name' => 'Metformina 850mg',
                'nome' => 'Metformina 850mg',
                'active_ingredient' => 'Cloridrato de Metformina',
                'nome_generico' => 'Cloridrato de Metformina',
                'dosage' => '850mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '850',
                'tipo_embalagem' => 'Caixa',
                'quantidade_por_embalagem' => '30 comprimidos',
                'forma_farmaceutica' => 'Comprimido',
                'fabricante' => 'FarmacoMZ',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => true,
                'categoria_id' => $diabetes->id,
                'codigo_fnm' => 8001,
                'presentation' => 'Comprimidos',
                'is_controlled' => false,
            ],
            'azitromicina_500' => [
                'name' => 'Azitromicina 500mg',
                'nome' => 'Azitromicina 500mg',
                'active_ingredient' => 'Azitromicina',
                'nome_generico' => 'Azitromicina',
                'dosage' => '500mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '500',
                'tipo_embalagem' => 'Caixa',
                'quantidade_por_embalagem' => '3 comprimidos',
                'forma_farmaceutica' => 'Comprimido',
                'fabricante' => 'BioSaude',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => true,
                'categoria_id' => $antibiotico->id,
                'codigo_fnm' => 4002,
                'presentation' => 'Comprimidos',
                'is_controlled' => true,
            ],
            'diclofenaco_50_exp' => [
                'name' => 'Diclofenaco 50mg (Vencido)',
                'nome' => 'Diclofenaco 50mg (Vencido)',
                'active_ingredient' => 'Diclofenaco',
                'nome_generico' => 'Diclofenaco',
                'dosage' => '50mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '50',
                'tipo_embalagem' => 'Caixa',
                'quantidade_por_embalagem' => '20 comprimidos',
                'forma_farmaceutica' => 'Comprimido',
                'fabricante' => 'Teste Farma',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => false,
                'categoria_id' => $antiInflamatorio->id,
                'codigo_fnm' => 9901,
                'presentation' => 'Comprimidos',
                'is_controlled' => false,
                'data_validade' => '2024-08-31',
            ],
            'vitamina_c_500_exp' => [
                'name' => 'Vitamina C 500mg (Vencido)',
                'nome' => 'Vitamina C 500mg (Vencido)',
                'active_ingredient' => 'Acido Ascorbico',
                'nome_generico' => 'Acido Ascorbico',
                'dosage' => '500mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '500',
                'tipo_embalagem' => 'Frasco',
                'quantidade_por_embalagem' => '30 comprimidos',
                'forma_farmaceutica' => 'Comprimido',
                'fabricante' => 'Teste Farma',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => false,
                'categoria_id' => $analgesico->id,
                'codigo_fnm' => 9902,
                'presentation' => 'Comprimidos',
                'is_controlled' => false,
                'data_validade' => '2023-12-31',
            ],
            'xarope_tosse_exp' => [
                'name' => 'Xarope Tosse 120ml (Vencido)',
                'nome' => 'Xarope Tosse 120ml (Vencido)',
                'active_ingredient' => 'Dextrometorfano',
                'nome_generico' => 'Dextrometorfano',
                'dosage' => '15mg/5ml',
                'unidade_dosagem' => 'ml',
                'concentracao' => '120',
                'tipo_embalagem' => 'Frasco',
                'quantidade_por_embalagem' => '120 ml',
                'forma_farmaceutica' => 'Xarope',
                'fabricante' => 'Teste Farma',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => false,
                'categoria_id' => $gastro->id,
                'codigo_fnm' => 9903,
                'presentation' => 'Frasco 120 ml',
                'is_controlled' => false,
                'data_validade' => '2024-05-15',
            ],
            'cetirizina_10_soon' => [
                'name' => 'Cetirizina 10mg (Vence dentro de 30 dias)',
                'nome' => 'Cetirizina 10mg (Vence dentro de 30 dias)',
                'active_ingredient' => 'Cetirizina',
                'nome_generico' => 'Cetirizina',
                'dosage' => '10mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '10',
                'tipo_embalagem' => 'Caixa',
                'quantidade_por_embalagem' => '10 comprimidos',
                'forma_farmaceutica' => 'Comprimido',
                'fabricante' => 'Teste Farma',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => false,
                'categoria_id' => $analgesico->id,
                'codigo_fnm' => 9904,
                'presentation' => 'Comprimidos',
                'is_controlled' => false,
                'data_validade' => $validade20Dias,
            ],
            'loratadina_10_soon' => [
                'name' => 'Loratadina 10mg (Vence dentro de 30 dias)',
                'nome' => 'Loratadina 10mg (Vence dentro de 30 dias)',
                'active_ingredient' => 'Loratadina',
                'nome_generico' => 'Loratadina',
                'dosage' => '10mg',
                'unidade_dosagem' => 'mg',
                'concentracao' => '10',
                'tipo_embalagem' => 'Caixa',
                'quantidade_por_embalagem' => '10 comprimidos',
                'forma_farmaceutica' => 'Comprimido',
                'fabricante' => 'Teste Farma',
                'pais_de_origem' => 'Mocambique',
                'exige_receita' => false,
                'categoria_id' => $analgesico->id,
                'codigo_fnm' => 9905,
                'presentation' => 'Comprimidos',
                'is_controlled' => false,
                'data_validade' => $validade30Dias,
            ],
        ];

        $medicineIds = [];
        foreach ($medicinesCatalog as $key => $medicineData) {
            $medicine = Medicine::updateOrCreate(
                ['name' => $medicineData['name']],
                $medicineData
            );
            $medicineIds[$key] = $medicine->id;
        }

        $pharmaciesData = [
            [
                'user' => [
                    'email' => 'farmacia@idefarm.com',
                    'name' => 'Farmacia Beira Central',
                    'phone' => '258840000101',
                    'address' => 'Avenida 24 de Julho, Ponta Gea, Beira, Sofala',
                    'latitude' => -19.838100,
                    'longitude' => 34.842900,
                ],
                'pharmacy' => [
                    'trade_name' => 'Farmacia Beira Central',
                    'cnpj' => '100000000001',
                    'phone' => '25823321001',
                    'address' => 'Avenida 24 de Julho, Ponta Gea, Beira, Sofala',
                    'latitude' => -19.838100,
                    'longitude' => 34.842900,
                    'opening_time' => '07:00:00',
                    'closing_time' => '22:00:00',
                ],
                'inventory' => [
                    'paracetamol_500' => ['stock' => 120, 'price' => 45.00, 'requires_prescription' => false],
                    'paracetamol_750' => ['stock' => 60, 'price' => 55.00, 'requires_prescription' => false],
                    'amoxicilina_500' => ['stock' => 50, 'price' => 180.00, 'requires_prescription' => true],
                    'ibuprofeno_400' => ['stock' => 90, 'price' => 72.00, 'requires_prescription' => false],
                    'omeprazol_20' => ['stock' => 70, 'price' => 95.00, 'requires_prescription' => false],
                    'losartana_50' => ['stock' => 80, 'price' => 130.00, 'requires_prescription' => true],
                    'diclofenaco_50_exp' => ['stock' => 8, 'price' => 40.00, 'requires_prescription' => false, 'is_active' => false],
                    'vitamina_c_500_exp' => ['stock' => 12, 'price' => 60.00, 'requires_prescription' => false, 'is_active' => false],
                    'xarope_tosse_exp' => ['stock' => 5, 'price' => 85.00, 'requires_prescription' => false, 'is_active' => false],
                    'cetirizina_10_soon' => ['stock' => 9, 'price' => 68.00, 'requires_prescription' => false, 'is_active' => false],
                    'loratadina_10_soon' => ['stock' => 10, 'price' => 66.00, 'requires_prescription' => false, 'is_active' => false],
                ],
            ],
            [
                'user' => [
                    'email' => 'farmacia.maquinino@idefarm.com',
                    'name' => 'Farmacia Maquinino',
                    'phone' => '258840000102',
                    'address' => 'Rua Eduardo Mondlane, Maquinino, Beira, Sofala',
                    'latitude' => -19.829000,
                    'longitude' => 34.844500,
                ],
                'pharmacy' => [
                    'trade_name' => 'Farmacia Maquinino',
                    'cnpj' => '100000000002',
                    'phone' => '25823321002',
                    'address' => 'Rua Eduardo Mondlane, Maquinino, Beira, Sofala',
                    'latitude' => -19.829000,
                    'longitude' => 34.844500,
                    'opening_time' => '08:00:00',
                    'closing_time' => '21:00:00',
                ],
                'inventory' => [
                    'paracetamol_500' => ['stock' => 100, 'price' => 46.50, 'requires_prescription' => false],
                    'amoxicilina_500' => ['stock' => 40, 'price' => 176.00, 'requires_prescription' => true],
                    'ibuprofeno_400' => ['stock' => 85, 'price' => 74.00, 'requires_prescription' => false],
                    'omeprazol_20' => ['stock' => 55, 'price' => 97.00, 'requires_prescription' => false],
                    'metformina_850' => ['stock' => 75, 'price' => 149.00, 'requires_prescription' => true],
                    'azitromicina_500' => ['stock' => 35, 'price' => 210.00, 'requires_prescription' => true],
                    'diclofenaco_50_exp' => ['stock' => 7, 'price' => 41.00, 'requires_prescription' => false, 'is_active' => false],
                    'vitamina_c_500_exp' => ['stock' => 10, 'price' => 61.00, 'requires_prescription' => false, 'is_active' => false],
                    'xarope_tosse_exp' => ['stock' => 4, 'price' => 84.00, 'requires_prescription' => false, 'is_active' => false],
                    'cetirizina_10_soon' => ['stock' => 8, 'price' => 67.00, 'requires_prescription' => false, 'is_active' => false],
                    'loratadina_10_soon' => ['stock' => 8, 'price' => 65.00, 'requires_prescription' => false, 'is_active' => false],
                ],
            ],
            [
                'user' => [
                    'email' => 'farmacia.macuti@idefarm.com',
                    'name' => 'Farmacia Macuti Saude',
                    'phone' => '258840000103',
                    'address' => 'Avenida Marginal, Macuti, Beira, Sofala',
                    'latitude' => -19.818800,
                    'longitude' => 34.872500,
                ],
                'pharmacy' => [
                    'trade_name' => 'Farmacia Macuti Saude',
                    'cnpj' => '100000000003',
                    'phone' => '25823321003',
                    'address' => 'Avenida Marginal, Macuti, Beira, Sofala',
                    'latitude' => -19.818800,
                    'longitude' => 34.872500,
                    'opening_time' => '07:30:00',
                    'closing_time' => '20:30:00',
                ],
                'inventory' => [
                    'paracetamol_750' => ['stock' => 65, 'price' => 57.00, 'requires_prescription' => false],
                    'amoxicilina_500' => ['stock' => 45, 'price' => 182.00, 'requires_prescription' => true],
                    'ibuprofeno_400' => ['stock' => 70, 'price' => 70.00, 'requires_prescription' => false],
                    'omeprazol_20' => ['stock' => 60, 'price' => 94.00, 'requires_prescription' => false],
                    'losartana_50' => ['stock' => 50, 'price' => 128.00, 'requires_prescription' => true],
                    'metformina_850' => ['stock' => 68, 'price' => 152.00, 'requires_prescription' => true],
                    'diclofenaco_50_exp' => ['stock' => 9, 'price' => 39.50, 'requires_prescription' => false, 'is_active' => false],
                    'vitamina_c_500_exp' => ['stock' => 11, 'price' => 58.00, 'requires_prescription' => false, 'is_active' => false],
                    'xarope_tosse_exp' => ['stock' => 3, 'price' => 82.00, 'requires_prescription' => false, 'is_active' => false],
                    'cetirizina_10_soon' => ['stock' => 7, 'price' => 69.00, 'requires_prescription' => false, 'is_active' => false],
                    'loratadina_10_soon' => ['stock' => 7, 'price' => 64.50, 'requires_prescription' => false, 'is_active' => false],
                ],
            ],
            [
                'user' => [
                    'email' => 'farmacia.manga@idefarm.com',
                    'name' => 'Farmacia Manga Express',
                    'phone' => '258840000104',
                    'address' => 'Rua do Aeroporto, Manga Mascarenhas, Beira, Sofala',
                    'latitude' => -19.801500,
                    'longitude' => 34.878200,
                ],
                'pharmacy' => [
                    'trade_name' => 'Farmacia Manga Express',
                    'cnpj' => '100000000004',
                    'phone' => '25823321004',
                    'address' => 'Rua do Aeroporto, Manga Mascarenhas, Beira, Sofala',
                    'latitude' => -19.801500,
                    'longitude' => 34.878200,
                    'opening_time' => '08:00:00',
                    'closing_time' => '23:00:00',
                ],
                'inventory' => [
                    'paracetamol_500' => ['stock' => 95, 'price' => 44.50, 'requires_prescription' => false],
                    'paracetamol_750' => ['stock' => 58, 'price' => 56.00, 'requires_prescription' => false],
                    'ibuprofeno_400' => ['stock' => 78, 'price' => 73.50, 'requires_prescription' => false],
                    'losartana_50' => ['stock' => 62, 'price' => 131.00, 'requires_prescription' => true],
                    'metformina_850' => ['stock' => 64, 'price' => 151.50, 'requires_prescription' => true],
                    'azitromicina_500' => ['stock' => 28, 'price' => 208.00, 'requires_prescription' => true],
                    'diclofenaco_50_exp' => ['stock' => 6, 'price' => 42.00, 'requires_prescription' => false, 'is_active' => false],
                    'vitamina_c_500_exp' => ['stock' => 9, 'price' => 62.50, 'requires_prescription' => false, 'is_active' => false],
                    'xarope_tosse_exp' => ['stock' => 2, 'price' => 83.50, 'requires_prescription' => false, 'is_active' => false],
                    'cetirizina_10_soon' => ['stock' => 6, 'price' => 70.00, 'requires_prescription' => false, 'is_active' => false],
                    'loratadina_10_soon' => ['stock' => 6, 'price' => 67.00, 'requires_prescription' => false, 'is_active' => false],
                ],
            ],
            [
                'user' => [
                    'email' => 'farmacia.dondo@idefarm.com',
                    'name' => 'Farmacia Dondo Popular',
                    'phone' => '258840000105',
                    'address' => 'Avenida Samora Machel, Centro de Dondo, Sofala',
                    'latitude' => -19.609000,
                    'longitude' => 34.743000,
                ],
                'pharmacy' => [
                    'trade_name' => 'Farmacia Dondo Popular',
                    'cnpj' => '100000000005',
                    'phone' => '25823321005',
                    'address' => 'Avenida Samora Machel, Centro de Dondo, Sofala',
                    'latitude' => -19.609000,
                    'longitude' => 34.743000,
                    'opening_time' => '07:00:00',
                    'closing_time' => '19:00:00',
                ],
                'inventory' => [
                    'paracetamol_500' => ['stock' => 88, 'price' => 43.00, 'requires_prescription' => false],
                    'amoxicilina_500' => ['stock' => 32, 'price' => 175.00, 'requires_prescription' => true],
                    'ibuprofeno_400' => ['stock' => 66, 'price' => 69.50, 'requires_prescription' => false],
                    'omeprazol_20' => ['stock' => 52, 'price' => 93.00, 'requires_prescription' => false],
                    'metformina_850' => ['stock' => 59, 'price' => 148.00, 'requires_prescription' => true],
                    'azitromicina_500' => ['stock' => 24, 'price' => 205.00, 'requires_prescription' => true],
                    'diclofenaco_50_exp' => ['stock' => 5, 'price' => 38.00, 'requires_prescription' => false, 'is_active' => false],
                    'vitamina_c_500_exp' => ['stock' => 8, 'price' => 59.50, 'requires_prescription' => false, 'is_active' => false],
                    'xarope_tosse_exp' => ['stock' => 3, 'price' => 80.00, 'requires_prescription' => false, 'is_active' => false],
                    'cetirizina_10_soon' => ['stock' => 6, 'price' => 66.50, 'requires_prescription' => false, 'is_active' => false],
                    'loratadina_10_soon' => ['stock' => 5, 'price' => 63.50, 'requires_prescription' => false, 'is_active' => false],
                ],
            ],
        ];

        foreach ($pharmaciesData as $entry) {
            $user = User::updateOrCreate(
                ['email' => $entry['user']['email']],
                [
                    'name' => $entry['user']['name'],
                    'password' => Hash::make('farmacia123'),
                    'role' => 'pharmacy',
                    'phone' => $entry['user']['phone'],
                    'address' => $entry['user']['address'],
                    'latitude' => $entry['user']['latitude'],
                    'longitude' => $entry['user']['longitude'],
                ]
            );

            $pharmacy = Pharmacy::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nome' => $entry['pharmacy']['trade_name'],
                    'numero_licenca' => $entry['pharmacy']['cnpj'],
                    'trade_name' => $entry['pharmacy']['trade_name'],
                    'cnpj' => $entry['pharmacy']['cnpj'],
                    'phone' => $entry['pharmacy']['phone'],
                    'email' => null,
                    'endereco' => $entry['pharmacy']['address'],
                    'address' => $entry['pharmacy']['address'],
                    'cidade' => str_contains($entry['pharmacy']['address'], 'Dondo') ? 'Dondo' : 'Beira',
                    'provincia' => 'Sofala',
                    'latitude' => $entry['pharmacy']['latitude'],
                    'longitude' => $entry['pharmacy']['longitude'],
                    'opening_time' => $entry['pharmacy']['opening_time'],
                    'closing_time' => $entry['pharmacy']['closing_time'],
                    'horario_funcionamento' => substr($entry['pharmacy']['opening_time'], 0, 5).' - '.substr($entry['pharmacy']['closing_time'], 0, 5),
                    'estado' => 'aprovada',
                    'criado_em' => now(),
                    'atualizado_em' => now(),
                ]
            );

            $syncPayload = [];
            foreach ($entry['inventory'] as $medicineKey => $pivotData) {
                $syncPayload[$medicineIds[$medicineKey]] = [
                    'stock' => $pivotData['stock'],
                    'price' => $pivotData['price'],
                    'requires_prescription' => $pivotData['requires_prescription'],
                    'is_active' => $pivotData['is_active'] ?? true,
                ];
            }

            $pharmacy->medicines()->sync($syncPayload);
        }
    }
}
