<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-1">

        <div class="text-center">

            <h1 class="text-primary">
                U.C Testes de Sistemas - SENAI SC
            </h1>

            <h4 class="text-danger mt-1">
                Formulário de Cadastro
            </h4>

        </div>

        <hr class="border border-dark">

        <div class="card shadow p-1 mt-1">

            <h2 class="text-center mb-4">
                Resultado do Cadastro
            </h2>

<?php

if (
    isset($_POST["Nome"]) &&
    isset($_POST["DataNasc"]) &&
    isset($_POST["NomePai"]) &&
    isset($_POST["NomeMae"]) &&
    isset($_POST["Telefone"]) &&
    isset($_POST["Email"]) &&
    isset($_POST["Sexo"]) &&
    $_POST["Bairro"] != ''
){

    $nome = $_POST["Nome"];
    $datanasci = $_POST["DataNasc"];
    $nomepai = $_POST["NomePai"];
    $nomemae = $_POST["NomeMae"];
    $telefone = $_POST["Telefone"];
    $email = $_POST["Email"];
    $sexo = $_POST["Sexo"];
    $bairro = $_POST["Bairro"];

    if(strlen($datanasci) < 10){

        $erro = "Por favor inserir uma data válida.";

    } else {

        if(strlen($telefone) < 13){

            $erro = "Por favor inserir um telefone válido.";

        } else {

            $conexao = new mysqli("127.0.0.1","root","","sistemaescola");

            if($conexao->connect_errno){

                $erro = "Ocorreu um erro na conexão com o banco de dados.";

                exit;
            }

            $stmt = $conexao->prepare("INSERT INTO aluno
            (nome, dataNascimento, nomePai, nomeMae, telefone, email, sexo, bairro)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

            $stmt->bind_param(
                'ssssssss',
                $nome,
                $datanasci,
                $nomepai,
                $nomemae,
                $telefone,
                $email,
                $sexo,
                $bairro
            );

            if(!$stmt->execute()){

                $erro = $stmt->error;

            } else {

                $sucesso = "Dados cadastrados com sucesso!";

            }

        }

    }

} else {

    $erro = "Campo obrigatório não preenchido.";

}

if(isset($erro)){

    echo '

        <div class="alert alert-danger text-center">
            '.$erro.'
        </div>

    ';

}

if(isset($sucesso)){

    echo '

        <div class="alert alert-success text-center">
            '.$sucesso.'
        </div>

    ';

}

?>

        </div>

        <hr class="mt-4">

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

        <div class="text-center mt-3">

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