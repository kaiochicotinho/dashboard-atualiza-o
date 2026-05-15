<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Categorias</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dash.css">
</head>

<body class="pagina-cadastro">

<div class="dashboard-container">

    <?php include 'menu.php'; ?>

    <main>
        <div class="form-wrapper">
            <h1>Cadastro de Categorias</h1>

            <div class="header-contente">
                <p>Preencha os campos abaixo para criar uma nova categoria.</p>
            </div>

            <form>
                <div class="form-group">
                    <label for="nome">Nome da categoria</label>
                    <input type="text" id="nome" name="nome" placeholder="categoria...">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-salvar">
                        💾 Finalizar e salvar
                    </button>

                    <a href="categorias.php" class="btn-cancelar">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

</div>

<?php include 'footer.php'; ?>

</body>
</html>