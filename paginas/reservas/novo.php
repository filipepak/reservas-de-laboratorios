<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/funcoes/permissoes.php");
carregar("app/config/conexao.php");
exigir_login();

$labId = (int)($_GET['lab'] ?? 0);
$turno = $_GET['turno'] ?? '';
$dia   = $_GET['dia'] ?? '';
$ini   = $_GET['ini'] ?? '';
$fim   = $_GET['fim'] ?? '';

$lab = $pdo->prepare("SELECT * FROM laboratorios WHERE id=?");
$lab->execute([$labId]);
$lab = $lab->fetch();
if (!$lab) die("Laboratório inválido.");

if ($lab['status'] === 'manutencao') die("Laboratório em manutenção. Não é possível reservar.");

// valida turno ativo
$t = $pdo->prepare("SELECT ativo FROM laboratorio_turnos WHERE laboratorio_id=? AND turno=? LIMIT 1");
$t->execute([$labId, $turno]);
$row = $t->fetch();
if (!$row || $row['ativo'] !== 'sim') die("Turno não está ativo para este laboratório.");

$perfil = $_SESSION['perfil'] ?? 'professor';

// se for admin/tecnico, lista professores pra escolher
$professores = [];
if ($perfil === 'admin' || $perfil === 'tecnico') {
  $p = $pdo->query("SELECT id,nome,siape FROM usuarios WHERE perfil='professor' AND ativo='sim' ORDER BY nome ASC LIMIT 200");
  $professores = $p->fetchAll();
}
?>
<h2>Nova Reserva</h2>

<p><b>Lab:</b> <?= htmlspecialchars($lab['nome']) ?> |
<b>Dia:</b> <?= htmlspecialchars($dia) ?> |
<b>Turno:</b> <?= htmlspecialchars($turno) ?> |
<b>Horário:</b> <?= htmlspecialchars($ini) ?> - <?= htmlspecialchars($fim) ?></p>

<?php if (!empty($_SESSION['msg'])): ?>
  <p><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></p>
<?php endif; ?>

<form method="POST" action="<?= url('reservas/salvar') ?>">
  <input type="hidden" name="laboratorio_id" value="<?= $labId ?>">
  <input type="hidden" name="turno" value="<?= htmlspecialchars($turno) ?>">
  <input type="hidden" name="dia_semana" value="<?= htmlspecialchars($dia) ?>">
  <input type="hidden" name="horario_inicio" value="<?= htmlspecialchars($ini) ?>">
  <input type="hidden" name="horario_fim" value="<?= htmlspecialchars($fim) ?>">

  <label>Disciplina</label><br>
  <input name="disciplina" required placeholder="Ex: Algoritmos e Programação"><br><br>

  <?php if ($perfil === 'admin' || $perfil === 'tecnico'): ?>
    <label>Professor responsável</label><br>
    <select name="professor_id" required>
      <option value="">Selecione...</option>
      <?php foreach ($professores as $pr): ?>
        <option value="<?= (int)$pr['id'] ?>">
          <?= htmlspecialchars($pr['nome']) ?><?= $pr['siape'] ? " (SIAPE ".$pr['siape'].")" : "" ?>
        </option>
      <?php endforeach; ?>
    </select><br><br>
  <?php else: ?>
    <input type="hidden" name="professor_id" value="<?= (int)$_SESSION['usuario_id'] ?>">
  <?php endif; ?>

  <button type="submit">Salvar reserva</button>
</form>

<p><a href="<?= url('laboratorios/grade') ?>&id=<?= $labId ?>">Voltar</a></p>
