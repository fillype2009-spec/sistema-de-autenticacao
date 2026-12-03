<?php
require 'conecta.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_usuario = trim($_POST['email_usuario'] ?? '');
    $senha_usuario = $_POST['senha_usuario'] ?? '';

    if (!filter_var($email_usuario, FILTER_VALIDATE_EMAIL) || $senha_usuario === '') {
        $mensagem = 'Informe um e-mail válido e uma senha.';
    } else {
        try {
            $senha_hash = password_hash($senha_usuario, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                'INSERT INTO usuarios (email, senha) VALUES (:email_usuario, :senha_usuario)'
            );
            $stmt->bindParam(':email_usuario', $email_usuario, PDO::PARAM_STR);
            $stmt->bindParam(':senha_usuario', $senha_hash, PDO::PARAM_STR);
            $stmt->execute();

            $mensagem = 'Cadastro realizado! Faça o login.';
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $mensagem = 'Este e-mail já está cadastrado.';
        }
    }
}

require 'topo.php';
?>
<h1>Cadastro</h1>
<p class="mensagem"><?= htmlspecialchars($mensagem) ?></p>
<form method="post">
    <label>E-mail <input type="email" name="email_usuario" required></label>
    <label>Senha <input type="password" name="senha_usuario" required></label>
    <button type="submit">Cadastrar</button>
</form>
<p><a href="index.php">Voltar ao login</a></p>
<?php require 'rodape.php'; ?>
