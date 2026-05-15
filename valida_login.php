<?php

$usuario = $_POST['nome'];
$senha = $_POST['senha'];

if($usuario == "kaio" && $senha == "kaio1979") {
    header("Location: index.php");
} else {
    header("Location: login.php?erro=1");
}

?>