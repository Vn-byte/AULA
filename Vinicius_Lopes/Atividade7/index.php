<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Apelidos</h3>
    <form method="POST">
        Digite seu nome: <input type="text" name="name">
        <br>
        Digite sua caracteristica: <input type="text" name="char">
        <br>
        <input type="submit" value="Enviar">
    </form>

    <?php

    if($_POST){
        $name = $_POST["name"];
        $char = $_POST["char"];

        echo "$name o $char...";

    }

    ?>
</body>
</html>