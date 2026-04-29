<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h3>Cursos</h3>

    <form method="POST">
        <label for="cursos">Escolha um curso</label>

        <select name="cursosEscolher" id="cursoID">

            <option value="curso1">Curso1</option>
            <option value="curso2">Curso2</option>
            <option value="curso3">Curso3</option>
            <option value="curso4">Curso4</option>
            <option value="curso5">Curso5</option>

        </select>
        <br>

        <input type="submit" value="submit">
    </form>

    <?php

    if ($_POST) {
        $cursoEscolhido = $_POST["cursosEscolher"];
        echo "seu curso é: $cursoEscolhido";
    }

    ?>

</body>

</html>