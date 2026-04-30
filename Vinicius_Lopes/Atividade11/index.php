<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador de Desconto</title>
</head>
<body>

    <h3>Simulador de Desconto</h3>

    <form method="POST">
        Valor do produto: R$ <input type="number" name="valor" step="0.01">
        <input type="submit" value="Calcular Desconto">
    </form>

    <?php

    if($_POST){
        $valor = $_POST["valor"];

        if($valor > 0){
            $desconto = $valor * 0.10;
            $valorFinal = $valor - $desconto;
            echo "Valor original: R$ $valor<br>";
            echo "Desconto de 10%: R$ $desconto<br>";
            echo "Valor final: R$ $valorFinal";
        } else {
            echo "O valor deve ser positivo!";
        }
    }

    ?>

</body>
</html>
