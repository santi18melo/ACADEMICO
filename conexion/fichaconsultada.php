<?php
require_once 'conexion.php';

// Consulta con el ID recibido por GET o POST (?cod=)
$registro = mysqli_query($conex, "SELECT * FROM ficha WHERE id_fic = '{$_REQUEST['cod_fic']}'") 
    or die("Error: ".mysqli_error($conex));

if ($reg = mysqli_fetch_array($registro)) {
    echo '<center><div class="container">';
    echo '<h2>Ficha Técnica de la ficha</h2>';
    echo '<div class="dato"><b>ID:</b> ' . $reg['id_fic'] . '</div>';
    echo '<div class="dato"><b>nomero de la ficha:</b> ' . $reg['numero'] . '</div>';
    echo '<div class="dato"><b>nombre de la ficha:</b> ' . $reg['nombre'] . '</div></center>';

    echo '</div>';
} else {
    echo '<center><h3 style="color:red;">El registro de la  no existe</h3></center>';
}

mysqli_close($conex);
?>

<html>
    <head>
        <link rel="stylesheet" href="registroConsultado.css">
    </head>
        <body>
            <br><br><br>
            <font face=tahoma color="purple"></font>
            <center>
                <h1> Consultar ficha </h1>
                <form action="fichaconsultada.php" method="post">
                    <b> Ingrese el codigo de la ficha a consultar:
                    <br><br>
                    <input type="text" name="cod_fic" size="5"><br><br>
                    <input type="submit" value="consultar ficha"> 
                    </b>
                </form>
                <br>
            <form action="MenuPrincipal.html" method="post">
                <input type="submit" value="Ir al menu principal">
            </form>
            </center>
        </body>
</html>