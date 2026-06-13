<?php session_start();
$emailCorreto = "admin@gmail.com";
$senhaCorreta = "123456";
$email = $_POST['email'];
$senha = $_POST['senha'];
if ($email == $emailCorreto && $senha == $senhaCorreta) {
    $_SESSION['nome'] = "Matheus Rocha e Murilo Chaga";
    $_SESSION['dataLogin'] = date("d/m/Y H:i:s");
    $_SESSION['tempo'] = time();
    header("Location: home.php");
    exit();
} else {
    header("Location: index.php?erro=1");
    exit();
}
