<?php
admin_ou_tecnico();
?>

<h2><?= saudacao() ?>, <?= htmlspecialchars(usuario()['nome']) ?> 👋</h2>
<p>Bem-vindo ao painel do técnico.</p>

<ul>
    <li><a href="<?= url('chamados/listar') ?>">🛠️ Chamados</a></li>
    <li><a href="<?= url('laboratorios/listar') ?>">🧪 Ver laboratórios</a></li>
    <li><a href="<?= url('laboratorios/turnos') ?>">🕒 Turnos / horários</a></li>
    <li><a href="<?= url('reservas/minhas') ?>">📌 Minhas reservas</a></li>
</ul>

<p><a href="<?= url('sair') ?>">🚪 Sair</a></p>
