<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Matrícula</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-3">

        <div class="text-center">
            <h1 class="text-primary">
                U.C Testes de Sistemas - SENAI SC
            </h1>

            <h4 class="text-success mt-1">
                Dados da Matrícula
            </h4>
        </div>

        <hr class="border border-dark">

        <div class="card shadow p-4">

            <h2 class="text-center mb-4">
                Resultado da Consulta
            </h2>

            <?php

            if (empty($_POST["id"])) {

                echo '
                <div class="alert alert-danger text-center">
                    Por favor preencher o campo do ID.
                </div>';

            } else {

                $id = $_POST["id"];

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

                $sql = "SELECT id, nivel, turno, serie, cursoExtra
                        FROM matricula
                        WHERE id LIKE '%$id%'";

                $result = $conexao->query($sql);

                if ($result->num_rows > 0) {

                    echo '
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead class="table-primary">
                                <tr>
                                    <th>ID</th>
                                    <th>Nível</th>
                                    <th>Turno</th>
                                    <th>Série</th>
                                    <th>Curso Extra Curricular</th>
                                </tr>
                            </thead>
                            <tbody>';

                    while ($linha = $result->fetch_assoc()) {

                        echo '
                        <tr>
                            <td>' . $linha["id"] . '</td>
                            <td>' . $linha["nivel"] . '</td>
                            <td>' . $linha["turno"] . '</td>
                            <td>' . $linha["serie"] . '</td>
                            <td>' . $linha["cursoExtra"] . '</td>
                        </tr>';
                    }

                    echo '
                            </tbody>
                        </table>
                    </div>';

                } else {

                    echo '
                    <div class="alert alert-warning text-center">
                        Nenhuma matrícula encontrada.
                    </div>';
                }

                $conexao->close();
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

            <form method="POST" action="atualizarMatricula.php">
                <button type="submit"
                        class="btn btn-outline-info">
                    Atualizar Dados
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