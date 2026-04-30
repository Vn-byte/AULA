<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz de Conhecimento</title>
</head>
<body>

    <h3>Quiz de Conhecimento</h3>

    <form method="POST">
        <p>Qual é a capital do Brasil?</p>
        <input type="radio" name="resposta" value="a"> São Paulo<br>
        <input type="radio" name="resposta" value="b"> Brasília<br>
        <input type="radio" name="resposta" value="c"> Rio de Janeiro<br>
        <input type="radio" name="resposta" value="d"> Salvador<br>
        <br>
        <input type="submit" value="Responder">
    </form>

    <?php

    if($_POST){
        $resposta = $_POST["resposta"];

        if($resposta == "b"){
            echo "<p>Parabéns! Você acertou!</p>";
        } else {
            echo "<p>Errou! A resposta correta é Brasília.</p>";
        }
    }

    ?>

</body>
</html>
