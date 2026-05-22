<?php

include("../includes/conexion.php");

$pelicula_id = $_POST['pelicula_id'];
$fecha = $_POST['fecha'];
$horario = $_POST['horario'];
$sala = $_POST['sala'];
$precio = $_POST['precio'];

$sql = "INSERT INTO funciones(

pelicula_id,
fecha,
horario,
sala,
precio

)

VALUES(

'$pelicula_id',
'$fecha',
'$horario',
'$sala',
'$precio'

)";

mysqli_query($conn,$sql);

header("Location: ../admin.php");

?>