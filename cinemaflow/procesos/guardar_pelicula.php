<?php

include("../includes/conexion.php");

/* DATOS */

$titulo = $_POST['titulo'];
$titulo_original = $_POST['titulo_original'];
$descripcion = $_POST['descripcion'];
$duracion = $_POST['duracion'];
$clasificacion = $_POST['clasificacion'];
$genero = $_POST['genero'];
$director = $_POST['director'];
$actores = $_POST['actores'];

/* IMAGEN */

$poster = $_FILES['poster']['name'];

$temp = $_FILES['poster']['tmp_name'];

move_uploaded_file(
$temp,
"../assets/posters/".$poster
);

/* INSERT */

$sql = "INSERT INTO peliculas(

titulo,
titulo_original,
descripcion,
poster,
duracion,
clasificacion,
genero,
director,
actores

)

VALUES(

'$titulo',
'$titulo_original',
'$descripcion',
'$poster',
'$duracion',
'$clasificacion',
'$genero',
'$director',
'$actores'

)";

mysqli_query($conn,$sql);

header("Location: ../peliculas_admin.php");

?>