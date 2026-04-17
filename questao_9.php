<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questao 9</title>
</head>
<body>
    <h1>Questão 9</h1>

    <?php
        function validarEmail($email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)){
                echo "Email valido";
            } else {
                echo "Email invalido";
            }
        }

        $email = "teste@email.com";
        validarEmail($email);

     ?>
<br>
<a href="questao_8.php">questão 8</a><br>
<a href="questao_10.php">questão 10</a>

</body>
</html>