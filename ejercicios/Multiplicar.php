<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo PHP</title>
</head>
<body bgcolor="lightblue">
    <h1>Título</h1>
    <?php
       $num = trim(strip_tags($_REQUEST['check']));

       if (is_numeric($num)){
        for($i=1; $i <= 10 ; $i++){
            echo $num . " X " . $i . " = " . $num * $i;
            echo "<br>";
        }
       }
       else { echo "No es un numero "; }
    ?>
</body>
</html>