<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questao 10</title>
</head>
<body>
    <h1>Questão 10</h1>

    <?php
      $numeros = [1,2,3,4];

      $dobro = array_map(function($n){
        return $n * 2;
      }, $numeros);

      print_r($dobro);

     ?>
<br>
<a href="questao_9.php">questão 8</a><br>
<a href="index.php">home</a>

</body>
</html>