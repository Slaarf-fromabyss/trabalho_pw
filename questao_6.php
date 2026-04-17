<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questao 6</title>
</head>
<body>
    <h1>Questão 6</h1>

    <?php
        $numeros = [1,2,3,4,5];

        foreach ($numeros as $numero) {
            if ($numero > 10){
                echo "O $numero é maior que dez(10) <br>";
            } else {
                echo "O numero não é maior que dez(10) <br>";
            }
        }
    


     ?>
<br>
<a href="questao_5.php">questão 5</a><br>
<a href="questao_7.php">questão 7</a>

</body>
</html>