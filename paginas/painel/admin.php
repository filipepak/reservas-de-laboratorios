<?php
so_admin();
?>

<h2><?= saudacao() ?>, <?= htmlspecialchars(usuario()['nome']) ?> 👋</h2>
<p>Bem-vindo ao painel do administrador.</p>

<ul>
    <li><a href="<?= url('usuarios/listar_professores') ?>">👤 Gerenciar professores</a></li>
    <li><a href="<?= url('laboratorios/listar') ?>">🧪 Ver laboratórios</a></li>
    <li><a href="<?= url('laboratorios/turnos') ?>">🕒 Turnos / horários</a></li>
    <li><a href="<?= url('chamados/listar') ?>">🛠️ Chamados</a></li>
</ul>

<p><a href="<?= url('sair') ?>">🚪 Sair</a></p>
