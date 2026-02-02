<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/funcoes/permissoes.php");
carregar("app/config/conexao.php");

admin_ou_tecnico();

$nome = trim($_POST['nome'] ?? '');
$capacidade = (int)($_POST['capacidade'] ?? 0);
$computadores = (int)($_POST['computadores'] ?? 0);
$internet = $_POST['internet_status'] ?? 'ok';
$ar = $_POST['ar_condicionado'] ?? 'ok';
$status = $_POST['status'] ?? 'ativo';
$obs = trim($_POST['observacoes'] ?? '');

if ($nome === '' || $capacidade < 1 || $computadores < 0) {
  $_SESSION['msg'] = "Dados inválidos.";
  header("Location: " . url("laboratorios/cadastrar"));
  exit;
}

$stmt = $pdo->prepare("
  INSERT INTO laboratorios (nome, capacidade, computadores, internet_status, ar_condicionado, status, observacoes)
  VALUES (?,?,?,?,?,?,?)
");
$stmt->execute([$nome, $capacidade, $computadores, $internet, $ar, $status, $obs ?: null]);

$labId = (int)$pdo->lastInsertId();

// cria turnos padrão como 'nao' (você ativa depois na tela)
$insT = $pdo->prepare("INSERT INTO laboratorio_turnos (laboratorio_id, turno, ativo) VALUES (?,?,?)");
foreach (['MANHA','TARDE','NOITE'] as $t) {
  $insT->execute([$labId, $t, 'nao']);
}

$_SESSION['msg'] = "Laboratório cadastrado! Agora configure os turnos.";
header("Location: " . url("laboratorios/turnos") . "&id=" . $labId);
exit;
