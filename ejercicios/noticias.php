<?php
 $nombre_archivo = "noticia.txt";
 $fd = fopen($nombre_archivo, "r");
 echo "El contenido del fichero es :<br>";

 while(!feof($fd)){
    $lectura = fgets($fd) ;
    echo $lectura."<br>";
 }

 fclose($fd);
?>