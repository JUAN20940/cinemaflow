<?php

session_start();

include("../includes/conexion.php");

$usuario =
$_SESSION['id'];

$pelicula =
$_POST['pelicula_id'];

$cantidad =
$_POST['cantidad'];

$total =
$_POST['total'];

$asientos =
$_POST['asientos'];

$sql = "INSERT INTO tickets
(usuario_id,pelicula_id,
asientos,cantidad,total)

VALUES(

'$usuario',
'$pelicula',
'$asientos',
'$cantidad',
'$total'

)";

mysqli_query($conn,$sql);

header("Location: ../historial.php");

?>