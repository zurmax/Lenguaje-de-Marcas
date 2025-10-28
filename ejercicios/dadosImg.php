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
      print " <p>";
      print "    <img src='img/$dado1.jpg' height=140>";
      print "    <img src='img/$dado2.jpg' height=140>";
      print "    <img src='img/$dado3.jpg' height=140>";
      print " </p>";

      if($dado1 == $dado2 && $dado2 == $dado3){
        print "Ha sacado un trio";
      }
      if($dado2 == $dado3){
        print "Ha sacado una pareja";
      }
      if($dado1 == $dado2 ){
        print "Ha sacado una pareja ";
      }
    ?>
</body>
</html>