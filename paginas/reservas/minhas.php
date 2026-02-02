<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/config/conexao.php");
exigir_login();

$perfil = $_SESSION['perfil'] ?? '';
$usuarioId = (int)$_SESSION['usuario_id'];

$sql = "
  SELECT r.*, l.nome AS lab_nome
  FROM reservas r
  JOIN laboratorios l ON l.id = r.laboratorio_id
  WHERE r.professor_id = ?
  ORDER BY r.created_at DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuarioId]);
$lista = $stmt->fetchAll();
?>
<h2>Minhas Reservas</h2>

<table border="1" cellpadding="6">
  <tr>
    <th>Laboratório</th><th>Dia</th><th>Turno</th><th>Horário</th><th>Disciplina</th><th>Status</th><th>Ações</th>
  </tr>
  <?php foreach ($lista as $r): ?>
    <tr>
      <td><?= htmlspecialchars($r['lab_nome']) ?></td>
      <td><?= htmlspecialchars($r['dia_semana']) ?></td>
      <td><?= htmlspecialchars($r['turno']) ?></td>
      <td><?= htmlspecialchars($r['horario_inicio']) ?>-<?= htmlspecialchars($r['horario_fim']) ?></td>
      <td><?= htmlspecialchars($r['disciplina']) ?></td>
      <td><?= htmlspecialchars($r['status']) ?></td>
      <td>
        <a href="<?= url('reservas/ver') ?>&id=<?= (int)$r['id'] ?>">Ver</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<p><a href="<?= url('painel') ?>">Voltar</a></p>
