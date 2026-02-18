<?php
/**
 * ============================================
 * SaaS de Gerar PIX - Sistema de Pix Dinâmico
 * ============================================
 * Endpoint API para Geração de PIX
 * 
 * Este arquivo processa as requisições do frontend
 * e retorna os dados do PIX em formato JSON
 * 
 * Suporta CPF e CNPJ
 */

// Headers para permitir requisições AJAX
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Trata requisições OPTIONS (preflight CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Verifica se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'sucesso' => false,
        'erro' => 'Método não permitido. Use POST.'
    ]);
    exit;
}

// Carrega a classe da API
require_once __DIR__ . '/DHRApi.php';

/**
 * Função para sanitizar entrada de dados
 */
function sanitizarEntrada($valor) {
    if (is_string($valor)) {
        return htmlspecialchars(strip_tags(trim($valor)), ENT_QUOTES, 'UTF-8');
    }
    return $valor;
}

/**
 * Função para formatar valor monetário
 */
function formatarValor($valor) {
    // Remove tudo exceto números, vírgula e ponto
    $valor = preg_replace('/[^0-9,.]/', '', $valor);
    // Substitui vírgula por ponto
    $valor = str_replace(',', '.', $valor);
    // Remove pontos extras (separador de milhar)
    $partes = explode('.', $valor);
    if (count($partes) > 2) {
        $decimal = array_pop($partes);
        $valor = implode('', $partes) . '.' . $decimal;
    }
    return floatval($valor);
}

/**
 * Função para formatar documento (apenas números)
 */
function formatarDocumento($documento) {
    return preg_replace('/[^0-9]/', '', $documento);
}

/**
 * Função para detectar tipo de documento automaticamente
 */
function detectarTipoDocumento($documento) {
    $documento = preg_replace('/[^0-9]/', '', $documento);
    return strlen($documento) === 14 ? 'cnpj' : 'cpf';
}

try {
    // Obtém dados da requisição
    $input = file_get_contents('php://input');
    $dados = json_decode($input, true);
    
    // Se não veio JSON, tenta pegar do POST
    if (empty($dados)) {
        $dados = $_POST;
    }
    
    // Compatibilidade: aceita 'cpf' ou 'documento'
    if (!empty($dados['cpf']) && empty($dados['documento'])) {
        $dados['documento'] = $dados['cpf'];
        $dados['tipo_documento'] = 'cpf';
    }
    
    // Valida campos obrigatórios
    $camposObrigatorios = ['nome', 'documento', 'valor'];
    $erros = [];
    
    foreach ($camposObrigatorios as $campo) {
        if (empty($dados[$campo])) {
            $erros[] = "Campo '{$campo}' é obrigatório.";
        }
    }
    
    if (!empty($erros)) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'erro' => implode(' ', $erros)
        ]);
        exit;
    }
    
    // Sanitiza e formata os dados
    $nome = sanitizarEntrada($dados['nome']);
    $documento = formatarDocumento($dados['documento']);
    $valor = formatarValor($dados['valor']);
    $email = !empty($dados['email']) ? sanitizarEntrada($dados['email']) : null;
    
    // Detecta ou usa o tipo de documento informado
    $tipoDocumento = !empty($dados['tipo_documento']) ? 
        strtolower(sanitizarEntrada($dados['tipo_documento'])) : 
        detectarTipoDocumento($documento);
    
    // Validação adicional do valor
    if ($valor <= 0) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'erro' => 'Valor deve ser maior que zero.'
        ]);
        exit;
    }
    
    // Validação do documento baseado no tipo
    if ($tipoDocumento === 'cpf') {
        if (strlen($documento) !== 11) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'CPF deve conter 11 dígitos.'
            ]);
            exit;
        }
    } elseif ($tipoDocumento === 'cnpj') {
        if (strlen($documento) !== 14) {
            http_response_code(400);
            echo json_encode([
                'sucesso' => false,
                'erro' => 'CNPJ deve conter 14 dígitos.'
            ]);
            exit;
        }
    } else {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'erro' => 'Tipo de documento inválido. Use "cpf" ou "cnpj".'
        ]);
        exit;
    }
    
    // Cria instância da API
    $api = new DHRApi();
    
    // Gera o PIX (agora com suporte a tipo de documento)
    $resultado = $api->criarPixDinamico($valor, $nome, $documento, $tipoDocumento, $email);
    
    if ($resultado === false) {
        http_response_code(400);
        echo json_encode([
            'sucesso' => false,
            'erro' => $api->getLastError() ?? 'Erro desconhecido ao gerar PIX.'
        ]);
        exit;
    }
    
    // Gera QR Code
    $qrCodeUrl = $api->gerarQRCode($resultado['pix']['codigo_copia_cola'], 350);
    
    // Adiciona URL do QR Code ao resultado
    $resultado['pix']['qrcode_url'] = $qrCodeUrl;
    
    // Tenta gerar QR Code em base64 como backup
    $qrCodeBase64 = $api->gerarQRCodeBase64($resultado['pix']['codigo_copia_cola']);
    if ($qrCodeBase64) {
        $resultado['pix']['qrcode_base64'] = $qrCodeBase64;
    }
    
    // Retorna sucesso
    http_response_code(200);
    echo json_encode($resultado);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'sucesso' => false,
        'erro' => 'Erro interno do servidor: ' . $e->getMessage()
    ]);
}
