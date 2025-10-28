<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ejemplo PHP</title>
</head>
<body bgcolor="lightblue">
    <h1>Título</h1>
    <?php
        print "<p> Su nombre es " .$_REQUEST['Nombre'] . "</p>";
        print "<p> Su appelido es " .$_REQUEST['Appelidos'] . "</p>";
        print "<p> Su clave es " .$_REQUEST['Password'] . "</p>";
        print "<p> Su menu es " .$_REQUEST['menu'] . "</p>";
        print "<p> Su opción es " .$_REQUEST['radioej'] . "</p>";
    ?>
</body>
</html>