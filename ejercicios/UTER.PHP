<?php
 $nombre_archivo = "noticia.txt";
 $contenido = file_get_contents($nombre_archivo);
 echo "El contenido es :" . $contenido;
?>