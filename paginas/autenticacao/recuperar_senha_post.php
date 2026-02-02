<?php

$pdo = carregar("app/config/conexao.php");

$email = trim($_POST['email'] ?? '');

if ($email === '') {
    header("Location: index.php?r=autenticacao/recuperar_senha&erro=campos");
    exit;
}

// Busca usuário ativo
$stmt = $pdo->prepare("
    SELECT id 
    FROM usuarios 
    WHERE email = :email 
      AND ativo = 'sim'
    LIMIT 1
");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

// Resposta sempre igual (segurança)
if (!$user) {
    header("Location: index.php?r=autenticacao/recuperar_senha&ok=enviado");
    exit;
}

// Gera token
$token = bin2hex(random_bytes(32));
$tokenHash = hash('sha256', $token);
$expiraEm = date('Y-m-d H:i:s', time() + 3600);

// Invalida tokens antigos
$upd = $pdo->prepare("
    UPDATE reset_senha 
       SET usado = 'sim' 
     WHERE usuario_id = :id 
       AND usado = 'nao'
");
$upd->execute(['id' => (int)$user['id']]);

// Insere novo token
$ins = $pdo->prepare("
    INSERT INTO reset_senha (usuario_id, token_hash, expira_em, usado)
    VALUES (:uid, :token_hash, :expira_em, 'nao')
");
$ins->execute([
    'uid' => (int)$user['id'],
    'token_hash' => $tokenHash,
    'expira_em' => $expiraEm
]);

// ===== MODO DEV (localhost) =====
$host = $_SERVER['HTTP_HOST'] ?? '';
$ehLocalhost = (strpos($host, 'localhost') !== false) 
            || (strpos($host, '127.0.0.1') !== false);

if ($ehLocalhost) {
    $link = "index.php?r=autenticacao/redefinir_senha&token=" . urlencode($token);

    echo "<h2>Modo DEV – Link de redefinição</h2>";
    echo "<p><a href='{$link}'>{$link}</a></p>";
    echo "<p><small>Somente visível em localhost</small></p>";
    exit;
}

// Produção
header("Location: index.php?r=autenticacao/recuperar_senha&ok=enviado");
exit;
