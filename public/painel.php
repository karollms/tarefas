<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: formLogin.php");
    exit;
}

require "../includes/functions.php";

$tarefas = lerDados("../dados/tarefas.json");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listagem de tarefas</title>
</head>
<body>
    <a href="formTarefa.php">Criar tarefa</a>
    <h2>Lista de Tarefas</h2>

    <ul>
        <?php foreach($tarefas as $t) {
            if ($t['email_usuario'] == $_SESSION['usuario']['email'])
             {
                ?>
                    <li>
                        <strong><?= $t['titulo']?> </strong>
                        <li>
                            <?= $t['descricao'] ?>
                        </li>
                    </li>
                <?php
            }
        }
        ?>
    </ul>
</body>
</html>