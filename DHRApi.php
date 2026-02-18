<?php
/**
 * ============================================
 * SaaS de Gerar PIX - Sistema de Pix Dinâmico
 * ============================================
 * Classe de Integração com API DHR Tecnologia
 * 
 * Esta classe gerencia todas as comunicações
 * com a API de pagamentos DHR via cURL
 * 
 * Suporta CPF e CNPJ
 */

require_once __DIR__ . '/config.php';

class DHRApi {
    
    /**
     * URL base da API
     * @var string
     */
    private $apiUrl;
    
    /**
     * Header de autenticação
     * @var string
     */
    private $authHeader;
    
    /**
     * Último erro ocorrido
     * @var string|null
     */
    private $lastError = null;
    
    /**
     * Último código HTTP de resposta
     * @var int
     */
    private $lastHttpCode = 0;
    
    /**
     * Construtor da classe
     */
    public function __construct() {
        $this->apiUrl = DHR_TRANSACTIONS_ENDPOINT;
        $this->authHeader = getAuthHeader();
    }
    
    /**
     * Cria uma transação PIX
     * 
     * @param float $valor Valor em reais (ex: 10.50)
     * @param string $nome Nome completo do pagador ou Razão Social
     * @param string $documento CPF ou CNPJ do pagador (apenas números)
     * @param string $tipoDocumento Tipo do documento: 'cpf' ou 'cnpj'
     * @param string $email Email do pagador (opcional)
     * @return array|false Retorna array com dados do PIX ou false em caso de erro
     */
    public function criarPixDinamico($valor, $nome, $documento, $tipoDocumento = 'cpf', $email = null) {
        // Limpa erro anterior
        $this->lastError = null;
        
        // Normaliza tipo de documento
        $tipoDocumento = strtolower(trim($tipoDocumento));
        
        // Validações
        if (!$this->validarValor($valor)) {
            $this->lastError = 'Valor inválido. Informe um valor maior que zero.';
            return false;
        }
        
        // Valida documento baseado no tipo
        if ($tipoDocumento === 'cpf') {
            if (!$this->validarCPF($documento)) {
                $this->lastError = 'CPF inválido. Verifique o número informado.';
                return false;
            }
        } elseif ($tipoDocumento === 'cnpj') {
            if (!$this->validarCNPJ($documento)) {
                $this->lastError = 'CNPJ inválido. Verifique o número informado.';
                return false;
            }
        } else {
            $this->lastError = 'Tipo de documento inválido. Use "cpf" ou "cnpj".';
            return false;
        }
        
        if (empty(trim($nome))) {
            $this->lastError = 'Nome do pagador é obrigatório.';
            return false;
        }
        
        // Gera email padrão se não informado
        if (empty($email)) {
            $documentoLimpo = preg_replace('/[^0-9]/', '', $documento);
            $email = $documentoLimpo . '@pagador.local';
        }
        
        // Converte valor para centavos (API espera valor em centavos)
        $valorCentavos = (int) round($valor * 100);
        
        // Limpa documento (remove formatação)
        $documentoLimpo = preg_replace('/[^0-9]/', '', $documento);
        
        // Monta o payload da requisição
        $payload = [
            'amount' => $valorCentavos,
            'paymentMethod' => 'pix',
            'pix' => [
                'expiresInDays' => PIX_EXPIRATION_DAYS
            ],
            'items' => [
                [
                    'title' => 'Pagamento via PIX',
                    'unitPrice' => $valorCentavos,
                    'quantity' => 1,
                    'tangible' => false
                ]
            ],
            'customer' => [
                'name' => $this->sanitizarNome($nome),
                'email' => $email,
                'document' => [
                    'number' => $documentoLimpo,
                    'type' => $tipoDocumento
                ]
            ]
        ];
        
        // Faz a requisição
        $response = $this->fazerRequisicao($payload);
        
        if ($response === false) {
            return false;
        }
        
        // Processa a resposta
        return $this->processarResposta($response);
    }
    
    /**
     * Faz a requisição HTTP via cURL
     * 
     * @param array $payload Dados a serem enviados
     * @return array|false Resposta decodificada ou false em caso de erro
     */
    private function fazerRequisicao($payload) {
        $curl = curl_init();
        
        curl_setopt_array($curl, [
            CURLOPT_URL => $this->apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Authorization: ' . $this->authHeader,
                'Content-Type: application/json'
            ],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);
        
        $response = curl_exec($curl);
        $this->lastHttpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        
        curl_close($curl);
        
        // Verifica erro de cURL
        if ($curlError) {
            $this->lastError = 'Erro de conexão: ' . $curlError;
            return false;
        }
        
        // Decodifica resposta JSON
        $data = json_decode($response, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->lastError = 'Erro ao processar resposta da API.';
            return false;
        }
        
        return $data;
    }
    
    /**
     * Processa a resposta da API
     * 
     * @param array $response Resposta da API
     * @return array|false Dados processados ou false em caso de erro
     */
    private function processarResposta($response) {
        // Verifica se houve erro na API
        if ($this->lastHttpCode >= 400) {
            if (isset($response['message'])) {
                $this->lastError = 'Erro da API: ' . $response['message'];
            } elseif (isset($response['error'])) {
                $this->lastError = 'Erro da API: ' . $response['error'];
            } else {
                $this->lastError = 'Erro desconhecido da API. Código HTTP: ' . $this->lastHttpCode;
            }
            return false;
        }
        
        // Verifica se os dados do PIX estão presentes
        if (!isset($response['pix']) || empty($response['pix']['qrcode'])) {
            $this->lastError = 'Resposta da API não contém dados do PIX.';
            return false;
        }
        
        // Retorna dados formatados
        return [
            'sucesso' => true,
            'transacao_id' => $response['id'] ?? null,
            'status' => $response['status'] ?? 'pending',
            'valor' => ($response['amount'] ?? 0) / 100,
            'valor_formatado' => 'R$ ' . number_format(($response['amount'] ?? 0) / 100, 2, ',', '.'),
            'pix' => [
                'codigo_copia_cola' => $response['pix']['qrcode'],
                'data_expiracao' => $response['pix']['expirationDate'] ?? null,
                'end2end_id' => $response['pix']['end2EndId'] ?? null,
                'url_comprovante' => $response['pix']['receiptUrl'] ?? null
            ],
            'cliente' => [
                'nome' => $response['customer']['name'] ?? null,
                'documento' => $response['customer']['document']['number'] ?? null,
                'tipo_documento' => $response['customer']['document']['type'] ?? null
            ],
            'criado_em' => $response['createdAt'] ?? null,
            'resposta_completa' => $response
        ];
    }
    
