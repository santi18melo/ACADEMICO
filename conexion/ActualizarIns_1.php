<html>
    <head>
        <link rel="stylesheet" href="registroConsultado.css">
    </head>
        <body>
            <br><br><br>
            <font face=tahoma color="purple"></font>
            <center>
                <form action="instructorConsultado.php" method="get">
                <h1> Consultar Instructor </h1>
                    <b> Ingrese el codigo del instructor a consultar:
                    <br><br>
                    <input type="text" name="cod_ins" size="5"><br><br>
                    <input type="submit" value="consultar instructor"> 
                    </b>
                </form>
                <br>
            <form action="MenuPrincipal.html" method="post">
                <input type="submit" value="Ir al menu principal">
            </form>
            </center>
        </body>
</html>


<?php
require_once 'conexion.php';

// Consulta con el ID recibido por GET o POST (?cod=)
$registro = mysqli_query($conex, "SELECT * FROM instructor WHERE id_ins = '{$_REQUEST['cod_ins']}'") 
    or die("Error: ".mysqli_error($conex));

if ($reg = mysqli_fetch_array($registro)) {
    echo '<center><div class="container">';
    echo '<h2>Ficha Técnica del Instructor</h2>';
    echo '<div class="dato"><b>ID:</b> ' . $reg['id_ins'] . '</div>';
    echo '<div class="dato"><b>Nombre:</b> ' . $reg['nom_ins'] . '</div>';
    echo '<div class="dato"><b>Apellido:</b> ' . $reg['ape_ins'] . '</div>';
    echo '<div class="dato"><b>correo:</b> ' . $reg['correo'] . '</div>';
    echo '<div class="dato"><b>telefono:</b> ' . $reg['telefono'] . '</div>';
    echo '<div class="dato"><b>area de especializacion:</b> ' . $reg['are_ins'] . '</div>';
    echo '<div class="dato"><b>Fecha de contrato:<b></b> ' . $reg['fec_con'] . '</div>';
    echo '<div class="dato"><b>Tipo de Contrato:</b> ' . $reg['tip_con'] . '</div></center>';
    echo '</div>';
} else {
    echo '<center><h3 style="color:red;">El registro del instructor no existe</h3></center>';
}

mysqli_close($conex);
?>








<form action="actualizarIns_2.php" method="post">
<font color=blue>
    ingrese el codigo del instructor a actualizar:<br><br>
    <input type="text" name="cod" size="5">
    <input type="submit" value="buscar"><br><br>
</body>
</html>