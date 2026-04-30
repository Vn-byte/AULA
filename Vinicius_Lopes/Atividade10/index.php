<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorteador de Número da Sorte</title>
</head>
<body>

    <h3>Sorteador de Número da Sorte</h3>

    <form method="POST">
        Digite seu nome: <input type="text" name="nome">
        <input type="submit" value="Sortear">
    </form>

    <?php

    if($_POST){
        $nome = $_POST["nome"];
        $numero = rand(1, 100);
        echo "$nome, seu número da sorte é: $numero!";
    }

    ?>

</body>
</html>
