<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/funcoes/permissoes.php");
carregar("app/config/conexao.php");
exigir_login();

$labId = (int)($_GET['id'] ?? 0);

$labStmt = $pdo->prepare("SELECT * FROM laboratorios WHERE id=?");
$labStmt->execute([$labId]);
$lab = $labStmt->fetch();
if (!$lab) die("Laboratório não encontrado.");

// turnos ativos
$tStmt = $pdo->prepare("SELECT turno FROM laboratorio_turnos WHERE laboratorio_id=? AND ativo='sim' ORDER BY FIELD(turno,'MANHA','TARDE','NOITE')");
$tStmt->execute([$labId]);
$turnosAtivos = array_column($tStmt->fetchAll(), 'turno');

$dias = ["SEGUNDA","TERCA","QUARTA","QUINTA","SEXTA"];

// slots por turno (você pode ajustar depois)
$slotsPorTurno = [
  "MANHA" => [
    ["07:30","08:20"],
    ["08:20","09:10"],
    ["09:10","10:00"],
    ["10:20","11:10"],
    ["11:10","12:00"],
    ["12:00","12:50"],
  ],
  "TARDE" => [
    ["13:20","14:10"],
    ["14:10","15:00"],
    ["15:10","16:00"],
    ["16:00","16:50"],
    ["17:00","17:50"],
  ],
  "NOITE" => [
    ["18:10","19:00"],
    ["19:00","19:50"],
    ["20:00","20:50"],
    ["20:50","21:40"],
  ],
];

// função de mapa de reservas do turno
function carregarReservasTurno(PDO $pdo, int $labId, string $turno): array {
  $stmt = $pdo->prepare("
    SELECT r.*, u.nome AS professor_nome
    FROM reservas r
    JOIN usuarios u ON u.id = r.professor_id
    WHERE r.laboratorio_id = ?
      AND r.turno = ?
      AND r.status = 'ATIVA'
  ");
  $stmt->execute([$labId, $turno]);
  $rows = $stmt->fetchAll();

  $map = [];
  foreach ($rows as $r) {
    $key = $r['dia_semana'] . '|' . $r['horario_inicio'];
    $map[$key] = $r;
  }
  return $map;
}

$perfil = $_SESSION['perfil'] ?? '';
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Grade - <?= htmlspecialchars($lab['nome']) ?></title>
</head>
<body>

<h2>Grade do <?= htmlspecialchars($lab['nome']) ?></h2>

<p>
  Capacidade: <?= (int)$lab['capacidade'] ?> |
  Computadores: <?= (int)$lab['computadores'] ?> |
  Internet: <?= htmlspecialchars($lab['internet_status']) ?> |
  Ar: <?= htmlspecialchars($lab['ar_condicionado']) ?> |
  Status: <?= htmlspecialchars($lab['status']) ?>
</p>

<?php if ($lab['observacoes']): ?>
  <p><b>Observações:</b> <?= nl2br(htmlspecialchars($lab['observacoes'])) ?></p>
<?php endif; ?>

<?php if (empty($turnosAtivos)): ?>
  <p><b>Nenhum turno ativo.</b> Peça para o admin/técnico configurar os turnos.</p>
  <p><a href="<?= url('laboratorios/listar') ?>">Voltar</a></p>
  </body></html>
  <?php exit; ?>
<?php endif; ?>

<?php foreach ($turnosAtivos as $turno): ?>
  <?php
    $slots = $slotsPorTurno[$turno] ?? [];
    $reservasMap = carregarReservasTurno($pdo, $labId, $turno);
  ?>

  <h3>Turno: <?= htmlspecialchars($turno) ?></h3>

  <table border="1" cellpadding="6">
    <tr>
      <th>Horário</th>
      <?php foreach ($dias as $d): ?>
        <th><?= htmlspecialchars($d) ?></th>
      <?php endforeach; ?>
    </tr>

    <?php foreach ($slots as $s): ?>
      <tr>
        <td><b><?= $s[0] ?> - <?= $s[1] ?></b></td>

        <?php foreach ($dias as $d): ?>
          <?php
            $key = $d . '|' . $s[0];
            $res = $reservasMap[$key] ?? null;
          ?>
          <td>
            <?php if (!$res): ?>
              <a href="<?= url('reservas/novo') ?>&lab=<?= $labId ?>&turno=<?= $turno ?>&dia=<?= $d ?>&ini=<?= $s[0] ?>&fim=<?= $s[1] ?>">
                Reservar
              </a>
            <?php else: ?>
              <div>
                <b><?= htmlspecialchars($res['disciplina']) ?></b><br>
                Prof: <?= htmlspecialchars($res['professor_nome']) ?><br>
                <small><?= htmlspecialchars($res['horario_inicio']) ?> - <?= htmlspecialchars($res['horario_fim']) ?></small>
              </div>

              <div style="margin-top:6px;">
                <a href="<?= url('reservas/ver') ?>&id=<?= (int)$res['id'] ?>">Detalhes</a>

                <?php if (pode_mexer_reserva((int)$res['professor_id'])): ?>
                  | <a href="<?= url('reservas/editar') ?>&id=<?= (int)$res['id'] ?>">Editar</a>
                  | <a href="<?= url('reservas/cancelar') ?>&id=<?= (int)$res['id'] ?>" onclick="return confirm('Cancelar esta reserva?')">Cancelar</a>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </td>
        <?php endforeach; ?>
      </tr>
    <?php endforeach; ?>
  </table>

  <br>
<?php endforeach; ?>

<p><a href="<?= url('laboratorios/listar') ?>">Voltar</a></p>

</body>
</html>
