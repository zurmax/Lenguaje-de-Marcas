<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo PHP - Cuadrado</title>
</head>
<body bgcolor="lightblue">
    <h1>Cuadrado</h1>
    <?php
       $lista = [1,57,756,23,132];
       $min = min($lista);
       $max = max($lista);

       print "El numero mas pequeño es : $min <br>";
       print "El numero mas grande es : $max";
    ?>
</body>
</html>
