<?php

namespace App\Services;

use emagombe\Mpesa;
use RuntimeException;
use Throwable;

class MpesaGateway
{
    private function client(): object
    {
        $apiKey = trim((string) config('services.mpesa.api_key'));
        $publicKey = trim((string) config('services.mpesa.public_key'));
        $environment = trim((string) config('services.mpesa.environment', 'production'));

        if ($apiKey === '' || $publicKey === '') {
            throw new RuntimeException('As credenciais M-Pesa não estão configuradas.');
        }

        if (! in_array($environment, ['production', 'development'], true)) {
            throw new RuntimeException('O ambiente M-Pesa deve ser production ou development.');
        }

        return Mpesa::init($apiKey, $publicKey, $environment);
    }

    public function normalizeMsisdn(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (strlen($digits) === 9) {
            $digits = '258'.$digits;
        }

        if (! preg_match('/^2588[45]\d{7}$/', $digits)) {
            throw new RuntimeException('O número informado não é um número M-Pesa Vodacom válido (84 ou 85).');
        }

        return $digits;
    }

    public function c2b(float $amount, string $clientPhone): array
    {
        $references = $this->newReferences();

        $response = $this->client()->c2b([
            'value' => round($amount, 2),
            'client_number' => $this->normalizeMsisdn($clientPhone),
            'agent_id' => (int) config('services.mpesa.agent_id', 903165),
            'transaction_reference' => $references['transaction_reference'],
            'third_party_reference' => $references['third_party_reference'],
        ]);

        return $this->normalizeResponse($response) + $references;
    }

    public function b2c(
        float $amount,
        string $destinationPhone,
        string $transactionReference,
        string $thirdPartyReference
    ): array {
        $response = $this->client()->b2c([
            'value' => round($amount, 2),
            'client_number' => $this->normalizeMsisdn($destinationPhone),
            'agent_id' => (int) config('services.mpesa.agent_id', 903165),
            'transaction_reference' => $transactionReference,
            'third_party_reference' => $thirdPartyReference,
        ]);

        return $this->normalizeResponse($response);
    }

    public function status(string $transactionId, string $thirdPartyReference): array
    {
        if (trim($transactionId) === '' || trim($thirdPartyReference) === '') {
            throw new RuntimeException('A referência da transação é obrigatória para consultar o estado M-Pesa.');
        }

        $response = $this->client()->status([
            'transaction_id' => $transactionId,
            'agent_id' => (int) config('services.mpesa.agent_id', 903165),
            'third_party_reference' => $thirdPartyReference,
        ]);

        return $this->normalizeResponse($response);
    }

    public function newReferences(): array
    {
        return [
            'transaction_reference' => (string) random_int(100000000, 999999999),
            'third_party_reference' => (string) random_int(100000000, 999999999),
        ];
    }

    private function normalizeResponse(mixed $response): array
    {
        if ($response === false || $response === null || $response === '') {
            throw new RuntimeException('O M-Pesa não devolveu uma resposta legível. O resultado da transação deve ser verificado antes de repetir o pedido.');
        }

        if (is_string($response)) {
            $decoded = json_decode($response, true);
            $payload = is_array($decoded) ? $decoded : [];
        } elseif (is_array($response)) {
            $payload = $response;
        } elseif (is_object($response)) {
            if (method_exists($response, 'getResponse')) {
                $raw = $response->getResponse();
                $payload = is_array($raw) ? $raw : (json_decode((string) $raw, true) ?: []);
            } else {
                $payload = json_decode(json_encode($response) ?: '{}', true) ?: [];
            }
        } else {
            $payload = [];
        }

        if ($payload === []) {
            throw new RuntimeException('A resposta do M-Pesa está vazia ou não está em formato JSON válido. Verifique a transação antes de repetir o pedido.');
        }

        return [
            'response_code' => (string) ($payload['output_ResponseCode'] ?? ''),
            'description' => (string) ($payload['output_ResponseDesc'] ?? ''),
            'transaction_id' => (string) ($payload['output_TransactionID'] ?? ''),
            'conversation_id' => (string) ($payload['output_ConversationID'] ?? ''),
            'transaction_status' => (string) ($payload['output_ResponseTransactionStatus'] ?? ''),
            'raw' => $payload,
        ];
    }
}
