<?php

namespace App\Http\Controllers;

use App\Models\ComunicadoSistema;
use App\Models\Pharmacy;
use App\Models\SearchTerm;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function searchSuggestions(Request $request): JsonResponse
    {
        $termo = trim((string) $request->query('termo', ''));
        if (mb_strlen($termo) < 2) {
            return response()->json(['suggestions' => []]);
        }

        $sugestoesHistorico = collect();
        if (Schema::hasTable('search_terms')) {
            $sugestoesHistorico = SearchTerm::query()
                ->where('term', 'like', '%'.$termo.'%')
                ->orderByDesc('search_count')
                ->orderByDesc('last_searched_at')
                ->limit(8)
                ->pluck('term');
        }

        $sugestoesMedicamentos = DB::table('medicines')
            ->where(function ($query) use ($termo): void {
                $query->where('name', 'like', '%'.$termo.'%')
                    ->orWhere('active_ingredient', 'like', '%'.$termo.'%');

                if (Schema::hasColumn('medicines', 'nome')) {
                    $query->orWhere('nome', 'like', '%'.$termo.'%');
                }

                if (Schema::hasColumn('medicines', 'nome_generico')) {
                    $query->orWhere('nome_generico', 'like', '%'.$termo.'%');
                }
            })
            ->select(['name', 'active_ingredient', 'nome', 'nome_generico'])
            ->limit(16)
            ->get()
            ->flatMap(function ($item): array {
                return array_values(array_filter([
                    is_string($item->name ?? null) ? trim((string) $item->name) : null,
                    is_string($item->active_ingredient ?? null) ? trim((string) $item->active_ingredient) : null,
                    is_string($item->nome ?? null) ? trim((string) $item->nome) : null,
                    is_string($item->nome_generico ?? null) ? trim((string) $item->nome_generico) : null,
                ]));
            });

        $sugestoes = $sugestoesHistorico
            ->merge($sugestoesMedicamentos)
            ->filter(fn ($item) => is_string($item) && trim($item) !== '')
            ->map(fn ($item) => trim((string) $item))
            ->unique(fn ($item) => mb_strtolower($item, 'UTF-8'))
            ->values()
            ->take(8);

        return response()->json(['suggestions' => $sugestoes]);
    }

    public function home(): View
    {
        $agora = now();
        $targetRole = auth()->check() ? strtolower((string) auth()->user()->role) : 'guest';
        $targetRole = match ($targetRole) {
            'paciente' => 'patient',
            'farmacia' => 'pharmacy',
            default => $targetRole,
        };
        $hasVisiblePatient = Schema::hasColumn('comunicados_sistema', 'visivel_paciente');
        $hasVisiblePharmacy = Schema::hasColumn('comunicados_sistema', 'visivel_farmacia');
        $comunicadoAtivo = ComunicadoSistema::query()
            ->where('ativo', true)
            ->where(function ($query) use ($agora): void {
                $query->whereNull('inicio_em')
                    ->orWhere('inicio_em', '<=', $agora);
            })
            ->where(function ($query) use ($agora): void {
                $query->whereNull('fim_em')
                    ->orWhere('fim_em', '>=', $agora);
            })
            ->when($hasVisiblePatient && $hasVisiblePharmacy, function ($query) use ($targetRole): void {
                if ($targetRole === 'patient') {
                    $query->where('visivel_paciente', true);
                } elseif ($targetRole === 'pharmacy') {
                    $query->where('visivel_farmacia', true);
                } else {
                    $query->where('visivel_paciente', true)->where('visivel_farmacia', true);
                }
            })
            ->orderByDesc('inicio_em')
            ->orderByDesc('created_at')
            ->first();

        $searchSuggestions = collect();
        if (Schema::hasTable('search_terms')) {
            $searchSuggestions = SearchTerm::query()
                ->orderByDesc('search_count')
                ->orderByDesc('last_searched_at')
                ->limit(8)
                ->pluck('term')
                ->filter(fn ($term) => is_string($term) && trim($term) !== '')
                ->values();
        }

        if ($searchSuggestions->isEmpty()) {
            $searchSuggestions = collect([
                'Paracetamol 500mg',
                'Amoxicilina 500mg',
                'Ibuprofeno 400mg',
                'Omeprazol 20mg',
            ]);
        }

        return view('pages.home', compact('comunicadoAtivo', 'searchSuggestions'));
    }

    public function searchMedicines(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'provincia' => ['nullable', 'string', 'max:120'],
            'distrito' => ['nullable', 'string', 'max:120'],
            'bairro' => ['nullable', 'string', 'max:120'],
            'farmacia' => ['nullable', 'string', 'max:20'],
        ]);

        $query = trim((string) ($validated['q'] ?? ''));
        $provincia = trim((string) ($validated['provincia'] ?? ''));
        $distrito = trim((string) ($validated['distrito'] ?? ''));
        $bairro = trim((string) ($validated['bairro'] ?? ''));
        $farmaciaRaw = trim((string) ($validated['farmacia'] ?? ''));
        $farmaciaId = ctype_digit($farmaciaRaw) ? (int) $farmaciaRaw : null;
        if ($query !== '') {
            $this->registerSearchTerm($query);
            $request->session()->put('patient_last_public_query', $query);
        }
        $hasNomeColumn = Schema::hasColumn('medicines', 'nome');
        $hasNomeGenericoColumn = Schema::hasColumn('medicines', 'nome_generico');
        $hasDosageColumn = Schema::hasColumn('medicines', 'dosage');
        $hasMostrarEstoqueColumn = Schema::hasColumn('pharmacies', 'mostrar_estoque_busca');
        $hasMostrarNomeGenericoBusca = Schema::hasColumn('farmacia_medicamento', 'mostrar_nome_generico_busca');
        $hasMostrarDosagemBusca = Schema::hasColumn('farmacia_medicamento', 'mostrar_dosagem_busca');
        $hasMostrarPrecoBusca = Schema::hasColumn('farmacia_medicamento', 'mostrar_preco_busca');
        $hasMostrarReceitaBusca = Schema::hasColumn('farmacia_medicamento', 'mostrar_receita_busca');
        $hasMostrarEstoqueItemBusca = Schema::hasColumn('farmacia_medicamento', 'mostrar_estoque_item_busca');
        $hasAddressColumn = Schema::hasColumn('pharmacies', 'address');
        $hasEnderecoColumn = Schema::hasColumn('pharmacies', 'endereco');

        $results = DB::table('farmacia_medicamento as fm')
            ->join('medicines', 'medicines.id', '=', 'fm.medicamento_id')
            ->join('pharmacies', 'pharmacies.id', '=', 'fm.farmacia_id')
            ->where('fm.ativo', true)
            ->where('fm.estoque', '>', 0)
            ->where('pharmacies.estado', 'aprovada')
            ->when($provincia !== '', function ($builder) use ($provincia): void {
                $builder->whereRaw('LOWER(TRIM(pharmacies.provincia)) LIKE ?', ['%'.mb_strtolower($provincia, 'UTF-8').'%']);
            })
            ->when($distrito !== '', function ($builder) use ($distrito): void {
                $builder->whereRaw('LOWER(TRIM(pharmacies.cidade)) LIKE ?', ['%'.mb_strtolower($distrito, 'UTF-8').'%']);
            })
            ->when($bairro !== '' && ($hasAddressColumn || $hasEnderecoColumn), function ($builder) use ($bairro, $hasAddressColumn, $hasEnderecoColumn): void {
                $like = '%'.mb_strtolower($bairro, 'UTF-8').'%';
                $builder->where(function ($sub) use ($like, $hasAddressColumn, $hasEnderecoColumn): void {
                    if ($hasAddressColumn) {
                        $sub->whereRaw('LOWER(pharmacies.address) LIKE ?', [$like]);
                    }
                    if ($hasEnderecoColumn) {
                        $method = $hasAddressColumn ? 'orWhereRaw' : 'whereRaw';
                        $sub->{$method}('LOWER(pharmacies.endereco) LIKE ?', [$like]);
                    }
                });
            })
            ->when($farmaciaId !== null, function ($builder) use ($farmaciaId): void {
                $builder->where('pharmacies.id', $farmaciaId);
            })
            ->when($query !== '', function ($builder) use ($query, $hasNomeColumn, $hasNomeGenericoColumn, $hasDosageColumn): void {
                $builder->where(function ($searchBuilder) use ($query, $hasNomeColumn, $hasNomeGenericoColumn, $hasDosageColumn): void {
                    $searchBuilder->where('medicines.name', 'like', '%'.$query.'%')
                        ->orWhere('medicines.active_ingredient', 'like', '%'.$query.'%');

                    if ($hasNomeColumn) {
                        $searchBuilder->orWhere('medicines.nome', 'like', '%'.$query.'%');
                    }
                    if ($hasNomeGenericoColumn) {
                        $searchBuilder->orWhere('medicines.nome_generico', 'like', '%'.$query.'%');
                    }
                    if ($hasDosageColumn) {
                        $searchBuilder->orWhere('medicines.dosage', 'like', '%'.$query.'%');
                    }
                });
            })
            ->select([
                'pharmacies.id as farmacia_id',
                'medicines.id as medicamento_id',
                'pharmacies.nome as pharmacy_name',
                'pharmacies.address',
                'pharmacies.latitude',
                'pharmacies.longitude',
                'pharmacies.opening_time',
                'pharmacies.closing_time',
                $hasMostrarEstoqueColumn
                    ? 'pharmacies.mostrar_estoque_busca'
                    : DB::raw('1 as mostrar_estoque_busca'),
                'fm.preco',
                'fm.estoque',
                'fm.exige_receita',
                $hasMostrarNomeGenericoBusca
                    ? 'fm.mostrar_nome_generico_busca'
                    : DB::raw('1 as mostrar_nome_generico_busca'),
                $hasMostrarDosagemBusca
                    ? 'fm.mostrar_dosagem_busca'
                    : DB::raw('1 as mostrar_dosagem_busca'),
                $hasMostrarPrecoBusca
                    ? 'fm.mostrar_preco_busca'
                    : DB::raw('1 as mostrar_preco_busca'),
                $hasMostrarReceitaBusca
                    ? 'fm.mostrar_receita_busca'
                    : DB::raw('1 as mostrar_receita_busca'),
                $hasMostrarEstoqueItemBusca
                    ? 'fm.mostrar_estoque_item_busca'
                    : DB::raw('1 as mostrar_estoque_item_busca'),
                'medicines.name',
                'medicines.nome',
                'medicines.active_ingredient',
                'medicines.nome_generico',
                'medicines.dosage',
            ])
            ->orderByRaw('COALESCE(medicines.nome, medicines.name) asc')
            ->orderBy('fm.preco')
            ->get()
            ->map(fn ($item) => [
                'medicine' => $item->nome ?: $item->name,
                'active_ingredient' => $item->nome_generico ?: $item->active_ingredient,
                'dosage' => $item->dosage,
                'pharmacy_name' => $item->pharmacy_name,
                'preco' => (float) $item->preco,
                'estoque' => (int) $item->estoque,
                'mostrar_estoque_busca' => (bool) ($item->mostrar_estoque_busca ?? true) && (bool) ($item->mostrar_estoque_item_busca ?? true),
                'mostrar_nome_generico_busca' => (bool) ($item->mostrar_nome_generico_busca ?? true),
                'mostrar_dosagem_busca' => (bool) ($item->mostrar_dosagem_busca ?? true),
                'mostrar_preco_busca' => (bool) ($item->mostrar_preco_busca ?? true),
                'mostrar_receita_busca' => (bool) ($item->mostrar_receita_busca ?? true),
                'exige_receita' => (bool) $item->exige_receita,
                'address' => $item->address,
                'latitude' => (float) $item->latitude,
                'longitude' => (float) $item->longitude,
                'opening_time' => $item->opening_time ? substr((string) $item->opening_time, 0, 5) : '08:00',
                'closing_time' => $item->closing_time ? substr((string) $item->closing_time, 0, 5) : '20:00',
                'medicamento_id' => (int) $item->medicamento_id,
                'farmacia_id' => (int) $item->farmacia_id,
            ])
            ->values();

        return view('pages.search-results', [
            'query' => $query,
            'queryLabel' => $query !== '' ? $query : 'Todos os medicamentos',
            'results' => $results,
        ]);
    }

    private function registerSearchTerm(string $rawQuery): void
    {
        $term = trim((string) preg_replace('/\s+/', ' ', $rawQuery));
        if (mb_strlen($term) < 2 || ! Schema::hasTable('search_terms')) {
            return;
        }

        $searchTerm = SearchTerm::query()->firstOrNew(['term' => $term]);
        $searchTerm->search_count = (int) $searchTerm->search_count + 1;
        $searchTerm->last_searched_at = now();
        $searchTerm->save();
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function index(): View
    {
        $topSearchTerms = collect();
        if (Schema::hasTable('search_terms')) {
            $topSearchTerms = SearchTerm::query()
                ->orderByDesc('search_count')
                ->orderByDesc('last_searched_at')
                ->limit(5)
                ->pluck('term')
                ->filter(fn ($term) => is_string($term) && trim($term) !== '')
                ->values();
        }

        if ($topSearchTerms->isEmpty()) {
            $topSearchTerms = collect([
                'Paracetamol 500mg',
                'Amoxicilina 500mg',
                'Ibuprofeno 400mg',
                'Omeprazol 20mg',
                'Vitamina C',
            ]);
        }

        $pharmacies = Pharmacy::query()
            ->where('estado', 'aprovada')
            ->get(['id', 'nome', 'provincia', 'cidade', 'address', 'endereco']);

        $provincias = $pharmacies
            ->pluck('provincia')
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->map(fn ($value) => trim((string) $value))
            ->unique()
            ->sort()
            ->values();

        $distritos = $pharmacies
            ->pluck('cidade')
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->map(fn ($value) => trim((string) $value))
            ->unique()
            ->sort()
            ->values();

        $normalizarTexto = static fn (?string $value): string => trim((string) preg_replace('/\s+/', ' ', (string) $value));
        $extrairBairro = static function (?string $endereco) use ($normalizarTexto): ?string {
            $endereco = $normalizarTexto($endereco);
            if ($endereco === '') {
                return null;
            }
            $partes = preg_split('/,|\\-|\\//', $endereco);
            $bairro = trim((string) ($partes[0] ?? ''));
            return $bairro !== '' ? $bairro : null;
        };

        $bairros = $pharmacies
            ->map(fn ($pharmacy) => $extrairBairro($pharmacy->address ?: $pharmacy->endereco))
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->map(fn ($value) => trim((string) $value))
            ->unique()
            ->sort()
            ->values();

        $farmacias = $pharmacies
            ->map(fn ($pharmacy) => [
                'id' => (int) $pharmacy->id,
                'nome' => (string) $pharmacy->nome,
            ])
            ->sortBy('nome')
            ->values();

        $pharmacyCount = Pharmacy::count();

        return view('pages.index', compact('topSearchTerms', 'provincias', 'distritos', 'bairros', 'farmacias', 'pharmacyCount'));
    }

    public function mozambiqueLocations(Request $request): JsonResponse
    {
        $provinceCode = trim((string) $request->query('province_code', ''));
        $provinceName = trim((string) $request->query('province_name', ''));
        $normalize = static fn (?string $value): string => mb_strtolower(trim((string) $value), 'UTF-8');
        $pickString = static function (array $item, array $keys): string {
            foreach ($keys as $key) {
                $value = data_get($item, $key);
                if (is_scalar($value)) {
                    $normalized = trim((string) $value);
                    if ($normalized !== '') {
                        return $normalized;
                    }
                }
            }

            return '';
        };
        $toNameList = static fn (array $names): \Illuminate\Support\Collection => collect($names)
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->map(fn ($value) => ['code' => null, 'name' => trim((string) $value)])
            ->values();

        $defaultDistrictsByProvince = [
            'cabo delgado' => ['Ancuabe', 'Balama', 'Chiure', 'Ibo', 'Macomia', 'Mecufi', 'Meluco', 'Mocimboa da Praia', 'Montepuez', 'Mueda', 'Muidumbe', 'Namuno', 'Nangade', 'Palma', 'Pemba', 'Quissanga'],
            'gaza' => ['Bilene', 'Chibuto', 'Chicualacuala', 'Chigubo', 'Chokwe', 'Guija', 'Mabalane', 'Manjacaze', 'Massangena', 'Massingir', 'Xai-Xai'],
            'inhambane' => ['Funhalouro', 'Govuro', 'Homoine', 'Inharrime', 'Inhassoro', 'Jangamo', 'Mabote', 'Massinga', 'Maxixe', 'Morrumbene', 'Panda', 'Vilankulo', 'Zavala', 'Inhambane'],
            'manica' => ['Barue', 'Gondola', 'Guro', 'Macate', 'Machaze', 'Macossa', 'Manica', 'Mossurize', 'Sussundenga', 'Tambara', 'Vanduzi', 'Chimoio'],
            'maputo cidade' => ['KaMpfumo', 'KaMavota', 'KaMaxaquene', 'KaMubukwana', 'KaTembe', 'KaNyaka'],
            'maputo provincia' => ['Boane', 'Magude', 'Manhica', 'Marracuene', 'Matola', 'Matutuine', 'Moamba', 'Namaacha'],
            'nampula' => ['Angoche', 'Erati', 'Ilha de Mocambique', 'Lalaua', 'Larde', 'Liupo', 'Malema', 'Meconta', 'Mecuburi', 'Memba', 'Mogincual', 'Mogovolas', 'Moma', 'Monapo', 'Mossuril', 'Muecate', 'Murrupula', 'Nacala', 'Nacaroa', 'Nampula', 'Rapale', 'Ribaue'],
            'niassa' => ['Chimbonila', 'Cuamba', 'Lago', 'Lichinga', 'Majune', 'Mandimba', 'Marrupa', 'Maua', 'Mavago', 'Mecula', 'Metarica', 'Muembe', 'Ngauma', 'Nipepe', 'Sanga'],
            'sofala' => ['Beira', 'Buzi', 'Caia', 'Chemba', 'Cheringoma', 'Chibabava', 'Dondo', 'Gorongosa', 'Machanga', 'Maringue', 'Marromeu', 'Muanza', 'Nhamatanda'],
            'tete' => ['Angonia', 'Cahora-Bassa', 'Changara', 'Chifunde', 'Chiuta', 'Doa', 'Macanga', 'Marara', 'Maravia', 'Moatize', 'Mutarara', 'Tsangano', 'Zumbo', 'Tete'],
            'zambezia' => ['Alto Molocue', 'Chinde', 'Derre', 'Gile', 'Gurue', 'Ile', 'Inhassunge', 'Lugela', 'Maganja da Costa', 'Milange', 'Mocuba', 'Mocubela', 'Molumbo', 'Morrumbala', 'Mulevala', 'Namacurra', 'Namarroi', 'Nicoadala', 'Pebane', 'Quelimane'],
        ];
        $defaultProvincias = $toNameList([
            'Cabo Delgado',
            'Gaza',
            'Inhambane',
            'Manica',
            'Maputo Cidade',
            'Maputo Provincia',
            'Nampula',
            'Niassa',
            'Sofala',
            'Tete',
            'Zambezia',
        ]);
        $defaultDistritosAll = $toNameList(
            collect($defaultDistrictsByProvince)
                ->flatten()
                ->unique(fn ($value) => $normalize((string) $value))
                ->sort()
                ->values()
                ->all()
        );

        $localPharmacies = Pharmacy::query()
            ->where('estado', 'aprovada')
            ->get(['provincia', 'cidade']);
        if ($localPharmacies->isEmpty()) {
            $localPharmacies = Pharmacy::query()->get(['provincia', 'cidade']);
        }

        $fallbackProvincias = $localPharmacies
            ->pluck('provincia')
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->map(fn ($value) => ['code' => null, 'name' => trim((string) $value)])
            ->unique('name')
            ->sortBy('name')
            ->values();
        $fallbackProvincias = $fallbackProvincias
            ->merge($defaultProvincias)
            ->unique('name')
            ->sortBy('name')
            ->values();

        $fallbackDistritosAll = $localPharmacies
            ->pluck('cidade')
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->map(fn ($value) => ['code' => null, 'name' => trim((string) $value)])
            ->unique('name')
            ->sortBy('name')
            ->values();
        $fallbackDistritosAll = $fallbackDistritosAll
            ->merge($defaultDistritosAll)
            ->unique('name')
            ->sortBy('name')
            ->values();
        $fallbackDistritos = $fallbackDistritosAll;
        if ($provinceName !== '') {
            $targetProvince = $normalize($provinceName);
            $fallbackDistritos = $localPharmacies
                ->filter(fn ($pharmacy) => $normalize($pharmacy->provincia ?? null) === $targetProvince)
                ->pluck('cidade')
                ->filter(fn ($value) => is_string($value) && trim((string) $value) !== '')
                ->map(fn ($value) => ['code' => null, 'name' => trim((string) $value)])
                ->unique('name')
                ->sortBy('name')
                ->values();
            $fallbackDistritos = $fallbackDistritos
                ->merge($toNameList($defaultDistrictsByProvince[$targetProvince] ?? []))
                ->unique('name')
                ->sortBy('name')
                ->values();
        }

        try {
            $apiProvinciasResponse = Http::timeout(6)
                ->acceptJson()
                ->get('https://api.moz.melvinnunes.com/v1/provinces');
            if (! $apiProvinciasResponse->successful()) {
                throw new \RuntimeException('Falha ao consultar províncias.');
            }

            $apiProvincias = collect((array) $apiProvinciasResponse->json('data'))
                ->map(fn ($item) => [
                    'code' => $pickString((array) $item, ['code', 'id', 'province_code', 'provinceCode']),
                    'name' => $pickString((array) $item, ['designation', 'name', 'description', 'province', 'province_name', 'provinceName']),
                ])
                ->filter(fn ($item) => $item['name'] !== '')
                ->values();
            if ($apiProvincias->isEmpty()) {
                throw new \RuntimeException('Falha ao processar provincias da API.');
            }

            $resolvedProvinceCode = $provinceCode;
            $resolvedProvinceName = $provinceName;

            if ($resolvedProvinceCode === '' && $resolvedProvinceName !== '') {
                $matchByName = $apiProvincias->first(fn (array $item): bool => $normalize($item['name'] ?? null) === $normalize($resolvedProvinceName));
                $resolvedProvinceCode = (string) ($matchByName['code'] ?? '');
            }

            if ($resolvedProvinceName === '' && $resolvedProvinceCode !== '') {
                $matchByCode = $apiProvincias->first(fn (array $item): bool => (string) ($item['code'] ?? '') === $resolvedProvinceCode);
                $resolvedProvinceName = (string) ($matchByCode['name'] ?? '');
            }

            $districts = collect();
            if ($resolvedProvinceCode !== '') {
                $provinceDetailsResponse = Http::timeout(6)
                    ->acceptJson()
                    ->get('https://api.moz.melvinnunes.com/v1/provinces/'.$resolvedProvinceCode);
                if ($provinceDetailsResponse->successful()) {
                    $provinceDetails = $provinceDetailsResponse->json('data');
                    $districtPayload = data_get($provinceDetails, 'districtsAndMunicipalities');
                    if (! is_array($districtPayload)) {
                        $districtPayload = data_get($provinceDetails, 'districts_and_municipalities');
                    }
                    if (! is_array($districtPayload)) {
                        $districtPayload = data_get($provinceDetails, 'districts');
                    }
                    if (! is_array($districtPayload) && is_array($provinceDetails) && array_is_list($provinceDetails)) {
                        $districtPayload = $provinceDetails;
                    }
                    if (! is_array($districtPayload)) {
                        $districtPayload = [];
                    }

                    $districts = collect((array) $districtPayload)
                        ->map(fn ($item) => [
                            'code' => $pickString((array) $item, ['code', 'id', 'district_code', 'districtCode']),
                            'name' => $pickString((array) $item, ['designation', 'name', 'description', 'district', 'municipality', 'district_name', 'districtName', 'title']),
                            'type' => $pickString((array) $item, ['type', 'category', 'kind']),
                        ])
                        ->filter(fn ($item) => $item['name'] !== '')
                        ->values();
                }
            }

            if ($districts->isEmpty() && $resolvedProvinceName !== '') {
                $targetProvince = $normalize($resolvedProvinceName);
                $districts = $localPharmacies
                    ->filter(fn ($pharmacy) => $normalize($pharmacy->provincia ?? null) === $targetProvince)
                    ->pluck('cidade')
                    ->filter(fn ($value) => is_string($value) && trim((string) $value) !== '')
                    ->map(fn ($value) => ['code' => null, 'name' => trim((string) $value)])
                    ->unique('name')
                    ->sortBy('name')
                    ->values();
                if ($districts->isEmpty()) {
                    $districts = $toNameList($defaultDistrictsByProvince[$targetProvince] ?? []);
                }
            }

            return response()->json([
                'source' => 'api',
                'provincias' => $apiProvincias,
                'distritos' => $districts,
            ]);
        } catch (ConnectionException|\RuntimeException|\Throwable $exception) {
            return response()->json([
                'source' => 'local',
                'provincias' => $fallbackProvincias,
                'distritos' => $fallbackDistritos,
            ]);
        }
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function terms(): View
    {
        return view('pages.terms');
    }

    public function sellerRules(): View
    {
        return view('pages.seller-rules');
    }

    public function sellerShipping(): View
    {
        return view('pages.seller-shipping');
    }

    public function sellerHelp(): View
    {
        return view('pages.seller-help');
    }

    public function helpFaq(): View
    {
        return view('pages.help-faq');
    }

    public function helpTracking(): View
    {
        return view('pages.help-tracking');
    }

    public function helpCancellations(): View
    {
        return view('pages.help-cancellations');
    }

    public function helpSecurity(): View
    {
        return view('pages.help-security');
    }

    public function helpDisputes(): View
    {
        return view('pages.help-disputes');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
