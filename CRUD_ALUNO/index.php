<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container">

        <div class="mt-5">

            <h1 class="text-center ">
                U.C Testes de Sistemas - SENAI SC
            </h1>

            <h5 class="text-center mt-1">
                Formulário de Cadastro do Aluno
            </h5>

        </div>

        <hr>

        <div class="d-flex justify-content-center gap-2 mt-1">

            <form method="POST" action="formAluno.php">
                <button type="submit" class="btn btn-outline-success btn-lg">
                    Cadastrar Aluno
                </button>
            </form>

            <form method="POST" action="../CRUD_MATRICULA/formMatricula.php">
                <button type="submit" class="btn btn-outline-primary btn-lg">
                    Cadastrar Matrícula
                </button>
            </form>

        </div>

        <hr class="mt-2">

        <p class="text-center">
            Prof. Sergio Luiz da Silveira
        </p>

    </div>

</body>

</html>