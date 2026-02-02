<?php
require_once __DIR__ . "/app/config/bootstrap.php";

/**
 * Roteamento por query:
 * /index.php?r=autenticacao/entrar
 */

$rota = $_GET['r'] ?? 'autenticacao/entrar';

if ($rota === 'painel') $rota = 'painel/index';

$rota = preg_replace('/[^a-zA-Z0-9_\/\-]/', '', $rota);

$arquivo = "paginas/" . $rota . ".php";
$caminhoCompleto = BASE_PATH . "/" . $arquivo;

if (!file_exists($caminhoCompleto)) {
  http_response_code(404);
  echo "<h3>Página não encontrada</h3>";
  echo "<p>Rota: " . htmlspecialchars($rota) . "</p>";
  exit;
}

require $caminhoCompleto;
