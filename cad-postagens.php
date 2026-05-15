<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Postagens</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dash.css">
</head>

<body class="pagina-cadastro">

<div class="dashboard-container">

    <?php include 'menu.php'; ?>

    <main>
        <div class="form-wrapper">
            <h1>Cadastro de Postagens</h1>

            <div class="header-contente">
                <p>Visualize e gerencie as postagens do blog.</p>
            </div>

            <form>
                <div class="form-group">
                    <label for="nome">Nome da postagem...</label>
                    <input type="text" id="nome" name="nome" placeholder="postagem...">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-salvar">
                        💾 Finalizar e salvar
                    </button>

                    <a href="postagens.php" class="btn-cancelar">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

</div>

<?php include 'footer.php'; ?>

</body>
</html>