<!doctype html>
<html>
<head>
</head>
<body bgcolor="lightblue">
    <h1>titulo</h1>
    <?php
      $dado1 = rand(1,6);
      $dado2 = rand(1,6);
      $dado3 = rand(1,6);
      $mayor = max($dado1, $dado2, $dado3);
      print " <p>";
      print "    <img src='img/$dado1.jpg' height=140>";
      print "    <img src='img/$dado2.jpg' height=140>";
      print "    <img src='img/$dado3.jpg' height=140>";
      print " </p>";

      //ASIR GANA
      if($dado1 == $dado2 && $dado2 == $dado3){
        print "ASIR GANA";
      }

      
      //SALE PAREJA
      else if($dado2 == $dado3 || $dado1 == $dado2  || $dado1 == $dado3){
        print "Ha sacado una pareja ,EL NUMERO MAS ALTO ES $mayor";
      }


      //ESCALERA PERFECTA
      else if($dado1 == 1 && $dado2 == 2 && $dado3 == 3){
        print "Ha sacado una escalera perfecta";
      }
      else if($dado1 == 4 && $dado2 == 5 && $dado3 == 6){
        print "Ha sacado una escalera perfecta";
      }
      else if($dado1 == 3 && $dado2 == 2 && $dado3 == 1){
        print "Ha sacado una escalera perfecta";
      }
      else if($dado1 == 6 && $dado2 == 5 && $dado3 == 4){
        print "Ha sacado una escalera perfecta";
      }


      //CARTA ALTA
      else{
        print "<h2>Carta Alta: $mayor</h2>";
      }
    ?>
</body>
</html>