<!doctype html>
<html>
<head>
</head>
<body bgcolor="lightblue">
    <h1>titulo</h1>
    <?php
       print "<h1>Tirada de dado</h1>";
       $dado =rand(1,31);
       print "<p>Ha sacado un $dado</p>"; 
       if ($dado < 7){
        print "<p>estamos a principio de mes</p>";
       }   
       if($dado > 7 && $dado < 23)
        {
        print"<p>estamos a mediados de mes</p>";
       }
       if ($dado > 24)
       {
        print"<p> Estamos a finales de mes</p>";
       }
    ?>
</body>
</html>

