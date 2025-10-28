<!doctype html>
<html>
<head>
</head>
<body bgcolor="lightblue">
    <h1>titulo</h1>
    <?php
      $temperatura = rand(-25,50);
      $humedad = rand(0,100);
      $lluvia = rand(0,50);

      print "La temperatura es : $temperatura <br>";
      print "El porcentaje de humedad es: $humedad % <br>";
      print "Las precipiciones actuales son $lluvia mm <br>";
     
      //temperatura
      if ($temperatura <= 0){
        print "¡ALERTA POR HELADA! <br>";
      }
      if ($temperatura >= 35){
        print "¡ALERTA POR CALOR EXTREMO! <br>";
      }

      //humedad + lluvia
      if ($humedad > 80 && $lluvia > 20){
        print "¡ALERTA POR TORMENTA! <br>";
      }

      //LLUVIA
      if ($lluvia >= 30){
        print "¡RIESGO DE INUNDACIÓN! <br>";
      }

      //todo normal
      if ($temperatura <= 0 && $temperatura >= 35 && $humedad > 80 && $lluvia > 20 && $lluvia >= 30){
        print "TODO ESTA NORMAL";
      }
    ?>
</body>
</html>