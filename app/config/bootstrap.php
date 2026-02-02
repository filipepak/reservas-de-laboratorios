<?php
// app/config/bootstrap.php
declare(strict_types=1);

// Caminho raiz do projeto
if (!defined('BASE_PATH')) {
  define('BASE_PATH', dirname(__DIR__, 2));
}

// Base URL automática (ex: /reservas_lab)
if (!defined('BASE_URL')) {
  $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
  $baseUrl    = rtrim(dirname($scriptName), '/');
  define('BASE_URL', $baseUrl);
}

// Timezone e sessão
date_default_timezone_set('America/Sao_Paulo');

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/**
 * Helper de URL
 * url('autenticacao/entrar') -> /reservas_lab/index.php?r=autenticacao/entrar
 */
if (!function_exists('url')) {
  function url(string $rota): string {
    return BASE_URL . "/index.php?r=" . urlencode($rota);
  }
}

/**
 * Carrega arquivo do projeto e RETORNA o return dele (ex: conexão PDO)
 */
if (!function_exists('carregar')) {
  function carregar(string $caminhoRelativo) {
    $arquivo = BASE_PATH . '/' . ltrim($caminhoRelativo, '/');
    if (!file_exists($arquivo)) {
      http_response_code(500);
      die("Arquivo não encontrado: " . htmlspecialchars($caminhoRelativo));
    }
    return require $arquivo;
  }
}

// Carrega funções globais 1 vez
require_once BASE_PATH . '/app/funcoes/assets.php';
require_once BASE_PATH . '/app/funcoes/render.php';
require_once BASE_PATH . '/app/funcoes/autenticacao.php';
require_once BASE_PATH . '/app/funcoes/permissoes.php';
require_once BASE_PATH . '/app/funcoes/saudacao.php';
