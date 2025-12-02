<?php
session_start();

require "../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $email = limparDados($_POST['email']);
    $senha = limparDados($_POST['senha']);

    if (!isset($email) || !isset($senha) || empty($email) || empty($senha)) {
        $_SESSION['erro_login'] = "Preencha todos os campos.";
        header("Location: ../public/formLogin.php");
        exit;
    }

    $nomeArquivo = "../dados/usuarios.json";
    $usuarios = lerDados($nomeArquivo);

    foreach($usuarios as $u) {
        if ($u['email'] == $email && password_verify($senha, $u['senha'])) {
            $_SESSION['usuario'] = [
                "nome" => $u['nome'],
                "email" => $u['email']
            ];
            header("Location: ../index.php");
            exit;
        }
    }

} else {
    $_SESSION['form_invalido'] = "Formulário inválidp, recarregue a página.";
    header("Location: ../public/formLogin.php");
    exit;
}