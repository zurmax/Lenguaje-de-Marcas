<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo PHP</title>
</head>
<body bgcolor="lightblue">
    <h1>Título</h1>
    <?php
      $nombreArchivo = "clase910.txt";
      $mensaje = "Carlos:12341";
      
      //abrir fichero
      $archivo = fopen($nombreArchivo, "a"); // w - write append
      echo $archivo;
      fwrite($archivo, $mensaje);

      fclose($archivo); //cierra el archivo
    ?>
</body>
</html>