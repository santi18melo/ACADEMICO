<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ficha del Aprendiz</title>
    <link rel="stylesheet" href="registroConsultado.css">
</head>
<body>

<?php
require_once 'conexion.php';

$registro = mysqli_query($conex, "SELECT * FROM aprendiz WHERE id_apr = '{$_REQUEST['cod']}'") 
    or die("error".mysqli_error($conex));

if ($reg = mysqli_fetch_array($registro)) {
    echo '<div class="container">';
    echo '<h2>Ficha Técnica del Aprendiz</h2>';
    echo '<div class="dato"><b>ID:</b> ' . $reg['id_apr'] . '</div>';
    echo '<div class="dato"><b>Nombre:</b> ' . $reg['nom_apr'] . '</div>';
    echo '<div class="dato"><b>Apellido:</b> ' . $reg['ape_apr'] . '</div>';
    echo '<div class="dato"><b>Tipo de documento:</b> ' . $reg['tdo_apr'] . '</div>';
    echo '<div class="dato"><b>Documento:</b> ' . $reg['ndo_apr'] . '</div>';
    echo '<div class="dato"><b>Teléfono:</b> ' . $reg['tel_apr'] . '</div>';
    $ff = $reg['foto'];
    echo "<img src=\"$ff\" width='200' height='200'>";
    echo '</div>';
} else {
    echo '<center><h3 style="color:red;">El registro del aprendiz no existe</h3></center>';
}
mysqli_close($conex);
?>

<form action="actualizarApr_2.php" method="post">
<font color=blue>
    ingrese el codigo del aprendiz a actualizar:<br><br>
    <input type="text" name="cod" size="5">
    <input type="submit" value="buscar"><br><br>
</body>
</html>