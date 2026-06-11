<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Matrícula</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-3">

        <div class="text-center">
            <h1 class="text-primary">
                U.C Testes de Sistemas - SENAI SC
            </h1>

            <h4 class="text-danger mt-1">
                Exclusão de Cadastro de Matrícula
            </h4>
        </div>

        <hr class="border border-dark">

        <div class="card shadow p-4">

            <h2 class="text-center mb-3">
                Resultado da Exclusão
            </h2>

            <?php

            if (isset($_POST["ID"]) && $_POST["ID"] != '') {

                $ID = $_POST["ID"];

                $conexao = new mysqli(
                    "127.0.0.1",
                    "root",
                    "",
                    "sistemaescola"
                );

                if ($conexao->connect_errno) {

                    $erro = "Ocorreu um erro na conexão com o banco de dados.";

                } else {

                    $conexao->set_charset("utf8");

                    $sql = "DELETE FROM matricula WHERE id='$ID'";

                    if ($conexao->query($sql) === TRUE) {

                        $sucesso = "Matrícula excluída com sucesso!";

                    } else {

                        $erro = "Erro: " . $conexao->error;

                    }

                    $conexao->close();
                }

            } else {

                $erro = "Campo obrigatório não preenchido.";

            }

            if (isset($erro)) {

                echo '
                <div class="alert alert-danger text-center">
                    ' . $erro . '
                </div>';

            }

            if (isset($sucesso)) {

                echo '
                <div class="alert alert-success text-center">
                    ' . $sucesso . '
                </div>';

            }

            ?>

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