<?php

include("../includes/conexion.php");

/* DATOS */

$id = $_POST['id'];

$titulo = $_POST['titulo'];
$titulo_original = $_POST['titulo_original'];
$descripcion = $_POST['descripcion'];
$duracion = $_POST['duracion'];
$clasificacion = $_POST['clasificacion'];
$genero = $_POST['genero'];
$director = $_POST['director'];
$actores = $_POST['actores'];

/* VER POSTER */

if($_FILES['poster']['name'] != ""){

    $poster =
    $_FILES['poster']['name'];

    $temp =
    $_FILES['poster']['tmp_name'];

    move_uploaded_file(
    $temp,
    "../assets/posters/".$poster
    );

    $sql = "UPDATE peliculas SET

    titulo='$titulo',
    titulo_original='$titulo_original',
    descripcion='$descripcion',
    poster='$poster',
    duracion='$duracion',
    clasificacion='$clasificacion',
    genero='$genero',
    director='$director',
    actores='$actores'

    WHERE id='$id'";

}else{

    $sql = "UPDATE peliculas SET

    titulo='$titulo',
    titulo_original='$titulo_original',
    descripcion='$descripcion',
    duracion='$duracion',
    clasificacion='$clasificacion',
    genero='$genero',
    director='$director',
    actores='$actores'

    WHERE id='$id'";

}

mysqli_query($conn,$sql);

header("Location: ../peliculas_admin.php");

?>