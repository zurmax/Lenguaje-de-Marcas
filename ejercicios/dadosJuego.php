<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo PHP</title>
</head>
<body bgcolor="lightblue">
    <h1>Título</h1>
    <?php
       $total = 0;
       $numero = 5;
       for ($i = 0; $i < $numero; $i++){
            $dado = rand(1,6);
            print "<img src='./img/$dado.jpg' height='140'>";
            $total = $total+$dado;
       }
       print "<p>Total de puntos obtenidos es $total </p>";
    ?>
</body>
</html>
