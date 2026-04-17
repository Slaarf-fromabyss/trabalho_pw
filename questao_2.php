<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 2</title>
</head>
<body>
    <h1>Questão 2</h1>

    <?php
       $num1 = 20;
       $num2 = 40;

       $soma = $num1 + $num2;
       $sub = $num1 - $num2;
       $multi = $num2 * $num1;
       $div = $num2 / $num1;

       echo "A soma dos números ". $num1 ." e ". $num2 . " é igual a ". $soma . " !<br>"; 
       echo "A subtração dos números ". $num1 ." e ". $num2 . " é igual a ". $sub . " !<br>";
       echo "A multiplicação dos números ". $num1 ." e ". $num2 . " é igual a ". $multi . " !<br>";
       echo "A divição dos números ". $num1 ." e ". $num2 . " é igual a ". $div . " !";


        ?>

    
<br>
<a href="questao_1.php">questão 1</a><br>
<a href="questao_3.php">questão 3</a>
</body>
</html>