<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;


function pagarMpesa(float $valor, string $telefone_mpesa, string $numeroTenant, float $comissao): array
{
    $endpoint = trim((string) config('services.mpesa.endpoint'));
    $apiKey = trim((string) config('services.mpesa.api_key'));
    $configuredTenantNumber = trim((string) config('services.mpesa.tenant_number'));

    if ($endpoint === '' || $apiKey === '' || $configuredTenantNumber === '' || $numeroTenant === '') {
        return [
            'ok' => false,
            'status' => 'not_configured',
            'message' => 'O pagamento M-Pesa ainda não está configurado.',
        ];
    }

    $reference = 'IFM-'.strtoupper((string) Str::uuid());

    try {
        $response = Http::acceptJson()
            ->asJson()
            ->withHeaders([
                'Authorization' => 'Bearer '.$apiKey,
                'X-Public-Key' => (string) config('services.mpesa.public_key'),
            ])
            ->timeout(max(5, (int) config('services.mpesa.timeout', 30)))
            ->post($endpoint, [
                'phone' => $telefone_mpesa,
                'amount' => number_format($valor, 2, '.', ''),
                'currency' => 'MZN',
                'reference' => $reference,
                'tenant_number' => $numeroTenant,
                'commission' => number_format($comissao, 2, '.', ''),
                'description' => 'Pagamento de reserva IdeFarm',
            ]);

        $payload = $response->json();
        if (! $response->successful() || ! is_array($payload)) {
            return [
                'ok' => false,
                'status' => 'failed',
                'message' => 'O serviço M-Pesa não aceitou o pedido. Verifique a configuração do gateway.',
            ];
        }

        $status = strtolower((string) ($payload['status'] ?? 'pending'));
        return [
            'ok' => in_array($status, ['success', 'successful', 'completed', 'paid'], true),
            'status' => in_array($status, ['success', 'successful', 'completed', 'paid'], true)
                ? 'success'
                : (in_array($status, ['failed', 'error', 'cancelled', 'canceled'], true) ? 'failed' : 'pending'),
            'reference' => (string) ($payload['transaction_id'] ?? $payload['reference'] ?? $reference),
            'message' => (string) ($payload['message'] ?? ''),
        ];
    } catch (Throwable $exception) {
        report($exception);

        return [
            'ok' => false,
            'status' => 'failed',
            'message' => 'Não foi possível contactar o serviço M-Pesa. Tente novamente.',
        ];
    }
}
