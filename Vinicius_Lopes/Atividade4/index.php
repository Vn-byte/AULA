<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h3>Digite sua idade</h3>

<form method="POST">
    Digite sua idade <input type="number" name="idade">
    <input type="submit" value="verificar">
</form>

<?php

if($_POST){

    $idade = $_POST["idade"];

    if($idade < 18){
        echo "Menor de idade";
    }
    else{
        echo "Maior de idade";
    }
}

?>
    
</body>
</html>