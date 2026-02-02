<?php
declare(strict_types=1);

function render(string $arquivoDaPagina, array $dados = []): void
{
    extract($dados);

    ob_start();
    require BASE_PATH . '/paginas/' . ltrim($arquivoDaPagina, '/');
    $conteudo = ob_get_clean();

    require BASE_PATH . '/app/layout/base.php';
}
