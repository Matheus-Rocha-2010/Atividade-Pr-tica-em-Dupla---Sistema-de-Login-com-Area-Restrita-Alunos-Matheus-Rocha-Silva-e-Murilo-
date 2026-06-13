<?php
session_start();

if (isset($_SESSION['nome'])) {
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h1>Informações pessoais</h1>

        <form action="autentica.php" method="POST">

            <input type="email" name="email" placeholder="Digite seu e-mail" required>

            <input type="password" name="senha" placeholder="Digite sua senha" required>

            <button type="submit">Entrar</button>

        </form>

        <?php
        if (isset($_GET['erro'])) {
            echo "<p class='erro'>E-mail ou senha inválidos!</p>";
        }
        ?>
    </div>

</body>

</html>