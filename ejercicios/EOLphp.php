<?php
  $nombreArchivo = "nombre.txt";
  // $mensaje = "Carlos:12341"; // Esta variable no se usa
  
  // Corrección 1: "w" en minúscula
  $archivo = fopen($nombreArchivo, "w"); 

  // Es buena práctica comprobar si el archivo se pudo abrir
  if ($archivo) {
      $nombres = array ("Luis","Andres","Jose");
      
      // Corrección 2: $i < count($nombres)
      for ( $i = 0 ; $i < count($nombres); $i++){
          fwrite($archivo, $nombres[$i] . PHP_EOL );
      }
      
      fclose($archivo);
      echo "Fichero escrito y cerrado";

  } else {
      echo "Error: No se pudo abrir el archivo $nombreArchivo.";
  }
?>