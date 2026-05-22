<?php

session_start();

include("includes/conexion.php");

if(!isset($_SESSION['id'])){
    header("Location:index.php");
}

if($_SESSION['tipo'] != 'admin'){
    header("Location:dashboard.php");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Agregar Película</title>

<!-- Bootstrap -->
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- FontAwesome -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{

    background:#070707;

    color:white;

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    padding:40px;
}

/* FORM */

.form-container{

    width:100%;

    max-width:900px;

    background:
    rgba(255,255,255,.05);

    border:
    1px solid rgba(255,255,255,.08);

    backdrop-filter:blur(20px);

    border-radius:30px;

    padding:40px;

    box-shadow:
    0 0 40px rgba(0,0,0,.5);
}

/* TITLE */

.title{

    text-align:center;

    margin-bottom:40px;
}

.title h1{

    font-size:50px;

    font-weight:700;
}

.title span{
    color:#00BFFF;
}

/* GRID */

.grid{

    display:grid;

    grid-template-columns:
    repeat(2,1fr);

    gap:25px;
}

/* INPUTS */

.input-box{

    display:flex;

    flex-direction:column;
}

.input-box label{

    margin-bottom:10px;

    color:#ccc;
}

.input-box input,
.input-box textarea{

    background:
    rgba(255,255,255,.06);

    border:
    1px solid rgba(255,255,255,.08);

    border-radius:15px;

    padding:15px;

    color:white;

    outline:none;
}

.input-box textarea{

    resize:none;

    height:120px;
}

/* FULL */

.full{
    grid-column:1/3;
}

/* BUTTON */

.btn-save{

    width:100%;

    margin-top:35px;

    padding:18px;

    border:none;

    border-radius:18px;

    background:
    linear-gradient(45deg,#00BFFF,#7B2CBF);

    color:white;

    font-size:18px;

    font-weight:600;

    transition:.3s;
}

.btn-save:hover{

    transform:translateY(-5px);

    box-shadow:
    0 0 25px rgba(0,191,255,.5);
}

/* BACK */

.btn-back{

    display:inline-block;

    margin-top:25px;

    color:#00BFFF;

    text-decoration:none;
}

</style>

</head>
<body>

<div class="form-container">

<div class="title">

<h1>
🎬 Agregar <span>Película</span>
</h1>

</div>

<form
action="procesos/guardar_pelicula.php"
method="POST"
enctype="multipart/form-data">

<div class="grid">

<!-- TITULO -->

<div class="input-box">

<label>Título</label>

<input
type="text"
name="titulo"
required>

</div>

<!-- TITULO ORIGINAL -->

<div class="input-box">

<label>Título Original</label>

<input
type="text"
name="titulo_original"
required>

</div>

<!-- DURACION -->

<div class="input-box">

<label>Duración</label>

<input
type="text"
name="duracion"
required>

</div>

<!-- CLASIFICACION -->

<div class="input-box">

<label>Clasificación</label>

<input
type="text"
name="clasificacion"
required>

</div>

<!-- GENERO -->

<div class="input-box">

<label>Género</label>

<input
type="text"
name="genero"
required>

</div>

<!-- DIRECTOR -->

<div class="input-box">

<label>Director</label>

<input
type="text"
name="director"
required>

</div>

<!-- ACTORES -->

<div class="input-box full">

<label>Actores</label>

<input
type="text"
name="actores"
required>

</div>

<!-- DESCRIPCION -->

<div class="input-box full">

<label>Descripción</label>

<textarea
name="descripcion"
required></textarea>

</div>

<!-- POSTER -->

<div class="input-box full">

<label>Poster</label>

<input
type="file"
name="poster"
required>

</div>

</div>

<button class="btn-save">

<i class="fa-solid fa-floppy-disk"></i>

Guardar Película

</button>

</form>

<a href="peliculas_admin.php"
class="btn-back">

<i class="fa-solid fa-arrow-left"></i>

Volver

</a>

</div>

</body>
</html>