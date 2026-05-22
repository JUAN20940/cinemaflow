<?php

include("../includes/conexion.php");

$id = $_GET['id'];

/* ELIMINAR */

$sql = "DELETE FROM peliculas
WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location: ../peliculas_admin.php");

?>