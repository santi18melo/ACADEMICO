<?php
// Configuración de la conexión
$host = "localhost";
$user = "root"; // Cambia si tu usuario es distinto
$pass = "";     // Cambia si tienes contraseña
$dbname = "academico_sena";

// Conectar al servidor MySQL
$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Crear la base de datos
$sql = "DROP DATABASE IF EXISTS $dbname";
mysqli_query($conn, $sql);

$sql = "CREATE DATABASE $dbname";
mysqli_query($conn, $sql);

// Seleccionar la base de datos
mysqli_select_db($conn, $dbname);

// Crear tabla instructor
$sql = "CREATE TABLE instructor (
    id_ins INT AUTO_INCREMENT PRIMARY KEY,
    nom_ins VARCHAR(30) NOT NULL,
    ape_ins VARCHAR(30) NOT NULL,
    correo VARCHAR(50) UNIQUE,
    telefono CHAR(10),
    are_ins VARCHAR(30),
    fec_con DATE NOT NULL,
    tip_con VARCHAR(20),
    ciu_res VARCHAR(30),
    fot_ins VARCHAR(100)
) ENGINE=InnoDB";
mysqli_query($conn, $sql);

// Insertar datos en instructor
$sql = "INSERT INTO instructor (nom_ins, ape_ins, correo, telefono, are_ins, fec_con, tip_con, ciu_res) VALUES
('JUAN', 'PEREZ RAMIREZ', 'juanperez@ejemplo.com', '3012345678', 'MATEMÁTICAS', '2012-03-15', 'FIJO', 'CHAPINERO'),
('MARIA', 'GOMEZ LOPEZ', 'mariagomez@ejemplo.com', '3109876543', 'FÍSICA', '2015-07-22', 'CONTRATO', 'TEUSAQUILLO'),
('CARLOS', 'RODRIGUEZ DIAZ', 'carlosrodriguez@ejemplo.com', '3123456789', 'QUÍMICA', '2018-11-05', 'FIJO', 'BOSA')";
mysqli_query($conn, $sql);

// Crear tabla ficha
$sql = "CREATE TABLE ficha (
    id_fic INT AUTO_INCREMENT PRIMARY KEY,
    numero CHAR(7) UNIQUE,
    nombre VARCHAR(50),
    id_ins INT,
    FOREIGN KEY (id_ins) REFERENCES instructor(id_ins)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB";
mysqli_query($conn, $sql);

// Insertar datos en ficha
$sql = "INSERT INTO ficha (numero, nombre, id_ins) VALUES
('1010001','PROGRAMACIÓN WEB',1),
('1020002','ADMINISTRACIÓN DE REDES',2),
('1030003','LABORATORIO DE QUÍMICA',3),
('1040004','BASES DE DATOS',1)";
mysqli_query($conn, $sql);

// Crear tabla aprendiz
$sql = "CREATE TABLE aprendiz (
    id_apr INT AUTO_INCREMENT PRIMARY KEY,
    nom_apr VARCHAR(30) NOT NULL,
    ape_apr VARCHAR(30) NOT NULL,
    tdo_apr VARCHAR(20),
    ndo_apr VARCHAR(15),
    tel_apr VARCHAR(15),
    fot_apr VARCHAR(100),
    id_fic INT,
    FOREIGN KEY (id_fic) REFERENCES ficha(id_fic)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB";
mysqli_query($conn, $sql);

// Insertar datos en aprendiz
$sql = "INSERT INTO aprendiz (nom_apr, ape_apr, tdo_apr, ndo_apr, tel_apr, fot_apr, id_fic) VALUES
('ANDREA', 'LOPEZ', 'CC', '1234567890', '3001234567', NULL, 1),
('JUAN', 'HERRERA', 'TI', '9876543210', '3019876543', NULL, 1),
('SANDRA', 'MARTINEZ', 'CC', '1122334455', '3021122334', NULL, 2),
('PEDRO', 'GUTIERREZ', 'TI', '5566778899', '3035566778', NULL, 3)";
mysqli_query($conn, $sql);

// Crear tabla matricula
$sql = "CREATE TABLE matricula (
    id_mat INT AUTO_INCREMENT PRIMARY KEY,
    id_apr INT,
    fin_apr VARCHAR(30),
    est_apr VARCHAR(30),
    fec_apr DATE,
    eps_apr VARCHAR(30),
    doc_apr CHAR(3),
    pic_apr DATE,
    FOREIGN KEY (id_apr) REFERENCES aprendiz(id_apr)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB";
mysqli_query($conn, $sql);

// Insertar datos en matricula
$sql = "INSERT INTO matricula (id_apr, fin_apr, est_apr, fec_apr, eps_apr, doc_apr, pic_apr) VALUES
(1,'PROGRAMACIÓN WEB','Activo','2024-01-10','SURA','CC','2023-12-15'),
(2,'PROGRAMACIÓN WEB','Activo','2024-02-12','SANITAS','CC','2024-01-05'),
(3,'ADMI DENISTRACIÓN DE REDES','Inactivo','2023-08-20','COMPENSAR','TI','2023-07-30'),
(4,'LABORATORIO QUÍMICA','Activo','2024-03-05','NUEVA EPS','CC','2024-02-10')";
mysqli_query($conn, $sql);

echo "Base de datos, tablas y datos actualizados correctamente.";

mysqli_close($conn);
?>
ActualizarApr_2.php 