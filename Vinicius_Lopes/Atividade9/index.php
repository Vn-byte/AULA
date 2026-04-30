<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Temperatura</title>
</head>
<body>

    <h3>Conversor de Temperatura</h3>

    <form method="POST">
        Temperatura em Celsius: <input type="number" name="celsius" step="0.1">
        <input type="submit" value="Converter">
    </form>

    <?php

    if($_POST){
        $celsius = $_POST["celsius"];
        $fahrenheit = ($celsius * 9/5) + 32;
        echo "$celsius°C equivalem a $fahrenheit°F";
    }

    ?>

</body>
</html>
