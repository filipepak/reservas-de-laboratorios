<?php
carregar("app/funcoes/autenticacao.php");
carregar("app/funcoes/permissoes.php");
admin_ou_tecnico();
?>
<h2>Cadastrar Laboratório</h2>

<?php if (!empty($_SESSION['msg'])): ?>
  <p><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></p>
<?php endif; ?>

<form method="POST" action="<?= url('laboratorios/cadastrar_post') ?>">
  <label>Nome</label><br>
  <input name="nome" required><br><br>

  <label>Capacidade</label><br>
  <input name="capacidade" type="number" min="1" required><br><br>

  <label>Computadores</label><br>
  <input name="computadores" type="number" min="0" required><br><br>

  <label>Internet</label><br>
  <select name="internet_status">
    <option value="ok">OK</option>
    <option value="instavel">Instável</option>
    <option value="fora">Fora</option>
  </select><br><br>

  <label>Ar-condicionado</label><br>
  <select name="ar_condicionado">
    <option value="ok">OK</option>
    <option value="defeito">Com defeito</option>
  </select><br><br>

  <label>Status do laboratório</label><br>
  <select name="status">
    <option value="ativo">Ativo</option>
    <option value="manutencao">Manutenção</option>
  </select><br><br>

  <label>Observações</label><br>
  <textarea name="observacoes" rows="3" placeholder="Ex: Sem projetor, precisa de extensão..."></textarea><br><br>

  <button type="submit">Salvar</button>
</form>

<p><a href="<?= url('laboratorios/listar') ?>">Voltar</a></p>
