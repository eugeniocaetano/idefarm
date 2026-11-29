<?php

use App\Services\MpesaGateway;

/**
 * Compatibilidade com chamadas antigas. A integração efectiva é feita pelo SDK
 * emagombe/mpesa-api, que trata da autenticação e dos endpoints oficiais.
 */
function pagarMpesa(float $valor, string $telefone_mpesa, string $numeroTenant = '', float $comissao = 0): array
{
    try {
        /** @var MpesaGateway $gateway */
        $gateway = app(MpesaGateway::class);
        $response = $gateway->c2b($valor, $telefone_mpesa);

        $reference = $response['transaction_id'] ?: ($response['third_party_reference'] ?? '');

        return [
            'ok' => ($response['response_code'] ?? '') === 'INS-0',
            'status' => ($response['response_code'] ?? '') === 'INS-0' ? 'success' : 'failed',
            'reference' => (string) $reference,
            'message' => (string) ($response['description'] ?? ''),
            'response' => $response['raw'] ?? [],
        ];
    } catch (Throwable $exception) {
        report($exception);

        return [
            'ok' => false,
            'status' => 'failed',
            'reference' => '',
            'message' => 'Não foi possível contactar o serviço M-Pesa.',
        ];
    }
}
