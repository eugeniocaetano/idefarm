<?php

namespace App\Console\Commands;

use App\Models\PharmacyNotification;
use App\Models\Reserva;
use App\Models\SystemLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExpirarReservasCommand extends Command
{
    protected $signature = 'reservas:expirar {--horas=72 : Horas limite para expirar reservas nao levantadas}';

    protected $description = 'Expira reservas confirmadas/pendentes que ultrapassaram o prazo maximo';

    public function handle(): int
    {
        $horas = max(1, (int) $this->option('horas'));
        $dataLimite = now()->subHours($horas);
        $quantidadeExpirada = 0;

        Reserva::query()
            ->whereIn('estado', ['pendente', 'confirmada'])
            ->whereNotNull('criado_em')
            ->where('criado_em', '<=', $dataLimite)
            ->orderBy('id')
            ->chunkById(100, function ($reservas) use (&$quantidadeExpirada): void {
                foreach ($reservas as $reserva) {
                    DB::transaction(function () use ($reserva, &$quantidadeExpirada): void {
                        $reservaAtual = Reserva::query()
                            ->lockForUpdate()
                            ->find($reserva->id);

                        if (! $reservaAtual) {
                            return;
                        }

                        if (! in_array((string) $reservaAtual->estado, ['pendente', 'confirmada'], true)) {
                            return;
                        }

                        $reservaAtual->estado = 'cancelada';
                        $reservaAtual->save();

                        if (Schema::hasTable('system_logs')) {
                            SystemLog::create([
                                'event' => 'reserva_estado_alterado',
                                'description' => "Reserva #{$reservaAtual->id} cancelada automaticamente.",
                                'context' => [
                                    'estado_anterior' => 'confirmada_ou_pendente',
                                    'estado_novo' => 'cancelada',
                                    'motivo' => 'expirada',
                                ],
                                'pharmacy_id' => $reservaAtual->farmacia_id,
                                'reserva_id' => $reservaAtual->id,
                            ]);
                        }

                        if (Schema::hasTable('pharmacy_notifications')) {
                            PharmacyNotification::create([
                                'pharmacy_id' => (int) $reservaAtual->farmacia_id,
                                'farmacia_id' => (int) $reservaAtual->farmacia_id,
                                'type' => 'reservation_expired',
                                'title' => 'Reserva expirada automaticamente',
                                'message' => 'Uma reserva foi cancelada automaticamente por exceder o prazo de levantamento.',
                                'data' => [
                                    'reservation_id' => (int) $reservaAtual->id,
                                    'reserva_farmacia_id' => (int) ($reservaAtual->farmacia_reserva_id ?: $reservaAtual->id),
                                    'estado_anterior' => 'confirmada_ou_pendente',
                                    'estado_novo' => 'cancelada',
                                ],
                                'is_read' => false,
                            ]);
                        }

                        $quantidadeExpirada++;
                    });
                }
            });

        $this->info("Reservas expiradas: {$quantidadeExpirada}");

        return self::SUCCESS;
    }
}
