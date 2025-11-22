<body>
    <?php

    require_once 'conexion.php';
    $uploadDir = 'imagenes/';
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {

        move_uploaded_file($_FILES['foto']['tmp_name'],'imagenes/'.$_FILES['foto']['name']);
        $nomf = 'imagenes/'.$_FILES['foto']['name'];
    }
    $registro = mysqli_query($conex, "update aprendiz set fot_apr='$nomf' where id_apr='{$_REQUEST['cod']}'") or die("error".mysqli_error($conex));

    if($registro){
    echo '<br><br><br><center><font face=tahoma color=orannge><h2>FOTO ACTUALIZADA CORRECTAMENTE';
}
    else{
        echo '<br><br><br><center><font face=tahoma color=purple><h2>FOTO NO SE ACTUALIZO';
    }
    ?>

    <form method="post" action="ActualizarApr_2.php">
      <input type="hidden" name="cod" value="<?php echo $_REQUEST['cod'] ?>">
     <input type=submit value=volver>
    </form>
</body>