<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questao 8</title>
</head>
<body>
    <h1>Questão 8</h1>

    <?php
         $produtos = [
            "celular" => 2500,
            "laptop" => 15000,
            "toda a loja" => 5
         ];
         
         $total = 0;


         foreach ($produtos as $produto => $valor) {
             echo "O produto ". $produto ." custa ". $valor ." Reais <br>";

         }
     ?>
<br>
<a href="questao_7.php">questão 7</a><br>
<a href="questao_9.php">questão 9</a>

</body>
</html>