<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo PHP</title>
</head>
<body bgcolor="lightblue">
    <h1>Título</h1>
    <?php
      if (trim(strip_tags($_REQUEST["Nombre"] ))== "" )                 {
        print "<p>No ha escrito ningún Nombre </p>";
      }else{
        print "<p> Su contraseña es ". $_REQUEST["Password"]."</p>";
        echo "Logintud del nombre ". strlen($_REQUEST["Nombre"]);
      }
    ?>
</body>
</html>