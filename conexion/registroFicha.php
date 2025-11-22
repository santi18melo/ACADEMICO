<?php
require_once 'Conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = mysqli_real_escape_string($conex, $_POST['numero']);
    $nomFic = mysqli_real_escape_string($conex, $_POST['nombre']);
    $id_ins = isset($_POST['id_ins']) ? (int)$_POST['id_ins'] : NULL;

    $sql = "INSERT INTO ficha (numero, nombre, id_ins) VALUES ('$num', '$nomFic', ".($id_ins ?? 'NULL').")";

    if (mysqli_query($conex, $sql)) {
        echo "<div style='text-align:center; margin-top:30px; font-size:18px; color:green;'>
                ✔ Ficha registrada correctamente<br><br>
                <a href='listarFicha.php' style='color:#2575fc;'>Ver Fichas</a>
              </div>";
    } else {
        echo "<div style='text-align:center; margin-top:30px; font-size:18px; color:red;'>
                 Error al registrar: ".mysqli_error($conex)."
              </div>";
    }
    mysqli_close($conex);
}
?>
