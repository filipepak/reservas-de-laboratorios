<?php
 admin_ou_tecnico();
carregar("app/funcoes/autenticacao.php");
carregar("app/funcoes/permissoes.php");
carregar("app/config/conexao.php");
exigir_login();

$id = (int)($_POST['id'] ?? 0);
$disc = trim($_POST['disciplina'] ?? '');

$stmt = $pdo->prepare("SELECT * FROM reservas WHERE id=?");
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) die("Reserva não encontrada.");

if (!pode_mexer_reserva((int)$r['professor_id'])) {
  http_response_code(403);
  die("Acesso negado.");
}

$upd = $pdo->prepare("UPDATE reservas SET disciplina=? WHERE id=?");
$upd->execute([$disc, $id]);

header("Location: " . url("laboratorios/grade") . "&id=" . (int)$r['laboratorio_id']);
exit;
