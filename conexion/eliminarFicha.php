<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Ficha</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e1f28, #3a3b4c);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: rgba(255,255,255,0.95);
            color: #333;
            padding: 35px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        h1 {
            color: #8e44ad;
            margin-bottom: 25px;
        }
        input[type="text"] {
            width: 60%;
            padding: 10px;
            margin: 15px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
            transition: border 0.3s, box-shadow 0.3s;
        }
        input[type="text"]:focus {
            border-color: #2980b9;
            box-shadow: 0 0 8px rgba(41,128,185,0.3);
            outline: none;
        }
        input[type="submit"] {
            background: #8e44ad;
            color: #fff;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-size: 1rem;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        input[type="submit"]:hover {
            background: #e67e22;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        a {
            color: #2980b9;
            text-decoration: none;
            font-weight: bold;
        }
        .mensaje {
            margin-top: 15px;
            font-weight: bold;
            color: green;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Eliminar Ficha</h1>

        <form action="eliminarFicha.php" method="get">
            <b>Ingrese el código de la ficha a eliminar:</b><br>
            <input type="text" name="id_fic" required><br>
            <input type="submit" value="Eliminar Ficha">
        </form>

        <form action="MenuPrincipal.php" method="post">
            <input type="submit" value="Ir al menú principal">
        </form>

        <?php
        require_once 'Conexion.php';

        if (isset($_GET['id_fic']) && !empty($_GET['id_fic'])) {
            $id = intval($_GET['id_fic']);  // seguridad: convertir a entero

            $sql = "DELETE FROM ficha WHERE id_fic = $id";
            if (mysqli_query($conex, $sql)) {
                echo "<div class='mensaje'>Ficha eliminada correctamente. <a href='listarFicha.php'>Volver</a></div>";
            } else {
                echo "<div class='mensaje' style='color:red;'>Error: " . mysqli_error($conex) . "</div>";
            }
        } else if (isset($_GET['id_fic'])) {
            echo "<div class='mensaje' style='color:red;'>No se recibió un ID válido.</div>";
        }
        ?>
    </div>
</body>
</html>
