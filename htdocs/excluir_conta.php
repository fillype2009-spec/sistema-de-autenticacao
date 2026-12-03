<?php
require 'conecta.php';

if (!isset($_SESSION['email_usuario'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_usuario = $_SESSION['email_usuario'];

    $stmt = $conn->prepare('DELETE FROM usuarios WHERE email = :email_usuario');
    $stmt->bindParam(':email_usuario', $email_usuario, PDO::PARAM_STR);
    $stmt->execute();

    session_destroy();
    header('Location: index.php');
    exit;
}

require 'topo.php';
?>
<h1>Excluir conta</h1>
<p>Tem certeza? Essa ação não pode ser desfeita.</p>
<form method="post">
    <button type="submit" class="perigo">Excluir minha conta</button>
</form>
<p><a href="inicio.php">Cancelar</a></p>
<?php require 'rodape.php'; ?>
