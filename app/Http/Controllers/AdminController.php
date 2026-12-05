<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\ComunicadoSistema;
use App\Models\HistoricoEstadoFarmacia;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\PharmacyLocationValidation;
use App\Models\PharmacyPayout;
use App\Models\Reserva;
use App\Models\ReservaItem;
use App\Models\SearchLog;
use App\Models\SystemSetting;
use App\Models\SystemLog;
use App\Models\User;
use App\Services\MpesaGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    private const ADMIN_TIMELINE_START_YEAR = 2026;

    public function dashboard(Request $request): View
    {
        $stats = [
            'users_total' => User::count(),
            'patients_total' => User::whereIn('role', ['patient', 'paciente'])->count(),
            'admins_total' => User::whereIn('role', ['admin', 'administrador'])->count(),
            'pharmacy_users_total' => User::whereIn('role', ['pharmacy', 'farmacia'])->count(),
            'pharmacies_total' => Pharmacy::count(),
            'pharmacies_pending' => Pharmacy::where('estado', 'pendente')->count(),
            'pharmacies_blocked' => Pharmacy::where('estado', 'bloqueada')->count(),
            'medicines_total' => Medicine::count(),
        ];

        $reservasPorEstado = Reserva::query()
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $reservasTotal = (int) $reservasPorEstado->sum();
        $reservasPendentes = (int) ($reservasPorEstado['pendente'] ?? 0);
        $reservasConfirmadas = (int) ($reservasPorEstado['confirmada'] ?? 0);
        $reservasLevantadas = (int) ($reservasPorEstado['levantada'] ?? 0);
        $reservasCanceladas = (int) ($reservasPorEstado['cancelada'] ?? 0);
        $reservasHoje = Reserva::query()->whereDate('criado_em', now()->toDateString())->count();
        $reservasSemana = Reserva::query()->where('criado_em', '>=', now()->copy()->subDays(7))->count();

        $totalVendasConfirmadas = (float) (Reserva::query()
            ->join('reserva_itens', 'reserva_itens.reserva_id', '=', 'reservas.id')
            ->whereIn('reservas.estado', ['confirmada', 'levantada'])
            ->selectRaw('COALESCE(SUM(reserva_itens.quantidade * reserva_itens.preco), 0) as total_vendas')
            ->value('total_vendas') ?? 0);

        $reservationStats = [
            'total' => $reservasTotal,
            'pendentes' => $reservasPendentes,
            'confirmadas' => $reservasConfirmadas,
            'levantadas' => $reservasLevantadas,
            'canceladas' => $reservasCanceladas,
            'hoje' => $reservasHoje,
            'semana' => $reservasSemana,
            'total_vendas' => $totalVendasConfirmadas,
        ];

        $reservasPeriodo = strtolower((string) $request->query('reservas_periodo', 'month'));
        if (! in_array($reservasPeriodo, ['week', 'month', 'year'], true)) {
            $reservasPeriodo = 'month';
        }
        $vendasPeriodo = strtolower((string) $request->query('vendas_periodo', 'month'));
        if (! in_array($vendasPeriodo, ['week', 'month', 'year'], true)) {
            $vendasPeriodo = 'month';
        }
        $reservasSeries = $this->buildReservationsSeries($reservasPeriodo);
        $vendasSeries = $this->buildSalesSeries($vendasPeriodo);

        $pharmacies = Pharmacy::query()
            ->with('user')
            ->orderBy('nome')
            ->paginate(7, ['*'], 'pagina_farmacias');
        $salesByPharmacy = Reserva::query()
            ->join('pharmacies', 'pharmacies.id', '=', 'reservas.farmacia_id')
            ->join('reserva_itens', 'reserva_itens.reserva_id', '=', 'reservas.id')
            ->selectRaw('reservas.farmacia_id')
            ->selectRaw('pharmacies.nome as pharmacy_name')
            ->selectRaw('COALESCE(pharmacies.cidade, \'\') as pharmacy_city')
            ->selectRaw('COUNT(DISTINCT reservas.id) as total_reservas')
            ->selectRaw('SUM(reserva_itens.quantidade) as total_itens')
            ->selectRaw('SUM(reserva_itens.quantidade * reserva_itens.preco) as total_vendas')
            ->whereIn('reservas.estado', ['confirmada', 'levantada'])
            ->groupBy('reservas.farmacia_id', 'pharmacies.nome', 'pharmacies.cidade')
            ->orderByDesc('total_vendas')
            ->paginate(7, ['*'], 'pagina_vendas');
        $historicoEstados = HistoricoEstadoFarmacia::query()
            ->with(['farmacia', 'administrador'])
            ->latest()
            ->paginate(7, ['*'], 'pagina_auditoria');
        $recentUsers = User::query()
            ->with('pharmacy')
            ->latest()
            ->paginate(7, ['*'], 'pagina_usuarios');
        $notifications = AdminNotification::query()
            ->latest()
            ->limit(30)
            ->get();
        $unreadNotifications = AdminNotification::query()->where('is_read', false)->count();

        $recentReservations = Reserva::query()
            ->with(['farmacia', 'paciente', 'itens'])
            ->orderByDesc('criado_em')
            ->limit(6)
            ->get();

        $topMedicines = ReservaItem::query()
            ->join('reservas', 'reservas.id', '=', 'reserva_itens.reserva_id')
            ->join('medicines', 'medicines.id', '=', 'reserva_itens.medicamento_id')
            ->whereIn('reservas.estado', ['confirmada', 'levantada'])
            ->selectRaw('reserva_itens.medicamento_id')
            ->selectRaw('COALESCE(medicines.nome, medicines.name) as medicine_name')
            ->selectRaw('SUM(reserva_itens.quantidade) as total_quantidade')
            ->groupBy('reserva_itens.medicamento_id', DB::raw('COALESCE(medicines.nome, medicines.name)'))
            ->orderByDesc('total_quantidade')
            ->limit(6)
            ->get();

        $user = auth()->user();
        $adminSettings = $this->adminSettingsFromUser($user);

        return view('admin.dashboard', compact(
            'stats',
            'pharmacies',
            'historicoEstados',
            'recentUsers',
            'adminSettings',
            'notifications',
            'unreadNotifications',
            'salesByPharmacy',
            'reservationStats',
            'recentReservations',
            'topMedicines',
            'reservasPeriodo',
            'vendasPeriodo',
            'reservasSeries',
            'vendasSeries'
        ));
    }

    public function farmacias(): View
    {
        $stats = [
            'pharmacies_total' => Pharmacy::count(),
            'pharmacies_pending' => Pharmacy::where('estado', 'pendente')->count(),
            'pharmacies_blocked' => Pharmacy::where('estado', 'bloqueada')->count(),
        ];

        $farmaciasAprovadas = max(
            0,
            (int) $stats['pharmacies_total']
                - (int) $stats['pharmacies_pending']
                - (int) $stats['pharmacies_blocked']
        );

        $pharmacies = Pharmacy::query()
            ->with('user')
            ->orderBy('nome')
            ->paginate(10, ['*'], 'pagina_farmacias');

        return view('admin.farmacias', compact('pharmacies', 'stats', 'farmaciasAprovadas'));
    }

    public function exportDashboardReservations(Request $request): StreamedResponse
    {
        $period = strtolower((string) $request->query('period', 'month'));
        $format = strtolower((string) $request->query('format', 'csv'));
        if (! in_array($period, ['week', 'month', 'year'], true)) {
            $period = 'month';
        }
        if (! in_array($format, ['csv', 'excel'], true)) {
            $format = 'csv';
        }

        $series = $this->buildReservationsSeries($period);
        $separator = $format === 'excel' ? "\t" : ';';
        $extension = $format === 'excel' ? 'xls' : 'csv';
        $contentType = $format === 'excel'
            ? 'application/vnd.ms-excel; charset=UTF-8'
            : 'text/csv; charset=UTF-8';

        return response()->streamDownload(function () use ($series, $separator): void {
            $out = fopen('php://output', 'w');
            if (! $out) {
                return;
            }
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Periodo', 'Reservas'], $separator);
            foreach ($series as $item) {
                fputcsv($out, [(string) $item['label'], (int) $item['value']], $separator);
            }
            fclose($out);
        }, 'dashboard-reservas-'.now()->format('Ymd-His').'.'.$extension, [
            'Content-Type' => $contentType,
        ]);
    }

    public function exportDashboardSales(Request $request): StreamedResponse
    {
        $period = strtolower((string) $request->query('period', 'month'));
        $format = strtolower((string) $request->query('format', 'csv'));
        if (! in_array($period, ['week', 'month', 'year'], true)) {
            $period = 'month';
        }
        if (! in_array($format, ['csv', 'excel'], true)) {
            $format = 'csv';
        }

        $series = $this->buildSalesSeries($period);
        $separator = $format === 'excel' ? "\t" : ';';
        $extension = $format === 'excel' ? 'xls' : 'csv';
        $contentType = $format === 'excel'
            ? 'application/vnd.ms-excel; charset=UTF-8'
            : 'text/csv; charset=UTF-8';

        return response()->streamDownload(function () use ($series, $separator): void {
            $out = fopen('php://output', 'w');
            if (! $out) {
                return;
            }
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Periodo', 'Vendas_MZN'], $separator);
            foreach ($series as $item) {
                fputcsv($out, [(string) $item['label'], number_format((float) $item['value'], 2, '.', '')], $separator);
            }
            fclose($out);
        }, 'dashboard-vendas-'.now()->format('Ymd-His').'.'.$extension, [
            'Content-Type' => $contentType,
        ]);
    }

    public function dashboardTimelineSeries(Request $request): JsonResponse
    {
        $reservasPeriodo = strtolower((string) $request->query('reservas_periodo', 'month'));
        if (! in_array($reservasPeriodo, ['week', 'month', 'year'], true)) {
            $reservasPeriodo = 'month';
        }

        $vendasPeriodo = strtolower((string) $request->query('vendas_periodo', 'month'));
        if (! in_array($vendasPeriodo, ['week', 'month', 'year'], true)) {
            $vendasPeriodo = 'month';
        }

        return response()->json([
            'reservas_periodo' => $reservasPeriodo,
            'vendas_periodo' => $vendasPeriodo,
            'reservas_series' => $this->buildReservationsSeries($reservasPeriodo),
            'vendas_series' => $this->buildSalesSeries($vendasPeriodo),
        ]);
    }

    public function usuarios(): View
    {
        $recentUsers = User::query()
            ->with('pharmacy')
            ->latest()
            ->paginate(12, ['*'], 'pagina_usuarios');

        $countsByRole = [
            'administradores' => User::whereIn('role', ['admin', 'administrador'])->count(),
            'farmacias' => User::whereIn('role', ['pharmacy', 'farmacia'])->count(),
            'pacientes' => User::whereIn('role', ['patient', 'paciente'])->count(),
        ];

        return view('admin.usuarios', compact('recentUsers', 'countsByRole'));
    }

    public function vendas(): View
    {
        $salesByPharmacy = Reserva::query()
            ->join('pharmacies', 'pharmacies.id', '=', 'reservas.farmacia_id')
            ->join('reserva_itens', 'reserva_itens.reserva_id', '=', 'reservas.id')
            ->selectRaw('reservas.farmacia_id')
            ->selectRaw('pharmacies.nome as pharmacy_name')
            ->selectRaw('COALESCE(pharmacies.cidade, \'\') as pharmacy_city')
            ->selectRaw('COUNT(DISTINCT reservas.id) as total_reservas')
            ->selectRaw('SUM(reserva_itens.quantidade) as total_itens')
            ->selectRaw('SUM(reserva_itens.quantidade * reserva_itens.preco) as total_vendas')
            ->whereIn('reservas.estado', ['confirmada', 'levantada'])
            ->groupBy('reservas.farmacia_id', 'pharmacies.nome', 'pharmacies.cidade')
            ->orderByDesc('total_vendas')
            ->paginate(10, ['*'], 'pagina_vendas');

        $totais = Reserva::query()
            ->join('reserva_itens', 'reserva_itens.reserva_id', '=', 'reservas.id')
            ->whereIn('reservas.estado', ['confirmada', 'levantada'])
            ->selectRaw('COUNT(DISTINCT reservas.id) as total_reservas')
            ->selectRaw('SUM(reserva_itens.quantidade) as total_itens')
            ->selectRaw('COALESCE(SUM(reserva_itens.quantidade * reserva_itens.preco), 0) as total_vendas')
            ->first();

        return view('admin.vendas', compact('salesByPharmacy', 'totais'));
    }

    public function auditoria(): View
    {
        $historicoEstados = HistoricoEstadoFarmacia::query()
            ->with(['farmacia', 'administrador'])
            ->latest()
            ->paginate(10, ['*'], 'pagina_auditoria');

        return view('admin.auditoria', compact('historicoEstados'));
    }

    public function notificacoes(): View
    {
        $notifications = AdminNotification::query()
            ->latest()
            ->paginate(20, ['*'], 'pagina_notificacoes');
        $unreadNotifications = AdminNotification::query()->where('is_read', false)->count();

        return view('admin.notificacoes', compact('notifications', 'unreadNotifications'));
    }

    public function globalSearch(Request $request): RedirectResponse
    {
        $term = trim((string) $request->query('q', ''));
        if ($term === '') {
            return redirect()->route('admin.dashboard');
        }

        $suggestions = $this->buildAdminSearchSuggestions($term, 12);
        if (! empty($suggestions)) {
            $first = $suggestions[0];
            if (! empty($first['url'])) {
                return redirect()->to($first['url']);
            }
        }

        return redirect()->route('admin.dashboard')->with('status', 'Nenhum resultado encontrado para a pesquisa.');
    }

    public function searchSuggestions(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('term', ''));
        $suggestions = $this->buildAdminSearchSuggestions($term, 8);

        return response()->json([
            'suggestions' => $suggestions,
        ]);
    }

    public function splitPagamentos(): View
    {
        $feePercent = (float) SystemSetting::getValue('platform_fee_percent', (string) config('idefarm.platform_fee_percent', 10));
        $feeMin = (float) SystemSetting::getValue('platform_fee_min', (string) config('idefarm.platform_fee_min', 0));

        $splitReservas = Reserva::query()
            ->select([
                'reservas.id',
                'reservas.farmacia_id',
                'reservas.estado',
                'reservas.criado_em',
                'reservas.farmacia_reserva_id',
            ])
            ->selectRaw('COALESCE(SUM(reserva_itens.quantidade * reserva_itens.preco), 0) as total_bruto')
            ->leftJoin('reserva_itens', 'reserva_itens.reserva_id', '=', 'reservas.id')
            ->whereIn('reservas.estado', ['confirmada', 'levantada'])
            ->groupBy('reservas.id', 'reservas.farmacia_id', 'reservas.estado', 'reservas.criado_em', 'reservas.farmacia_reserva_id')
            ->orderByDesc('reservas.criado_em')
            ->paginate(12, ['*'], 'pagina_split');

        $farmacias = Pharmacy::query()
            ->whereIn('id', $splitReservas->pluck('farmacia_id'))
            ->get()
            ->keyBy('id');

        $splitReservas->getCollection()->transform(function ($row) use ($farmacias, $feePercent, $feeMin) {
            $total = (float) $row->total_bruto;
            [$taxa, $liquido] = $this->calcularSplit($total, $feePercent, $feeMin);
            $row->taxa_plataforma = $taxa;
            $row->total_liquido = $liquido;
            $row->farmacia = $farmacias->get($row->farmacia_id);

            return $row;
        });

        $splitPorFarmaciaRaw = Reserva::query()
            ->select('reservas.farmacia_id')
            ->selectRaw('COALESCE(SUM(reserva_itens.quantidade * reserva_itens.preco), 0) as total_bruto')
            ->leftJoin('reserva_itens', 'reserva_itens.reserva_id', '=', 'reservas.id')
            ->whereIn('reservas.estado', ['confirmada', 'levantada'])
            ->groupBy('reservas.farmacia_id')
            ->orderByDesc('total_bruto')
            ->get();

        $farmaciasResumo = Pharmacy::query()
            ->whereIn('id', $splitPorFarmaciaRaw->pluck('farmacia_id'))
            ->get()
            ->keyBy('id');

        $splitPorFarmaciaResumo = $splitPorFarmaciaRaw->map(function ($row) use ($feePercent, $feeMin, $farmaciasResumo) {
            $total = (float) $row->total_bruto;
            [$taxa, $liquido] = $this->calcularSplit($total, $feePercent, $feeMin);
            $row->taxa_plataforma = $taxa;
            $row->total_liquido = $liquido;
            $row->farmacia = $farmaciasResumo->get($row->farmacia_id);

            return $row;
        });

        $splitPorFarmacia = Reserva::query()
            ->select('reservas.farmacia_id')
            ->selectRaw('COALESCE(SUM(reserva_itens.quantidade * reserva_itens.preco), 0) as total_bruto')
            ->leftJoin('reserva_itens', 'reserva_itens.reserva_id', '=', 'reservas.id')
            ->whereIn('reservas.estado', ['confirmada', 'levantada'])
            ->groupBy('reservas.farmacia_id')
            ->orderByDesc('total_bruto')
            ->paginate(12, ['*'], 'pagina_split_farmacias');

        $farmaciasResumoPagina = Pharmacy::query()
            ->whereIn('id', $splitPorFarmacia->pluck('farmacia_id'))
            ->get()
            ->keyBy('id');

        $splitPorFarmacia->getCollection()->transform(function ($row) use ($feePercent, $feeMin, $farmaciasResumoPagina) {
            $total = (float) $row->total_bruto;
            [$taxa, $liquido] = $this->calcularSplit($total, $feePercent, $feeMin);
            $row->taxa_plataforma = $taxa;
            $row->total_liquido = $liquido;
            $row->farmacia = $farmaciasResumoPagina->get($row->farmacia_id);

            return $row;
        });

        $totais = [
            'bruto' => (float) $splitPorFarmaciaResumo->sum('total_bruto'),
            'taxa' => (float) $splitPorFarmaciaResumo->sum('taxa_plataforma'),
            'liquido' => (float) $splitPorFarmaciaResumo->sum('total_liquido'),
        ];

        return view('admin.split-pagamento', compact(
            'feePercent',
            'feeMin',
            'splitReservas',
            'splitPorFarmacia',
            'totais'
        ));
    }

    public function repasses(): View
    {
        $feePercent = (float) SystemSetting::getValue('platform_fee_percent', (string) config('idefarm.platform_fee_percent', 10));
        $feeMin = (float) SystemSetting::getValue('platform_fee_min', (string) config('idefarm.platform_fee_min', 0));

        $eligible = Reserva::query()
            ->select([
                'reservas.id',
                'reservas.farmacia_id',
                'reservas.farmacia_reserva_id',
                'reservas.criado_em',
                'reservas.atualizado_em',
            ])
            ->selectRaw('COALESCE(SUM(reserva_itens.quantidade * reserva_itens.preco), 0) as total_bruto')
            ->leftJoin('reserva_itens', 'reserva_itens.reserva_id', '=', 'reservas.id')
            ->leftJoin('pharmacy_payouts', 'pharmacy_payouts.reserva_id', '=', 'reservas.id')
            ->where('reservas.estado', 'levantada')
            ->whereNull('pharmacy_payouts.id')
            ->groupBy('reservas.id', 'reservas.farmacia_id', 'reservas.farmacia_reserva_id', 'reservas.criado_em', 'reservas.atualizado_em')
            ->orderByDesc('reservas.atualizado_em')
            ->paginate(12, ['*'], 'pagina_repasses');

        $farmacias = Pharmacy::query()
            ->whereIn('id', $eligible->pluck('farmacia_id'))
            ->get()
            ->keyBy('id');

        $eligible->getCollection()->transform(function ($row) use ($farmacias, $feePercent, $feeMin) {
            $total = (float) $row->total_bruto;
            [$taxa, $liquido] = $this->calcularSplit($total, $feePercent, $feeMin);
            $row->taxa_plataforma = $taxa;
            $row->total_liquido = $liquido;
            $row->farmacia = $farmacias->get($row->farmacia_id);

            return $row;
        });

        $payouts = PharmacyPayout::query()
            ->with(['farmacia', 'reserva', 'autorizadoPor'])
            ->latest()
            ->paginate(12, ['*'], 'pagina_payouts');

        return view('admin.repasses', compact('eligible', 'payouts', 'feePercent', 'feeMin'));
    }

    public function autorizarRepasse(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'reserva_id' => ['required', 'integer', 'exists:reservas,id'],
            'observacao' => ['nullable', 'string', 'max:255'],
        ]);

        $reserva = Reserva::query()->with('farmacia')->findOrFail((int) $data['reserva_id']);
        if ((string) $reserva->estado !== 'levantada') {
            return back()->with('status', 'A reserva ainda não foi levantada.');
        }

        if (PharmacyPayout::query()->where('reserva_id', $reserva->id)->exists()) {
            return back()->with('status', 'Repasse já registrado para esta reserva.');
        }

        $total = (float) ReservaItem::query()
            ->where('reserva_id', $reserva->id)
            ->selectRaw('COALESCE(SUM(quantidade * preco), 0) as total')
            ->value('total');

        $feePercent = (float) SystemSetting::getValue('platform_fee_percent', (string) config('idefarm.platform_fee_percent', 10));
        $feeMin = (float) SystemSetting::getValue('platform_fee_min', (string) config('idefarm.platform_fee_min', 0));
        [$taxa, $liquido] = $this->calcularSplit($total, $feePercent, $feeMin);

        PharmacyPayout::create([
            'pharmacy_id' => $reserva->farmacia_id,
            'reserva_id' => $reserva->id,
            'total_bruto' => $total,
            'taxa_plataforma' => $taxa,
            'total_liquido' => $liquido,
            'status' => 'autorizado',
            'autorizado_por_id' => $request->user()?->id,
            'autorizado_em' => now(),
            'observacao' => $data['observacao'] ?? null,
        ]);

        return back()->with('status', 'Repasse autorizado com sucesso.');
    }

    public function marcarRepassePago(Request $request, PharmacyPayout $payout): RedirectResponse
    {
        if ($payout->status !== 'pago') {
            $payout->update([
                'status' => 'pago',
                'pago_em' => now(),
            ]);
        }

        return back()->with('status', 'Repasse marcado como pago.');
    }

    public function consultarRepasseMpesa(Request $request, PharmacyPayout $payout): RedirectResponse
    {
        if (! in_array($payout->status, ['enviado', 'verificacao', 'processando'], true)) {
            return back()->with('status', 'Este repasse não está pendente de confirmação M-Pesa.');
        }

        if (! $payout->mpesa_transaction_id || ! $payout->mpesa_third_party_reference) {
            return back()->with('status', 'O M-Pesa ainda não forneceu referências suficientes para consultar esta transferência.');
        }

        try {
            /** @var MpesaGateway $gateway */
            $gateway = app(MpesaGateway::class);
            $response = $gateway->status(
                (string) $payout->mpesa_transaction_id,
                (string) $payout->mpesa_third_party_reference
            );

            $transactionStatus = strtolower(trim((string) ($response['transaction_status'] ?? '')));
            $status = $payout->status;

            if (in_array($transactionStatus, ['completed', 'success', 'successful', 'completed successfully'], true)) {
                $status = 'pago';
            } elseif (in_array($transactionStatus, ['failed', 'failure', 'rejected', 'cancelled', 'canceled'], true)) {
                $status = 'falhou';
            } else {
                $status = 'verificacao';
            }

            $payout->update([
                'status' => $status,
                'pago_em' => $status === 'pago' ? now() : $payout->pago_em,
                'resposta_gateway' => $response['raw'] ?? [],
                'erro' => $status === 'falhou'
                    ? ($response['description'] ?: 'O M-Pesa informou que a transferência falhou.')
                    : ($status === 'verificacao' ? 'O M-Pesa ainda não confirmou o estado final da transferência.' : null),
            ]);

            return back()->with(
                'status',
                $status === 'pago'
                    ? 'Transferência confirmada como paga pelo M-Pesa.'
                    : ($status === 'falhou'
                        ? 'O M-Pesa informou que a transferência falhou. Verifique o registo antes de qualquer novo envio.'
                        : 'A transferência continua sem confirmação final. Consulte novamente mais tarde.')
            );
        } catch (\Throwable $exception) {
            Log::warning('Falha ao consultar estado de repasse M-Pesa.', [
                'payout_id' => $payout->id,
                'error' => $exception->getMessage(),
            ]);

            return back()->with('status', 'Não foi possível consultar agora. O estado foi mantido para verificação posterior.');
        }
    }

    public function geofencing(): View
    {
        $bounds = $this->systemGeofencingBounds();
        $farmacias = Pharmacy::query()->orderBy('nome')->get();
        $validations = PharmacyLocationValidation::query()
            ->whereIn('pharmacy_id', $farmacias->pluck('id'))
            ->get()
            ->keyBy('pharmacy_id');

        $farmacias = $farmacias->map(function (Pharmacy $pharmacy) use ($validations, $bounds) {
            $validation = $validations->get($pharmacy->id);
            $autoValid = $this->coordenadasDentroDoLimite($pharmacy->latitude, $pharmacy->longitude, $bounds);

            return (object) [
                'farmacia' => $pharmacy,
                'auto_valid' => $autoValid,
                'manual_valid' => $validation?->is_valid,
                'checked_at' => $validation?->checked_at,
                'checked_by' => $validation?->checked_by,
                'notes' => $validation?->notes,
            ];
        });

        return view('admin.geofencing', compact('farmacias', 'bounds'));
    }

    public function validarGeofencing(Request $request, Pharmacy $pharmacy): RedirectResponse
    {
        $data = $request->validate([
            'is_valid' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        PharmacyLocationValidation::query()->updateOrCreate(
            ['pharmacy_id' => $pharmacy->id],
            [
                'is_valid' => (bool) $data['is_valid'],
                'checked_by' => $request->user()?->id,
                'checked_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]
        );

        return back()->with('status', 'Validação geográfica atualizada.');
    }

    public function heatmap(): View
    {
        $heatmapDays = (int) SystemSetting::getValue('heatmap_janela_dias', '30');
        if ($heatmapDays < 7) {
            $heatmapDays = 7;
        }
        $since = now()->subDays($heatmapDays);
        $hotspots = SearchLog::query()
            ->selectRaw('ROUND(origin_lat, 2) as lat_bucket, ROUND(origin_lng, 2) as lng_bucket, COUNT(*) as total')
            ->where('has_results', false)
            ->whereNotNull('origin_lat')
            ->whereNotNull('origin_lng')
            ->where('created_at', '>=', $since)
            ->groupBy('lat_bucket', 'lng_bucket')
            ->orderByDesc('total')
            ->limit(40)
            ->get();

        $maxTotal = (int) ($hotspots->max('total') ?? 1);
        if ($maxTotal <= 0) {
            $maxTotal = 1;
        }

        $topTerms = SearchLog::query()
            ->selectRaw('term, COUNT(*) as total')
            ->where('has_results', false)
            ->where('created_at', '>=', $since)
            ->groupBy('term')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return view('admin.heatmap', compact('hotspots', 'topTerms', 'since', 'maxTotal'));
    }

    public function performance(): View
    {
        $reservas = Reserva::query()
            ->whereIn('estado', ['confirmada', 'levantada'])
            ->get(['id', 'farmacia_id', 'estado', 'criado_em', 'atualizado_em']);

        $farmacias = Pharmacy::query()
            ->whereIn('id', $reservas->pluck('farmacia_id'))
            ->get()
            ->keyBy('id');

        $ranking = $reservas->groupBy('farmacia_id')->map(function ($group, $farmaciaId) use ($farmacias) {
            $total = $group->count();
            $levantadas = $group->where('estado', 'levantada')->count();
            $tempoMedio = $group->filter(fn ($item) => $item->criado_em && $item->atualizado_em)
                ->map(fn ($item) => $item->criado_em->diffInMinutes($item->atualizado_em))
                ->avg() ?? null;

            $taxaConclusao = $total > 0 ? $levantadas / $total : 0;
            $scoreTempo = $tempoMedio !== null ? (1 / (1 + $tempoMedio)) : 0;
            $score = ($taxaConclusao * 0.6) + ($scoreTempo * 0.4);

            return (object) [
                'farmacia' => $farmacias->get($farmaciaId),
                'total_reservas' => $total,
                'levantadas' => $levantadas,
                'tempo_medio_min' => $tempoMedio,
                'taxa_conclusao' => $taxaConclusao,
                'score' => $score,
            ];
        })->sortByDesc('score')->values();

        return view('admin.performance', compact('ranking'));
    }

    public function systemLogs(): View
    {
        $eventFilter = (string) request()->query('evento', '');
        $logs = SystemLog::query()
            ->when($eventFilter !== '', fn ($query) => $query->where('event', $eventFilter))
            ->latest()
            ->paginate(20);

        $eventos = SystemLog::query()
            ->select('event')
            ->distinct()
            ->orderBy('event')
            ->pluck('event');

        return view('admin.system-logs', compact('logs', 'eventos', 'eventFilter'));
    }

    public function updatePharmacyCommission(Request $request, Pharmacy $pharmacy): RedirectResponse
    {
        $data = $request->validate([
            'commission_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'commission_value' => ['required', 'numeric', 'min:0'],
            'commission_active' => ['nullable', 'boolean'],
        ], [
            'commission_type.required' => 'Seleccione o tipo de comissão.',
            'commission_value.required' => 'Informe o valor da comissão.',
            'commission_value.numeric' => 'O valor da comissão deve ser numérico.',
            'commission_value.min' => 'A comissão não pode ser negativa.',
        ]);

        if ($data['commission_type'] === 'percentage' && (float) $data['commission_value'] > 100) {
            return back()->withErrors([
                'commission_value' => 'A comissão percentual não pode ultrapassar 100%.',
            ])->withInput();
        }

        $pharmacy->forceFill([
            'commission_type' => $data['commission_type'],
            'commission_value' => round((float) $data['commission_value'], 2),
            'commission_active' => $request->boolean('commission_active'),
        ])->save();

        Log::info('Comissão da farmácia actualizada pelo administrador.', [
            'pharmacy_id' => $pharmacy->id,
            'commission_type' => $pharmacy->commission_type,
            'commission_value' => $pharmacy->commission_value,
            'commission_active' => $pharmacy->commission_active,
            'admin_id' => $request->user()?->id,
        ]);

        return redirect()
            ->route('admin.pharmacies.show', $pharmacy)
            ->with('status', 'Comissão da farmácia actualizada com sucesso.');
    }

    public function showPharmacy(Pharmacy $pharmacy): View
    {
        $pharmacy->load(['user', 'historicosEstado.administrador']);

        $medicines = $pharmacy->medicines()
            ->with('categoria')
            ->orderBy('name')
            ->get();

        $reservas = Reserva::query()
            ->with(['paciente', 'itens.medicamento'])
            ->where('farmacia_id', $pharmacy->id)
            ->orderByDesc('criado_em')
            ->limit(100)
            ->get();

        $salesSummary = Reserva::query()
            ->join('reserva_itens', 'reserva_itens.reserva_id', '=', 'reservas.id')
            ->where('reservas.farmacia_id', $pharmacy->id)
            ->whereIn('reservas.estado', ['confirmada', 'levantada'])
            ->selectRaw('COUNT(DISTINCT reservas.id) as total_reservas')
            ->selectRaw('SUM(reserva_itens.quantidade) as total_itens')
            ->selectRaw('SUM(reserva_itens.quantidade * reserva_itens.preco) as total_vendas')
            ->first();

        $documentos = [
            [
                'key' => 'documento_alvara_licenca',
                'label' => 'Alvará / Licença',
                'name' => $pharmacy->documento_alvara_licenca_nome,
                'mime' => $pharmacy->documento_alvara_licenca_mime,
                'has_file' => ! empty($pharmacy->documento_alvara_licenca_path),
            ],
            [
                'key' => 'documento_nuit',
                'label' => 'Comprovativo de NUIT',
                'name' => $pharmacy->documento_nuit_nome,
                'mime' => $pharmacy->documento_nuit_mime,
                'has_file' => ! empty($pharmacy->documento_nuit_path),
            ],
            [
                'key' => 'documento_bi_responsavel',
                'label' => 'BI do Responsável',
                'name' => $pharmacy->documento_bi_responsavel_nome,
                'mime' => $pharmacy->documento_bi_responsavel_mime,
                'has_file' => ! empty($pharmacy->documento_bi_responsavel_path),
            ],
            [
                'key' => 'documento_comprovativo_endereco',
                'label' => 'Comprovativo de Endereço',
                'name' => $pharmacy->documento_comprovativo_endereco_nome,
                'mime' => $pharmacy->documento_comprovativo_endereco_mime,
                'has_file' => ! empty($pharmacy->documento_comprovativo_endereco_path),
            ],
        ];

        return view('admin.pharmacy-show', [
            'pharmacy' => $pharmacy,
            'medicines' => $medicines,
            'reservas' => $reservas,
            'salesSummary' => $salesSummary,
            'documentos' => $documentos,
        ]);
    }

    public function viewPharmacyDocument(Pharmacy $pharmacy, string $document): BinaryFileResponse|RedirectResponse
    {
        $allowed = [
            'documento_nuit' => [
                'path' => (string) ($pharmacy->documento_nuit_path ?? ''),
                'name' => (string) ($pharmacy->documento_nuit_nome ?? 'documento-nuit'),
                'mime' => (string) ($pharmacy->documento_nuit_mime ?? 'application/octet-stream'),
            ],
            'documento_alvara_licenca' => [
                'path' => (string) ($pharmacy->documento_alvara_licenca_path ?? ''),
                'name' => (string) ($pharmacy->documento_alvara_licenca_nome ?? 'documento-alvara-licenca'),
                'mime' => (string) ($pharmacy->documento_alvara_licenca_mime ?? 'application/octet-stream'),
            ],
            'documento_bi_responsavel' => [
                'path' => (string) ($pharmacy->documento_bi_responsavel_path ?? ''),
                'name' => (string) ($pharmacy->documento_bi_responsavel_nome ?? 'documento-bi-responsavel'),
                'mime' => (string) ($pharmacy->documento_bi_responsavel_mime ?? 'application/octet-stream'),
            ],
            'documento_comprovativo_endereco' => [
                'path' => (string) ($pharmacy->documento_comprovativo_endereco_path ?? ''),
                'name' => (string) ($pharmacy->documento_comprovativo_endereco_nome ?? 'documento-comprovativo-endereco'),
                'mime' => (string) ($pharmacy->documento_comprovativo_endereco_mime ?? 'application/octet-stream'),
            ],
        ];

        if (! array_key_exists($document, $allowed)) {
            abort(404);
        }

        $meta = $allowed[$document];
        if ($meta['path'] === '' || ! Storage::disk('local')->exists($meta['path'])) {
            return redirect()->route('admin.pharmacies.show', $pharmacy)
                ->with('status', 'Documento não encontrado para esta farmácia.');
        }

        $fullPath = Storage::disk('local')->path($meta['path']);
        $filename = str_replace('"', '', $meta['name']);

        return response()->file($fullPath, [
            'Content-Type' => $meta['mime'] ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function perfil(Request $request): View
    {
        return view('admin.profile', [
            'user' => $request->user(),
        ]);
    }

    public function configuracoes(Request $request): View
    {
        $systemDefaults = $this->systemDefaults();
        $systemSettings = $this->systemSettingsFromDefaults($systemDefaults);

        return view('admin.settings', [
            'adminSettings' => $this->adminSettingsFromUser($request->user()),
            'systemSettings' => $systemSettings,
            'systemDefaults' => $systemDefaults,
        ]);
    }

    public function controleAcesso(): View
    {
        $admins = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'is_active', 'permissions', 'created_at']);

        $countsByRole = [
            'administradores' => User::query()->whereIn('role', ['admin', 'administrador'])->count(),
            'farmacias' => User::query()->whereIn('role', ['pharmacy', 'farmacia'])->count(),
            'pacientes' => User::query()->whereIn('role', ['patient', 'paciente'])->count(),
        ];

        $permissoesSistema = $this->permissoesSistemaDisponiveis();

        return view('admin.access-control', compact('admins', 'countsByRole', 'permissoesSistema'));
    }

    public function exibirUsuario(User $user): View
    {
        $user->load(['pharmacy', 'gestorFarmacias.farmacia']);

        $papelNormalizado = strtolower(trim((string) $user->role));
        if ($papelNormalizado === 'administrador') {
            $papelNormalizado = 'admin';
        } elseif ($papelNormalizado === 'farmacia') {
            $papelNormalizado = 'pharmacy';
        } elseif ($papelNormalizado === 'paciente') {
            $papelNormalizado = 'patient';
        }

        $perfil = match ($papelNormalizado) {
            'admin' => 'Administrador',
            'pharmacy' => 'Farmácia',
            default => 'Paciente',
        };

        $farmaciaPrincipal = $user->pharmacy;
        $farmaciasComoGestor = $user->gestorFarmacias
            ->map(fn($gestao) => $gestao->farmacia)
            ->filter()
            ->values();

        $resumoPaciente = Reserva::query()
            ->where('paciente_id', (int) $user->id)
            ->selectRaw('COUNT(*) as total_reservas')
            ->selectRaw("SUM(CASE WHEN estado = 'levantada' THEN 1 ELSE 0 END) as total_levantadas")
            ->first();

        $resumoFarmacia = null;
        if ($farmaciaPrincipal) {
            $resumoFarmacia = Reserva::query()
                ->leftJoin('reserva_itens', 'reserva_itens.reserva_id', '=', 'reservas.id')
                ->where('reservas.farmacia_id', (int) $farmaciaPrincipal->id)
                ->whereIn('reservas.estado', ['confirmada', 'levantada'])
                ->selectRaw('COUNT(DISTINCT reservas.id) as total_reservas')
                ->selectRaw('COALESCE(SUM(reserva_itens.quantidade), 0) as total_itens')
                ->selectRaw('COALESCE(SUM(reserva_itens.quantidade * reserva_itens.preco), 0) as total_vendas')
                ->first();
        }

        $reservasRecentesPaciente = Reserva::query()
            ->with(['farmacia', 'itens.medicamento'])
            ->where('paciente_id', (int) $user->id)
            ->orderByDesc('criado_em')
            ->limit(10)
            ->get();

        $reservasRecentesFarmacia = collect();
        if ($farmaciaPrincipal) {
            $reservasRecentesFarmacia = Reserva::query()
                ->with(['paciente', 'itens.medicamento'])
                ->where('farmacia_id', (int) $farmaciaPrincipal->id)
                ->orderByDesc('criado_em')
                ->limit(10)
                ->get();
        }

        return view('admin.user-show', compact(
            'user',
            'perfil',
            'papelNormalizado',
            'farmaciaPrincipal',
            'farmaciasComoGestor',
            'resumoPaciente',
            'resumoFarmacia',
            'reservasRecentesPaciente',
            'reservasRecentesFarmacia'
        ));
    }

    public function updateUserAccess(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'string', Rule::in(['admin', 'administrador', 'pharmacy', 'farmacia', 'patient', 'paciente'])],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(array_keys($this->permissoesSistemaDisponiveis()))],
        ]);

        if ((int) $user->id === (int) $request->user()->id && ! (bool) ($data['is_active'] ?? false)) {
            return back()->with('status', 'Não é permitido desativar a própria conta.');
        }

        $papelNormalizado = $this->normalizarPapel((string) $data['role']);
        $permissoes = $papelNormalizado === 'admin'
            ? []
            : $this->normalizePermissions((array) ($data['permissions'] ?? []), $papelNormalizado);

        $user->update([
            'role' => (string) $data['role'],
            'is_active' => (bool) ($data['is_active'] ?? false),
            'permissions' => $permissoes,
        ]);

        return redirect()->route('admin.access_control')->with('status', 'Controle de acesso atualizado.');
    }

    public function approvePharmacy(Pharmacy $pharmacy): RedirectResponse
    {

        return $this->updatePharmacyStatusInternal(
            request(),
            $pharmacy,
            'aprovada',
            null,
            'pharmacy_approved',
            'Farmácia aprovada',
            "A farmácia {$pharmacy->nome} foi aprovada pelo administrador.",
            'Farmácia aprovada com sucesso.'
        );
    }

    public function blockPharmacy(Request $request, Pharmacy $pharmacy): RedirectResponse
    {
        $data = $request->validate([
            'motivo' => ['nullable', 'string', 'max:255'],
        ]);

        return $this->updatePharmacyStatusInternal(
            $request,
            $pharmacy,
            'bloqueada',
            $data['motivo'] ?? null,
            'pharmacy_blocked',
            'Farmácia bloqueada',
            "A farmácia {$pharmacy->nome} foi bloqueada pelo administrador.",
            'Farmácia bloqueada com sucesso.'
        );
    }

    public function rejectPharmacy(Request $request, Pharmacy $pharmacy): RedirectResponse
    {
        $data = $request->validate([
            'motivo' => ['required', 'string', 'max:255'],
        ]);

        return $this->updatePharmacyStatusInternal(
            $request,
            $pharmacy,
            'bloqueada',
            $data['motivo'],
            'pharmacy_rejected',
            'Farmácia rejeitada',
            "O cadastro da farmácia {$pharmacy->nome} foi rejeitado pelo administrador.",
            'Cadastro de farmácia rejeitado com sucesso.'
        );
    }

    public function unblockPharmacy(Request $request, Pharmacy $pharmacy): RedirectResponse
    {
        return $this->updatePharmacyStatusInternal(
            $request,
            $pharmacy,
            'aprovada',
            null,
            'pharmacy_unblocked',
            'Farmácia desbloqueada',
            "A farmácia {$pharmacy->nome} foi desbloqueada pelo administrador.",
            'Farmácia desbloqueada com sucesso.'
        );
    }

    public function markNotificationRead(Request $request, AdminNotification $notification): \Illuminate\Http\JsonResponse|RedirectResponse
    {
        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Notificação marcada como lida.',
            ]);
        }

        return redirect()->route('admin.dashboard')->with('status', 'Notificação marcada como lida.');
    }

    public function markAllNotificationsRead(Request $request): \Illuminate\Http\JsonResponse|RedirectResponse
    {
        AdminNotification::query()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => 'Todas as notificações foram marcadas como lidas.',
            ]);
        }

        return redirect()->route('admin.dashboard')->with('status', 'Todas as notificações foram marcadas como lidas.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'confirmed', 'min:8'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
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

        return redirect()->route('admin.profile')->with('status', 'Perfil atualizado com sucesso.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'notificar_estoque_baixo' => ['nullable', 'boolean'],
            'painel_compacto' => ['nullable', 'boolean'],
            'dark_mode' => ['nullable', 'boolean'],
            'platform_fee_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'platform_fee_min' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'bounds_min_lat' => ['required', 'numeric', 'min:-90', 'max:90'],
            'bounds_max_lat' => ['required', 'numeric', 'min:-90', 'max:90', 'gte:bounds_min_lat'],
            'bounds_min_lng' => ['required', 'numeric', 'min:-180', 'max:180'],
            'bounds_max_lng' => ['required', 'numeric', 'min:-180', 'max:180', 'gte:bounds_min_lng'],
            'pendente_limite_dias' => ['required', 'integer', 'min:1', 'max:30'],
            'heatmap_janela_dias' => ['required', 'integer', 'min:7', 'max:120'],
            'pickup_code_validity_hours' => ['required', 'integer', 'min:1', 'max:720'],
        ]);

        $request->user()->update([
            'notificar_estoque_baixo' => (bool) ($data['notificar_estoque_baixo'] ?? false),
            'painel_compacto' => (bool) ($data['painel_compacto'] ?? false),
            'dark_mode' => (bool) ($data['dark_mode'] ?? false),
        ]);

        SystemSetting::setValue('platform_fee_percent', (string) $data['platform_fee_percent']);
        SystemSetting::setValue('platform_fee_min', (string) $data['platform_fee_min']);
        SystemSetting::setValue('mozambique_bounds_min_lat', (string) $data['bounds_min_lat']);
        SystemSetting::setValue('mozambique_bounds_max_lat', (string) $data['bounds_max_lat']);
        SystemSetting::setValue('mozambique_bounds_min_lng', (string) $data['bounds_min_lng']);
        SystemSetting::setValue('mozambique_bounds_max_lng', (string) $data['bounds_max_lng']);
        SystemSetting::setValue('pendente_limite_dias', (string) $data['pendente_limite_dias']);
        SystemSetting::setValue('heatmap_janela_dias', (string) $data['heatmap_janela_dias']);
        SystemSetting::setValue('pickup_code_validity_hours', (string) $data['pickup_code_validity_hours']);

        return redirect()->route('admin.settings')->with('status', 'Configurações atualizadas.');
    }

    public function saudeSistema(): View
    {
        $dadosSaude = $this->dadosSaudeSistema();

        return view('admin.saude-sistema', $dadosSaude);
    }

    public function exportarSaudeSistemaCsv(): StreamedResponse
    {
        $dadosSaude = $this->dadosSaudeSistema();

        return response()->streamDownload(function () use ($dadosSaude): void {
            $out = fopen('php://output', 'w');
            if (! $out) {
                return;
            }

            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Indicador', 'Quantidade'], ';');
            foreach (($dadosSaude['resumoSaude'] ?? []) as $titulo => $quantidade) {
                fputcsv($out, [$titulo, $quantidade], ';');
            }

            fputcsv($out, [], ';');
            fputcsv($out, ['Farmácias pendentes antigas'], ';');
            fputcsv($out, ['Farmácia', 'Licença', 'Dias pendente'], ';');

            foreach (($dadosSaude['farmaciasPendentesAntigas'] ?? collect()) as $farmacia) {
                fputcsv($out, [
                    (string) ($farmacia->nome ?: 'N/A'),
                    (string) ($farmacia->numero_licenca ?: $farmacia->cnpj ?: 'N/A'),
                    (string) ($farmacia->dias_pendente ?? 0),
                ], ';');
            }

            fclose($out);
        }, 'saude-sistema-' . now()->format('Ymd-His') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function comunicados(): View
    {
        $comunicados = ComunicadoSistema::query()
            ->with('criador')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();

        $cidades = Pharmacy::query()
            ->whereNotNull('cidade')
            ->where('cidade', '<>', '')
            ->orderBy('cidade')
            ->pluck('cidade')
            ->unique()
            ->values();

        $provincias = Pharmacy::query()
            ->whereNotNull('provincia')
            ->where('provincia', '<>', '')
            ->orderBy('provincia')
            ->pluck('provincia')
            ->unique()
            ->values();

        return view('admin.comunicados', compact('comunicados', 'cidades', 'provincias'));
    }

    public function storeComunicado(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'titulo' => ['required', 'string', 'max:120'],
            'mensagem' => ['required', 'string', 'max:2000'],
            'inicio_em' => ['nullable', 'date'],
            'fim_em' => ['nullable', 'date', 'after_or_equal:inicio_em'],
            'duracao_toast_segundos' => ['required', 'integer', Rule::in([8, 12, 20])],
            'ativo' => ['nullable', 'boolean'],
            'publico' => ['required', 'string', Rule::in(['ambos', 'paciente', 'farmacia'])],
            'segmento_cidades' => ['nullable', 'array'],
            'segmento_cidades.*' => ['string', 'max:120'],
            'segmento_provincias' => ['nullable', 'array'],
            'segmento_provincias.*' => ['string', 'max:120'],
        ]);

        $publico = (string) $data['publico'];
        $visivelPaciente = in_array($publico, ['ambos', 'paciente'], true);
        $visivelFarmacia = in_array($publico, ['ambos', 'farmacia'], true);

        $payload = [
            'titulo' => trim((string) $data['titulo']),
            'mensagem' => trim((string) $data['mensagem']),
            'inicio_em' => $data['inicio_em'] ?? null,
            'fim_em' => $data['fim_em'] ?? null,
            'duracao_toast_segundos' => (int) $data['duracao_toast_segundos'],
            'ativo' => (bool) ($data['ativo'] ?? false),
            'criado_por_id' => (int) $request->user()->id,
        ];
        if (Schema::hasColumn('comunicados_sistema', 'visivel_paciente')) {
            $payload['visivel_paciente'] = $visivelPaciente;
        }
        if (Schema::hasColumn('comunicados_sistema', 'visivel_farmacia')) {
            $payload['visivel_farmacia'] = $visivelFarmacia;
        }
        if (Schema::hasColumn('comunicados_sistema', 'segmento_cidades')) {
            $segmentoCidades = collect($data['segmento_cidades'] ?? [])
                ->map(fn ($item) => mb_strtolower(trim((string) $item), 'UTF-8'))
                ->filter(fn ($item) => $item !== '')
                ->unique()
                ->values()
                ->all();
            $payload['segmento_cidades'] = empty($segmentoCidades) ? null : $segmentoCidades;
        }
        if (Schema::hasColumn('comunicados_sistema', 'segmento_provincias')) {
            $segmentoProvincias = collect($data['segmento_provincias'] ?? [])
                ->map(fn ($item) => mb_strtolower(trim((string) $item), 'UTF-8'))
                ->filter(fn ($item) => $item !== '')
                ->unique()
                ->values()
                ->all();
            $payload['segmento_provincias'] = empty($segmentoProvincias) ? null : $segmentoProvincias;
        }

        $comunicado = ComunicadoSistema::create($payload);

        AdminNotification::create([
            'type' => 'comunicado_criado',
            'title' => 'Comunicado da plataforma criado',
            'message' => "Comunicado \"{$comunicado->titulo}\" criado por {$request->user()->name}.",
            'data' => [
                'comunicado_id' => $comunicado->id,
                'titulo' => $comunicado->titulo,
                'ativo' => $comunicado->ativo,
            ],
            'is_read' => false,
        ]);

        return redirect()->route('admin.comunicados')->with('status', 'Comunicado criado com sucesso.');
    }

    public function alternarComunicado(Request $request, ComunicadoSistema $comunicado): RedirectResponse
    {
        $data = $request->validate([
            'ativo' => ['required', 'boolean'],
        ]);

        $comunicado->update([
            'ativo' => (bool) $data['ativo'],
        ]);

        return redirect()->route('admin.comunicados')->with('status', 'Estado do comunicado atualizado.');
    }

    public function removerComunicado(ComunicadoSistema $comunicado): RedirectResponse
    {
        $titulo = (string) $comunicado->titulo;
        $comunicado->delete();

        AdminNotification::create([
            'type' => 'comunicado_removido',
            'title' => 'Comunicado removido',
            'message' => "O comunicado \"{$titulo}\" foi removido.",
            'data' => [
                'titulo' => $titulo,
            ],
            'is_read' => false,
        ]);

        return redirect()->route('admin.comunicados')->with('status', 'Comunicado removido com sucesso.');
    }

    private function updatePharmacyStatusInternal(
        Request $request,
        Pharmacy $pharmacy,
        string $toStatus,
        ?string $motivo,
        string $notificationType,
        string $notificationTitle,
        string $notificationMessage,
        string $statusMessage
    ): RedirectResponse {
        $admin = $request->user();
        $previousStatus = (string) $pharmacy->estado;

        DB::transaction(function () use ($pharmacy, $toStatus, $motivo, $notificationType, $notificationTitle, $notificationMessage, $admin, $previousStatus): void {
            $pharmacy->update([
                'estado' => $toStatus,
                'motivo_estado' => $motivo ? trim($motivo) : null,
                'atualizado_em' => now(),
            ]);

            HistoricoEstadoFarmacia::create([
                'farmacia_id' => $pharmacy->id,
                'administrador_id' => (int) $admin->id,
                'estado_anterior' => $previousStatus !== '' ? $previousStatus : null,
                'estado_novo' => $toStatus,
                'motivo' => $motivo ? trim($motivo) : null,
            ]);

            AdminNotification::create([
                'type' => $notificationType,
                'title' => $notificationTitle,
                'message' => $notificationMessage,
                'data' => [
                    'farmacia_id' => $pharmacy->id,
                    'nome_farmacia' => $pharmacy->nome,
                    'estado_anterior' => $previousStatus,
                    'estado_novo' => $toStatus,
                    'motivo' => $motivo ? trim($motivo) : null,
                ],
                'is_read' => true,
                'read_at' => now(),
            ]);
        });

        if ($toStatus === 'aprovada' && $previousStatus !== 'aprovada') {
            $this->sendPharmacyApprovedEmail($pharmacy);
        }

        return redirect()->route('admin.dashboard')->with('status', $statusMessage);
    }

    private function sendPharmacyApprovedEmail(Pharmacy $pharmacy): void
    {
        $pharmacy->loadMissing('user');

        $toEmail = (string) ($pharmacy->user?->email ?: $pharmacy->email ?: '');
        if ($toEmail === '') {
            return;
        }

        try {
            Mail::send('emails.pharmacy-approved', [
                'pharmacyName' => (string) $pharmacy->nome,
                'loginUrl' => route('login'),
            ], function ($message) use ($toEmail, $pharmacy): void {
                $message
                    ->to($toEmail)
                    ->subject('IdeFarm | Farmácia aprovada');
            });
        } catch (\Throwable $exception) {
            Log::warning('Falha ao enviar email de aprovação da farmácia.', [
                'pharmacy_id' => $pharmacy->id,
                'email' => $toEmail,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    private function buildReservationsSeries(string $period): array
    {
        $now = now();
        $timelineStart = $this->adminTimelineStartDate($now);

        if ($period === 'week') {
            $start = $now->copy()->subWeeks(11)->startOfWeek(Carbon::MONDAY)->startOfDay();
            if ($start->lt($timelineStart)) {
                $start = $timelineStart->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
            }
            $dailyRows = Reserva::query()
                ->selectRaw('DATE(criado_em) as bucket')
                ->selectRaw('COUNT(*) as total')
                ->where('criado_em', '>=', $start)
                ->groupBy('bucket')
                ->orderBy('bucket')
                ->get();

            $weeklyTotals = [];
            foreach ($dailyRows as $row) {
                $weekBucket = Carbon::parse((string) $row->bucket)
                    ->startOfWeek(Carbon::MONDAY)
                    ->toDateString();
                $weeklyTotals[$weekBucket] = (int) ($weeklyTotals[$weekBucket] ?? 0) + (int) $row->total;
            }

            $series = [];
            for ($cursor = $start->copy(); $cursor->lte($now); $cursor->addWeek()) {
                $bucket = $cursor->toDateString();
                $rangeEnd = $cursor->copy()->endOfWeek(Carbon::SUNDAY);
                $series[] = [
                    'label' => $cursor->format('d/m') . ' - ' . $rangeEnd->format('d/m'),
                    'value' => (int) ($weeklyTotals[$bucket] ?? 0),
                ];
            }

            return $series;
        }

        if ($period === 'year') {
            $endYear = (int) $now->format('Y');
            $startYear = self::ADMIN_TIMELINE_START_YEAR;
            if ($startYear > $endYear) {
                $startYear = $endYear;
            }
            $rows = Reserva::query()
                ->selectRaw('YEAR(criado_em) as bucket')
                ->selectRaw('COUNT(*) as total')
                ->whereYear('criado_em', '>=', $startYear)
                ->groupBy('bucket')
                ->orderBy('bucket')
                ->get()
                ->keyBy('bucket');

            $series = [];
            for ($year = $startYear; $year <= $endYear; $year++) {
                $series[] = [
                    'label' => (string) $year,
                    'value' => (int) ($rows[$year]->total ?? 0),
                ];
            }

            return $series;
        }

        $start = $now->copy()->subMonths(11)->startOfMonth();
        if ($start->lt($timelineStart)) {
            $start = $timelineStart->copy()->startOfMonth();
        }
        $rows = Reserva::query()
            ->selectRaw("DATE_FORMAT(criado_em, '%Y-%m') as bucket")
            ->selectRaw('COUNT(*) as total')
            ->where('criado_em', '>=', $start)
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get()
            ->keyBy('bucket');

        $series = [];
        for ($cursor = $start->copy(); $cursor->lte($now); $cursor->addMonth()) {
            $bucket = $cursor->format('Y-m');
            $series[] = [
                'label' => $cursor->translatedFormat('M/Y'),
                'value' => (int) ($rows[$bucket]->total ?? 0),
            ];
        }

        return $series;
    }

    private function buildSalesSeries(string $period): array
    {
        $baseQuery = Reserva::query()
            ->join('reserva_itens', 'reserva_itens.reserva_id', '=', 'reservas.id')
            ->whereIn('reservas.estado', ['confirmada', 'levantada']);

        $now = now();
        $timelineStart = $this->adminTimelineStartDate($now);

        if ($period === 'week') {
            $start = $now->copy()->subWeeks(11)->startOfWeek(Carbon::MONDAY)->startOfDay();
            if ($start->lt($timelineStart)) {
                $start = $timelineStart->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
            }
            $dailyRows = (clone $baseQuery)
                ->selectRaw('DATE(reservas.criado_em) as bucket')
                ->selectRaw('COALESCE(SUM(reserva_itens.quantidade * reserva_itens.preco), 0) as total')
                ->where('reservas.criado_em', '>=', $start)
                ->groupBy('bucket')
                ->orderBy('bucket')
                ->get();

            $weeklyTotals = [];
            foreach ($dailyRows as $row) {
                $weekBucket = Carbon::parse((string) $row->bucket)
                    ->startOfWeek(Carbon::MONDAY)
                    ->toDateString();
                $weeklyTotals[$weekBucket] = (float) ($weeklyTotals[$weekBucket] ?? 0) + (float) $row->total;
            }

            $series = [];
            for ($cursor = $start->copy(); $cursor->lte($now); $cursor->addWeek()) {
                $bucket = $cursor->toDateString();
                $rangeEnd = $cursor->copy()->endOfWeek(Carbon::SUNDAY);
                $series[] = [
                    'label' => $cursor->format('d/m') . ' - ' . $rangeEnd->format('d/m'),
                    'value' => (float) ($weeklyTotals[$bucket] ?? 0),
                ];
            }

            return $series;
        }

        if ($period === 'year') {
            $endYear = (int) $now->format('Y');
            $startYear = self::ADMIN_TIMELINE_START_YEAR;
            if ($startYear > $endYear) {
                $startYear = $endYear;
            }
            $rows = (clone $baseQuery)
                ->selectRaw('YEAR(reservas.criado_em) as bucket')
                ->selectRaw('COALESCE(SUM(reserva_itens.quantidade * reserva_itens.preco), 0) as total')
                ->whereYear('reservas.criado_em', '>=', $startYear)
                ->groupBy('bucket')
                ->orderBy('bucket')
                ->get()
                ->keyBy('bucket');

            $series = [];
            for ($year = $startYear; $year <= $endYear; $year++) {
                $series[] = [
                    'label' => (string) $year,
                    'value' => (float) ($rows[$year]->total ?? 0),
                ];
            }

            return $series;
        }

        $start = $now->copy()->subMonths(11)->startOfMonth();
        if ($start->lt($timelineStart)) {
            $start = $timelineStart->copy()->startOfMonth();
        }
        $rows = (clone $baseQuery)
            ->selectRaw("DATE_FORMAT(reservas.criado_em, '%Y-%m') as bucket")
            ->selectRaw('COALESCE(SUM(reserva_itens.quantidade * reserva_itens.preco), 0) as total')
            ->where('reservas.criado_em', '>=', $start)
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get()
            ->keyBy('bucket');

        $series = [];
        for ($cursor = $start->copy(); $cursor->lte($now); $cursor->addMonth()) {
            $bucket = $cursor->format('Y-m');
            $series[] = [
                'label' => $cursor->translatedFormat('M/Y'),
                'value' => (float) ($rows[$bucket]->total ?? 0),
            ];
        }

        return $series;
    }

    private function adminTimelineStartDate(Carbon $reference): Carbon
    {
        $timelineStart = $reference->copy()
            ->setDate(self::ADMIN_TIMELINE_START_YEAR, 1, 1)
            ->startOfDay();

        if ($timelineStart->gt($reference)) {
            return $reference->copy()->startOfDay();
        }

        return $timelineStart;
    }

    private function dadosSaudeSistema(): array
    {
        $agora = now();
        $limiteDias = (int) SystemSetting::getValue('pendente_limite_dias', '3');
        if ($limiteDias < 1) {
            $limiteDias = 1;
        }
        $limitePendente = $agora->copy()->subDays($limiteDias);

        $farmaciasPendentesAntigas = Pharmacy::query()
            ->where('estado', 'pendente')
            ->where('criado_em', '<=', $limitePendente)
            ->orderBy('criado_em')
            ->limit(100)
            ->get()
            ->map(function (Pharmacy $farmacia) use ($agora) {
                $criadoEm = $farmacia->criado_em ? Carbon::parse($farmacia->criado_em) : null;
                $farmacia->dias_pendente = $criadoEm
                    ? (int) $criadoEm->startOfDay()->diffInDays($agora->copy()->startOfDay(), true)
                    : 0;

                return $farmacia;
            });

        $farmaciasSemLocalizacao = Pharmacy::query()
            ->whereNull('latitude')
            ->orWhereNull('longitude')
            ->orderBy('nome')
            ->limit(100)
            ->get();

        $farmaciasSemHorario = Pharmacy::query()
            ->whereNull('horario_funcionamento')
            ->orWhereNull('opening_time')
            ->orWhereNull('closing_time')
            ->orderBy('nome')
            ->limit(100)
            ->get();

        $farmacosSemCategoria = Medicine::query()
            ->whereNull('categoria_id')
            ->orderBy('nome')
            ->limit(100)
            ->get();

        $farmacosSemValidade = Medicine::query()
            ->whereNull('data_validade')
            ->orderBy('nome')
            ->limit(100)
            ->get();

        $farmacosPossivelmenteDuplicados = Medicine::query()
            ->selectRaw("LOWER(TRIM(COALESCE(nome, name))) as chave")
            ->selectRaw('COUNT(*) as quantidade')
            ->whereRaw('COALESCE(nome, name) IS NOT NULL')
            ->whereRaw("TRIM(COALESCE(nome, name)) <> ''")
            ->groupBy('chave')
            ->having('quantidade', '>', 1)
            ->orderByDesc('quantidade')
            ->limit(50)
            ->get();

        $resumoSaude = [
            'Farmácias pendentes há mais de ' . $limiteDias . ' dias' => $farmaciasPendentesAntigas->count(),
            'Farmácias sem geolocalização' => $farmaciasSemLocalizacao->count(),
            'Farmácias sem horário completo' => $farmaciasSemHorario->count(),
            'Fármacos sem categoria' => $farmacosSemCategoria->count(),
            'Fármacos sem validade' => $farmacosSemValidade->count(),
            'Nomes de fármacos possivelmente duplicados' => $farmacosPossivelmenteDuplicados->count(),
        ];

        return compact(
            'resumoSaude',
            'farmaciasPendentesAntigas',
            'farmaciasSemLocalizacao',
            'farmaciasSemHorario',
            'farmacosSemCategoria',
            'farmacosSemValidade',
            'farmacosPossivelmenteDuplicados'
        );
    }

    private function calcularSplit(float $total, float $feePercent, float $feeMin): array
    {
        $taxa = round($total * ($feePercent / 100), 2);
        if ($taxa < $feeMin) {
            $taxa = $feeMin;
        }
        $taxa = min($taxa, $total);
        $liquido = max(0, round($total - $taxa, 2));

        return [$taxa, $liquido];
    }

    private function coordenadasDentroDoLimite(?float $lat, ?float $lng, array $bounds): bool
    {
        if ($lat === null || $lng === null) {
            return false;
        }

        $minLat = (float) ($bounds['min_lat'] ?? -90);
        $maxLat = (float) ($bounds['max_lat'] ?? 90);
        $minLng = (float) ($bounds['min_lng'] ?? -180);
        $maxLng = (float) ($bounds['max_lng'] ?? 180);

        return $lat >= $minLat && $lat <= $maxLat && $lng >= $minLng && $lng <= $maxLng;
    }

    private function adminSettingsFromUser(?User $user): array
    {
        return [
            'notificar_estoque_baixo' => (bool) ($user?->notificar_estoque_baixo ?? true),
            'painel_compacto' => (bool) ($user?->painel_compacto ?? false),
            'dark_mode' => (bool) ($user?->dark_mode ?? false),
        ];
    }

    private function systemDefaults(): array
    {
        $bounds = (array) config('idefarm.mozambique_bounds', []);

        return [
            'platform_fee_percent' => (float) config('idefarm.platform_fee_percent', 10),
            'platform_fee_min' => (float) config('idefarm.platform_fee_min', 0),
            'bounds_min_lat' => (float) ($bounds['min_lat'] ?? -26.9),
            'bounds_max_lat' => (float) ($bounds['max_lat'] ?? -10.5),
            'bounds_min_lng' => (float) ($bounds['min_lng'] ?? 30.2),
            'bounds_max_lng' => (float) ($bounds['max_lng'] ?? 41.9),
            'pendente_limite_dias' => 3,
            'heatmap_janela_dias' => 30,
            'pickup_code_validity_hours' => 48,
        ];
    }

    private function systemSettingsFromDefaults(array $defaults): array
    {
        return [
            'platform_fee_percent' => (float) SystemSetting::getValue('platform_fee_percent', (string) $defaults['platform_fee_percent']),
            'platform_fee_min' => (float) SystemSetting::getValue('platform_fee_min', (string) $defaults['platform_fee_min']),
            'bounds_min_lat' => (float) SystemSetting::getValue('mozambique_bounds_min_lat', (string) $defaults['bounds_min_lat']),
            'bounds_max_lat' => (float) SystemSetting::getValue('mozambique_bounds_max_lat', (string) $defaults['bounds_max_lat']),
            'bounds_min_lng' => (float) SystemSetting::getValue('mozambique_bounds_min_lng', (string) $defaults['bounds_min_lng']),
            'bounds_max_lng' => (float) SystemSetting::getValue('mozambique_bounds_max_lng', (string) $defaults['bounds_max_lng']),
            'pendente_limite_dias' => (int) SystemSetting::getValue('pendente_limite_dias', (string) $defaults['pendente_limite_dias']),
            'heatmap_janela_dias' => (int) SystemSetting::getValue('heatmap_janela_dias', (string) $defaults['heatmap_janela_dias']),
            'pickup_code_validity_hours' => (int) SystemSetting::getValue('pickup_code_validity_hours', (string) $defaults['pickup_code_validity_hours']),
        ];
    }

    private function systemGeofencingBounds(): array
    {
        $defaults = $this->systemDefaults();

        return [
            'min_lat' => (float) SystemSetting::getValue('mozambique_bounds_min_lat', (string) $defaults['bounds_min_lat']),
            'max_lat' => (float) SystemSetting::getValue('mozambique_bounds_max_lat', (string) $defaults['bounds_max_lat']),
            'min_lng' => (float) SystemSetting::getValue('mozambique_bounds_min_lng', (string) $defaults['bounds_min_lng']),
            'max_lng' => (float) SystemSetting::getValue('mozambique_bounds_max_lng', (string) $defaults['bounds_max_lng']),
        ];
    }

    private function permissoesSistemaDisponiveis(): array
    {
        return [
            'manage_access_control' => 'Gestão de controle de acesso',
            'manage_pharmacies' => 'Gestão de farmácias',
            'manage_announcements' => 'Gestão de comunicados',
            'view_system_health' => 'Visualizar saúde do sistema',

            'pharmacy_access_dashboard' => 'Farmácia: acessar painel',
            'pharmacy_manage_profile' => 'Farmácia: gerir perfil',
            'pharmacy_manage_settings' => 'Farmácia: gerir configurações',
            'pharmacy_manage_reservations' => 'Farmácia: gerir reservas',
            'pharmacy_manage_notifications' => 'Farmácia: gerir notificações',
            'pharmacy_manage_catalog' => 'Farmácia: gerir catálogo',

            'patient_access_dashboard' => 'Paciente: acessar painel',
            'patient_manage_profile' => 'Paciente: gerir perfil',
            'patient_manage_settings' => 'Paciente: gerir configurações',
            'patient_search_medicines' => 'Paciente: pesquisar medicamentos',
            'patient_reserve_medicines' => 'Paciente: reservar medicamentos',
            'patient_cancel_reservations' => 'Paciente: cancelar reservas',
        ];
    }

    private function normalizePermissions(array $permissions, string $papel): array
    {
        $allowed = match ($papel) {
            'pharmacy' => [
                'pharmacy_access_dashboard',
                'pharmacy_manage_profile',
                'pharmacy_manage_settings',
                'pharmacy_manage_reservations',
                'pharmacy_manage_notifications',
                'pharmacy_manage_catalog',
            ],
            'patient' => [
                'patient_access_dashboard',
                'patient_manage_profile',
                'patient_manage_settings',
                'patient_search_medicines',
                'patient_reserve_medicines',
                'patient_cancel_reservations',
            ],
            default => [],
        };

        return collect($permissions)
            ->filter(fn($permission) => is_string($permission) && in_array($permission, $allowed, true))
            ->unique()
            ->values()
            ->all();
    }

    private function normalizarPapel(string $papel): string
    {
        $valor = strtolower(trim($papel));

        return match ($valor) {
            'administrador' => 'admin',
            'farmacia' => 'pharmacy',
            'paciente' => 'patient',
            default => $valor,
        };
    }

    private function baseAdminSearchPages(): array
    {
        return [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'keywords' => 'painel inicio dashboard resumo', 'type' => 'page'],
            ['label' => 'Farmácias', 'url' => route('admin.farmacias'), 'keywords' => 'farmacias farmacia parceiros lojas', 'type' => 'page'],
            ['label' => 'Usuários', 'url' => route('admin.usuarios'), 'keywords' => 'usuarios pacientes administradores contas', 'type' => 'page'],
            ['label' => 'Vendas', 'url' => route('admin.vendas'), 'keywords' => 'vendas reservas receitas faturamento', 'type' => 'page'],
            ['label' => 'Auditoria', 'url' => route('admin.auditoria'), 'keywords' => 'auditoria historico eventos', 'type' => 'page'],
            ['label' => 'Notificações', 'url' => route('admin.notificacoes'), 'keywords' => 'notificacoes alertas avisos', 'type' => 'page'],
            ['label' => 'Meu perfil', 'url' => route('admin.profile'), 'keywords' => 'perfil conta administrador', 'type' => 'page'],
            ['label' => 'Configurações', 'url' => route('admin.settings'), 'keywords' => 'configuracoes preferencias painel', 'type' => 'page'],
            ['label' => 'Controle de acesso', 'url' => route('admin.access_control'), 'keywords' => 'permissoes acessos roles', 'type' => 'page'],
            ['label' => 'Comunicados', 'url' => route('admin.comunicados'), 'keywords' => 'comunicados avisos sistema', 'type' => 'page'],
            ['label' => 'Saúde do sistema', 'url' => route('admin.saude'), 'keywords' => 'saude sistema monitoramento', 'type' => 'page'],
            ['label' => 'Split de pagamento', 'url' => route('admin.split'), 'keywords' => 'split financeiro taxa', 'type' => 'page'],
            ['label' => 'Repasses', 'url' => route('admin.repasses'), 'keywords' => 'repasses pagamentos financeiro', 'type' => 'page'],
            ['label' => 'Geofencing', 'url' => route('admin.geofencing'), 'keywords' => 'geofencing localizacao mapa', 'type' => 'page'],
            ['label' => 'Mapa de calor', 'url' => route('admin.heatmap'), 'keywords' => 'heatmap mapa calor buscas', 'type' => 'page'],
            ['label' => 'Ranking', 'url' => route('admin.performance'), 'keywords' => 'ranking performance desempenho', 'type' => 'page'],
            ['label' => 'Logs do sistema', 'url' => route('admin.logs'), 'keywords' => 'logs sistema auditoria eventos', 'type' => 'page'],
        ];
    }

    private function buildAdminSearchSuggestions(string $term, int $limit = 8): array
    {
        $pages = $this->baseAdminSearchPages();
        $cleanTerm = trim($term);
        if ($cleanTerm === '' || mb_strlen($cleanTerm) < 2) {
            return array_slice($pages, 0, $limit);
        }

        $needle = mb_strtolower($cleanTerm, 'UTF-8');

        $pageMatches = array_values(array_filter($pages, function (array $page) use ($needle): bool {
            $haystack = mb_strtolower(($page['label'] ?? '') . ' ' . ($page['keywords'] ?? ''), 'UTF-8');
            return str_contains($haystack, $needle);
        }));

        $like = '%'.$cleanTerm.'%';

        $pharmacyMatches = Pharmacy::query()
            ->with('user')
            ->where(function ($query) use ($like): void {
                $query->where('nome', 'like', $like)
                    ->orWhere('cidade', 'like', $like)
                    ->orWhere('provincia', 'like', $like)
                    ->orWhere('numero_licenca', 'like', $like)
                    ->orWhere('nuit', 'like', $like)
                    ->orWhere('cnpj', 'like', $like)
                    ->orWhereHas('user', function ($userQuery) use ($like): void {
                        $userQuery->where('name', 'like', $like)
                            ->orWhere('email', 'like', $like);
                    });
            })
            ->orderBy('nome')
            ->limit(4)
            ->get()
            ->map(fn (Pharmacy $pharmacy) => [
                'label' => 'Farmácia: '.$pharmacy->nome,
                'url' => route('admin.pharmacies.show', $pharmacy),
                'type' => 'pharmacy',
            ])
            ->all();

        $userMatches = User::query()
            ->where(function ($query) use ($like): void {
                $query->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('role', 'like', $like);
            })
            ->orderBy('name')
            ->limit(4)
            ->get()
            ->map(fn (User $user) => [
                'label' => 'Usuário: '.$user->name,
                'url' => route('admin.users.show', $user),
                'type' => 'user',
            ])
            ->all();

        $merged = array_merge($pageMatches, $pharmacyMatches, $userMatches);

        $unique = [];
        foreach ($merged as $item) {
            $url = (string) ($item['url'] ?? '');
            if ($url === '' || isset($unique[$url])) {
                continue;
            }
            $unique[$url] = $item;
            if (count($unique) >= $limit) {
                break;
            }
        }

        return array_values($unique);
    }
}
