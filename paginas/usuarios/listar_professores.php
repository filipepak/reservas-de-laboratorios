<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/funcoes/permissoes.php");
carregar("app/config/conexao.php");

exigir_login();
exigir_perfil(['admin','tecnico']);

$busca = trim($_GET['q'] ?? '');

$sql = "SELECT id, nome, email, siape, perfil, ativo
        FROM usuarios
        WHERE perfil='professor'";

$params = [];

if ($busca !== '') {
  $sql .= " AND (nome LIKE ? OR siape LIKE ? OR email LIKE ?)";
  $like = "%$busca%";
  $params = [$like, $like, $like];
}

$sql .= " ORDER BY nome ASC LIMIT 50";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$lista = $stmt->fetchAll();
?>
<h2>Professores</h2>

<form method="GET" action="<?= url('usuarios/listar_professores') ?>">
  <input type="hidden" name="r" value="usuarios/listar_professores">
  <input name="q" placeholder="Buscar por nome, SIAPE ou e-mail" value="<?= htmlspecialchars($busca) ?>">
  <button>Buscar</button>
</form>

<br>

<table border="1" cellpadding="6">
  <tr>
    <th>Nome</th><th>E-mail</th><th>SIAPE</th><th>Ativo</th>
  </tr>
  <?php foreach ($lista as $p): ?>
    <tr>
      <td><?= htmlspecialchars($p['nome']) ?></td>
      <td><?= htmlspecialchars($p['email']) ?></td>
      <td><?= htmlspecialchars($p['siape'] ?? '-') ?></td>
      <td><?= htmlspecialchars($p['ativo']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<p><a href="<?= url('painel') ?>">Voltar</a></p>
