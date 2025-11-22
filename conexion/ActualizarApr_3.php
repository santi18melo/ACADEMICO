<html>
    <body>
        <?php
        require_once 'conexion.php';

        // ✅ Corrección: mysqli_error() requiere el parámetro de conexión ($conex)
        // ✅ También se usaron comillas correctamente para las variables dentro del string

        $registro = mysqli_query($conex, "UPDATE aprendiz SET nom_apr = '$_REQUEST[nom_n]' WHERE id_apr = '$_REQUEST[cod]'") 
            or die("Error: " . mysqli_error($conex));

        $registro = mysqli_query($conex, "UPDATE aprendiz SET ape_apr = '$_REQUEST[ape_n]' WHERE id_apr = '$_REQUEST[cod]'") 
            or die("Error: " . mysqli_error($conex));

        $registro = mysqli_query($conex, "UPDATE aprendiz SET tdo_apr = '$_REQUEST[tdo_n]' WHERE id_apr = '$_REQUEST[cod]'") 
            or die("Error: " . mysqli_error($conex));

        $registro = mysqli_query($conex, "UPDATE aprendiz SET ndo_apr = '$_REQUEST[ndo_n]' WHERE id_apr = '$_REQUEST[cod]'") 
            or die("Error: " . mysqli_error($conex));

        $registro = mysqli_query($conex, "UPDATE aprendiz SET tel_apr = '$_REQUEST[tel_n]' WHERE id_apr = '$_REQUEST[cod]'") 
            or die("Error: " . mysqli_error($conex));

        echo "<br><br><br><center><font face='tahoma' color='orange'><h2>REGISTRO ACTUALIZADO</h2></font></center>";
        ?>

        <br><br><br><br>
        <form method="post" action="MenuPrincipal.html">
            <input type="submit" value="Menú Principal">
        </form>
        <br><br>
        <form method="post" action="ActualizarApr_2.php">
            <input type="submit" value="Actualizar foto">
        </form>
    </body>
</html>
