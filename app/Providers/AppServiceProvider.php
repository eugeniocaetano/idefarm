<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\ComunicadoSistema;
use App\Models\PharmacyNotification;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request): Limit {
            $email = strtolower((string) $request->input('email', ''));
            $ip = (string) $request->ip();

            return Limit::perMinute(5)->by($email.'|'.$ip);
        });

        View::composer('layouts.app', function ($view): void {
            $unreadCount = 0;
            $newNotifications = collect();
            $oldNotifications = collect();
            $validityAlerts = collect();
            $validityCriticalCount = 0;
            $validityWarningCount = 0;
            $pharmacyComunicadoAtivo = null;
            $adminUnreadNotificationsCount = 0;
            $adminNewNotifications = collect();
            $adminOldNotifications = collect();
            $currentEnvironmentLabel = app()->environment('production') ? 'Produção' : 'Homologação';

            $role = strtolower((string) (auth()->user()->role ?? ''));

            if (auth()->check() && in_array($role, ['pharmacy', 'farmacia'], true)) {
                $pharmacy = auth()->user()->pharmacy;
                if ($pharmacy) {
                    if (Schema::hasTable('comunicados_sistema')) {
                        $agora = Carbon::now();
                        $hasVisiblePharmacy = Schema::hasColumn('comunicados_sistema', 'visivel_farmacia');

                        $pharmacyComunicadoAtivo = ComunicadoSistema::query()
                            ->where('ativo', true)
                            ->when($hasVisiblePharmacy, fn ($query) => $query->where('visivel_farmacia', true))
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

                        if (! $pharmacyComunicadoAtivo) {
                            $pharmacyComunicadoAtivo = ComunicadoSistema::query()
                                ->where('ativo', true)
                                ->when($hasVisiblePharmacy, fn ($query) => $query->where('visivel_farmacia', true))
                                ->orderByDesc('created_at')
                                ->first();
                        }
                    }

                    if (Schema::hasTable('pharmacy_notifications')) {
                        $unreadCount = PharmacyNotification::query()
                            ->where('farmacia_id', $pharmacy->id)
                            ->where('is_read', false)
                            ->count();

                        $newNotifications = PharmacyNotification::query()
                            ->where('farmacia_id', $pharmacy->id)
                            ->where('is_read', false)
                            ->latest()
                            ->limit(5)
                            ->get();

                        $oldNotifications = PharmacyNotification::query()
                            ->where('farmacia_id', $pharmacy->id)
                            ->where('is_read', true)
                            ->latest('read_at')
                            ->limit(5)
                            ->get();
                    }

                    $today = Carbon::today();
                    $inThirtyDays = Carbon::today()->addDays(30);
                    $medicines = $pharmacy->medicines()->get();

                    $expiredMedicines = $medicines->filter(
                        fn ($medicine) => $medicine->data_validade && $medicine->data_validade->lt($today)
                    );
                    $expiredItems = $expiredMedicines->map(fn ($medicine) => [
                        'farmaco' => (string) ($medicine->nome ?: $medicine->name ?: 'Fármaco'),
                        'validade' => optional($medicine->data_validade)->format('d/m/Y') ?: 'Não informada',
                    ])->values()->all();

                    $expiringSoonMedicines = $medicines->filter(
                        fn ($medicine) => $medicine->data_validade
                            && $medicine->data_validade->gte($today)
                            && $medicine->data_validade->lte($inThirtyDays)
                    );
                    $expiringSoonItems = $expiringSoonMedicines->map(fn ($medicine) => [
                        'farmaco' => (string) ($medicine->nome ?: $medicine->name ?: 'Fármaco'),
                        'validade' => optional($medicine->data_validade)->format('d/m/Y') ?: 'Não informada',
                    ])->values()->all();

                    $expiredCount = count($expiredItems);
                    $expiringSoonCount = count($expiringSoonItems);
                    $validitySignature = 'v1|e:'
                        .implode(',', $expiredMedicines->pluck('id')->sort()->values()->all())
                        .'|s:'
                        .implode(',', $expiringSoonMedicines->pluck('id')->sort()->values()->all());
                    $seenValiditySignature = session('pharmacy_validity_seen_signature');

                    $notificarVencidos = $pharmacy->notificar_vencidos ?? true;
                    $notificarVencimentoProximo = $pharmacy->notificar_vencimento_proximo ?? true;
                    $validityCriticalCount = $notificarVencidos ? $expiredCount : 0;
                    $validityWarningCount = $notificarVencimentoProximo ? $expiringSoonCount : 0;

                    if ($validitySignature === $seenValiditySignature) {
                        $validityCriticalCount = 0;
                        $validityWarningCount = 0;
                    }

                    if ($notificarVencidos && $expiredCount > 0 && $validitySignature !== $seenValiditySignature) {
                        $validityAlerts->push([
                            'level' => 'critical',
                            'title' => 'Produtos vencidos',
                            'count' => $expiredCount,
                            'message' => "Existem {$expiredCount} fármacos vencidos no catálogo.",
                            'data' => [
                                'quantidade' => $expiredCount,
                                'produtos' => $expiredItems,
                            ],
                        ]);
                    }

                    if ($notificarVencimentoProximo && $expiringSoonCount > 0 && $validitySignature !== $seenValiditySignature) {
                        $validityAlerts->push([
                            'level' => 'warning',
                            'title' => 'Vencendo em até 30 dias',
                            'count' => $expiringSoonCount,
                            'message' => "Existem {$expiringSoonCount} fármacos próximos do vencimento.",
                            'data' => [
                                'quantidade' => $expiringSoonCount,
                                'produtos' => $expiringSoonItems,
                            ],
                        ]);
                    }
                }
            }

            if (auth()->check() && in_array($role, ['admin', 'administrador'], true)) {
                if (Schema::hasTable('admin_notifications')) {
                    $adminUnreadNotificationsCount = AdminNotification::query()
                        ->where('is_read', false)
                        ->count();
                    $adminNewNotifications = AdminNotification::query()
                        ->where('is_read', false)
                        ->latest()
                        ->limit(10)
                        ->get();
                    $adminOldNotifications = AdminNotification::query()
                        ->where('is_read', true)
                        ->latest('read_at')
                        ->limit(10)
                        ->get();
                }
            }

            $view->with('pharmacyUnreadNotificationsCount', $unreadCount);
            $view->with('pharmacyNewNotifications', $newNotifications);
            $view->with('pharmacyOldNotifications', $oldNotifications);
            $view->with('pharmacyValidityAlerts', $validityAlerts);
            $view->with('pharmacyValidityCriticalCount', $validityCriticalCount);
            $view->with('pharmacyValidityWarningCount', $validityWarningCount);
            $view->with('pharmacyComunicadoAtivo', $pharmacyComunicadoAtivo);
            $view->with('adminUnreadNotificationsCount', $adminUnreadNotificationsCount);
            $view->with('adminNewNotifications', $adminNewNotifications);
            $view->with('adminOldNotifications', $adminOldNotifications);
            $view->with('currentEnvironmentLabel', $currentEnvironmentLabel);
        });
    }
}
