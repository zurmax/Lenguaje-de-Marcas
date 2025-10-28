<!doctype html>
<html>
<head>
</head>
<body bgcolor="lightblue">
    <h1>titulo</h1>
    <?php
       print "<h1>Tirada de dado</h1>";
       $dado =rand(1,6);
       print "<p>Ha sacado un $dado</p>"; 
       if ($dado == 6){
        print "<p>Ha sacado un numero alto</p>";
       }   
       else
        {
        print"<p> ha sacado un numero menor a 6</p>";
       }
    ?>
</body>
</html>
