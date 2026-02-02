<?php
declare(strict_types=1);

function asset(string $path): string
{
    // Seu projeto abre por: http://localhost/reservas_lab/index.php
    $baseUrl = '/reservas_lab';

    return $baseUrl . '/public/assets/' . ltrim($path, '/');
}
