<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questao 7</title>
</head>
<body>
    <h1>Questão 7</h1>

    <?php
         $livro = [
            "Titulo" => "House of Leaves",
            "Autor" => "Mark Z. Danielewski",
            "Ano de publicação" => 2000
          ];

        echo "titulo: ". $livro["Titulo"] . " <br>";
        echo "Autor: ". $livro["Autor"] ." <br>";
        echo "Ano de publicação: ". $livro["Ano de publicação"];

     ?>
<br>
<a href="questao_6.php">questão 6</a><br>
<a href="questao_8.php">questão 8</a>

</body>
</html>