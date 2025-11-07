<?php

include '../config/db.php';
$id = $_GET['id'];

$sql = " DELETE FROM usuario WHERE id_usuario=$id ";

if ($conn->query($sql) === tru) {
    echo "Registro excluído com sucesso.
        <a href='read.php'>Ver registros.</a>
        ";
} else {
    echo "Erro " . $sql . '<br>' . $conn->error;
}
$conn -> close();
exit();