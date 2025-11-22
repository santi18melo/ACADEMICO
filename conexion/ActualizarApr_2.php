<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Aprendiz</title>
</head>
<body>
    <?php
    require_once 'conexion.php';

    if (isset($_FILES['FOTO']) && $_FILES['FOTO']['error'] === UPLOAD_ERR_OK) {
        move_uploaded_file($_FILES['FOTO']['tmp_name'], 'imagenes/' . $_FILES['FOTO']['name']);
        $nomf = 'imagenes/' . $_FILES['FOTO']['name'];
    }

    $registro = mysqli_query($conex, "SELECT * FROM aprendiz WHERE id_apr = '{$_REQUEST['cod']}'") 
        or die("error: " . mysqli_error($conex));

    if ($reg = mysqli_fetch_array($registro)) {
    ?>
        <center>
            <font face="tahoma" size="2">
                <br><br>
                <form action="ActualizarApr_3.php" method="post" enctype="multipart/form-data">
                    <table border="1" width="50%" height="60%">
                        <tr height="35%" bgcolor="lightgreen">
                            <th colspan="2">DATOS A ACTUALIZAR</th>
                        </tr>
                        <tr>
                            <td align="center">
                                <input type="hidden" name="cod" value="<?php echo $reg['id_apr']; ?>">

                                Actualizar Nombre:<br>
                                <input type="text" name="nom_n" value="<?php echo $reg['nom_apr']; ?>">
                                <input type="hidden" name="nom_v" value="<?php echo $reg['nom_apr']; ?>">

                                <br><br>Actualizar Apellido:<br>
                                <input type="text" name="ape_n" value="<?php echo $reg['ape_apr']; ?>">
                                <input type="hidden" name="ape_v" value="<?php echo $reg['ape_apr']; ?>">

                                <br><br>Actualizar Tipo de Documento:<br>
                                <input type="text" name="tdo_n" value="<?php echo $reg['tdo_apr']; ?>">
                                <input type="hidden" name="tdo_v" value="<?php echo $reg['tdo_apr']; ?>">

                                <br><br>Actualizar Documento:<br>
                                <input type="text" name="ndo_n" value="<?php echo $reg['ndo_apr']; ?>">
                                <input type="hidden" name="ndo_v" value="<?php echo $reg['ndo_apr']; ?>">

                                <br><br>Actualizar Teléfono:<br>
                                <input type="text" name="tel_n" value="<?php echo $reg['tel_apr']; ?>">
                                <input type="hidden" name="tel_v" value="<?php echo $reg['tel_apr']; ?>">

                                <br><br>
                                <input type="submit" value="Actualizar datos">
                            </td>

                            <td align="center">
                                <?php
                                $ff = $reg['fot_apr'];
                                echo "<img src='$ff' width='150' height='150'>";
                                ?>
                            </td>
                        </tr>
                    </table>
                </form>
            </font>
        </center>

        <br><br>
        <form method="post" action="ActualizarApr_4.php">
            <input type="hidden" name="cod" value="<?php echo $_REQUEST['cod']; ?>">
            <input type="submit" value="Actualizar foto">
        </form>

        <br><br>
        <form method="post" action="MenuPrincipal.html">
            <input type="submit" value="Menú principal">
        </form>

    <?php
    } else {
        echo "<br><br><br><center><font face='tahoma' color='blue'><h2>NO EXISTE ESE NOMBRE</h2></font></center>";
    }
    mysqli_close($conex);
    ?>
</body>
</html>
