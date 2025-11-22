<?php
require_once 'conexion.php';
if ($_SERVER['REQUEST_METHOD']=="POST" && !empty($_POST['cod'])){
    $id = mysqli_real_escape_string($conex, $_POST['cod']);
    $res = mysqli_query($conex, "DELETE FROM aprendiz WHERE id_apr='$id'");
    echo $res ? "<center><h3 style='color:green'>✔ Registro eliminado</h3></center>" 
               : "<center><h3 style='color:red'>❌ No se pudo eliminar</h3></center>";
}
?>
<form class="container" method="post">
    <h2>Eliminar Aprendiz</h2>
    <label>ID Aprendiz:</label>
    <input type="text" name="cod" required>
    <input type="submit" value="Eliminar">
</form>
