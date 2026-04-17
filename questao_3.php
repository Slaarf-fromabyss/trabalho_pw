<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questao 3</title>
</head>
<body>
    <h1>Questão 3</h1>
    
    <?php
     $idade = 10;

     if($idade < 18){
        echo "Você é menor de idade";
      } elseif ($idade >= 18 && $idade <60){
        echo "Você é adulto";
      } else {
        echo "Você é idoso";
      }


    ?>
<br>
<a href="questao_2.php">questão 2</a><br>
<a href="questao_4.php">questão 4</a>

</body>
</html>