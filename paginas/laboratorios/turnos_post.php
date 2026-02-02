<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/funcoes/permissoes.php");
carregar("app/config/conexao.php");

admin_ou_tecnico();
$labId = (int)($_POST['laboratorio_id'] ?? 0);
$turnosMarcados = $_POST['turnos'] ?? []; // array

if (!$labId) {
  $_SESSION['msg'] = "Laboratório inválido.";
  header("Location: " . url("laboratorios/listar"));
  exit;
}

$validos = ['MANHA','TARDE','NOITE'];
$turnosMarcados = array_values(array_intersect($validos, (array)$turnosMarcados));

// primeiro: seta todos como nao
$upd = $pdo->prepare("UPDATE laboratorio_turnos SET ativo='nao' WHERE laboratorio_id=?");
$upd->execute([$labId]);

// depois: ativa os marcados
$upd2 = $pdo->prepare("UPDATE laboratorio_turnos SET ativo='sim' WHERE laboratorio_id=? AND turno=?");
foreach ($turnosMarcados as $t) {
  $upd2->execute([$labId, $t]);
}

$_SESSION['msg'] = "Turnos atualizados com sucesso.";
header("Location: " . url("laboratorios/turnos") . "&id=" . $labId);
exit;
