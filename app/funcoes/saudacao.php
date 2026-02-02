<?php
declare(strict_types=1);

function saudacao(): string {
    $hora = (int) date('H');

    if ($hora >= 5 && $hora < 12) {
        return 'Bom dia';
    }

    if ($hora >= 12 && $hora < 18) {
        return 'Boa tarde';
    }

    return 'Boa noite';
}
