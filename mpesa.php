<?php

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

use emagombe\Mpesa;

set_time_limit(120);

/**
 * Normaliza um número de telefone moçambicano para o formato 258XXXXXXXXX
 */
function normalizarNumeroMZ($numero) {
    // Remove tudo que não é dígito
    $numero = preg_replace('/[^0-9]/', '', (string)$numero);
    
    // Remove prefixo "00" internacional
    if (strpos($numero, '00') === 0) {
        $numero = substr($numero, 2);
    }
    
    // Se já tem 258 no início e 12 dígitos, está OK
    if (strlen($numero) === 12 && strpos($numero, '258') === 0) {
        return $numero;
    }
    
    // Se tem 9 dígitos (formato local: 84XXXXXXX), adiciona 258
    if (strlen($numero) === 9) {
        $numero = '258' . $numero;
    }
    
    // Valida formato final
    if (!preg_match('/^2588[4567][0-9]{7}$/', $numero)) {
        return null; // Número inválido
    }
    
    return $numero;
}

/**
 * Gera uma referência única baseada em timestamp + random
 * Muito mais segura que rand() puro
 */
function gerarReferenciaUnica() {
    return (string)(time() . rand(100, 999));
}

/**
 * Processa pagamento M-Pesa com fluxo C2B (cliente -> negócio) + B2C (negócio -> tenant)
 *
 * @param float  $valor          Valor total da reserva
 * @param string $numeroCliente  Número M-Pesa do cliente (formato local ou internacional)
 * @param string $numeroTenant   Número M-Pesa do Tenant (formato local ou internacional)
 * @param string $comissao		 A comissao negociada com o cliente
 * @return array                 Resultado da operação
 */
