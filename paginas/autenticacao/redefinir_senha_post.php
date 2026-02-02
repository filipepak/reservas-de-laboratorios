<?php
so_admin();
$pdo = carregar("app/config/conexao.php");

$token  = trim($_POST['token'] ?? '');
$senha  = $_POST['senha'] ?? '';
$senha2 = $_POST['senha2'] ?? '';

if ($token === '' || $senha === '' || $senha2 === '') {
  header("Location: index.php?r=autenticacao/redefinir_senha&token=" . urlencode($token) . "&erro=campos");
  exit;
}

if ($senha !== $senha2) {
  header("Location: index.php?r=autenticacao/redefinir_senha&token=" . urlencode($token) . "&erro=confirmacao");
  exit;
}

$tokenHash = hash('sha256', $token);

$busca = $pdo->prepare("
  SELECT id, usuario_id, expira_em, usado
  FROM reset_senha
  WHERE token_hash = :token_hash
  LIMIT 1
");
$busca->execute(['token_hash' => $tokenHash]);
$rec = $busca->fetch();

if (!$rec) {
  header("Location: index.php?r=autenticacao/recuperar_senha&erro=token");
  exit;
}

if ($rec['usado'] !== 'nao') {
  header("Location: index.php?r=autenticacao/recuperar_senha&erro=token");
  exit;
}

if (strtotime($rec['expira_em']) < time()) {
  header("Location: index.php?r=autenticacao/recuperar_senha&erro=token");
  exit;
}

// Atualiza senha do usuário
$hash = password_hash($senha, PASSWORD_DEFAULT);

$upd = $pdo->prepare("UPDATE usuarios SET senha_hash = :senha_hash WHERE id = :id");
$upd->execute([
  'senha_hash' => $hash,
  'id' => (int)$rec['usuario_id']
]);

// Marca token como usado
$marca = $pdo->prepare("UPDATE reset_senha SET usado = 'sim' WHERE id = :id");
$marca->execute(['id' => (int)$rec['id']]);

header("Location: index.php?r=autenticacao/entrar&ok=senha");
exit;
