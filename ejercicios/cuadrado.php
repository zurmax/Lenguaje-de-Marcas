<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo PHP - Cuadrado</title>
</head>
<body bgcolor="lightblue">
    <h1>Cuadrado</h1>
    <?php
        $alto = rand(5,10);
        $ancho = rand(5,10);

        print "<h3>Alto: $alto, Ancho: $ancho</h3>";
        print "<pre>"; 

        for ($i = 1; $i <= $alto; $i++) {
            for ($j = 1; $j <= $ancho; $j++) {
                if ($i == 1 || $i == $alto || $j == 1 || $j == $ancho) { 
                    print "*";
                } else {
                    print " ";
                }
            }
            print "\n"; 
        }

        print "</pre>";
    ?>
</body>
</html>
