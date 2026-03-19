<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\SearchLog;
use App\Models\SearchTerm;
use App\Models\FarmaciaMedicamento;
use App\Models\SystemLog;
use App\Models\SystemSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientController extends Controller
{
    private const PATIENT_CANCELABLE_STATES = ['pendente', 'confirmada'];
    private const MAX_FILTER_DISTANCE_KM = 500.0;
    private const MAX_FILTER_PRICE = 1000000.0;

    public function dashboard(Request $request): View
    {
        $filters = $request->validate([
            'farmacia_id' => ['nullable', 'integer', 'exists:pharmacies,id'],
            'estado' => ['nullable', 'string', Rule::in(['pendente', 'confirmada', 'cancelada', 'levantada'])],
            'mes' => ['nullable', 'date_format:Y-m'],
            'dia' => ['nullable', 'date'],
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $agora = now();
        $hasVisiblePatient = DB::getSchemaBuilder()->hasColumn('comunicados_sistema', 'visivel_paciente');
        $comunicadoAtivo = \App\Models\ComunicadoSistema::query()
            ->where('ativo', true)
            ->where(function ($query) use ($agora): void {
                $query->whereNull('inicio_em')
                    ->orWhere('inicio_em', '<=', $agora);
            })
            ->where(function ($query) use ($agora): void {
                $query->whereNull('fim_em')
                    ->orWhere('fim_em', '>=', $agora);
            })
            ->when($hasVisiblePatient, fn ($query) => $query->where('visivel_paciente', true))
            ->orderByDesc('inicio_em')
            ->orderByDesc('created_at')
            ->first();

        $term = trim((string) ($filters['q'] ?? ''));
        $reservasQuery = Reserva::query()
            ->with(['farmacia', 'itens.medicamento'])
            ->where('paciente_id', Auth::id())
            ->when(
                ! empty($filters['farmacia_id']),
                fn ($query) => $query->where('farmacia_id', (int) $filters['farmacia_id'])
            )
            ->when(
                ! empty($filters['estado']),
                fn ($query) => $query->where('estado', (string) $filters['estado'])
            )
            ->when(
                ! empty($filters['mes']),
                function ($query) use ($filters): void {
                    $monthStart = Carbon::createFromFormat('Y-m', (string) $filters['mes'])->startOfMonth();
                    $query->whereBetween('criado_em', [$monthStart, $monthStart->copy()->endOfMonth()]);
                }
            )
            ->when(
                ! empty($filters['dia']),
                function ($query) use ($filters): void {
                    $dayStart = Carbon::parse((string) $filters['dia'])->startOfDay();
                    $query->whereBetween('criado_em', [$dayStart, $dayStart->copy()->endOfDay()]);
                }
            )
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.$term.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner
                        ->where('codigo_levantamento', 'like', $like)
                        ->whereNotNull('codigo_levantamento')
                        ->orWhereHas('farmacia', function ($farmaciaQuery) use ($like): void {
                            $farmaciaQuery->where('nome', 'like', $like);
                        })
                        ->orWhereHas('itens.medicamento', function ($medicamentoQuery) use ($like): void {
                            $medicamentoQuery
                                ->where('nome', 'like', $like)
                                ->orWhere('name', 'like', $like);
                        });
                });
            });

        $reservas = $reservasQuery
            ->orderByDesc('criado_em')
            ->limit(120)
            ->get();

        $pharmacyFilters = Reserva::query()
            ->join('pharmacies', 'pharmacies.id', '=', 'reservas.farmacia_id')
            ->where('reservas.paciente_id', Auth::id())
            ->select('pharmacies.id', 'pharmacies.nome')
            ->distinct()
            ->orderBy('pharmacies.nome')
            ->get();

        $pickupCodeValidityHours = $this->pickupCodeValidityHours();
        $expiredReservationIds = [];

        $reservas->each(function (Reserva $reserva) use ($pickupCodeValidityHours, &$expiredReservationIds): void {
            $effectiveExpiresAt = $this->effectivePickupCodeExpiration($reserva, $pickupCodeValidityHours);
            $reserva->pickup_code_expires_at = $effectiveExpiresAt;

            $pickupCode = trim((string) ($reserva->codigo_levantamento ?? ''));
            if ($pickupCode === '' || $effectiveExpiresAt === null || $effectiveExpiresAt->isFuture()) {
                return;
            }

            $expiredReservationIds[] = (int) $reserva->id;
            $reserva->codigo_levantamento = null;
        });

        if (! empty($expiredReservationIds)) {
            Reserva::query()
                ->whereIn('id', $expiredReservationIds)
                ->whereNotNull('codigo_levantamento')
                ->update([
                    'codigo_levantamento' => null,
                    'atualizado_em' => now(),
                ]);
        }

        $lastSearch = session('patient_last_search', []);
        $activeReservationFilters = [
            'farmacia_id' => ! empty($filters['farmacia_id']) ? (int) $filters['farmacia_id'] : null,
            'estado' => trim((string) ($filters['estado'] ?? '')),
            'mes' => trim((string) ($filters['mes'] ?? '')),
            'dia' => trim((string) ($filters['dia'] ?? '')),
            'q' => $term,
        ];
        $hasActiveReservationFilters = collect($activeReservationFilters)
            ->contains(fn ($value) => $value !== null && $value !== '');

        return view('patient.dashboard', compact(
            'reservas',
            'lastSearch',
            'comunicadoAtivo',
            'pharmacyFilters',
            'activeReservationFilters',
            'hasActiveReservationFilters'
        ));
    }

    public function profile(Request $request): View
    {
        return view('patient.profile', [
            'user' => $request->user(),
        ]);
    }

    public function settings(Request $request): View
    {
        return view('patient.settings', [
            'user' => $request->user(),
        ]);
    }

    public function search(Request $request): View
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'min:2', 'max:120'],
            'active_ingredient' => ['nullable', 'string', 'max:120'],
            'dosage' => ['nullable', 'string', 'max:60'],
            'exige_receita' => ['nullable', 'boolean'],
            'origin_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'origin_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'max_distance_km' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
        ]);

        $user = $request->user();
        $originLat = isset($validated['origin_lat'])
            ? (float) $validated['origin_lat']
            : ($user->latitude !== null ? (float) $user->latitude : null);
        $originLng = isset($validated['origin_lng'])
            ? (float) $validated['origin_lng']
            : ($user->longitude !== null ? (float) $user->longitude : null);
        $canCalculateDistance = $originLat !== null && $originLng !== null;
        $maxDistanceKm = isset($validated['max_distance_km']) ? (float) $validated['max_distance_km'] : null;
        $maxPrice = isset($validated['max_price']) ? (float) $validated['max_price'] : null;
        $hasPrescriptionFilter = $request->filled('exige_receita');
        $requiresPrescription = $request->boolean('exige_receita');
        $hasMostrarEstoqueColumn = DB::getSchemaBuilder()->hasColumn('pharmacies', 'mostrar_estoque_busca');
        $hasMostrarNomeGenericoBusca = DB::getSchemaBuilder()->hasColumn('farmacia_medicamento', 'mostrar_nome_generico_busca');
        $hasMostrarDosagemBusca = DB::getSchemaBuilder()->hasColumn('farmacia_medicamento', 'mostrar_dosagem_busca');
        $hasMostrarPrecoBusca = DB::getSchemaBuilder()->hasColumn('farmacia_medicamento', 'mostrar_preco_busca');
        $hasMostrarReceitaBusca = DB::getSchemaBuilder()->hasColumn('farmacia_medicamento', 'mostrar_receita_busca');
        $hasMostrarEstoqueItemBusca = DB::getSchemaBuilder()->hasColumn('farmacia_medicamento', 'mostrar_estoque_item_busca');
        $this->registerSearchTerm($validated['query']);

        $results = DB::table('farmacia_medicamento as fm')
            ->join('medicines', 'medicines.id', '=', 'fm.medicamento_id')
            ->join('pharmacies', 'pharmacies.id', '=', 'fm.farmacia_id')
            ->where('fm.ativo', true)
            ->where('fm.estoque', '>', 0)
            ->where('pharmacies.estado', 'aprovada')
            ->where(function ($query) use ($validated): void {
                $query->where('medicines.name', 'like', '%'.$validated['query'].'%')
                    ->orWhere('medicines.active_ingredient', 'like', '%'.$validated['query'].'%');
            })
            ->when(
                ! empty($validated['active_ingredient']),
                fn ($query) => $query->where('medicines.active_ingredient', 'like', '%'.$validated['active_ingredient'].'%')
            )
            ->when(
                ! empty($validated['dosage']),
                fn ($query) => $query->where('medicines.dosage', 'like', '%'.$validated['dosage'].'%')
            )
            ->when(
                $hasPrescriptionFilter,
                fn ($query) => $query->where('fm.exige_receita', $requiresPrescription)
            )
            ->select([
                'fm.farmacia_id',
                'fm.medicamento_id',
                'medicines.name as medicine_name',
                'medicines.active_ingredient',
                'medicines.dosage',
                'pharmacies.nome as pharmacy_name',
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
                $hasMostrarEstoqueColumn
                    ? 'pharmacies.mostrar_estoque_busca'
                    : DB::raw('1 as mostrar_estoque_busca'),
                'pharmacies.address',
                'pharmacies.latitude',
                'pharmacies.longitude',
            ])
            ->get()
            ->map(function ($item) use ($originLat, $originLng, $canCalculateDistance): array {
                $distanceKm = null;
                if ($canCalculateDistance) {
                    $distanceKm = self::distanceKm(
                        (float) $originLat,
                        (float) $originLng,
                        (float) $item->latitude,
                        (float) $item->longitude
                    );
                }

                return [
                    'farmacia_id' => (int) $item->farmacia_id,
                    'medicamento_id' => (int) $item->medicamento_id,
                    'medicine' => $item->medicine_name,
                    'active_ingredient' => $item->active_ingredient,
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
                    'distance_km' => $distanceKm !== null ? round($distanceKm, 2) : null,
                ];
            })
            ->filter(function (array $item) use ($maxDistanceKm, $maxPrice, $canCalculateDistance): bool {
                if ($maxPrice !== null && (float) $item['preco'] > $maxPrice) {
                    return false;
                }
                if ($maxDistanceKm !== null && $canCalculateDistance) {
                    $distance = $item['distance_km'];
                    if ($distance === null || (float) $distance > $maxDistanceKm) {
                        return false;
                    }
                }

                return true;
            })
            ->sort(function (array $a, array $b): int {
                $distanceA = $a['distance_km'];
                $distanceB = $b['distance_km'];
                if ($distanceA === null && $distanceB !== null) {
                    return 1;
                }
                if ($distanceA !== null && $distanceB === null) {
                    return -1;
                }
                if ($distanceA !== null && $distanceB !== null) {
                    $distanceCompare = $distanceA <=> $distanceB;
                    if ($distanceCompare !== 0) {
                        return $distanceCompare;
                    }
                }

                return ((float) $a['preco']) <=> ((float) $b['preco']);
            })
            ->values();

        if (DB::getSchemaBuilder()->hasTable('search_logs')) {
            SearchLog::create([
                'term' => (string) $validated['query'],
                'origin_lat' => $originLat,
                'origin_lng' => $originLng,
                'results_count' => $results->count(),
                'has_results' => $results->count() > 0,
                'created_at' => now(),
            ]);
        }

        $request->session()->put('patient_last_search', [
            'query' => $validated['query'],
            'active_ingredient' => (string) ($validated['active_ingredient'] ?? ''),
            'dosage' => (string) ($validated['dosage'] ?? ''),
            'exige_receita' => $request->has('exige_receita')
                ? (string) (int) $request->boolean('exige_receita')
                : '',
            'max_distance_km' => $maxDistanceKm !== null ? (string) $maxDistanceKm : '',
            'max_price' => $maxPrice !== null ? (string) $maxPrice : '',
        ]);
        $request->session()->put('patient_last_public_query', $validated['query']);

        return view('patient.search-results', [
            'query' => $validated['query'],
            'results' => $results,
            'resultsForMap' => $this->mapPayload($results),
            'usedDeviceLocation' => isset($validated['origin_lat'], $validated['origin_lng']),
            'canCalculateDistance' => $canCalculateDistance,
            'activeFilters' => [
                'max_distance_km' => $maxDistanceKm,
                'max_price' => $maxPrice,
            ],
            'filterLimits' => [
                'max_distance_km' => self::MAX_FILTER_DISTANCE_KM,
                'max_price' => self::MAX_FILTER_PRICE,
            ],
        ]);
    }

    public function searchSuggestions(Request $request): JsonResponse
    {
        $termo = trim((string) $request->query('termo', ''));
        if (mb_strlen($termo) < 2) {
            return response()->json(['suggestions' => []]);
        }

        $sugestoesHistorico = collect();
        if (DB::getSchemaBuilder()->hasTable('search_terms')) {
            $sugestoesHistorico = SearchTerm::query()
                ->where('term', 'like', '%'.$termo.'%')
                ->orderByDesc('search_count')
                ->orderByDesc('last_searched_at')
                ->limit(6)
                ->pluck('term');
        }

        $sugestoesMedicamentos = DB::table('medicines')
            ->where('name', 'like', '%'.$termo.'%')
            ->orWhere('active_ingredient', 'like', '%'.$termo.'%')
            ->select(['name', 'active_ingredient'])
            ->limit(12)
            ->get()
            ->flatMap(function ($item): array {
                return array_values(array_filter([
                    is_string($item->name ?? null) ? trim($item->name) : null,
                    is_string($item->active_ingredient ?? null) ? trim($item->active_ingredient) : null,
                ]));
            });

        $suggestions = $sugestoesHistorico
            ->merge($sugestoesMedicamentos)
            ->filter(fn ($item) => is_string($item) && trim($item) !== '')
            ->map(fn ($item) => trim((string) $item))
            ->unique(fn ($item) => mb_strtolower($item, 'UTF-8'))
            ->values()
            ->take(8);

        return response()->json([
            'suggestions' => $suggestions,
        ]);
    }

    public function cancelReservation(Request $request, Reserva $reserva): RedirectResponse
    {
        if ((int) $reserva->paciente_id !== (int) $request->user()->id) {
            abort(403);
        }

        if (! in_array((string) $reserva->estado, self::PATIENT_CANCELABLE_STATES, true)) {
            return back()->with('status', 'Esta reserva não pode mais ser cancelada.');
        }

        DB::transaction(function () use ($reserva): void {
            $reserva->loadMissing('itens');
            foreach ($reserva->itens as $item) {
                if ($item->stock_baixado_em === null) {
                    continue;
                }

                $catalogItem = FarmaciaMedicamento::query()
                    ->where('farmacia_id', (int) $reserva->farmacia_id)
                    ->where('medicamento_id', (int) $item->medicamento_id)
                    ->lockForUpdate()
                    ->first();

                if ($catalogItem) {
                    $catalogItem->estoque = (int) $catalogItem->estoque + (int) $item->quantidade;
                    $catalogItem->save();
                }
            }

            $reserva->update([
                'estado' => 'cancelada',
            ]);
        });

        if (DB::getSchemaBuilder()->hasTable('system_logs')) {
            SystemLog::create([
                'event' => 'reserva_estado_alterado',
                'description' => "Reserva #{$reserva->id} cancelada pelo paciente.",
                'context' => [
                    'estado_anterior' => 'pendente_ou_confirmada',
                    'estado_novo' => 'cancelada',
                ],
                'user_id' => $request->user()?->id,
                'pharmacy_id' => $reserva->farmacia_id,
                'reserva_id' => $reserva->id,
            ]);
        }

        return back()->with('status', 'Reserva cancelada com sucesso.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'confirmed', 'min:8'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? $user->address,
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            if (! empty($user->avatar_path) && Storage::disk('public')->exists($user->avatar_path)) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $payload['avatar_path'] = $avatarPath;
        }

        $user->update($payload);

        return redirect()->route('patient.profile')->with('status', 'Perfil atualizado com sucesso.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'dark_mode' => ['nullable', 'boolean'],
        ]);

        $request->user()->update([
            'dark_mode' => (bool) ($data['dark_mode'] ?? false),
        ]);

        return redirect()->route('patient.settings')->with('status', 'Configurações atualizadas.');
    }

    private function mapPayload(Collection $results): array
    {
        return $results
            ->map(fn (array $item) => [
                'name' => $item['pharmacy_name'],
                'medicine' => $item['medicine'],
                'address' => $item['address'],
                'preco' => $item['preco'],
                'mostrar_preco_busca' => $item['mostrar_preco_busca'] ?? true,
                'distance_km' => $item['distance_km'],
                'latitude' => $item['latitude'],
                'longitude' => $item['longitude'],
            ])
            ->values()
            ->all();
    }

    private static function distanceKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    private function registerSearchTerm(string $rawQuery): void
    {
        $term = trim((string) preg_replace('/\s+/', ' ', $rawQuery));
        if (mb_strlen($term) < 2 || ! DB::getSchemaBuilder()->hasTable('search_terms')) {
            return;
        }

        $searchTerm = SearchTerm::query()->firstOrNew(['term' => $term]);
        $searchTerm->search_count = (int) $searchTerm->search_count + 1;
        $searchTerm->last_searched_at = now();
        $searchTerm->save();
    }

    private function pickupCodeValidityHours(): int
    {
        $hours = (int) SystemSetting::getValue('pickup_code_validity_hours', '48');
        if ($hours < 1) {
            $hours = 48;
        }

        return min($hours, 720);
    }

    private function effectivePickupCodeExpiration(Reserva $reserva, int $validityHours): ?\Illuminate\Support\Carbon
    {
        if ($reserva->pickup_code_expires_at instanceof \Illuminate\Support\Carbon) {
            return $reserva->pickup_code_expires_at;
        }

        $pickupCode = trim((string) ($reserva->codigo_levantamento ?? ''));
        if ($pickupCode === '') {
            return null;
        }

        $baseDate = $reserva->criado_em ?: $reserva->atualizado_em;
        if (! ($baseDate instanceof \Illuminate\Support\Carbon)) {
            return null;
        }

        return $baseDate->copy()->addHours($validityHours);
    }
}
