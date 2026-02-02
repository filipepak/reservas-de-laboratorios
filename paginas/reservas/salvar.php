<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/funcoes/permissoes.php");
carregar("app/config/conexao.php");
exigir_login();

$labId = (int)($_POST['laboratorio_id'] ?? 0);
$profId = (int)($_POST['professor_id'] ?? 0);
$disc = trim($_POST['disciplina'] ?? '');
$dia = $_POST['dia_semana'] ?? '';
$turno = $_POST['turno'] ?? '';
$ini = $_POST['horario_inicio'] ?? '';
$fim = $_POST['horario_fim'] ?? '';

if (!$labId || !$profId || $disc === '') {
  $_SESSION['msg'] = "Dados inválidos.";
  header("Location: " . url("laboratorios/listar"));
  exit;
}

// professor não pode criar reserva para outro professor
$perfil = $_SESSION['perfil'] ?? '';
if ($perfil === 'professor' && $profId !== (int)$_SESSION['usuario_id']) {
  http_response_code(403);
  die("Acesso negado.");
}

// checa conflito do slot
$chk = $pdo->prepare("
  SELECT id FROM reservas
  WHERE laboratorio_id=? AND dia_semana=? AND turno=? AND horario_inicio=? AND status='ATIVA'
  LIMIT 1
");
$chk->execute([$labId, $dia, $turno, $ini]);
if ($chk->fetch()) {
  $_SESSION['msg'] = "Esse horário já está reservado.";
  header("Location: " . url("laboratorios/grade") . "&id=" . $labId);
  exit;
}

$ins = $pdo->prepare("
  INSERT INTO reservas (laboratorio_id, professor_id, disciplina, dia_semana, turno, horario_inicio, horario_fim)
  VALUES (?,?,?,?,?,?,?)
");
$ins->execute([$labId, $profId, $disc, $dia, $turno, $ini, $fim]);

header("Location: " . url("laboratorios/grade") . "&id=" . $labId);
exit;
