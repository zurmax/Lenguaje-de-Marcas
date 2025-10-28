<!doctype html>
<html>
<head>
</head>
<body bgcolor="lightblue">
    <h1>titulo</h1>
    <?php
     $edad = rand(15,70);
     $ticket = rand(0,1);
     $hora = rand(16,24);
     $acompañantes = rand(0,3);

     print "Su edad es $edad años<br>";
     print "Son las $hora horas<br>";
     print "Viene con $acompañantes acompañantes<br>";
     if ($ticket == 0){
        print "Usted no tiene ticket<br><br>";
     }
     else
     {
        print "Usted tiene ticket<br><br>";
     }




     if ($ticket == 1 && $edad >= 18 && $hora <=21 && $acompañantes <= 1){
        print "ACCESO VIP";
     }
     else  if ($ticket == 1 && $edad >=18 && $hora <=23){
        print "ACCESO PERMITIDO";
     }
     else if ($ticket == 0 || $edad < 16 || $hora > 23)
     {
        print "ACCESO DENEGADO";
     }
     else if ($edad >=16 || $edad <=17 && $ticket == 0 && $hora <= 22){
        print("ACCESO RESTRINGIDO");
     }
    ?>
</body>
</html>