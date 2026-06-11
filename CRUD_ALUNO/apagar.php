<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apagar Aluno</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-1">

        <div class="text-center">

            <h1 class="text-primary">
                U.C Testes de Sistemas - SENAI SC
            </h1>

            <h4 class="text-danger mt-1">
                Apagar Dados do Aluno
            </h4>

        </div>

        <hr class="border border-dark">

        <div class="card shadow p-1 mt-1">

            <h2 class="text-center mb-1">
                Apagar Aluno
            </h2>

            <form method="POST" action="formApagar.php">

                <div class="mb-1">

                    <label class="form-label">
                        ID do Aluno(a)
                    </label>

                    <input type="text"
                           class="form-control"
                           name="ID"
                           maxlength="6"
                           placeholder="Digite o ID do aluno">

                </div>

                <div class="d-flex justify-content-center gap-2 mt-1">

                    <input type="submit"
                           value="Procurar"
                           class="btn btn-outline-danger btn-lg">

                    <input type="reset"
                           value="Limpar Dados"
                           class="btn btn-outline-secondary btn-lg">

                </div>

            </form>

        </div>

        <hr class="mt-1">

        <div class="d-flex flex-wrap justify-content-center gap-2">

            <form method="POST" action="formAluno.php">

                <button type="submit"
                        class="btn btn-outline-success">
                    Registrar Novo Aluno
                </button>

            </form>

            <form method="POST" action="listar.php">

                <button type="submit"
                        class="btn btn-outline-primary">
                    Listar Alunos
                </button>

            </form>

            <form method="POST" action="procurar.php">

                <button type="submit"
                        class="btn btn-outline-warning">
                    Consultar Aluno
                </button>

            </form>

            <form method="POST" action="atualizar.php">

                <button type="submit"
                        class="btn btn-outline-info">
                    Atualizar Dados do Aluno
                </button>

            </form>

        </div>

        <div class="text-center mt-1">

            <a href="index.php" class="btn btn-link">
                Home
            </a>

            <a href="../CRUD_MATRICULA/formMatricula.php"
               class="btn btn-link">
                Matrícula
            </a>

        </div>

        <hr>

        <p class="text-center text-muted">
            Prof. Sergio Silveira
        </p>

    </div>

</body>

</html>