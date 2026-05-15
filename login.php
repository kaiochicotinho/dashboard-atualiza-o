<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Font Awesome (logo SVG) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="logar-login.css">
</head>
<body>

<div class="container">

    <div class="login-box">
        <h1>
            <i class="fa-solid fa-user"></i> Login
        </h1>

        <!-- mensagem de erro -->
        <?php if(isset($_GET['erro'])) { ?>
    <div class="erro-box">
        Usuário ou senha incorretos!
    </div>
<?php } ?>

        <form action="valida_login.php" method="POST">
            <input type="text" name="nome" placeholder="nome" required>
            <input type="password" name="senha" placeholder="senha" required>

            <button type="submit">Entrar</button>
        </form>
    </div>
</div>

</body>
</html>