function pagarMpesa($valor, $numeroCliente, $numeroTenant, $comissao=0) {

    $api_key    = "amuymkh9v7zm30d1wda8fryqq5rekgzs";
    $public_key = "MIICIjANBgkqhkiG9w0BAQEFAAOCAg8AMIICCgKCAgEAyrOP7fgXIJgJyp6nP/Vtlu8kW94Qu+gJjfMaTNOSd/mQJChqXiMWsZPH8uOoZGeR/9m7Y8vAU83D96usXUaKoDYiVmxoMBkfmw8DJAtHHt/8LWDdoAS/kpXyZJ5dt19Pv+rTApcjg7AoGczT+yIU7xp4Ku23EqQz70V5Rud+Qgerf6So28Pt3qZ9hxgUA6lgF7OjoYOIAKPqg07pHp2eOp4P6oQW8oXsS+cQkaPVo3nM1f+fctFGQtgLJ0y5VG61ZiWWWFMOjYFkBSbNOyJpQVcMKPcfdDRKq+9r5DFLtFGztPYIAovBm3a1Q6XYDkGYZWtnD8mDJxgEiHWCzog0wZqJtfNREnLf1g2ZOanTDcrEFzsnP2MQwIatV8M6q/fYrh5WejlNm4ujnKUVbnPMYH0wcbXQifSDhg2jcnRLHh9CF9iabkxAzjbYkaG1qa4zG+bCidLCRe0cEQvt0+/lQ40yESvpWF60omTy1dLSd10gl2//0v4IMjLMn9tgxhPp9c+C2Aw7x2Yjx3GquSYhU6IL41lrURwDuCQpg3F30QwIHgy1D8xIfQzno3XywiiUvoq4YfCkN9WiyKz0btD6ZX02RRK6DrXTFefeKjWf0RHREHlfwkhesZ4X168Lxe9iCWjP2d0xUB+lr10835ZUpYYIr4Gon9NTjkoOGwFyS5ECAwEAAQ==";
    $environment = "production";

    // ===== NORMALIZAÇÃO DOS NÚMEROS =====
    $numeroClienteNorm = normalizarNumeroMZ($numeroCliente);
    $numeroTenantNorm  = normalizarNumeroMZ($numeroTenant);

    if ($numeroClienteNorm === null) {
        return [
            'status'  => 'error',
            'message' => 'Número do cliente inválido. Use formato 84/85/86/87 XXXXXXX',
            'code'    => 'INS-2051',
            'response' => null
        ];
    }

    if ($numeroTenantNorm === null) {
        return [
            'status'  => 'error',
            'message' => 'Número do tenant inválido. Contacte o suporte.',
            'code'    => 'INS-2051',
            'response' => null
        ];
    }

    error_log("M-Pesa: cliente={$numeroClienteNorm}, tenant={$numeroTenantNorm}, valor={$valor}");

    $mpesa = Mpesa::init($api_key, $public_key, $environment);

    // ===== PASSO 1: Cliente paga para o negócio (C2B) =====
    $thirdPartyReference  = gerarReferenciaUnica();
    $transactionReference = gerarReferenciaUnica();

    $data = [
        "value"                 => $valor,
        "client_number"         => $numeroClienteNorm,
        "agent_id"              => 903165,
        "third_party_reference" => $thirdPartyReference,
        "transaction_reference" => $transactionReference,
    ];

    $response      = $mpesa->c2b($data);
    $resposta_json = json_decode($response, true) ?? $response;
    $responseCode  = getResponseCode($resposta_json);

    if ($responseCode != "INS-0") {
        return [
            'status'   => 'error',
            'message'  => 'Falha na transferência do cliente: ' . getResponseDesc($resposta_json),
            'code'     => $responseCode,
            'response' => $resposta_json
        ];
    }

    error_log("M-Pesa: C2B cliente OK. Referência: {$thirdPartyReference}");

    // ===== PASSO 2: Negócio paga para o tenant (B2C) =====
    // Gera NOVAS referências únicas para evitar duplicação
    $thirdPartyReference2  = gerarReferenciaUnica();
    $transactionReference2 = gerarReferenciaUnica();

	$valor_comissionado = $valor - ($valor * ($comissao / 100));
    $data2 = [
        "value"                 => $valor_comissionado,
        "client_number"         => $numeroTenantNorm,
        "agent_id"              => 903165,
        "third_party_reference" => $thirdPartyReference2,
        "transaction_reference" => $transactionReference2,
    ];

    try {
        // Verifica se o método b2c existe na biblioteca
        if (!method_exists($mpesa, 'b2c')) {
            throw new Exception('Método b2c não disponível na biblioteca M-Pesa.');
        }

        // Usa a operação B2C para transferência automática (o tenant NÃO precisa de PIN)
        $response2      = $mpesa->b2c($data2);
        $resposta_json2 = json_decode($response2, true) ?? $response2;
        $responseCode2  = getResponseCode($resposta_json2);

        if ($responseCode2 == "INS-0") {
            error_log("M-Pesa: B2C tenant OK. Referência: {$thirdPartyReference2}");
            return [
                'status'              => 'success',
                'message'             => 'Pagamento realizado com sucesso!',
                'code'                => 'INS-0',
                'transaction_cliente' => $resposta_json,
                'transaction_tenant'  => $resposta_json2
            ];
        }

        error_log("M-Pesa: B2C tenant falhou com {$responseCode2}: " . getResponseDesc($resposta_json2));

        return [
            'status'   => 'error',
            'message'  => 'Falha na transferência para o Tenant: ' . getResponseDesc($resposta_json2),
            'code'     => $responseCode2,
            'response' => $resposta_json2
        ];

    } catch (Exception $e) {
        error_log("M-Pesa: erro ao tentar B2C: " . $e->getMessage());

        return [
            'status'   => 'error',
            'message'  => 'Erro interno ao transferir para o Tenant: ' . $e->getMessage(),
            'code'     => 'B2C-EXCEPTION',
            'response' => null
        ];
    }
}

/**
 * Função auxiliar para extrair o código de resposta
 */
function getResponseCode($response) {
    if (is_array($response)) {
        foreach (['output_ResponseCode', 'output_responsecode', 'ResponseCode', 'responseCode', 'response_code'] as $key) {
            if (isset($response[$key]) && $response[$key] !== '') {
                return strtoupper(trim((string) $response[$key]));
            }
        }
    }

    if (is_object($response)) {
        foreach (['output_ResponseCode', 'output_responsecode', 'ResponseCode', 'responseCode'] as $key) {
            if (isset($response->$key) && $response->$key !== '') {
                return strtoupper(trim((string) $response->$key));
            }
        }
    }

    return 'INS-1';
}

function getResponseDesc($response) {
    if (is_array($response)) {
        foreach (['output_ResponseDesc', 'output_responsedesc', 'ResponseDesc', 'responseDesc', 'response_description'] as $key) {
            if (isset($response[$key]) && $response[$key] !== '') {
                return (string) $response[$key];
            }
        }
    }

    if (is_object($response)) {
        foreach (['output_ResponseDesc', 'output_responsedesc', 'ResponseDesc', 'responseDesc'] as $key) {
            if (isset($response->$key) && $response->$key !== '') {
                return (string) $response->$key;
            }
        }
    }

    return 'Erro desconhecido';
}