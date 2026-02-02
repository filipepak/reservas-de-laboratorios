<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/funcoes/permissoes.php");
carregar("app/config/conexao.php");

admin_ou_tecnico();

$id = (int)($_GET['id'] ?? 0);

$lab = $pdo->prepare("SELECT * FROM laboratorios WHERE id=?");
$lab->execute([$id]);
$lab = $lab->fetch();
if (!$lab) die("Laboratório não encontrado.");

$turnos = $pdo->prepare("SELECT * FROM laboratorio_turnos WHERE laboratorio_id=? ORDER BY turno");
$turnos->execute([$id]);
$turnos = $turnos->fetchAll();

$map = [];
foreach ($turnos as $t) $map[$t['turno']] = $t['ativo'];
?>
<h2>Turnos do <?= htmlspecialchars($lab['nome']) ?></h2>

<?php if (!empty($_SESSION['msg'])): ?>
  <p><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></p>
<?php endif; ?>

<form method="POST" action="<?= url('laboratorios/turnos_post') ?>">
  <input type="hidden" name="laboratorio_id" value="<?= $id ?>">

  <label><input type="checkbox" name="turnos[]" value="MANHA" <?= ($map['MANHA'] ?? 'nao')==='sim'?'checked':'' ?>> Manhã</label><br>
  <label><input type="checkbox" name="turnos[]" value="TARDE" <?= ($map['TARDE'] ?? 'nao')==='sim'?'checked':'' ?>> Tarde</label><br>
  <label><input type="checkbox" name="turnos[]" value="NOITE" <?= ($map['NOITE'] ?? 'nao')==='sim'?'checked':'' ?>> Noite</label><br><br>

  <button type="submit">Salvar turnos</button>
</form>

<p>
  <a href="<?= url('laboratorios/listar') ?>">Voltar</a> |
  <a href="<?= url('laboratorios/grade') ?>&id=<?= $id ?>">Ver grade</a>
</p>
