<?php
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_apr = mysqli_real_escape_string($conex, $_POST['nom_apr']);
    $ape_apr = mysqli_real_escape_string($conex, $_POST['ape_apr']);
    $tdo_apr = mysqli_real_escape_string($conex, $_POST['tdo_apr']);
    $ndo_apr = mysqli_real_escape_string($conex, $_POST['ndo_apr']);
    $tel_apr = mysqli_real_escape_string($conex, $_POST['tel_apr']);
    $id_fic = mysqli_real_escape_string($conex, $_POST['id_fic']);

    $rutaFoto = "";
    if (!empty($_FILES['FOTO']['name'])) {
        $directorio = "uploads/";
        if (!is_dir($directorio)) mkdir($directorio, 0777, true);

        $nombreFoto = time() . "_" . basename($_FILES["FOTO"]["name"]);
        $rutaFoto = $directorio . $nombreFoto;

        if (!move_uploaded_file($_FILES["FOTO"]["tmp_name"], $rutaFoto)) {
            die("<center><h3 style='color:red'>Error al subir la foto</h3></center>");
        }
    }

    $sql = "INSERT INTO aprendiz (nom_apr, ape_apr, tdo_apr, ndo_apr, tel_apr, id_fic, fot_apr)
            VALUES ('$nom_apr','$ape_apr','$tdo_apr','$ndo_apr','$tel_apr','$id_fic','$rutaFoto')";

    if (mysqli_query($conex, $sql)) {
        echo "<center><h3 style='color:green'>✔ Aprendiz registrado exitosamente</h3></center>";
        echo "<meta http-equiv='refresh' content='2;url=registro.html'>";
    } else {
        echo "<center><h3 style='color:red'>Error al registrar: " . mysqli_error($conex) . "</h3></center>";
    }
    mysqli_close($conex);
}
?>
