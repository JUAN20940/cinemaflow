<?php

session_start();

include("includes/conexion.php");

if(!isset($_SESSION['id'])){
    header("Location:index.php");
}

$id = $_GET['id'];

$sql = "SELECT * FROM peliculas
WHERE id='$id'";

$resultado =
mysqli_query($conn,$sql);

$pelicula =
mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Editar Película</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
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

    padding:40px;
}

/* CONTAINER */

.container-box{

    max-width:1000px;

    margin:auto;

    background:
    rgba(255,255,255,.05);

    border:
    1px solid rgba(255,255,255,.08);

    backdrop-filter:blur(20px);

    border-radius:30px;

    padding:40px;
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

textarea{

    resize:none;

    height:120px;
}

.full{
    grid-column:1/3;
}

/* POSTER */

.poster-preview{

    width:220px;

    border-radius:20px;

    margin-top:20px;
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

<div class="container-box">

<div class="title">

<h1>
✏️ Editar <span>Película</span>
</h1>

</div>

<form
action="procesos/actualizar_pelicula.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="id"
value="<?php echo $pelicula['id']; ?>">

<div class="grid">

<!-- TITULO -->

<div class="input-box">

<label>Título</label>

<input
type="text"
name="titulo"
value="<?php echo $pelicula['titulo']; ?>"
required>

</div>

<!-- TITULO ORIGINAL -->

<div class="input-box">

<label>Título Original</label>

<input
type="text"
name="titulo_original"
value="<?php echo $pelicula['titulo_original']; ?>"
required>

</div>

<!-- DURACION -->

<div class="input-box">

<label>Duración</label>

<input
type="text"
name="duracion"
value="<?php echo $pelicula['duracion']; ?>"
required>

</div>

<!-- CLASIFICACION -->

<div class="input-box">

<label>Clasificación</label>

<input
type="text"
name="clasificacion"
value="<?php echo $pelicula['clasificacion']; ?>"
required>

</div>

<!-- GENERO -->

<div class="input-box">

<label>Género</label>

<input
type="text"
name="genero"
value="<?php echo $pelicula['genero']; ?>"
required>

</div>

<!-- DIRECTOR -->

<div class="input-box">

<label>Director</label>

<input
type="text"
name="director"
value="<?php echo $pelicula['director']; ?>"
required>

</div>

<!-- ACTORES -->

<div class="input-box full">

<label>Actores</label>

<input
type="text"
name="actores"
value="<?php echo $pelicula['actores']; ?>"
required>

</div>

<!-- DESCRIPCION -->

<div class="input-box full">

<label>Descripción</label>

<textarea
name="descripcion"
required><?php echo $pelicula['descripcion']; ?></textarea>

</div>

<!-- POSTER -->

<div class="input-box full">

<label>Nuevo Poster</label>

<input
type="file"
name="poster">

<img
src="assets/posters/<?php echo $pelicula['poster']; ?>"
class="poster-preview">

</div>

</div>

<button class="btn-save">

<i class="fa-solid fa-floppy-disk"></i>

Actualizar Película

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