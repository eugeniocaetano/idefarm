<?php

namespace App\Http\Controllers;

use App\Models\CategoriaMedicamento;
use App\Models\ComunicadoSistema;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\FarmaciaMedicamento;
use App\Models\PharmacyNotification;
use App\Models\AdminNotification;
use App\Models\Reserva;
use App\Models\SystemSetting;
use App\Models\SystemLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PharmacyController extends Controller
{
    private const RESERVATION_STATE_CONFIRMED = 'confirmada';
    private const RESERVATION_STATE_COLLECTED = 'levantada';

    public function dashboard(Request $request): View
    {
        $pharmacy = $this->resolvePharmacy($request);
        $agora = now();
        $hasVisiblePharmacy = Schema::hasColumn('comunicados_sistema', 'visivel_farmacia');
        $hasSegmentoCidades = Schema::hasColumn('comunicados_sistema', 'segmento_cidades');
        $hasSegmentoProvincias = Schema::hasColumn('comunicados_sistema', 'segmento_provincias');
        $cidadeFarmacia = $pharmacy->cidade ? mb_strtolower(trim((string) $pharmacy->cidade), 'UTF-8') : null;
        $provinciaFarmacia = $pharmacy->provincia ? mb_strtolower(trim((string) $pharmacy->provincia), 'UTF-8') : null;
        $comunicadoAtivo = ComunicadoSistema::query()
            ->where('ativo', true)
            ->when($hasVisiblePharmacy, fn ($query) => $query->where('visivel_farmacia', true))
            ->when($hasSegmentoCidades && $cidadeFarmacia, function ($query) use ($cidadeFarmacia): void {
                $query->where(function ($segmentQuery) use ($cidadeFarmacia): void {
                    $segmentQuery
                        ->whereNull('segmento_cidades')
                        ->orWhereJsonContains('segmento_cidades', $cidadeFarmacia);
                });
            })
            ->when($hasSegmentoProvincias && $provinciaFarmacia, function ($query) use ($provinciaFarmacia): void {
                $query->where(function ($segmentQuery) use ($provinciaFarmacia): void {
                    $segmentQuery
                        ->whereNull('segmento_provincias')
                        ->orWhereJsonContains('segmento_provincias', $provinciaFarmacia);
                });
            })
            ->where(function ($query) use ($agora): void {
                $query->whereNull('inicio_em')
                    ->orWhere('inicio_em', '<=', $agora);
            })
            ->where(function ($query) use ($agora): void {
                $query->whereNull('fim_em')
                    ->orWhere('fim_em', '>=', $agora);
            })
            ->orderByDesc('inicio_em')
            ->orderByDesc('created_at')
            ->first();

        if (! $comunicadoAtivo) {
            $comunicadoAtivo = ComunicadoSistema::query()
                ->where('ativo', true)
                ->when($hasVisiblePharmacy, fn ($query) => $query->where('visivel_farmacia', true))
                ->when($hasSegmentoCidades && $cidadeFarmacia, function ($query) use ($cidadeFarmacia): void {
                    $query->where(function ($segmentQuery) use ($cidadeFarmacia): void {
                        $segmentQuery
                            ->whereNull('segmento_cidades')
                            ->orWhereJsonContains('segmento_cidades', $cidadeFarmacia);
                    });
                })
                ->when($hasSegmentoProvincias && $provinciaFarmacia, function ($query) use ($provinciaFarmacia): void {
                    $query->where(function ($segmentQuery) use ($provinciaFarmacia): void {
                        $segmentQuery
                            ->whereNull('segmento_provincias')
                            ->orWhereJsonContains('segmento_provincias', $provinciaFarmacia);
                    });
                })
                ->orderByDesc('created_at')
                ->first();
        }

        $medicines = $pharmacy->medicines()
            ->with('categoria')
            ->orderBy('name')
            ->get();

        $today = now()->startOfDay();
        $expiredMedicines = $medicines
            ->filter(fn (Medicine $medicine) => $medicine->data_validade && $medicine->data_validade->lt($today))
            ->values();
        $expiringSoonMedicines = $medicines
            ->filter(fn (Medicine $medicine) => $medicine->data_validade
                && $medicine->data_validade->gte($today)
                && $medicine->data_validade->lte($today->copy()->addDays(30)))
            ->values();

        $formOptions = $this->formOptions();
        $pharmacySettings = [
            'notificar_vencidos' => $pharmacy->notificar_vencidos ?? true,
            'notificar_vencimento_proximo' => $pharmacy->notificar_vencimento_proximo ?? true,
        ];
        $reservas = Reserva::query()
            ->with(['paciente', 'itens.medicamento'])
            ->where('farmacia_id', $pharmacy->id)
            ->orderByDesc('criado_em')
            ->limit(50)
            ->get();
        if (Schema::hasTable('pharmacy_notifications')) {
            $newNotifications = $pharmacy->notifications()
                ->where('is_read', false)
                ->latest()
                ->limit(20)
                ->get();
            $oldNotifications = $pharmacy->notifications()
                ->where('is_read', true)
                ->latest('read_at')
                ->limit(20)
                ->get();
        } else {
            $newNotifications = collect();
            $oldNotifications = collect();
        }
        $pharmacyUnreadNotificationsCount = $this->getUnreadNotificationsCount($pharmacy);
        $topbarNotifications = $this->getTopbarNotifications($pharmacy);

        return view('pharmacy.dashboard', compact(
            'pharmacy',
            'medicines',
            'expiredMedicines',
            'expiringSoonMedicines',
            'formOptions',
            'pharmacySettings',
            'reservas',
            'newNotifications',
            'oldNotifications',
            'comunicadoAtivo',
            'pharmacyUnreadNotificationsCount',
            'topbarNotifications'
        ));
    }

    public function globalSearch(Request $request): RedirectResponse
    {
        $pharmacy = $this->resolvePharmacy($request);
        $term = trim((string) $request->query('q', ''));
        if ($term === '') {
            return redirect()->route('pharmacy.dashboard');
        }

        $like = '%'.$term.'%';

        $medicine = $pharmacy->medicines()
            ->where(function ($builder) use ($like): void {
                $builder
                    ->where('name', 'like', $like)
                    ->orWhere('nome', 'like', $like)
                    ->orWhere('active_ingredient', 'like', $like)
                    ->orWhere('nome_generico', 'like', $like)
                    ->orWhere('dosage', 'like', $like)
                    ->orWhere('unidade_dosagem', 'like', $like)
                    ->orWhere('concentracao', 'like', $like)
                    ->orWhere('forma_farmaceutica', 'like', $like)
                    ->orWhere('presentation', 'like', $like)
                    ->orWhere('fabricante', 'like', $like)
                    ->orWhere('codigo_fnm', 'like', $like)
                    ->orWhereHas('categoria', function ($categoriaQuery) use ($like): void {
                        $categoriaQuery->where('nome', 'like', $like);
                    });
            })
            ->orderBy('name')
            ->first();

        if ($medicine) {
            return redirect()->route('pharmacy.catalog', [
                'q' => $term,
                'highlight' => 'medicine-'.$medicine->id,
            ]);
        }

        $hasUserNome = Schema::hasColumn('users', 'nome');
        $reservation = Reserva::query()
            ->where('farmacia_id', $pharmacy->id)
            ->where(function ($builder) use ($like): void {
                $builder
                    ->where('codigo_levantamento', 'like', $like)
                    ->orWhere('estado', 'like', $like)
                    ->orWhereHas('paciente', function ($patientQuery) use ($like, $hasUserNome): void {
                        $patientQuery
                            ->where('name', 'like', $like)
                            ->when($hasUserNome, fn ($query) => $query->orWhere('nome', 'like', $like))
                            ->orWhere('email', 'like', $like)
                            ->orWhere('phone', 'like', $like);
                    });
            })
            ->orderByDesc('criado_em')
            ->first();

        if ($reservation) {
            return redirect()->route('pharmacy.reservations', [
                'q' => $term,
                'highlight' => 'reservation-'.$reservation->id,
            ]);
        }

        if (Schema::hasTable('pharmacy_notifications')) {
            $notification = PharmacyNotification::query()
                ->where('farmacia_id', $pharmacy->id)
                ->where(function ($builder) use ($like): void {
                    $builder
                        ->where('title', 'like', $like)
                        ->orWhere('message', 'like', $like);
                })
                ->latest()
                ->first();

            if ($notification) {
                return redirect()->route('pharmacy.notifications', [
                    'q' => $term,
                    'highlight' => 'notification-'.$notification->id,
                ]);
            }
        }

        $termLower = mb_strtolower($term);
        $profileFields = [
            (string) ($pharmacy->nome ?? ''),
            (string) ($pharmacy->endereco ?? ''),
            (string) ($pharmacy->address ?? ''),
            (string) ($pharmacy->numero_licenca ?? ''),
            (string) ($pharmacy->cnpj ?? ''),
            (string) ($pharmacy->cidade ?? ''),
            (string) ($pharmacy->provincia ?? ''),
            (string) ($request->user()?->name ?? ''),
            (string) ($request->user()?->email ?? ''),
            (string) ($request->user()?->phone ?? ''),
        ];
        $profileMatch = collect($profileFields)
            ->filter(fn ($value) => $value !== '')
            ->contains(fn ($value) => str_contains(mb_strtolower($value), $termLower));

        if ($profileMatch) {
            return redirect()->route('pharmacy.profile', [
                'q' => $term,
                'highlight' => 'profile',
            ]);
        }

        $settingsKeywords = ['config', 'preferencia', 'notificacao', 'notificacoes', 'modo escuro', 'dark'];
        $settingsMatch = collect($settingsKeywords)
            ->contains(fn ($keyword) => str_contains($termLower, $keyword));
        if ($settingsMatch) {
            return redirect()->route('pharmacy.settings', [
                'q' => $term,
                'highlight' => 'settings',
            ]);
        }

        return redirect()
            ->route('pharmacy.dashboard')
            ->with('status', 'Nenhum resultado encontrado para a pesquisa.');
    }

    public function profile(Request $request): View
    {
        $pharmacy = $this->resolvePharmacy($request);
        $pharmacyUnreadNotificationsCount = $this->getUnreadNotificationsCount($pharmacy);
        $topbarNotifications = $this->getTopbarNotifications($pharmacy);

        return view('pharmacy.profile', [
            'user' => $request->user(),
            'pharmacy' => $pharmacy,
            'pharmacyUnreadNotificationsCount' => $pharmacyUnreadNotificationsCount,
            'topbarNotifications' => $topbarNotifications,
        ]);
    }

    public function settings(Request $request): View
    {
        $pharmacy = $this->resolvePharmacy($request);
        $pharmacyUnreadNotificationsCount = $this->getUnreadNotificationsCount($pharmacy);
        $topbarNotifications = $this->getTopbarNotifications($pharmacy);

        return view('pharmacy.settings', [
            'user' => $request->user(),
            'pharmacy' => $pharmacy,
            'pharmacyUnreadNotificationsCount' => $pharmacyUnreadNotificationsCount,
            'topbarNotifications' => $topbarNotifications,
            'pharmacySettings' => [
                'notificar_vencidos' => $pharmacy->notificar_vencidos ?? true,
                'notificar_vencimento_proximo' => $pharmacy->notificar_vencimento_proximo ?? true,
                'mostrar_estoque_busca' => $pharmacy->mostrar_estoque_busca ?? true,
                'mostrar_nome_generico_busca_default' => $pharmacy->mostrar_nome_generico_busca_default ?? true,
                'mostrar_dosagem_busca_default' => $pharmacy->mostrar_dosagem_busca_default ?? true,
                'mostrar_preco_busca_default' => $pharmacy->mostrar_preco_busca_default ?? true,
                'mostrar_receita_busca_default' => $pharmacy->mostrar_receita_busca_default ?? true,
                'mostrar_estoque_item_busca_default' => $pharmacy->mostrar_estoque_item_busca_default ?? true,
            ],
        ]);
    }

    public function catalog(Request $request): View
    {
        $pharmacy = $this->resolvePharmacy($request);
        $pharmacyUnreadNotificationsCount = $this->getUnreadNotificationsCount($pharmacy);
        $topbarNotifications = $this->getTopbarNotifications($pharmacy);
        $searchQuery = trim((string) $request->query('q', ''));

        $medicinesQuery = $pharmacy->medicines()
            ->with('categoria')
            ->orderBy('name');

        if ($searchQuery !== '') {
            $like = '%'.$searchQuery.'%';
            $medicinesQuery->where(function ($builder) use ($like): void {
                $builder
                    ->where('name', 'like', $like)
                    ->orWhere('nome', 'like', $like)
                    ->orWhere('active_ingredient', 'like', $like)
                    ->orWhere('nome_generico', 'like', $like)
                    ->orWhere('dosage', 'like', $like)
                    ->orWhere('unidade_dosagem', 'like', $like)
                    ->orWhere('concentracao', 'like', $like)
                    ->orWhere('forma_farmaceutica', 'like', $like)
                    ->orWhere('presentation', 'like', $like)
                    ->orWhere('fabricante', 'like', $like)
                    ->orWhere('codigo_fnm', 'like', $like)
                    ->orWhereHas('categoria', function ($categoriaQuery) use ($like): void {
                        $categoriaQuery->where('nome', 'like', $like);
                    });
            });
        }

        $medicines = $medicinesQuery->get();

        return view('pharmacy.catalog', [
            'pharmacy' => $pharmacy,
            'medicines' => $medicines,
            'pharmacyUnreadNotificationsCount' => $pharmacyUnreadNotificationsCount,
            'topbarNotifications' => $topbarNotifications,
            'searchQuery' => $searchQuery,
        ]);
    }

    public function reservations(Request $request): View
    {
        $pharmacy = $this->resolvePharmacy($request);
        $pharmacyUnreadNotificationsCount = $this->getUnreadNotificationsCount($pharmacy);
        $topbarNotifications = $this->getTopbarNotifications($pharmacy);

        $reservas = Reserva::query()
            ->with(['paciente', 'itens.medicamento'])
            ->where('farmacia_id', $pharmacy->id)
            ->orderByDesc('criado_em')
            ->limit(50)
            ->get();

        return view('pharmacy.reservations', [
            'pharmacy' => $pharmacy,
            'reservas' => $reservas,
            'pharmacyUnreadNotificationsCount' => $pharmacyUnreadNotificationsCount,
            'topbarNotifications' => $topbarNotifications,
        ]);
    }

    public function notifications(Request $request): View
    {
        $pharmacy = $this->resolvePharmacy($request);
        $pharmacyUnreadNotificationsCount = $this->getUnreadNotificationsCount($pharmacy);
        $topbarNotifications = $this->getTopbarNotifications($pharmacy);

        if (Schema::hasTable('pharmacy_notifications')) {
            $newNotifications = $pharmacy->notifications()
                ->where('is_read', false)
                ->latest()
                ->limit(20)
                ->get();
            $oldNotifications = $pharmacy->notifications()
                ->where('is_read', true)
                ->latest('read_at')
                ->limit(20)
                ->get();
        } else {
            $newNotifications = collect();
            $oldNotifications = collect();
        }

        return view('pharmacy.notifications', [
            'pharmacy' => $pharmacy,
            'newNotifications' => $newNotifications,
            'oldNotifications' => $oldNotifications,
            'pharmacyUnreadNotificationsCount' => $pharmacyUnreadNotificationsCount,
            'topbarNotifications' => $topbarNotifications,
        ]);
    }

    public function updateReservationStatus(Request $request, Reserva $reserva): RedirectResponse
    {
        $pharmacy = $this->resolvePharmacy($request);
        if ((int) $reserva->farmacia_id !== (int) $pharmacy->id) {
            abort(403);
        }
        $estadoAnterior = (string) $reserva->estado;

        $data = $request->validate([
            'estado' => ['required', 'string', Rule::in([self::RESERVATION_STATE_CONFIRMED, self::RESERVATION_STATE_COLLECTED])],
            'codigo_levantamento' => ['nullable', 'string', 'max:20'],
        ]);

        if ((string) $reserva->estado === 'cancelada') {
            return back()->with('status', 'Reserva cancelada pelo paciente Nao pode ser alterada.');
        }

        if ((string) $reserva->estado === self::RESERVATION_STATE_COLLECTED) {
            return back()->with('status', 'Esta reserva jÃƒÂ¡ foi marcada como levantada.');
        }

        if ((string) $data['estado'] === self::RESERVATION_STATE_CONFIRMED) {
            if ((string) $reserva->estado !== 'pendente') {
                return back()->with('status', 'Apenas reservas pendentes podem ser confirmadas.');
            }

            $reserva->estado = self::RESERVATION_STATE_CONFIRMED;
            if (trim((string) $reserva->codigo_levantamento) === '') {
                $reserva->codigo_levantamento = $this->generatePickupCode();
            }
            if ($this->supportsPickupCodeExpiration()) {
                $reserva->pickup_code_expires_at = now()->addHours($this->pickupCodeValidityHours());
            }
            $reserva->save();

            if (Schema::hasTable('system_logs')) {
                SystemLog::create([
                    'event' => 'reserva_estado_alterado',
                    'description' => "Reserva #{$reserva->id} confirmada pela farmÃ¡cia.",
                    'context' => [
                        'estado_anterior' => $estadoAnterior,
                        'estado_novo' => self::RESERVATION_STATE_CONFIRMED,
                    ],
                    'user_id' => $request->user()?->id,
                    'pharmacy_id' => $pharmacy->id,
                    'reserva_id' => $reserva->id,
                ]);
            }

            return back()->with('status', 'Reserva confirmada com sucesso.');
        }

        if ((string) $reserva->estado !== self::RESERVATION_STATE_CONFIRMED) {
            return back()->with('status', 'Confirme a reserva antes de marcar como levantada.');
        }

        $effectivePickupCodeExpiration = $this->effectivePickupCodeExpiration($reserva);
        if ($effectivePickupCodeExpiration && $effectivePickupCodeExpiration->isPast()) {
            if (trim((string) ($reserva->codigo_levantamento ?? '')) !== '') {
                $reserva->codigo_levantamento = null;
                if ($this->supportsPickupCodeExpiration()) {
                    $reserva->pickup_code_expires_at = $effectivePickupCodeExpiration;
                }
                $reserva->save();
            }

            return back()->with('status', 'O codigo de levantamento desta reserva expirou.');
        }

        $providedCode = $this->normalizePickupCode((string) ($data['codigo_levantamento'] ?? ''));
        $expectedCode = $this->normalizePickupCode((string) ($reserva->codigo_levantamento ?? ''));
        if ($providedCode === '' || $expectedCode === '' || ! hash_equals($expectedCode, $providedCode)) {
            return back()->withErrors([
                'codigo_levantamento' => 'Codigo de levantamento invalido para esta reserva.',
            ])->withInput();
        }

        DB::transaction(function () use ($reserva): void {
            $reserva->loadMissing('itens');

            foreach ($reserva->itens as $item) {
                if ($item->stock_baixado_em !== null) {
                    continue;
                }

                $catalogItem = FarmaciaMedicamento::query()
                    ->where('farmacia_id', (int) $reserva->farmacia_id)
                    ->where('medicamento_id', (int) $item->medicamento_id)
                    ->lockForUpdate()
                    ->first();

                if (! $catalogItem) {
                    throw ValidationException::withMessages([
                        'estado' => 'Nao foi possivel localizar o item no catalogo da farmacia.',
                    ]);
                }

                if ((int) $catalogItem->estoque < (int) $item->quantidade) {
                    throw ValidationException::withMessages([
                        'estado' => 'Estoque insuficiente para concluir a baixa desta reserva.',
                    ]);
                }

                $catalogItem->estoque = (int) $catalogItem->estoque - (int) $item->quantidade;
                $catalogItem->save();

                $item->stock_baixado_em = now();
                $item->save();
            }

            $reserva->estado = self::RESERVATION_STATE_COLLECTED;
            $reserva->save();
        });

        if (Schema::hasTable('system_logs')) {
            SystemLog::create([
                'event' => 'reserva_estado_alterado',
                'description' => "Reserva #{$reserva->id} marcada como levantada.",
                'context' => [
                    'estado_anterior' => $estadoAnterior,
                    'estado_novo' => self::RESERVATION_STATE_COLLECTED,
                ],
                'user_id' => $request->user()?->id,
                'pharmacy_id' => $pharmacy->id,
                'reserva_id' => $reserva->id,
            ]);
        }

        return back()->with('status', 'Estado da reserva atualizado com sucesso.');
    }

    private function normalizePickupCode(string $code): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $code) ?? '');
    }

    public function markNotificationRead(Request $request, PharmacyNotification $notification): \Illuminate\Http\JsonResponse|RedirectResponse
    {
        if (! Schema::hasTable('pharmacy_notifications')) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'NotificaÃ§Ãµes ainda nÃ£o disponÃ­veis neste ambiente.',
                ], 409);
            }

            return back()->with('status', 'NotificaÃ§Ãµes ainda nÃ£o disponÃ­veis neste ambiente.');
        }

        $pharmacy = $this->resolvePharmacy($request);
        if ($notification->farmacia_id !== $pharmacy->id) {
            abort(403);
        }

        if (! $notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'NotificaÃ§Ã£o marcada como lida.',
            ]);
        }

        return back()->with('status', 'NotificaÃ§Ã£o marcada como lida.');
    }

    public function markAllNotificationsRead(Request $request): \Illuminate\Http\JsonResponse|RedirectResponse
    {
        if (! Schema::hasTable('pharmacy_notifications')) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'NotificaÃ§Ãµes ainda nÃ£o disponÃ­veis neste ambiente.',
                ], 409);
            }

            return back()->with('status', 'NotificaÃ§Ãµes ainda nÃ£o disponÃ­veis neste ambiente.');
        }

        $pharmacy = $this->resolvePharmacy($request);
        $pharmacy->notifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        $today = now()->startOfDay();
        $inThirtyDays = $today->copy()->addDays(30);
        $medicines = $pharmacy->medicines()->get();
        $expiredIds = $medicines
            ->filter(fn (Medicine $medicine) => $medicine->data_validade && $medicine->data_validade->lt($today))
            ->pluck('id')
            ->sort()
            ->values()
            ->all();
        $expiringSoonIds = $medicines
            ->filter(fn (Medicine $medicine) => $medicine->data_validade
                && $medicine->data_validade->gte($today)
                && $medicine->data_validade->lte($inThirtyDays))
            ->pluck('id')
            ->sort()
            ->values()
            ->all();
        $validitySignature = 'v1|e:'.implode(',', $expiredIds).'|s:'.implode(',', $expiringSoonIds);
        $request->session()->put('pharmacy_validity_seen_signature', $validitySignature);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Todas as notificaÃ§Ãµes foram marcadas como lidas.',
            ]);
        }

        return back()->with('status', 'Todas as NotificaÃ§Ãµes foram marcadas como lidas.');
    }

    public function createMedicine(Request $request): View
    {
        $pharmacy = $this->resolvePharmacy($request);
        $categories = CategoriaMedicamento::query()->orderBy('nome')->get();
        $formOptions = $this->formOptions();
        $pharmacyUnreadNotificationsCount = $this->getUnreadNotificationsCount($pharmacy);
        $topbarNotifications = $this->getTopbarNotifications($pharmacy);

        return view('pharmacy.medicines-create', compact('pharmacy', 'categories', 'formOptions', 'pharmacyUnreadNotificationsCount', 'topbarNotifications'));
    }

    public function storeMedicine(Request $request): RedirectResponse
    {
        $pharmacy = $this->resolvePharmacy($request);

        $data = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'nome_generico' => ['nullable', 'string', 'max:255'],
            'dosage' => ['nullable', 'string', 'max:60'],
            'unidade_dosagem' => ['nullable', 'string', 'max:100'],
            'concentracao' => ['nullable', 'string', 'max:100'],
            'tipo_embalagem' => ['nullable', 'string', 'max:50'],
            'quantidade_por_embalagem' => ['nullable', 'string', 'max:50'],
            'forma_farmaceutica' => ['nullable', 'string', 'max:100'],
            'fabricante' => ['nullable', 'string', 'max:255'],
            'pais_de_origem' => ['nullable', 'string', 'max:255'],
            'data_validade' => ['nullable', 'date'],
            'categoria_id' => ['required', 'integer', 'exists:categorias_medicamentos,id'],
            'codigo_fnm' => ['nullable', 'integer'],
            'presentation' => ['nullable', 'string', 'max:100'],
            'is_controlled' => ['nullable', 'boolean'],
            'exige_receita' => ['nullable', 'boolean'],
            'estoque' => ['required', 'integer', 'min:0'],
            'preco' => ['required', 'numeric', 'min:0'],
            'exige_receita_estoque' => ['nullable', 'boolean'],
            'ativo' => ['nullable', 'boolean'],
            'mostrar_nome_generico_busca' => ['nullable', 'boolean'],
            'mostrar_dosagem_busca' => ['nullable', 'boolean'],
            'mostrar_preco_busca' => ['nullable', 'boolean'],
            'mostrar_receita_busca' => ['nullable', 'boolean'],
            'mostrar_estoque_item_busca' => ['nullable', 'boolean'],
        ]);

        if (! empty($data['data_validade']) && $data['data_validade'] < now()->toDateString()) {
            return back()->withErrors([
                'data_validade' => 'NÃ£o Ã© permitido cadastrar fÃ¡rmacos com data de validade vencida.',
            ])->withInput();
        }

        $medicine = Medicine::firstOrCreate(
            [
                'name' => $data['nome'],
                'nome' => $data['nome'],
                'dosage' => $data['dosage'] ?? null,
            ],
            [
                'active_ingredient' => $data['nome_generico'] ?? $data['nome'],
                'presentation' => $data['presentation'] ?? null,
                'is_controlled' => $request->boolean('is_controlled'),
                'data_validade' => $data['data_validade'] ?? null,
                'nome_generico' => $data['nome_generico'] ?? null,
                'unidade_dosagem' => $data['unidade_dosagem'] ?? null,
                'concentracao' => $data['concentracao'] ?? null,
                'tipo_embalagem' => $data['tipo_embalagem'] ?? null,
                'quantidade_por_embalagem' => $data['quantidade_por_embalagem'] ?? null,
                'forma_farmaceutica' => $data['forma_farmaceutica'] ?? null,
                'fabricante' => $data['fabricante'] ?? null,
                'pais_de_origem' => $data['pais_de_origem'] ?? null,
                'exige_receita' => $request->boolean('exige_receita'),
                'categoria_id' => $data['categoria_id'],
                'codigo_fnm' => $data['codigo_fnm'] ?? null,
            ]
        );

        $medicine->fill([
            'name' => $data['nome'],
            'nome' => $data['nome'],
            'active_ingredient' => $data['nome_generico'] ?? $medicine->active_ingredient,
            'nome_generico' => $data['nome_generico'] ?? null,
            'dosage' => $data['dosage'] ?? null,
            'unidade_dosagem' => $data['unidade_dosagem'] ?? null,
            'concentracao' => $data['concentracao'] ?? null,
            'tipo_embalagem' => $data['tipo_embalagem'] ?? null,
            'quantidade_por_embalagem' => $data['quantidade_por_embalagem'] ?? null,
            'forma_farmaceutica' => $data['forma_farmaceutica'] ?? null,
            'fabricante' => $data['fabricante'] ?? null,
            'pais_de_origem' => $data['pais_de_origem'] ?? null,
            'data_validade' => $data['data_validade'] ?? null,
            'presentation' => $data['presentation'] ?? null,
            'exige_receita' => $request->boolean('exige_receita'),
            'is_controlled' => $request->boolean('is_controlled'),
            'categoria_id' => $data['categoria_id'],
            'codigo_fnm' => $data['codigo_fnm'] ?? null,
        ])->save();

        $pivotPayload = [
            'estoque' => $data['estoque'],
            'preco' => $data['preco'],
            'exige_receita' => $request->boolean('exige_receita_estoque'),
            'ativo' => $request->boolean('ativo', true),
        ];
        $pivotPayload = array_merge($pivotPayload, $this->searchVisibilityPayload($request, $pharmacy));

        $pharmacy->medicines()->syncWithoutDetaching([
            $medicine->id => $pivotPayload,
        ]);

        return redirect()->route('pharmacy.dashboard')->with('status', 'FÃ¡rmaco salvo com sucesso.');
    }

    public function editMedicine(Request $request, Medicine $medicine): View
    {
        $pharmacy = $this->resolvePharmacy($request);

        $inventory = $pharmacy->medicines()
            ->where('medicamento_id', $medicine->id)
            ->firstOrFail()
            ->pivot;

        $categories = CategoriaMedicamento::query()->orderBy('nome')->get();
        $formOptions = $this->formOptions();
        $pharmacyUnreadNotificationsCount = $this->getUnreadNotificationsCount($pharmacy);
        $topbarNotifications = $this->getTopbarNotifications($pharmacy);

        return view('pharmacy.medicines-edit', compact('pharmacy', 'medicine', 'inventory', 'categories', 'formOptions', 'pharmacyUnreadNotificationsCount', 'topbarNotifications'));
    }

    public function updateMedicine(Request $request, Medicine $medicine): RedirectResponse
    {
        $pharmacy = $this->resolvePharmacy($request);
        $this->ensureMedicineBelongsToPharmacy($pharmacy, $medicine->id);

        $inventoryBefore = $pharmacy->medicines()
            ->where('medicamento_id', $medicine->id)
            ->firstOrFail()
            ->pivot;
        $previousPrice = (float) ($inventoryBefore->preco ?? 0);

        $data = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'nome_generico' => ['nullable', 'string', 'max:255'],
            'dosage' => ['nullable', 'string', 'max:60'],
            'unidade_dosagem' => ['nullable', 'string', 'max:100'],
            'concentracao' => ['nullable', 'string', 'max:100'],
            'tipo_embalagem' => ['nullable', 'string', 'max:50'],
            'quantidade_por_embalagem' => ['nullable', 'string', 'max:50'],
            'forma_farmaceutica' => ['nullable', 'string', 'max:100'],
            'fabricante' => ['nullable', 'string', 'max:255'],
            'pais_de_origem' => ['nullable', 'string', 'max:255'],
            'data_validade' => ['nullable', 'date'],
            'categoria_id' => ['required', 'integer', 'exists:categorias_medicamentos,id'],
            'codigo_fnm' => ['nullable', 'integer'],
            'presentation' => ['nullable', 'string', 'max:100'],
            'is_controlled' => ['nullable', 'boolean'],
            'exige_receita' => ['nullable', 'boolean'],
            'estoque' => ['required', 'integer', 'min:0'],
            'preco' => ['required', 'numeric', 'min:0'],
            'exige_receita_estoque' => ['nullable', 'boolean'],
            'ativo' => ['nullable', 'boolean'],
            'mostrar_nome_generico_busca' => ['nullable', 'boolean'],
            'mostrar_dosagem_busca' => ['nullable', 'boolean'],
            'mostrar_preco_busca' => ['nullable', 'boolean'],
            'mostrar_receita_busca' => ['nullable', 'boolean'],
            'mostrar_estoque_item_busca' => ['nullable', 'boolean'],
        ]);

        if (! empty($data['data_validade']) && $data['data_validade'] < now()->toDateString()) {
            return back()->withErrors([
                'data_validade' => 'NÃ£o Ã© permitido cadastrar fÃ¡rmacos com data de validade vencida.',
            ])->withInput();
        }

        $requestedActive = $request->boolean('ativo', true);
        $today = now()->startOfDay();
        $effectiveValidity = ! empty($data['data_validade'])
            ? Carbon::parse($data['data_validade'])->startOfDay()
            : ($medicine->data_validade ? $medicine->data_validade->copy()->startOfDay() : null);
        if ($requestedActive && $effectiveValidity && $effectiveValidity->lt($today)) {
            return back()->withErrors([
                'ativo' => 'FÃ¡rmaco vencido nÃ£o pode ser exibido na busca.',
            ])->withInput();
        }

        $medicine->update([
            'name' => $data['nome'],
            'nome' => $data['nome'],
            'active_ingredient' => $data['nome_generico'] ?? $medicine->active_ingredient,
            'nome_generico' => $data['nome_generico'] ?? null,
            'dosage' => $data['dosage'] ?? null,
            'unidade_dosagem' => $data['unidade_dosagem'] ?? null,
            'concentracao' => $data['concentracao'] ?? null,
            'tipo_embalagem' => $data['tipo_embalagem'] ?? null,
            'quantidade_por_embalagem' => $data['quantidade_por_embalagem'] ?? null,
            'forma_farmaceutica' => $data['forma_farmaceutica'] ?? null,
            'fabricante' => $data['fabricante'] ?? null,
            'pais_de_origem' => $data['pais_de_origem'] ?? null,
            'data_validade' => $data['data_validade'] ?? null,
            'presentation' => $data['presentation'] ?? null,
            'exige_receita' => $request->boolean('exige_receita'),
            'is_controlled' => $request->boolean('is_controlled'),
            'categoria_id' => $data['categoria_id'],
            'codigo_fnm' => $data['codigo_fnm'] ?? null,
        ]);

        $pivotPayload = [
            'estoque' => $data['estoque'],
            'preco' => $data['preco'],
            'exige_receita' => $request->boolean('exige_receita_estoque'),
            'ativo' => $requestedActive,
        ];
        $pivotPayload = array_merge($pivotPayload, $this->searchVisibilityPayload($request, $pharmacy));

        $pharmacy->medicines()->updateExistingPivot($medicine->id, $pivotPayload);

        if (Schema::hasTable('system_logs') && (float) $data['preco'] !== $previousPrice) {
            SystemLog::create([
                'event' => 'preco_medicamento_alterado',
                'description' => "PreÃ§o atualizado para {$medicine->nome} na farmÃ¡cia {$pharmacy->nome}.",
                'context' => [
                    'medicamento_id' => $medicine->id,
                    'preco_anterior' => $previousPrice,
                    'preco_novo' => (float) $data['preco'],
                ],
                'user_id' => $request->user()?->id,
                'pharmacy_id' => $pharmacy->id,
            ]);
        }

        return redirect()->route('pharmacy.dashboard')->with('status', 'Estoque atualizado com sucesso.');
    }

    public function updateVisibility(Request $request, Medicine $medicine): RedirectResponse
    {
        $pharmacy = $this->resolvePharmacy($request);
        $this->ensureMedicineBelongsToPharmacy($pharmacy, $medicine->id);

        $data = $request->validate([
            'ativo' => ['required', 'boolean'],
        ]);

        $setActive = (bool) $data['ativo'];
        $today = now()->startOfDay();
        $isExpired = $medicine->data_validade && $medicine->data_validade->copy()->startOfDay()->lt($today);
        if ($setActive && $isExpired) {
            return redirect()->route('pharmacy.dashboard')->with('status', 'FÃƒÂ¡rmaco vencido nÃƒÂ£o pode ser exibido na busca.');
        }

        $pharmacy->medicines()->updateExistingPivot($medicine->id, [
            'ativo' => $setActive,
        ]);

        $status = $setActive ? 'FÃ¡rmaco visÃ­vel na pesquisa.' : 'FÃ¡rmaco ocultado da pesquisa.';

        return redirect()->route('pharmacy.dashboard')->with('status', $status);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $pharmacy = $this->resolvePharmacy($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'confirmed', 'min:8'],
            'nome' => ['required', 'string', 'max:255'],
            'numero_licenca' => ['required', 'string', 'max:150'],
            'endereco' => ['required', 'string', 'max:255'],
            'cidade' => ['nullable', 'string', 'max:150'],
            'provincia' => ['nullable', 'string', 'max:150'],
            'horario_funcionamento' => ['nullable', 'string', 'max:255'],
            'atendimento_24h' => ['nullable', 'boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $userPayload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
        ];

        if (! empty($data['password'])) {
            $userPayload['password'] = $data['password'];
        }

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            if (! empty($user->avatar_path) && Storage::disk('public')->exists($user->avatar_path)) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $userPayload['avatar_path'] = $avatarPath;
        }

        $user->update($userPayload);

        $is24h = $request->boolean('atendimento_24h')
            || strtolower(trim((string) ($data['horario_funcionamento'] ?? ''))) === '24h';
        $scheduleLabel = $is24h
            ? '24h'
            : ((string) ($data['horario_funcionamento'] ?? $pharmacy->horario_funcionamento));
        [$openingTime, $closingTime] = $this->extractSchedule((string) $scheduleLabel);

        $pharmacy->update([
            'nome' => $data['nome'],
            'trade_name' => $data['nome'],
            'numero_licenca' => $data['numero_licenca'],
            'cnpj' => $data['numero_licenca'],
            'phone' => $data['phone'] ?? $pharmacy->phone,
            'endereco' => $data['endereco'],
            'address' => $data['endereco'],
            'cidade' => $data['cidade'] ?? $pharmacy->cidade,
            'provincia' => $data['provincia'] ?? $pharmacy->provincia,
            'horario_funcionamento' => $scheduleLabel,
            'opening_time' => $openingTime,
            'closing_time' => $closingTime,
        ]);

        return redirect()->route('pharmacy.profile')->with('status', 'Perfil atualizado com sucesso.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $pharmacy = $this->resolvePharmacy($request);
        $data = $request->validate([
            'notificar_vencidos' => ['nullable', 'boolean'],
            'notificar_vencimento_proximo' => ['nullable', 'boolean'],
            'dark_mode' => ['nullable', 'boolean'],
            'mostrar_estoque_busca' => ['nullable', 'boolean'],
            'mostrar_nome_generico_busca_default' => ['nullable', 'boolean'],
            'mostrar_dosagem_busca_default' => ['nullable', 'boolean'],
            'mostrar_preco_busca_default' => ['nullable', 'boolean'],
            'mostrar_receita_busca_default' => ['nullable', 'boolean'],
            'mostrar_estoque_item_busca_default' => ['nullable', 'boolean'],
            'aplicar_padroes_catalogo' => ['nullable', 'boolean'],
        ]);

        $pharmacy->update([
            'notificar_vencidos' => (bool) ($data['notificar_vencidos'] ?? false),
            'notificar_vencimento_proximo' => (bool) ($data['notificar_vencimento_proximo'] ?? false),
            'mostrar_estoque_busca' => (bool) ($data['mostrar_estoque_busca'] ?? true),
            'mostrar_nome_generico_busca_default' => (bool) ($data['mostrar_nome_generico_busca_default'] ?? true),
            'mostrar_dosagem_busca_default' => (bool) ($data['mostrar_dosagem_busca_default'] ?? true),
            'mostrar_preco_busca_default' => (bool) ($data['mostrar_preco_busca_default'] ?? true),
            'mostrar_receita_busca_default' => (bool) ($data['mostrar_receita_busca_default'] ?? true),
            'mostrar_estoque_item_busca_default' => (bool) ($data['mostrar_estoque_item_busca_default'] ?? true),
        ]);

        $request->user()->update([
            'dark_mode' => (bool) ($data['dark_mode'] ?? false),
        ]);

        if ($request->boolean('aplicar_padroes_catalogo')) {
            $schema = DB::getSchemaBuilder();
            $payload = [];
            if ($schema->hasColumn('farmacia_medicamento', 'mostrar_nome_generico_busca')) {
                $payload['mostrar_nome_generico_busca'] = (bool) ($data['mostrar_nome_generico_busca_default'] ?? true);
            }
            if ($schema->hasColumn('farmacia_medicamento', 'mostrar_dosagem_busca')) {
                $payload['mostrar_dosagem_busca'] = (bool) ($data['mostrar_dosagem_busca_default'] ?? true);
            }
            if ($schema->hasColumn('farmacia_medicamento', 'mostrar_preco_busca')) {
                $payload['mostrar_preco_busca'] = (bool) ($data['mostrar_preco_busca_default'] ?? true);
            }
            if ($schema->hasColumn('farmacia_medicamento', 'mostrar_receita_busca')) {
                $payload['mostrar_receita_busca'] = (bool) ($data['mostrar_receita_busca_default'] ?? true);
            }
            if ($schema->hasColumn('farmacia_medicamento', 'mostrar_estoque_item_busca')) {
                $payload['mostrar_estoque_item_busca'] = (bool) ($data['mostrar_estoque_item_busca_default'] ?? true);
            }

            if ($payload !== []) {
                DB::table('farmacia_medicamento')
                    ->where('farmacia_id', $pharmacy->id)
                    ->update($payload);
            }
        }

        return redirect()->route('pharmacy.settings')->with('status', 'ConfiguraÃ§Ãµes atualizadas.');
    }

    public function destroyMedicine(Request $request, Medicine $medicine): RedirectResponse
    {
        $pharmacy = $this->resolvePharmacy($request);
        $this->ensureMedicineBelongsToPharmacy($pharmacy, $medicine->id);
        $pharmacy->medicines()->detach($medicine->id);

        return redirect()->route('pharmacy.dashboard')->with('status', 'FÃ¡rmaco removido do catÃ¡logo.');
    }

    private function resolvePharmacy(Request $request): Pharmacy
    {
        return $request->user()->pharmacy()->firstOrFail();
    }

    private function getUnreadNotificationsCount(Pharmacy $pharmacy): int
    {
        if (! Schema::hasTable('pharmacy_notifications')) {
            return 0;
        }

        return (int) $pharmacy->notifications()
            ->where('is_read', false)
            ->count();
    }

    private function getTopbarNotifications(Pharmacy $pharmacy)
    {
        if (! Schema::hasTable('pharmacy_notifications')) {
            return collect();
        }

        return $pharmacy->notifications()
            ->where('is_read', false)
            ->latest()
            ->limit(5)
            ->get();
    }

    private function ensureMedicineBelongsToPharmacy(Pharmacy $pharmacy, int $medicineId): void
    {
        $exists = $pharmacy->medicines()->where('medicamento_id', $medicineId)->exists();

        if (! $exists) {
            abort(404);
        }
    }

    private function searchVisibilityPayload(Request $request, ?Pharmacy $pharmacy = null): array
    {
        $schema = DB::getSchemaBuilder();
        $payload = [];

        if ($schema->hasColumn('farmacia_medicamento', 'mostrar_nome_generico_busca')) {
            $payload['mostrar_nome_generico_busca'] = $request->boolean(
                'mostrar_nome_generico_busca',
                (bool) ($pharmacy?->mostrar_nome_generico_busca_default ?? true)
            );
        }
        if ($schema->hasColumn('farmacia_medicamento', 'mostrar_dosagem_busca')) {
            $payload['mostrar_dosagem_busca'] = $request->boolean(
                'mostrar_dosagem_busca',
                (bool) ($pharmacy?->mostrar_dosagem_busca_default ?? true)
            );
        }
        if ($schema->hasColumn('farmacia_medicamento', 'mostrar_preco_busca')) {
            $payload['mostrar_preco_busca'] = $request->boolean(
                'mostrar_preco_busca',
                (bool) ($pharmacy?->mostrar_preco_busca_default ?? true)
            );
        }
        if ($schema->hasColumn('farmacia_medicamento', 'mostrar_receita_busca')) {
            $payload['mostrar_receita_busca'] = $request->boolean(
                'mostrar_receita_busca',
                (bool) ($pharmacy?->mostrar_receita_busca_default ?? true)
            );
        }
        if ($schema->hasColumn('farmacia_medicamento', 'mostrar_estoque_item_busca')) {
            $payload['mostrar_estoque_item_busca'] = $request->boolean(
                'mostrar_estoque_item_busca',
                (bool) ($pharmacy?->mostrar_estoque_item_busca_default ?? true)
            );
        }

        return $payload;
    }

    private function formOptions(): array
    {
        $formsDefault = [
            'Comprimido',
            'Capsula',
            'Xarope',
            'Injetavel',
            'Pomada',
            'Spray',
            'Gotas',
        ];

        $unitsDefault = ['mg', 'g', 'ml', 'UI'];
        $packagingDefault = ['Caixa', 'Frasco', 'Ampola', 'Blister', 'Sache'];
        $presentationDefault = ['Comprimidos', 'Capsulas', 'Frasco 100 ml', 'Ampola 5 ml', 'Bisnaga'];

        return [
            'formas_farmaceuticas' => $this->mergeDistinctValues('forma_farmaceutica', $formsDefault),
            'unidades_dosagem' => $this->mergeDistinctValues('unidade_dosagem', $unitsDefault),
            'tipos_embalagem' => $this->mergeDistinctValues('tipo_embalagem', $packagingDefault),
            'apresentacoes' => $this->mergeDistinctValues('presentation', $presentationDefault),
        ];
    }

    private function mergeDistinctValues(string $column, array $defaults): array
    {
        $fromDb = Medicine::query()
            ->select($column)
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->distinct()
            ->orderBy($column)
            ->pluck($column)
            ->all();

        $merged = collect(array_merge($defaults, $fromDb))
            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
            ->map(fn ($value) => trim($value))
            ->unique()
            ->values()
            ->all();

        return $merged;
    }

    private function extractSchedule(string $raw): array
    {
        $normalized = strtolower(trim($raw));
        if (in_array($normalized, ['24h', '24 horas', '24horas'], true)) {
            return ['00:00:00', '23:59:59'];
        }

        if (preg_match('/(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})/i', $raw, $matches) === 1) {
            return [
                sprintf('%s:00', $matches[1]),
                sprintf('%s:00', $matches[2]),
            ];
        }

        return ['08:00:00', '20:00:00'];
    }

    private function pickupCodeValidityHours(): int
    {
        $hours = (int) SystemSetting::getValue('pickup_code_validity_hours', '48');
        if ($hours < 1) {
            $hours = 48;
        }

        return min($hours, 720);
    }

    private function supportsPickupCodeExpiration(): bool
    {
        static $hasColumn = null;
        if ($hasColumn !== null) {
            return $hasColumn;
        }

        $hasColumn = Schema::hasColumn('reservas', 'pickup_code_expires_at');

        return $hasColumn;
    }

    private function effectivePickupCodeExpiration(Reserva $reserva): ?Carbon
    {
        if ($reserva->pickup_code_expires_at instanceof Carbon) {
            return $reserva->pickup_code_expires_at;
        }

        $pickupCode = trim((string) ($reserva->codigo_levantamento ?? ''));
        if ($pickupCode === '') {
            return null;
        }

        $baseDate = $reserva->criado_em ?: $reserva->atualizado_em;
        if (! ($baseDate instanceof Carbon)) {
            return null;
        }

        return $baseDate->copy()->addHours($this->pickupCodeValidityHours());
    }

    private function generatePickupCode(): string
    {
        do {
            $candidate = strtoupper(Str::random(8));
            $exists = Reserva::query()->where('codigo_levantamento', $candidate)->exists();
        } while ($exists);

        return $candidate;
    }
}





