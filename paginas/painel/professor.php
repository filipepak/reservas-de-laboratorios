<?php
exigir_login();
?>

<h2><?= saudacao() ?>, <?= htmlspecialchars(usuario()['nome']) ?> 👋</h2>
<p>Bem-vindo ao painel do professor.</p>

<ul>
    <li><a href="<?= url('laboratorios/listar') ?>">🧪 Ver horários dos laboratórios</a></li>
    <li><a href="<?= url('reservas/minhas') ?>">📌 Minhas reservas</a></li>
    <li><a href="<?= url('chamados/abrir') ?>">🛠️ Reportar problema</a></li>
</ul>

<p><a href="<?= url('sair') ?>">🚪 Sair</a></p>
