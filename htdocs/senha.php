<?php
require 'conecta.php';

if (!isset($_SESSION['email_usuario'])) {
    header('Location: index.php');
    exit;
}

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_usuario = $_SESSION['email_usuario'];
    $nova_senha = $_POST['nova_senha'] ?? '';

    if ($nova_senha === '') {
        $mensagem = 'Informe a nova senha.';
    } else {
        $nova_senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            'UPDATE usuarios SET senha = :nova_senha WHERE email = :email_usuario'
        );
        $stmt->bindParam(':nova_senha', $nova_senha_hash, PDO::PARAM_STR);
        $stmt->bindParam(':email_usuario', $email_usuario, PDO::PARAM_STR);
        $stmt->execute();

        $mensagem = 'Senha alterada com sucesso!';
    }
}

require 'topo.php';
?>
<h1>Alterar senha</h1>
<p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
<form method="post">
    <label>Nova senha <input type="password" name="nova_senha" required></label>
    <button type="submit">Alterar</button>
</form>
<p><a href="inicio.php">Voltar</a></p>
<?php require 'rodape.php'; ?>
