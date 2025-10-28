<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo PHP</title>
</head>
<body bgcolor="lightblue">
    <h1>Título</h1>
    <?php
        $i = 0;
        while ($i <= 10) {
            $i++;
            echo "i ahora vale " . $i . "<br>";
        }
        echo "Fin del bucle";
    ?>
</body>
</html>
