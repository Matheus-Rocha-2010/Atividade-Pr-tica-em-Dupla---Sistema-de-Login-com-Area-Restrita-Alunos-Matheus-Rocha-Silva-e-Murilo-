
<?php
session_start();

if(!isset($_SESSION['nome'])){
    header("Location: index.php");
    exit();
}

if(time() - $_SESSION['tempo'] > 180){

    session_destroy();

    header("Location: index.php");
    exit();
}
?>

