<?php

    include '../config/db.php';

session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_digitado = $_POST['usuario'];
    $email_digitado = $_POST['email'];

    if ($usuario_digitado === 'admin' && $email_digitado === 'abcd@') {

        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $usuario_digitado; 

        header("Location: cadastroTarefa.php");
        exit();
    } else {

        $erro = "Usuário ou senha inválidos.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Usuario</title>
</head>
<body>
     <h2>Login</h2>
    <?php if (isset($erro)) { echo "<p style='color:red;'>$erro</p>"; } ?>
    <form method="post" action="cadastroTarefa.php">
        Usuário: <input type="text" name="usuario" required><br>
        Email: <input type="email" name="email" required><br>
        <input type="submit" value="Entrar">
    </form>
    <p>Ainda não tem uma conta? <a href="cadastroUsuario.php">Cadastre-se</a></p>
</body>
</html>