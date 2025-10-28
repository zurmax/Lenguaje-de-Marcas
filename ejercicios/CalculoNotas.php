<!doctype html>
<html>
<head>
</head>
<body bgcolor="lightblue">
    <h1>titulo</h1>
    <?php
       $lista = [0, 4, 7, 9];
       $maximo = max($lista);
       $minimo = min($lista);
       $promedio = array_sum($lista) / count($lista);

       print "Las notas del alumno son:<br>Máxima: $maximo<br>Mínima: $minimo<br>Promedio: $promedio";
    ?>
</body>
</html>
      