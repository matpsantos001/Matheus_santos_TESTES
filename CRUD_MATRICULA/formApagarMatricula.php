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
                Apagar a Matrícula
            </h4>
        </div>

        <hr class="border border-dark">

        <?php

        $ID = "";
        $nivel = "";
        $turno = "";
        $serie = "";
        $cursoExtra = "";

        if (empty($_POST["ID"])) {

            echo '
            <div class="alert alert-danger text-center">
                Por favor preencher o campo ID.
            </div>';

        } else {

            $ID = $_POST["ID"];

            $conexao = new mysqli(
                "127.0.0.1",
                "root",
                "",
                "sistemaescola"
            );

            if ($conexao->connect_errno) {

                echo '
                <div class="alert alert-danger text-center">
                    Ocorreu um erro na conexão com o banco de dados.
                </div>';

                exit;
            }

            $conexao->set_charset("utf8");

            $sql = "SELECT * FROM matricula WHERE id='$ID'";
            $result = $conexao->query($sql);

            if ($result) {

                if ($result->num_rows > 0) {

                    while ($linha = $result->fetch_assoc()) {

                        $ID = $linha["id"];
                        $nivel = $linha["nivel"];
                        $turno = $linha["turno"];
                        $serie = $linha["serie"];
                        $cursoExtra = $linha["cursoExtra"];
                    }

                } else {

                    echo '
                    <div class="alert alert-warning text-center">
                        ID não encontrado.
                    </div>';
                }

            } else {

                echo '
                <div class="alert alert-danger text-center">
                    Erro: ' . $conexao->error . '
                </div>';
            }

            $conexao->close();
        }

        ?>

        <div class="card shadow p-4">

            <h2 class="text-center text-danger mb-4">
                Confirmar Exclusão
            </h2>

            <form method="POST" action="apagaMatricula.php">

                <input type="hidden" name="ID" value="<?=$ID?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            ID da Matrícula
                        </label>

                        <input type="text"
                               class="form-control"
                               value="<?=$ID?>"
                               disabled>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Nível
                        </label>

                        <input type="text"
                               class="form-control"
                               value="<?=$nivel?>"
                               disabled>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Turno
                        </label>

                        <input type="text"
                               class="form-control"
                               value="<?=$turno?>"
                               disabled>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Série
                        </label>

                        <input type="text"
                               class="form-control"
                               value="<?=$serie?>"
                               disabled>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">
                            Curso Extra Curricular
                        </label>

                        <input type="text"
                               class="form-control"
                               value="<?=$cursoExtra?>"
                               disabled>
                    </div>

                </div>

                <div class="alert alert-danger text-center mt-3">
                    <strong>Tem certeza que deseja excluir esta matrícula?</strong>
                </div>

                <div class="d-flex justify-content-center">

                    <input type="submit"
                           value="EXCLUIR MATRÍCULA"
                           class="btn btn-danger btn-lg">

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

            <form method="POST" action="atualizarMatricula.php">
                <button type="submit"
                        class="btn btn-outline-info">
                    Atualizar Dados
                </button>
            </form>

            <form method="POST" action="procurarMatricula.php">
                <button type="submit"
                        class="btn btn-outline-warning">
                    Consultar Matrícula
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