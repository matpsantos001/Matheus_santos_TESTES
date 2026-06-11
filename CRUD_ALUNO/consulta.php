<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Aluno</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-1">

        <div class="text-center">

            <h1 class="text-primary">
                U.C Testes de Sistemas - SENAI SC
            </h1>

            <h4 class="text-danger mt-1">
                Dados do Aluno
            </h4>

        </div>

        <hr class="border border-dark">

        <div class="card shadow p-1">

            <h2 class="text-center mb-1">
                Consulta de Alunos
            </h2>

<?php

    if(empty($_POST["Nome"])){

        echo '

            <div class="alert alert-warning text-center">
                Por favor preencher o campo do Nome.
            </div>

        ';

    } else {

        $nome = $_POST["Nome"];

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

        $sql = "SELECT id,nome,dataNascimento,nomePai,nomeMae,telefone,email,sexo,bairro 
                FROM aluno 
                WHERE nome LIKE '%$nome%'";

        $result = $conexao->query($sql);

        if($result->num_rows > 0){

            while($linha = $result->fetch_assoc()){

                echo '

                <div class="card mb-3 border-danger">

                    <div class="card-body">

                        <h5 class="card-title text-danger">
                            '.$linha["nome"].'
                        </h5>

                        <p class="mb-1">
                            <strong>ID:</strong> '.$linha["id"].'
                        </p>

                        <p class="mb-1">
                            <strong>Data de Nascimento:</strong> '.$linha["dataNascimento"].'
                        </p>

                        <p class="mb-1">
                            <strong>Nome do Pai:</strong> '.$linha["nomePai"].'
                        </p>

                        <p class="mb-1">
                            <strong>Nome da Mãe:</strong> '.$linha["nomeMae"].'
                        </p>

                        <p class="mb-1">
                            <strong>Telefone:</strong> '.$linha["telefone"].'
                        </p>

                        <p class="mb-1">
                            <strong>Email:</strong> '.$linha["email"].'
                        </p>

                        <p class="mb-1">
                            <strong>Sexo:</strong> '.$linha["sexo"].'
                        </p>

                        <p class="mb-0">
                            <strong>Bairro:</strong> '.$linha["bairro"].'
                        </p>

                    </div>

                </div>

                ';

            }

        } else {

            echo '

                <div class="alert alert-warning text-center">
                    Nenhum aluno encontrado.
                </div>

            ';

        }

        $conexao->close();

    }

?>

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

            <form method="POST" action="atualizar.php">

                <button type="submit"
                        class="btn btn-outline-info">
                    Atualizar Dados
                </button>

            </form>
            

            <form method="POST" action="apagar.php">
                <button type="submit"
                        class="btn btn-outline-danger">
                    Excluir Dados
                </button>
            </form>

        </div>

        <div class="text-center mt-1">

            <a href="index.php" class="btn btn-link">
                Home
            </a>

            <a href="../CRUD_MATRICULA/formMatricula.php" class="btn btn-link">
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