    /**
     * Valida o valor informado
     * 
     * @param mixed $valor Valor a ser validado
     * @return bool
     */
    private function validarValor($valor) {
        if (!is_numeric($valor)) {
            return false;
        }
        return floatval($valor) > 0;
    }
    
    /**
     * Valida CPF
     * 
     * @param string $cpf CPF a ser validado
     * @return bool
     */
    private function validarCPF($cpf) {
        // Remove caracteres não numéricos
        $cpf = preg_replace('/[^0-9]/', '', $cpf);
        
        // Verifica se tem 11 dígitos
        if (strlen($cpf) != 11) {
            return false;
        }
        
        // Verifica se todos os dígitos são iguais
        if (preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }
        
        // Validação do primeiro dígito verificador
        $soma = 0;
        for ($i = 0; $i < 9; $i++) {
            $soma += intval($cpf[$i]) * (10 - $i);
        }
        $resto = $soma % 11;
        $dv1 = ($resto < 2) ? 0 : 11 - $resto;
        
        if (intval($cpf[9]) != $dv1) {
            return false;
        }
        
        // Validação do segundo dígito verificador
        $soma = 0;
        for ($i = 0; $i < 10; $i++) {
            $soma += intval($cpf[$i]) * (11 - $i);
        }
        $resto = $soma % 11;
        $dv2 = ($resto < 2) ? 0 : 11 - $resto;
        
        if (intval($cpf[10]) != $dv2) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Valida CNPJ
     * 
     * @param string $cnpj CNPJ a ser validado
     * @return bool
     */
    private function validarCNPJ($cnpj) {
        // Remove caracteres não numéricos
        $cnpj = preg_replace('/[^0-9]/', '', $cnpj);
        
        // Verifica se tem 14 dígitos
        if (strlen($cnpj) != 14) {
            return false;
        }
        
        // Verifica se todos os dígitos são iguais
        if (preg_match('/^(\d)\1{13}$/', $cnpj)) {
            return false;
        }
        
        // Validação do primeiro dígito verificador
        $soma = 0;
        $multiplicadores1 = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        
        for ($i = 0; $i < 12; $i++) {
            $soma += intval($cnpj[$i]) * $multiplicadores1[$i];
        }
        
        $resto = $soma % 11;
        $dv1 = ($resto < 2) ? 0 : 11 - $resto;
        
        if (intval($cnpj[12]) != $dv1) {
            return false;
        }
        
        // Validação do segundo dígito verificador
        $soma = 0;
        $multiplicadores2 = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        
        for ($i = 0; $i < 13; $i++) {
            $soma += intval($cnpj[$i]) * $multiplicadores2[$i];
        }
        
        $resto = $soma % 11;
        $dv2 = ($resto < 2) ? 0 : 11 - $resto;
        
        if (intval($cnpj[13]) != $dv2) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Sanitiza o nome do cliente
     * 
     * @param string $nome Nome a ser sanitizado
     * @return string Nome sanitizado
     */
    private function sanitizarNome($nome) {
        // Remove tags HTML
        $nome = strip_tags($nome);
        // Remove espaços extras
        $nome = preg_replace('/\s+/', ' ', trim($nome));
        // Limita tamanho
        return substr($nome, 0, 100);
    }
    
    /**
     * Retorna o último erro ocorrido
     * 
     * @return string|null
     */
    public function getLastError() {
        return $this->lastError;
    }
    
    /**
     * Retorna o último código HTTP
     * 
     * @return int
     */
    public function getLastHttpCode() {
        return $this->lastHttpCode;
    }
    
    /**
     * Gera QR Code em formato base64 a partir do código PIX
     * Usa API externa gratuita para gerar o QR Code
     * 
     * @param string $pixCode Código PIX copia e cola
     * @param int $size Tamanho do QR Code em pixels
     * @return string|false URL do QR Code ou false em caso de erro
     */
    public function gerarQRCode($pixCode, $size = 300) {
        // Usa a API do Google Charts para gerar QR Code
        $qrCodeUrl = 'https://chart.googleapis.com/chart?chs=' . $size . 'x' . $size . 
                     '&cht=qr&chl=' . urlencode($pixCode) . 
                     '&choe=UTF-8&chld=H|2';
        
        return $qrCodeUrl;
    }
    
    /**
     * Gera QR Code em base64 usando biblioteca local
     * Alternativa caso a API externa não funcione
     * 
     * @param string $pixCode Código PIX
     * @return string Base64 do QR Code
     */
    public function gerarQRCodeBase64($pixCode) {
        // Usa API alternativa (api.qrserver.com)
        $url = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($pixCode);
        
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10
        ]);
        
        $imageData = curl_exec($curl);
        curl_close($curl);
        
        if ($imageData) {
            return 'data:image/png;base64,' . base64_encode($imageData);
        }
        
        return false;
    }
}
