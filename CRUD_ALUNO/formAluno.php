<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Aluno</title>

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

    <div class="container py-1">

        <div class="text-center">

            <h1 class="text-primary ">
                U.C Testes de Sistemas - SENAI SC
            </h1>

            <h4 class="text-success mt-2">
                Formulário de Cadastro do Aluno
            </h4>

        </div>

       <hr class="border border-dark">

        <div class="card shadow p-2 mt-1">

            <h2 class="text-center mb-1">
                Dados Pessoais
            </h2>

    
            <form method="POST" action="cadastro.php">

                <div class="mb-3    ">

                    <label class="form-label">
                        Nome do Aluno(a)
                    </label>

                    <input type="text" class="form-control" name="Nome">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Data de Nascimento
                    </label>

                    <input type="text"
                           class="form-control"
                           name="DataNasc"
                           placeholder="dd/mm/aaaa"
                           maxlength="10"
                           onkeydown="javascript:fMasc(this,mData)">

                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Nome do Pai
                    </label>

                    <input type="text" class="form-control" name="NomePai">

                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Nome da Mãe
                    </label>

                    <input type="text" class="form-control" name="NomeMae">

                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Telefone
                    </label>

                    <input type="text"
                           class="form-control"
                           name="Telefone"
                           maxlength="14"
                           onkeydown="javascript:fMasc(this,mTel);">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        E-Mail
                    </label>

                    <input type="email" class="form-control" name="Email">

                </div>

                <div class="mb-3">

                    <label class="form-label d-block">
                        Sexo
                    </label>

                    <div class="form-check form-check-inline">

                        <input class="form-check-input"
                               type="radio"
                               name="Sexo"
                               value="Masculino">

                        <label class="form-check-label">
                            Masculino
                        </label>

                    </div>

                    <div class="form-check form-check-inline">

                        <input class="form-check-input"
                               type="radio"
                               name="Sexo"
                               value="Feminino">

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
                        <option>Agua Verde</option>
                        <option>Alto da XV</option>
                        <option>Batel</option>
                        <option>Cajuru</option>
                        <option>Centro Civico</option>
                        <option>Ecoville</option>
                        <option>Hauer</option>
                        <option>Jardim Botanico</option>
                        <option>Jardim das Americas</option>
                        <option>Portão</option>
                        <option>Santa Candida</option>
                        <option>Sitio Cercado</option>
                        <option>Xaxim</option>
                        <option>Boqueirão</option>
                        <option>CIC</option>

                    </select>

                </div>

                    <div class="d-flex justify-content-center gap-2">

                        <input type="reset"
                            value="Limpar Dados"
                            class="btn btn-outline-danger btn-lg">

                        <input type="submit"
                            value="Cadastrar Aluno"
                            class="btn btn-outline-success btn-lg">

                    </div>

            </form>

        </div>

        <hr class="mt-1">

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

        <div class="text-center mt-1">

            <a href="index.php" class="btn btn-link">
                Home
            </a>

            <a href="../CRUD_MATRICULA/formMatricula.php"
               class="btn btn-link">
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