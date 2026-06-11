<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Atualizar Dados</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>

        function fMasc(objeto, mascara) {
            obj = objeto;
            masc = mascara;
            setTimeout("fMascEx()", 1);
        }

        function fMascEx() {
            obj.value = masc(obj.value);
        }

        function mData(cpf) {

            cpf = cpf.replace(/\D/g, "");
            cpf = cpf.replace(/(\d{4})(\d)/, "$1/$2");
            cpf = cpf.replace(/(\d{2})(\d)/, "$1/$2");

            return cpf;
        }

        function mTel(tel) {

            tel = tel.replace(/\D/g, "");
            tel = tel.replace(/^(\d)/, "($1");
            tel = tel.replace(/(.{3})(\d)/, "$1)$2");

            if (tel.length == 9) {
                tel = tel.replace(/(.{1})$/, "-$1");
            } else if (tel.length == 10) {
                tel = tel.replace(/(.{2})$/, "-$1");
            } else if (tel.length == 11) {
                tel = tel.replace(/(.{3})$/, "-$1");
            } else if (tel.length >= 12) {
                tel = tel.replace(/(.{4})$/, "-$1");
            }

            return tel;
        }

    </script>

</head>

<body class="bg-light">

    <div class="container py-3">

        <!-- Título -->
        <div class="text-center">

            <h1 class="text-primary">
                U.C Testes de Sistemas - SENAI SC
            </h1>

            <h4 class="text-success mt-3">
                Formulário de Alteração de Dados do Aluno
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

        $sql = "SELECT * FROM aluno WHERE id ='$ID'";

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
        <div class="card shadow p-4 mt-3">

            <h2 class="text-center mb-4">
                Atualizar Dados
            </h2>

            <form method="POST" action="atualiza.php">

                <input type="hidden" name="ID" value="<?=$ID?>">

                <div class="mb-3">

                    <label class="form-label">
                        Nome do Aluno(a)
                    </label>

                    <input type="text"
                           class="form-control"
                           name="Nome"
                           value="<?=$nome?>">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Data de Nascimento
                    </label>

                    <input type="text"
                           class="form-control"
                           name="DataNasc"
                           placeholder="aaaa/mm/dd"
                           maxlength="10"
                           value="<?=$dataNasc?>"
                           onkeydown="javascript:fMasc(this,mData)">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Nome do Pai
                    </label>

                    <input type="text"
                           class="form-control"
                           name="NomePai"
                           value="<?=$nomePai?>">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Nome da Mãe
                    </label>

                    <input type="text"
                           class="form-control"
                           name="NomeMae"
                           value="<?=$nomeMae?>">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Telefone
                    </label>

                    <input type="text"
                           class="form-control"
                           name="Telefone"
                           maxlength="14"
                           value="<?=$telefone?>"
                           onkeydown="javascript:fMasc(this,mTel);">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        E-Mail
                    </label>

                    <input type="email"
                           class="form-control"
                           name="Email"
                           value="<?=$email?>">

                </div>

                <div class="mb-3">

                    <label class="form-label d-block">
                        Sexo
                    </label>

                    <div class="form-check form-check-inline">

                        <input class="form-check-input"
                               type="radio"
                               name="Sexo"
                               value="Masculino"
                               <?php echo($sexo == 'Masculino') ? "checked" : ""; ?>>

                        <label class="form-check-label">
                            Masculino
                        </label>

                    </div>

                    <div class="form-check form-check-inline">

                        <input class="form-check-input"
                               type="radio"
                               name="Sexo"
                               value="Feminino"
                               <?php echo($sexo == 'Feminino') ? "checked" : ""; ?>>

                        <label class="form-check-label">
                            Feminino
                        </label>

                    </div>

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Bairro
                    </label>

                    <select class="form-select" name="Bairro">

                        <option></option>

                        <option <?php echo($bairro == 'Agua Verde') ? "selected" : ""; ?>>
                            Agua Verde
                        </option>

                        <option <?php echo($bairro == 'Alto da XV') ? "selected" : ""; ?>>
                            Alto da XV
                        </option>

                        <option <?php echo($bairro == 'Batel') ? "selected" : ""; ?>>
                            Batel
                        </option>

                        <option <?php echo($bairro == 'Cajuru') ? "selected" : ""; ?>>
                            Cajuru
                        </option>

                        <option <?php echo($bairro == 'Centro Civico') ? "selected" : ""; ?>>
                            Centro Civico
                        </option>

                        <option <?php echo($bairro == 'Ecoville') ? "selected" : ""; ?>>
                            Ecoville
                        </option>

                        <option <?php echo($bairro == 'Hauer') ? "selected" : ""; ?>>
                            Hauer
                        </option>

                        <option <?php echo($bairro == 'Jardim Botanico') ? "selected" : ""; ?>>
                            Jardim Botanico
                        </option>

                        <option <?php echo($bairro == 'Jardim das Americas') ? "selected" : ""; ?>>
                            Jardim das Americas
                        </option>

                        <option <?php echo($bairro == 'Portão') ? "selected" : ""; ?>>
                            Portão
                        </option>

                        <option <?php echo($bairro == 'Santa Candida') ? "selected" : ""; ?>>
                            Santa Candida
                        </option>

                        <option <?php echo($bairro == 'Sitio Cercado') ? "selected" : ""; ?>>
                            Sitio Cercado
                        </option>

                        <option <?php echo($bairro == 'Xaxim') ? "selected" : ""; ?>>
                            Xaxim
                        </option>

                        <option <?php echo($bairro == 'Boqueirão') ? "selected" : ""; ?>>
                            Boqueirão
                        </option>

                        <option <?php echo($bairro == 'CIC') ? "selected" : ""; ?>>
                            CIC
                        </option>

                    </select>

                </div>

                <!-- Botões -->
                <div class="d-flex justify-content-center gap-2">

                    <input type="reset"
                           value="Limpar Dados"
                           class="btn btn-outline-danger btn-lg">

                    <input type="submit"
                           value="Atualizar Dados"
                           class="btn btn-outline-success btn-lg">

                </div>

            </form>

        </div>

        <!-- Linha -->
        <hr class="mt-4">

        <!-- Botões inferiores -->
        <div class="d-flex flex-wrap justify-content-center gap-2">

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