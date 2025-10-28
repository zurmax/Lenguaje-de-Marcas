<?php
 $nombre_archivo = $_REQUEST['nombre'];
 $fichero = "nombres.txt";
 $esta = false ;
 

 if (file_exists($fichero)){
    $fd = fopen($fichero, "r");
        while (!feof($fd)) {
            $linea = fgets($fd);
            if ($linea != false){
                if(trim($linea) == trim($nombre_archivo)){
                    $esta = true;
                }
            }
        }
        fclose($fd);

   if ($esta == true){
    echo "Esta en el fichero";
   }else{
    echo "NOOOOO!";
   }
 }
?>