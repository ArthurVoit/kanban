<?php

include '../config/db.php';

$sql = "SELECT * FROM usuario";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

    eco "<table border ='1'>
        <tr>
            <th> ID </th>
            <th> Nome </th>
            <th> Email </th>
         ";

    while ($row = $result->fetch_assoc()) {

        echo "<tr>
                <td> {$row['id_usuario']} </td>
                <td> {$row['nome_usuario']} </td>
                <td> {$row['email_usuario']} </td>
                <td> 
                    <a href='update.php?id={$row['id_usuario']}'>Editar<a>
                    <a href='delete.php?id={$row['id_usuario']}'>Excluir<a>
                
                </td>
              </tr>   
        ";
    }
    echo "</table>";
} else {
    echo "Nenhum registro encontrado.";
}

$conn -> close();

echo "<a href='create.php'>Inserir novo Registro</a>";