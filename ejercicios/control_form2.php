<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo PHP</title>
</head>
<body bgcolor="lightblue">
    <h1>Título</h1>
    <?php
        $correo = trim(strip_tags($_REQUEST['correo']));
        $correo2 = trim(strip_tags($_REQUEST['correo2']));
        $recibir = $_REQUEST['recibir'];

        $correoOK = false ;


        if ($correo == "") {
            print "<p> No ha escrito su direccion de correo.</p>";
        }
        elseif(!filter_var ($correo, FILTER_VALIDATE_EMAIL)){
            print "<p> No ha escrito una direccion de correo correcta.</p>";
        }else {
            $correoOK = true;
        }

        if($correo2 != $correo){
            print "<p>Las direcciones de correo no coinciden</p>";
        }else{
            $correo2OK = true;
        }

        if ($recibir == "-1"){
            print "<p>No ha indicado si quiere recibir correo</p>";
        } else {
            $recibirOK = true;
        }
        if ($correoOK && $correo2OK && $recibirOK){
            print "<p> Su direccion de correo es <strong>$correo</strong>";
        }
    ?>
</body>
</html>