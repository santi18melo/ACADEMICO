<?php
require_once 'conexion.php';
$result = mysqli_query($conex, "SELECT a.*, f.nombre AS ficha FROM aprendiz a LEFT JOIN ficha f ON a.id_fic=f.id_fic");
echo '<table><tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Documento</th><th>Número</th><th>Teléfono</th><th>Ficha</th><th>Foto</th></tr>';
while($row = mysqli_fetch_assoc($result)){
    $foto = $row['fot_apr'] ? "<img src='{$row['fot_apr']}' width='80'>" : "";
    echo "<tr>
        <td>{$row['id_apr']}</td>
        <td>{$row['nom_apr']}</td>
        <td>{$row['ape_apr']}</td>
        <td>{$row['tdo_apr']}</td>
        <td>{$row['ndo_apr']}</td>
        <td>{$row['tel_apr']}</td>
        <td>{$row['ficha']}</td>
        <td>$foto</td>
    </tr>";
}
echo "</table>";
?>
