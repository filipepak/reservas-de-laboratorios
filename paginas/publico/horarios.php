<?php
$pdo = carregar("app/config/conexao.php");

$stmt = $pdo->query("
  SELECT id, nome, status
  FROM laboratorios
  WHERE status <> 'manutencao'
  ORDER BY nome
");
$labs = $stmt->fetchAll();
?>

<h2>Horários dos Laboratórios (Público)</h2>

<?php if (!$labs): ?>
  <p>Nenhum laboratório cadastrado.</p>
<?php else: ?>
  <ul>
    <?php foreach ($labs as $lab): ?>
      <li>
        <a href="index.php?r=publico/grade&lab=<?= (int)$lab['id'] ?>">
          <?= htmlspecialchars($lab['nome']) ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
