<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/funcoes/permissoes.php");
carregar("app/config/conexao.php");
 admin_ou_tecnico();
exigir_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM reservas WHERE id=?");
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) die("Reserva não encontrada.");

if (!pode_mexer_reserva((int)$r['professor_id'])) {
  http_response_code(403);
  die("Acesso negado.");
}
?>
<h2>Editar Reserva</h2>

<form method="POST" action="<?= url('reservas/editar_post') ?>">
  <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">

  <p><b>Dia:</b> <?= htmlspecialchars($r['dia_semana']) ?> |
  <b>Turno:</b> <?= htmlspecialchars($r['turno']) ?> |
  <b>Horário:</b> <?= htmlspecialchars($r['horario_inicio']) ?> - <?= htmlspecialchars($r['horario_fim']) ?></p>

  <label>Disciplina</label><br>
  <input name="disciplina" value="<?= htmlspecialchars($r['disciplina']) ?>" required><br><br>

  <button type="submit">Salvar</button>
</form>

<p><a href="<?= url('laboratorios/grade') ?>&id=<?= (int)$r['laboratorio_id'] ?>">Voltar</a></p>
