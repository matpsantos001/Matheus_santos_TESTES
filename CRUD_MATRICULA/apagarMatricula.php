<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apagar Matrícula</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-3">

        <div class="text-center">
            <h1 class="text-primary">
                U.C Testes de Sistemas - SENAI SC
            </h1>

            <h4 class="text-danger mt-1">
                Apagar Dados de Matrícula
            </h4>
        </div>

        <hr class="border border-dark">

        <div class="card shadow p-4">

            <h2 class="text-center text-danger mb-4">
                Apagar Matrícula
            </h2>

            <form method="POST" action="formApagarMatricula.php">

                <div class="mb-3">
                    <label class="form-label fw-bold">
                        ID da Matrícula
                    </label>

                    <input type="text"
                           name="ID"
                           maxlength="6"
                           class="form-control"
                           placeholder="Digite o ID da matrícula">
                </div>

                <div class="d-flex justify-content-center gap-2 mt-3">

                    <input type="submit"
                           value="Procurar"
                           class="btn btn-outline-danger btn-lg">

                    <input type="reset"
                           value="Limpar Dados"
                           class="btn btn-outline-secondary btn-lg">

                </div>

            </form>

        </div>

        <hr class="mt-4">

        <div class="d-flex flex-wrap justify-content-center gap-2">

            <form method="POST" action="formMatricula.php">
                <button type="submit"
                        class="btn btn-outline-success">
                    Registrar Nova Matrícula
                </button>
            </form>

            <form method="POST" action="listarMatricula.php">
                <button type="submit"
                        class="btn btn-outline-primary">
                    Listar Matrículas
                </button>
            </form>

            <form method="POST" action="procurarMatricula.php">
                <button type="submit"
                        class="btn btn-outline-warning">
                    Consultar Matrícula
                </button>
            </form>

            <form method="POST" action="atualizarMatricula.php">
                <button type="submit"
                        class="btn btn-outline-info">
                    Atualizar Dados
                </button>
            </form>

        </div>

        <div class="text-center mt-3">

            <a href="../CRUD_ALUNO/index.php" class="btn btn-link">
                Home
            </a>

            <a href="formMatricula.php" class="btn btn-link">
                Matrícula
            </a>

        </div>

        <hr>

        <p class="text-center text-muted">
            Prof. Sergio Luiz da Silveira
        </p>

    </div>

</body>

</html> 