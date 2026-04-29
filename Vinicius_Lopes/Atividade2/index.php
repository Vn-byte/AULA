<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="POST">
    Numero 1: <input type="number" name="num1"><br>
    Numero 2: <input type="number" name="num2"><br>
    <input type="submit" value="somar">

</form>

<?php

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $soma = $num1 + $num2;
    echo "Resultado da soma é: $soma";
}

?>

    
</body>
</html>