<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Matrícula</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-3">

        <div class="text-center">
            <h1 class="text-primary">
                U.C Testes de Sistemas - SENAI SC
            </h1>

            <h4 class="text-success mt-1">
                Alteração de Dados do Cadastro de Matrícula
            </h4>
        </div>

        <hr class="border border-dark">

        <div class="card shadow p-4">

            <h2 class="text-center mb-3">
                Atualização de Dados
            </h2>

            <?php

            if (
                isset($_POST["ID"]) &&
                isset($_POST["nivel"]) &&
                isset($_POST["turno"]) &&
                isset($_POST["serie"]) &&
                isset($_POST["cursoExtra"]) &&
                $_POST["ID"] != '' &&
                $_POST["nivel"] != '' &&
                $_POST["turno"] != '' &&
                $_POST["serie"] != '' &&
                $_POST["cursoExtra"] != ''
            ) {

                $ID = $_POST["ID"];
                $nivel = $_POST["nivel"];
                $turno = $_POST["turno"];
                $serie = $_POST["serie"];
                $cursoExtra = $_POST["cursoExtra"];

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

                    $sql = "UPDATE matricula
                            SET nivel='$nivel',
                                turno='$turno',
                                serie='$serie',
                                cursoExtra='$cursoExtra'
                            WHERE id='$ID'";

                    if ($conexao->query($sql) === TRUE) {
                        $sucesso = "Dados alterados com sucesso!";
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

            <form method="POST" action="apagarMatricula.php">
                <button type="submit"
                        class="btn btn-outline-danger">
                    Excluir Dados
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