<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Apagar Aluno</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-3">

        <!-- Título -->
        <div class="text-center">

            <h1 class="text-primary">
                U.C Testes de Sistemas - SENAI SC
            </h1>

            <h4 class="text-danger mt-3">
                Apagar o Aluno
            </h4>

        </div>

        <hr class="border border-dark">

<?php

    if(empty($_POST["ID"])){

        echo '

            <div class="alert alert-warning text-center">
                Por favor preencher o campo ID.
            </div>

        ';

    } else {

        $ID = $_POST["ID"];

        $conexao = new mysqli("127.0.0.1","root","","sistemaescola");

        if($conexao->connect_errno){

            echo '

                <div class="alert alert-danger text-center">
                    Ocorreu um erro na conexão com o banco de dados.
                </div>

            ';

            exit;
        }

        $conexao->set_charset("utf8");

        $sql = "SELECT * FROM aluno WHERE id='$ID'";

        $result = $conexao->query($sql);

        if($result){

            if($result->num_rows > 0){

                while($linha = $result->fetch_assoc()){

                    $ID = $linha["id"];
                    $nome = $linha["nome"];
                    $dataNasc = $linha["dataNascimento"];
                    $nomePai = $linha["nomePai"];
                    $nomeMae = $linha["nomeMae"];
                    $telefone = $linha["telefone"];
                    $email = $linha["email"];
                    $sexo = $linha["sexo"];
                    $bairro = $linha["bairro"];

                }

            } else {

                echo '

                    <div class="alert alert-warning text-center">
                        ID não encontrado.
                    </div>

                ';

            }

        } else {

            echo '

                <div class="alert alert-danger text-center">
                    Erro ao executar a consulta.
                </div>

            ';

        }

        $conexao->close();

    }

?>

        <!-- Card -->
        <div class="card shadow p-4 mt-3 border-danger">

            <h2 class="text-center text-danger mb-4">
                Confirmar Exclusão
            </h2>

            <form method="POST" action="apaga.php">

                <input type="hidden" name="ID" value="<?=$ID?>">

                <div class="mb-3">

                    <label class="form-label">
                        Nome do Aluno(a)
                    </label>

                    <input type="text"
                           class="form-control"
                           value="<?=$nome?>"
                           disabled>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Data de Nascimento
                    </label>

                    <input type="text"
                           class="form-control"
                           value="<?=$dataNasc?>"
                           disabled>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Nome do Pai
                    </label>

                    <input type="text"
                           class="form-control"
                           value="<?=$nomePai?>"
                           disabled>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Nome da Mãe
                    </label>

                    <input type="text"
                           class="form-control"
                           value="<?=$nomeMae?>"
                           disabled>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Telefone
                    </label>

                    <input type="text"
                           class="form-control"
                           value="<?=$telefone?>"
                           disabled>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        E-Mail
                    </label>

                    <input type="text"
                           class="form-control"
                           value="<?=$email?>"
                           disabled>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Sexo
                    </label>

                    <input type="text"
                           class="form-control"
                           value="<?=$sexo?>"
                           disabled>

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Bairro
                    </label>

                    <input type="text"
                           class="form-control"
                           value="<?=$bairro?>"
                           disabled>

                </div>

                <!-- Aviso -->
                <div class="alert alert-danger text-center">

                    Tem certeza que deseja deletar este aluno(a)?

                </div>

                <!-- Botão -->
                <div class="d-flex justify-content-center">

                    <input type="submit"
                           value="Deletar Aluno(a)"
                           class="btn btn-danger btn-lg">

                </div>

            </form>

        </div>

        <!-- Linha -->
        <hr class="mt-4">

        <!-- Botões inferiores -->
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

            <form method="POST" action="atualizar.php">

                <button type="submit"
                        class="btn btn-outline-info">
                    Atualizar Dados
                </button>

            </form>

            <form method="POST" action="procurar.php">

                <button type="submit"
                        class="btn btn-outline-warning">
                    Consultar Aluno
                </button>

            </form>

        </div>

        <!-- Links -->
        <div class="text-center mt-3">

            <a href="index.php" class="btn btn-link">
                Home
            </a>

            <a href="../CRUD_MATRICULA/formMatricula.php" class="btn btn-link">
                Matrícula
            </a>

        </div>

        <hr>

        <!-- Rodapé -->
        <p class="text-center text-muted">
            Prof. Sergio Luiz da Silveira
        </p>

    </div>

</body>

</html>