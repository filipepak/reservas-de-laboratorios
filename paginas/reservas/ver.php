<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/config/conexao.php");
exigir_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
  SELECT r.*, l.nome AS lab_nome, u.nome AS professor_nome
  FROM reservas r
  JOIN laboratorios l ON l.id = r.laboratorio_id
  JOIN usuarios u ON u.id = r.professor_id
  WHERE r.id=?
");
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) die("Reserva não encontrada.");
?>
<h2>Detalhes da Reserva</h2>
<p><b>Laboratório:</b> <?= htmlspecialchars($r['lab_nome']) ?></p>
<p><b>Disciplina:</b> <?= htmlspecialchars($r['disciplina']) ?></p>
<p><b>Professor:</b> <?= htmlspecialchars($r['professor_nome']) ?></p>
<p><b>Dia:</b> <?= htmlspecialchars($r['dia_semana']) ?> |
<b>Turno:</b> <?= htmlspecialchars($r['turno']) ?> |
<b>Horário:</b> <?= htmlspecialchars($r['horario_inicio']) ?> - <?= htmlspecialchars($r['horario_fim']) ?></p>
<p><b>Status:</b> <?= htmlspecialchars($r['status']) ?></p>

<p><a href="<?= url('laboratorios/grade') ?>&id=<?= (int)$r['laboratorio_id'] ?>">Voltar</a></p>
