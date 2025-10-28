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
       $num2 = trim(strip_tags($_REQUEST['check2']));
       $suma = $num + $num2;
       $resta = $num - $num2;
       $mult = $num * $num2;
       $div = $num / $num2;


       if ($num == "" || $num2 == "" ){
        echo "Debe de introducir un numero";
       }

       //suma
       elseif (($_REQUEST['opt']) == "suma"){
           print "La suma de $num y $num2  es : $suma ";
       }
       
        //resta
       elseif (($_REQUEST['opt']) == "resta"){
           print "La resta de $num y $num2  es : $resta ";
       }

        //multiplicacion
       elseif (($_REQUEST['opt']) == "multiplicacion"){
           print "La multiplicacion de $num y $num2  es : $mult ";
       }

        //division
       elseif (($_REQUEST['opt']) == "division"){
           print "La division de $num y $num2  es : $div ";
       }

       
    ?>
</body>
</html>