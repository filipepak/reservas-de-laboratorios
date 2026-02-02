<?php

$pdo = carregar("app/config/conexao.php");

$nome   = trim($_POST['nome'] ?? '');
$email  = trim($_POST['email'] ?? '');
$siape  = trim($_POST['siape'] ?? '');
$senha  = $_POST['senha'] ?? '';
$perfil = trim($_POST['perfil'] ?? 'professor'); // admin/tecnico/professor

if ($nome === '' || $email === '' || $senha === '') {
  header("Location: index.php?r=autenticacao/cadastrar_professor&erro=campos");
  exit;
}

if (!in_array($perfil, ['admin','tecnico','professor'], true)) {
  $perfil = 'professor';
}

$check = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email LIMIT 1");
$check->execute(['email' => $email]);
if ($check->fetch()) {
  header("Location: index.php?r=autenticacao/cadastrar_professor&erro=email");
  exit;
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
  INSERT INTO usuarios (nome, email, siape, perfil, senha_hash, ativo)
  VALUES (:nome, :email, :siape, :perfil, :senha_hash, 'sim')
");
$stmt->execute([
  'nome' => $nome,
  'email' => $email,
  'siape' => ($siape === '' ? null : $siape),
  'perfil' => $perfil,
  'senha_hash' => $senhaHash
]);

header("Location: index.php?r=autenticacao/entrar&ok=cadastro");
exit;
