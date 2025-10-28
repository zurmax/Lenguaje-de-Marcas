<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo PHP - Cuadrado</title>
</head>
<body bgcolor="lightblue">
    <h1>Cuadrado</h1>
    <?php
       print "<h2>Ejercicio Suma</h2>";

       $numeros = [5,8,12,54,76,3];
       $suma = 0;

       print "Lista numeros";
       for ($i = 0 ; $i < count($numeros); $i++) {
        print $numeros[$i] . " ";
        $suma = $suma + $numeros[$i];
       }

       $media = $suma / count($numeros);

       print "<br>La suma total es : $suma";
       print "<br>La media es : $media ";
    ?>
</body>
</html>
