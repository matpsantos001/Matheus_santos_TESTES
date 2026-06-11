<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário Matrícula</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-3">

        <div class="text-center">
            <h1 class="text-primary">
                U.C Testes de Sistemas - SENAI SC
            </h1>
            <h4 class="text-success mt-1">
                Formulário de Cadastro de Matrícula
            </h4>
        </div>

 <hr class="border border-dark">

    <div class="card shadow p-4">
        <h2 class="text-center mb-1">
                Dados da Matrícula
        </h2>

        <form method="POST" action="cadastroMatricula.php">
            <div class="row">

             <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">
                 Nível
                </label>

            <div class="form-check">
                <input class="form-check-input"
                    type="radio"
                    name="nivel"
                    value="Integrado">

                <label class="form-check-label">
                                Integrado
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="nivel"
                                   value="Sub-Seq">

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
                                   value="Manha">

                            <label class="form-check-label">
                                Manhã
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="turno"
                                   value="Tarde">

                            <label class="form-check-label">
                                Tarde
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="turno"
                                   value="Noite">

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
                            <option>1°</option>
                            <option>2°</option>
                            <option>3°</option>
                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label fw-bold">
                            Curso Extra Curricular
                        </label>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="extraCurso"
                                   value="Musica">

                            <label class="form-check-label">
                                Música
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="extraCurso"
                                   value="Judo">

                            <label class="form-check-label">
                                Judô
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="extraCurso"
                                   value="Balet">

                            <label class="form-check-label">
                                Ballet
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="extraCurso"
                                   value="Pintura">

                            <label class="form-check-label">
                                Pintura
                            </label>
                        </div>

                        <small class="text-danger">
                            * Escolha apenas uma opção
                        </small>

                    </div>

</div>

                <div class="d-flex justify-content-center gap-2 mt-3">

                    <input type="reset"
                           value="Limpar Dados"
                           class="btn btn-outline-danger btn-lg">

                    <input type="submit"
                           value="Cadastrar Matrícula"
                           class="btn btn-outline-success btn-lg">

                </div>

            </form>

        </div>

        <hr class="mt-4">

        <div class="d-flex flex-wrap justify-content-center gap-2">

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

            <a href="../CRUD_ALUNO/formAluno.php" class="btn btn-link">
                Aluno
            </a>

        </div>

        <hr>

        <p class="text-center text-muted">
            Prof. Sergio Luiz da Silveira
        </p>

    </div>

</body>

</html>