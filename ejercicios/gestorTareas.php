<!doctype html>
<html>
<head>
</head>
<body bgcolor="lightblue">
    <h1>titulo</h1>
    <?php
       $lista = ["Estudiar PHP","Hacer la compra","Llamar al medico"];
       $contar = count($lista);
       print "la lista de tareas para hoy es : <br>$lista[0] <br>$lista[1] <br>$lista[2]";

       print "la tareas que hay que hacer son : $contar";

       
    ?>
</body>
</html>
