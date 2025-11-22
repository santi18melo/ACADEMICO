<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eliminar Instructor</title>
</head>
<body>
  <center>
    <h1 style="color:purple; font-family:tahoma;">Eliminar Instructor</h1>
    <form action="eliminarInstructor.php" method="get">
      <b>Ingrese el código del instructor a eliminar:</b>
      <br><br>
      <input type="text" name="id_ins" size="5" required><br><br>
      <input type="submit" value="Eliminar Instructor">
    </form>
    <br>
    <form action="MenuPrincipal.html" method="post">
      <input type="submit" value="Ir al menú principal">
    </form>
  </center>



<?php
require_once 'Conexion.php';

if (isset($_GET['id_ins']) && !empty($_GET['id_ins'])) {
    $id = intval($_GET['id_ins']);  // seguridad: convertir a entero
    
    $sql = "DELETE FROM instructor WHERE id_ins = $id";
    if (mysqli_query($conex, $sql)) {
        echo " Instructor eliminado correctamente. <a href='listarInstructor.php'>Volver</a>";
    } else {
        echo " Error: " . mysqli_error($conex);
    }
} else {
    echo "<br><center>⚠️ No se recibió un ID válido.</center>";
}
?>

</body>
</html>

