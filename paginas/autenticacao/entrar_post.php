<?php
$pdo = carregar("app/config/conexao.php");

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($email === '' || $senha === '') {
  header("Location: index.php?r=autenticacao/entrar&erro=campos");
  exit;
}

$stmt = $pdo->prepare("
  SELECT id, nome, email, perfil, senha_hash, ativo
  FROM usuarios
  WHERE email = :email
  LIMIT 1
");
$stmt->execute(['email' => $email]);
$usuario = $stmt->fetch();

if (!$usuario) {
  header("Location: index.php?r=autenticacao/entrar&erro=login");
  exit;
}

if (($usuario['ativo'] ?? 'nao') !== 'sim') {
  header("Location: index.php?r=autenticacao/entrar&erro=inativo");
  exit;
}

if (!password_verify($senha, $usuario['senha_hash'])) {
  header("Location: index.php?r=autenticacao/entrar&erro=login");
  exit;
}

$_SESSION['usuario_id'] = (int)$usuario['id'];
$_SESSION['usuario_nome'] = $usuario['nome'];
$_SESSION['usuario_email'] = $usuario['email'];
$_SESSION['usuario_perfil'] = $usuario['perfil'];

// redireciona para o painel certo
switch ($_SESSION['usuario_perfil']) {
  case 'admin':
    header("Location: index.php?r=painel/admin");
    break;
  case 'tecnico':
    header("Location: index.php?r=painel/tecnico");
    break;
  default:
    header("Location: index.php?r=painel/professor");
}
exit;
