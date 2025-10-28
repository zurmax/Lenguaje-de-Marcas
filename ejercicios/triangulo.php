<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo PHP - Triángulo</title>
</head>
<body bgcolor="lightblue">
    <h1>Triángulo con PHP</h1>
    <?php
        $ancho = rand(5, 70); // altura del triángulo
        print "<h3>Altura del triángulo: $ancho</h3>";

        // Generar triángulo
        for($i = 1; $i <= $ancho; $i++){
            for($j = 1; $j <= $i; $j++){
                print "*";
            }
            print "<br>";
        }
    ?>
</body>
</html>
