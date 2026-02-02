<?php
exigir_login();

$perfil = $_SESSION['usuario_perfil'] ?? 'professor';

if ($perfil === 'admin') {
    header("Location: index.php?r=painel/admin");
    exit;
}

if ($perfil === 'tecnico') {
    header("Location: index.php?r=painel/tecnico");
    exit;
}

header("Location: index.php?r=painel/professor");
exit;
