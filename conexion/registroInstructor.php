<?php
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = mysqli_real_escape_string($conex, $_POST['nom_ins']);
    $ape = mysqli_real_escape_string($conex, $_POST['ape_ins']);
    $cor = mysqli_real_escape_string($conex, $_POST['correo']);
    $tel = mysqli_real_escape_string($conex, $_POST['telefono']);
    $are = mysqli_real_escape_string($conex, $_POST['are_ins']);
    $fec = mysqli_real_escape_string($conex, $_POST['fec_con']);
    $tip = mysqli_real_escape_string($conex, $_POST['tip_con']);
    $ciu = mysqli_real_escape_string($conex, $_POST['ciu_res']);

    $sql = "INSERT INTO instructor (nom_ins, ape_ins, correo, telefono, are_ins, fec_con, tip_con, ciu_res)
            VALUES ('$nom','$ape','$cor','$tel','$are','$fec','$tip','$ciu')";
    if (mysqli_query($conex, $sql)) {
        echo "<center><h3 style='color:green'>✔ Instructor registrado correctamente</h3></center>";
        echo "<meta http-equiv='refresh' content='2;url=registroInstructor.html'>";
    } else {
        echo "<center><h3 style='color:red'>Error: " . mysqli_error($conex) . "</h3></center>";
    }
}
?>
