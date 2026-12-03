<?php
require 'conecta.php';

if (!isset($_SESSION['email_usuario'])) {
    header('Location: index.php');
    exit;
}

require 'topo.php';
?>
<h1>Página inicial</h1>
<p>Bem-vindo(a), <?= htmlspecialchars($_SESSION['email_usuario']) ?>!</p>
<p><a href="senha.php">Alterar senha</a></p>
<p><a href="excluir_conta.php">Excluir conta</a></p>
<p><a href="sair.php">Sair</a></p>
<?php require 'rodape.php'; ?>
