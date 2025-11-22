<?php
require_once 'conexion.php';

$sql = "SELECT * FROM ficha";

$result = mysqli_query($conex, $sql);

echo "<center><table border='1' cellpadding='10' cellspacing='0'>
        <tr>
            <th bgcolor=green>ID</th>
            <th bgcolor=green>numero de ficha</th>
            <th bgcolor=green>nombre de ficha</th>
        </tr>";

while ($reg = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>".$reg['id_fic']."</td>
            <td>".$reg['numero']."</td>
            <td>".$reg['nombre']."</td>
          </tr>";
}

echo "</table></center>";

if (!$result) {
    die("Error en la consulta: " . mysqli_error($conex));
}
?>