<?php
require 'conecta.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_usuario = trim($_POST['email_usuario'] ?? '');
    $senha_usuario = $_POST['senha_usuario'] ?? '';

    $stmt = $conn->prepare(
        'SELECT * FROM usuarios WHERE email = :email_usuario'
    );
    $stmt->bindParam(':email_usuario', $email_usuario, PDO::PARAM_STR);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha_usuario, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['email_usuario'] = $usuario['email'];
        header('Location: inicio.php');
        exit;
    }

    $mensagem = 'E-mail ou senha incorretos.';
}

require 'topo.php';
?>
<h1>Login</h1>
<p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
<form method="post">
    <label>E-mail <input type="text" name="email_usuario" required></label>
    <label>Senha <input type="password" name="senha_usuario" required></label>
    <button type="submit">Entrar</button>
</form>
<p><a href="cadastro.php">Criar uma conta</a></p>
<?php require 'rodape.php'; ?>
