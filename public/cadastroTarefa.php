<?php

 include '../config/db.php';

 session_start();

$register_msg = "";
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['register'])){
    $new_user = $_POST['new_username'] ?? "";
    $new_email = $_POST['new_email'] ?? "";
    if($new_user && $new_email){
        $stmt = $mysqli -> prepare("INSERT INTO usuario (nome_usuario, email_usuario) VALUES (?,?,?)");
        $stmt -> bind_param("sss", $new_user, $new_pass,$new_func);
        
        if($stmt->execute()) {
            $register_msg = "Usuário cadastrado com sucesso!";
        }else{
            $register_msg = "Erro ao cadastrar novo usuário.";
        };

        $stmt->close();
    }else{
        $register = "Preencha todos os campos.";
    };
};



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
</head>
<body>
    
    <form method="post">
        <h2>Bem-vindo, <?= $_SESSION[""] ?>!</h2>
        <h3>Cadastrar Nova Tarefa</h3>
        <?php if($register_msg):  ?> <p> <?= $register_msg ?> </p> <?php endif; ?>
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="text" name="descrição" placeholder="Descrição" required>
        <input type="text" name="setor" placeholder="Setor" required>
        <select name="status">
            <option value="a fazer">A fazer</option>
            <option value="fazendo">Fazendo</option>
            <option value="feito">Feito</option>
        </select>
        <select name="prioridade">
            <option value="baixa">Baixa</option>
            <option value="media">Média</option>
            <option value="alta">Alta</option>
        </select>
        <button type="submit" name="register" value="1"> Cadastrar</button>
    </form>
    <p><a href="index.php">Voltar</a></p>
    
</body>
</html>