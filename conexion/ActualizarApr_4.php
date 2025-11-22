<body>
    <?php
    require_once 'conexion.php';
    $registro = mysqli_query($conex, "SELECT * FROM aprendiz WHERE id_apr = '$_REQUEST[cod]'") 
        or die("error: " . mysqli_error($conex));
    ?>

    <?php
    while ($reg = mysqli_fetch_array($registro)) {
        echo '<br><br><br><center><font face="tahoma" color="blue"><h3>Actualizar foto de ' . $reg['nom_apr'] . ' ' . $reg['ape_apr'] . '</h3></font></center>';
    }
    ?>

    <center>
        <font face="arial" color="green">
            <h2>INGRESE NUEVA FOTO</h2>
        </font>
        <br>
        <form action="ActualizarApr_5.php" method="post" enctype="multipart/form-data">
            <input type="file" name="foto">
            <input type="hidden" name="cod" value="<?php echo $_REQUEST['cod']; ?>">
            <br><br><br>
            <input type="submit" value="Actualizar Foto">
        </form>

        <form method="post" action="ActualizarApr_2.php">
            <input type="hidden" name="cod" value="<?php echo $_REQUEST['cod']; ?>">
            <br><br><br>
            <input type="submit" value="Volver">
        </form>
    </center>
</body>
