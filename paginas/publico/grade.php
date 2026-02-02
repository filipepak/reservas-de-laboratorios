<?php
$pdo = carregar("app/config/conexao.php");

$labId = (int)($_GET['lab'] ?? 0);
$dia   = $_GET['dia'] ?? 'SEGUNDA';

if ($labId <= 0) {
  echo "Laboratório inválido.";
  exit;
}

// nome do laboratório
$stmt = $pdo->prepare("SELECT nome FROM laboratorios WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $labId]);
$labNome = $stmt->fetchColumn();
if (!$labNome) {
  echo "Laboratório não encontrado.";
  exit;
}

// turnos ativos do laboratório
$stmt = $pdo->prepare("
  SELECT turno
  FROM laboratorio_turnos
  WHERE laboratorio_id = :id AND ativo = 'sim'
  ORDER BY FIELD(turno,'MANHA','TARDE','NOITE')
");
$stmt->execute(['id' => $labId]);
$turnos = $stmt->fetchAll(PDO::FETCH_COLUMN);

// faixas de horário
$stmt = $pdo->query("
  SELECT turno, inicio, fim
  FROM turno_faixas
  WHERE ativo = 'sim'
  ORDER BY FIELD(turno,'MANHA','TARDE','NOITE'), ordem
");
$faixas = $stmt->fetchAll();

$faixasPorTurno = [];
foreach ($faixas as $f) {
  $faixasPorTurno[$f['turno']][] = $f;
}
?>

<h2>Grade Pública — <?= htmlspecialchars($labNome) ?></h2>

<form method="get">
  <input type="hidden" name="r" value="publico/grade">
  <input type="hidden" name="lab" value="<?= $labId ?>">

  <label>Dia da semana:</label>
  <select name="dia" onchange="this.form.submit()">
    <?php
    $dias = ['SEGUNDA','TERCA','QUARTA','QUINTA','SEXTA'];
    foreach ($dias as $d):
    ?>
      <option value="<?= $d ?>" <?= $dia === $d ? 'selected' : '' ?>>
        <?= $d ?>
      </option>
    <?php endforeach; ?>
  </select>
</form>

<hr>

<?php foreach ($turnos as $turno): ?>
  <h3><?= $turno ?></h3>

  <?php foreach ($faixasPorTurno[$turno] ?? [] as $fx): ?>

    <?php
    // verifica se existe reserva ativa
    $stmt = $pdo->prepare("
      SELECT COUNT(*)
      FROM reservas
      WHERE laboratorio_id = :lab
        AND dia_semana = :dia
        AND turno = :turno
        AND horario_inicio = :inicio
        AND horario_fim = :fim
        AND status = 'ATIVA'
    ");
    $stmt->execute([
      'lab'    => $labId,
      'dia'    => $dia,
      'turno'  => $turno,
      'inicio' => $fx['inicio'],
      'fim'    => $fx['fim'],
    ]);
    $ocupado = $stmt->fetchColumn() > 0;
    ?>

    <div style="padding:6px 0;">
      <?= substr($fx['inicio'],0,5) ?> - <?= substr($fx['fim'],0,5) ?>
      |
      <?= $ocupado ? '🔴 Ocupado' : '🟢 Livre' ?>
    </div>

  <?php endforeach; ?>

<?php endforeach; ?>
