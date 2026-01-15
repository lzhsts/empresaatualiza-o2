<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <title>👌cadastro👌</title>
    <!--chamando a classe css-->
    <link rel="stylesheet" href="./css/bootstrap.min.css">
</head>

<body>

    <div class="container">

        <div class="row">

            <div class="col">
                <h1>cadastro</h1>

                <form action="cadastro_script.php" method="post">

                    <div class="form-group"> <!--registrando o nome-->
                        <label for="nome">nome completo</label>
                        <label type="text" class="form-control" name="nome" require>
                    </div>
                    <div class="form-group"> <!--registrando o endereço-->
                        <label for="endereco">endereço</label>
                        <label type="text" class="form-control" name="endereco" require>
                    </div>
                    <div class="form-group"> <!--registrando o telefone-->
                        <label for="telefone">telefone</label>
                        <label type="text" class="form-control" name="telefone" require>
                    </div>
                    <div class="form-group"> <!--registrando o email-->
                        <label for="email">email</label>
                        <label type="email" class="form-control" name="email" require>
                    </div>
                    <div class="form-group"> <!--registrando a data de nascimento-->
                        <label for="datanasc">data de nascimento</label>
                        <label type="date" class="form-control" name="datanasc" require>
                    </div>
                    <div class="form-group"> 
                        <input type="submit" class="btn-sucess" name="enviar" value="enviar">
                    </div>

            </div>

        </div>

</body>
<!--chamando o javascript-->
<script src="./js/bootstrap.hendle.min.js"></script>

</html>