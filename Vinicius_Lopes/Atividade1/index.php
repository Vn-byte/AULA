<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h2>Digite seu nome</h2>

    <form method="POST">
        <input type="text" name="nome">
        <button type="submit">Enviar</button>
    </form>
     

    <?php

    if($_POST){
        $nome = $_POST["nome"];
        echo "<h3> Olá,     $nome! Seja bem-vindo.<h3>";
    }

    ?>

</body>
</html>