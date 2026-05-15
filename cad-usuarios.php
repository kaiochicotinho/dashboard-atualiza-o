<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Usuários</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dash.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="pagina-cadastro">

<div class="dashboard-container">
    <?php include 'menu.php'; ?>

    <main>
        <div class="form-wrapper">
            <h1>Cadastro de Usuários</h1>

            <div class="header-contente">
                <p>Preencha os campos abaixo para criar um novo usuário no sistema.</p>
            </div>

            <form>
                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" placeholder="Nome completo">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="nome@empresa.com">
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha">
                </div>

                <div class="form-group">
                    <label for="nivel">Nível</label>
                    <select id="nivel" name="nivel">
                        <option value="1">Usuário</option>
                        <option value="2">Administrador</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-salvar">
                        💾 Finalizar e salvar
                    </button>

                    <a href="usuarios.php" class="btn-cancelar">Cancelar</a>
                </div>
            </form>
        </div>
    </main>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
        