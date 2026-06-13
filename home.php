
<?php


include("verifica.php");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Home</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Página Inicial</h1>

<p><strong>Usuário:</strong> <?php echo $_SESSION['nome']; ?></p>

<p><strong>Login realizado em:</strong>
<?php echo $_SESSION['dataLogin']; ?>
</p>

<nav>
<a href="home.php">Home</a>
<a href="perfil.php">Perfil</a>
<a href="contatos.php">Contatos</a>
<a href="logout.php">Sair</a>
</nav>

<h2>Bem-vindo!</h2>


</div>

</body>
</html>

