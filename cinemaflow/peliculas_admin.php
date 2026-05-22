<?php

session_start();

include("includes/conexion.php");

if(!isset($_SESSION['id'])){
    header("Location:index.php");
}

if($_SESSION['tipo'] != 'admin'){
    header("Location:dashboard.php");
}

$sql = "SELECT * FROM peliculas
ORDER BY id DESC";

$resultado =
mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Películas Admin</title>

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

/* TITLE */

.title{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:40px;
}

.title h1{

    font-size:45px;

    font-weight:700;
}

.title span{
    color:#00BFFF;
}

/* BUTTON */

.btn-add{

    padding:15px 25px;

    border-radius:15px;

    background:
    linear-gradient(45deg,#00BFFF,#7B2CBF);

    color:white;

    text-decoration:none;

    font-weight:600;

    transition:.3s;
}

.btn-add:hover{

    transform:translateY(-4px);

    color:white;

    box-shadow:
    0 0 25px rgba(0,191,255,.5);
}

/* TABLE */

.table-container{

    background:
    rgba(255,255,255,.05);

    border:
    1px solid rgba(255,255,255,.08);

    backdrop-filter:blur(20px);

    border-radius:25px;

    overflow:hidden;
}

table{

    width:100%;

    border-collapse:collapse;
}

thead{

    background:
    linear-gradient(45deg,#00BFFF,#7B2CBF);
}

thead th{

    padding:20px;
}

tbody td{

    padding:20px;

    border-bottom:
    1px solid rgba(255,255,255,.05);
}

/* POSTER */

.poster{

    width:70px;
    height:100px;

    border-radius:12px;

    object-fit:cover;
}

/* ACTIONS */

.actions{

    display:flex;

    gap:10px;
}

.btn-edit{

    padding:10px 18px;

    border-radius:10px;

    background:#00BFFF;

    color:white;

    text-decoration:none;
}

.btn-delete{

    padding:10px 18px;

    border-radius:10px;

    background:#E50914;

    color:white;

    text-decoration:none;
}

.btn-back{

    display:inline-block;

    margin-top:30px;

    padding:15px 25px;

    border-radius:15px;

    background:
    linear-gradient(45deg,#00BFFF,#7B2CBF);

    color:white;

    text-decoration:none;
}

</style>

</head>
<body>

<div class="title">

<h1>
🎬 Gestión de <span>Películas</span>
</h1>

<a href="agregar_pelicula.php"
class="btn-add">

<i class="fa-solid fa-plus"></i>

Agregar Película

</a>

</div>

<div class="table-container">

<table>

<thead>

<tr>

<th>Poster</th>
<th>Título</th>
<th>Duración</th>
<th>Clasificación</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php while($pelicula =
mysqli_fetch_assoc($resultado)){ ?>

<tr>

<td>

<img
src="assets/posters/<?php
echo $pelicula['poster']; ?>"
class="poster">

</td>

<td>
<?php echo $pelicula['titulo']; ?>
</td>

<td>
<?php echo $pelicula['duracion']; ?>
</td>

<td>
<?php echo $pelicula['clasificacion']; ?>
</td>

<td>

<div class="actions">

<a
href="editar_pelicula.php?id=<?php echo $pelicula['id']; ?>"
class="btn-edit">

<i class="fa-solid fa-pen"></i>

</a>

<a
href="procesos/eliminar_pelicula.php?id=<?php echo $pelicula['id']; ?>"
class="btn-delete">

<i class="fa-solid fa-trash"></i>

</a>

</div>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<a href="admin.php"
class="btn-back">

<i class="fa-solid fa-arrow-left"></i>

Volver

</a>

</body>
</html>