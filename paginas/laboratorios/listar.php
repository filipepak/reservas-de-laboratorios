<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/config/conexao.php");
exigir_login();

$busca = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM laboratorios";
$params = [];

if ($busca !== '') {
  $sql .= " WHERE nome LIKE ?";
  $params[] = "%$busca%";
}

$sql .= " ORDER BY nome ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$labs = $stmt->fetchAll();

$perfil = $_SESSION['perfil'] ?? 'professor';
?>
<h2>Laboratórios</h2>

<form method="GET" action="<?= url('laboratorios/listar') ?>">
  <input type="hidden" name="r" value="laboratorios/listar">
  <input name="q" placeholder="Buscar laboratório" value="<?= htmlspecialchars($busca) ?>">
  <button>Buscar</button>
</form>

<?php if ($perfil === 'admin'): ?>
  <p><a href="<?= url('laboratorios/cadastrar') ?>">+ Cadastrar laboratório</a></p>
<?php endif; ?>

<table border="1" cellpadding="6">
  <tr>
    <th>Nome</th>
    <th>Capacidade</th>
    <th>Computadores</th>
    <th>Internet</th>
    <th>Ar</th>
    <th>Status</th>
    <th>Ações</th>
  </tr>

  <?php foreach ($labs as $lab): ?>
    <tr>
      <td><?= htmlspecialchars($lab['nome']) ?></td>
      <td><?= (int)$lab['capacidade'] ?></td>
      <td><?= (int)$lab['computadores'] ?></td>
      <td><?= htmlspecialchars($lab['internet_status']) ?></td>
      <td><?= htmlspecialchars($lab['ar_condicionado']) ?></td>
      <td><?= htmlspecialchars($lab['status']) ?></td>
      <td>
        <a href="<?= url('laboratorios/turnos') ?>&id=<?= (int)$lab['id'] ?>">Turnos</a>
        |
        <a href="<?= url('laboratorios/grade') ?>&id=<?= (int)$lab['id'] ?>">Ver grade</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<p><a href="<?= url('painel') ?>">Voltar</a></p>
