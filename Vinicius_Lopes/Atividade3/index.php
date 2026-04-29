<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h3>Digite um número</h3>
    <form method="POST">

        Numero: <input type="number" name="num"><br>
        <input type="submit" value="verificar">

    </form>

    <?php

    if ($_POST) {
        $num = $_POST["num"];
        if ($num == 0) {
            echo "operação inválida.";
        } elseif ($num % 2 == 0) {
            echo "$num é par!";
        } else {
            echo "$num não é par!";
        }
    }

    ?>
</body>

</html>