<?php
/**
 * ============================================
 * SaaS de Gerar PIX - Configurações
 * ============================================
 * 
 * Este arquivo carrega as configurações da API DHR
 * através de variáveis de ambiente para maior segurança.
 * 
 * Configure as variáveis no Railway:
 * - DHR_PUBLIC_KEY
 * - DHR_SECRET_KEY
 */

// ============================================
// CHAVES DA API DHR (via variáveis de ambiente)
// ============================================

// Chave Pública da DHR
define('DHR_PUBLIC_KEY', getenv('DHR_PUBLIC_KEY') ?: '');

// Chave Secreta da DHR
define('DHR_SECRET_KEY', getenv('DHR_SECRET_KEY') ?: '');

// ============================================
// CONFIGURAÇÕES DA API
// ============================================

// URL base da API DHR
define('DHR_API_URL', 'https://api.dhrtecnologialtda.com/v1');

// Endpoint de transações
define('DHR_TRANSACTIONS_ENDPOINT', DHR_API_URL . '/transactions');

// ============================================
// CONFIGURAÇÕES DO PIX
// ============================================

// Tempo de expiração do PIX em dias
define('PIX_EXPIRATION_DAYS', (int)(getenv('PIX_EXPIRATION_DAYS') ?: 1));

// ============================================
// CONFIGURAÇÕES DO SISTEMA
// ============================================

// Nome do sistema
define('SYSTEM_NAME', getenv('SYSTEM_NAME') ?: 'SaaS de Gerar PIX');

// Versão do Sistema
define('SYSTEM_VERSION', '1.0.0');

// Modo Debug (desativar em produção)
define('DEBUG_MODE', getenv('DEBUG_MODE') === 'true');

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// ============================================
// FUNÇÕES AUXILIARES
// ============================================

/**
 * Gera o header de autenticação Basic Auth
 * @return string Header de autenticação
 */
function getAuthHeader() {
    $credentials = DHR_PUBLIC_KEY . ':' . DHR_SECRET_KEY;
    return 'Basic ' . base64_encode($credentials);
}

/**
 * Verifica se as chaves da API estão configuradas
 * @return bool
 */
function isApiConfigured() {
    return !empty(DHR_PUBLIC_KEY) && !empty(DHR_SECRET_KEY);
}

/**
 * Retorna configurações de erro baseado no modo debug
 */
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
