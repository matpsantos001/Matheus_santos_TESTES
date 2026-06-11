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
                Formulário de Alteração de Dados de Matrícula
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

            <h2 class="text-center mb-4">
                Atualizar Dados da Matrícula
            </h2>

            <form method="POST" action="atualizaMatricula.php">

                <input type="hidden" name="ID" value="<?=$ID?>">

                <div class="row">

                    <div class="col-md-3 mb-3">

                        <label class="form-label fw-bold">
                            Nível
                        </label>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="nivel"
                                   value="Integrado"
                                   <?=($nivel == 'Integrado') ? 'checked' : '';?>>

                            <label class="form-check-label">
                                Integrado
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="nivel"
                                   value="Sub-Seq"
                                   <?=($nivel == 'Sub-Seq') ? 'checked' : '';?>>

                            <label class="form-check-label">
                                Sub-Seq
                            </label>
                        </div>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label fw-bold">
                            Turno
                        </label>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="turno"
                                   value="Manha"
                                   <?=($turno == 'Manha') ? 'checked' : '';?>>

                            <label class="form-check-label">
                                Manhã
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="turno"
                                   value="Tarde"
                                   <?=($turno == 'Tarde') ? 'checked' : '';?>>

                            <label class="form-check-label">
                                Tarde
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="turno"
                                   value="Noite"
                                   <?=($turno == 'Noite') ? 'checked' : '';?>>

                            <label class="form-check-label">
                                Noite
                            </label>
                        </div>

                    </div>

                    <div class="col-md-2 mb-3">

                        <label class="form-label fw-bold">
                            Série
                        </label>

                        <select class="form-select" name="serie">
                            <option></option>
                            <option <?=($serie == '1°') ? 'selected' : '';?>>1°</option>
                            <option <?=($serie == '2°') ? 'selected' : '';?>>2°</option>
                            <option <?=($serie == '3°') ? 'selected' : '';?>>3°</option>
                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label fw-bold">
                            Curso Extra Curricular
                        </label>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="cursoExtra"
                                   value="Musica"
                                   <?=($cursoExtra == 'Musica') ? 'checked' : '';?>>

                            <label class="form-check-label">
                                Música
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="cursoExtra"
                                   value="Judo"
                                   <?=($cursoExtra == 'Judo') ? 'checked' : '';?>>

                            <label class="form-check-label">
                                Judô
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="cursoExtra"
                                   value="Balet"
                                   <?=($cursoExtra == 'Balet') ? 'checked' : '';?>>

                            <label class="form-check-label">
                                Ballet
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="cursoExtra"
                                   value="Pintura"
                                   <?=($cursoExtra == 'Pintura') ? 'checked' : '';?>>

                            <label class="form-check-label">
                                Pintura
                            </label>
                        </div>

                    </div>

                </div>

                <div class="d-flex justify-content-center gap-2 mt-3">

                    <input type="submit"
                           value="Atualizar Dados"
                           class="btn btn-outline-success btn-lg">

                    <input type="reset"
                           value="Limpar Dados"
                           class="btn btn-outline-danger btn-lg">

                </div>

            </form>

        </div>

        <hr class="mt-4">

        <div class="d-flex flex-wrap justify-content-center gap-2">

            <form method="POST" action="listarMatricula.php">
                <button type="submit" class="btn btn-outline-primary">
                    Listar Matrículas
                </button>
            </form>

            <form method="POST" action="procurarMatricula.php">
                <button type="submit" class="btn btn-outline-warning">
                    Consultar Matrícula
                </button>
            </form>

            <form method="POST" action="atualizarMatricula.php">
                <button type="submit" class="btn btn-outline-info">
                    Atualizar Dados
                </button>
            </form>

            <form method="POST" action="apagarMatricula.php">
                <button type="submit" class="btn btn-outline-danger">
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