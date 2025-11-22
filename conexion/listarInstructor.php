<?php
require_once 'Conexion.php';

// Consulta todos los instructores
$sql = "SELECT * FROM instructor";
$res = mysqli_query($conex, $sql);

echo "<center><h2>Listado de Instructores</h2>";
echo "<center><table border='1' cellpadding='10' cellspacing='0'>";
echo "<tr>
        <th bgcolor=green>ID</th>
        <th bgcolor=green>Nombre</th>
        <th bgcolor=green>Apellido</th>
        <th bgcolor=green>Teléfono</th>
        <th bgcolor=green>Empresa</th>
        <th bgcolor=green>Dirección</th>
        <th bgcolor=green>Contrato</th>
        <th bgcolor=green>Área</th>
        <th bgcolor=green>Acciones</th>
        <th bgcolor=green> 🔐 </th> 
      </tr>";

// Mostrar filas
while ($reg = mysqli_fetch_array($res)) {
    echo "<tr>
            <td>{$reg['id_ins']}</td>
            <td>{$reg['nom_ins']}</td>
            <td>{$reg['ape_ins']}</td>
            <td>{$reg['correo']}</td>
            <td>{$reg['telefono']}</td>
            <td>{$reg['are_ins']}</td>
            <td>{$reg['fec_con']}</td>
            <td>{$reg['tip_con']}</td>
            <td>{$reg['ciu_res']}</td>
            <td>
              <a href='eliminarInstructor.php?id={$reg['id_ins']}'
                 onclick=\"return confirm('¿Seguro que deseas eliminar este instructor?');\">
                 Eliminar</a>
            </td>
          </tr>";
}

echo "</table></center>";
?>
