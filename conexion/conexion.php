<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $conex = mysqli_connect ('localhost','root','') or die ('mysql no se conecto');
    mysqli_select_db ($conex,'academico_sena') or die ('<center><h2><font color=blue>base de datos no encontrada');
    ?>

</body>
</html>