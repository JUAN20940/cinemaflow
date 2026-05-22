<?php

session_start();

include("includes/conexion.php");

if(!isset($_SESSION['id'])){
    header("Location:index.php");
}

$id = $_SESSION['id'];

$sql = "SELECT tickets.*,
peliculas.titulo,
peliculas.poster

FROM tickets

INNER JOIN peliculas
ON tickets.pelicula_id =
peliculas.id

WHERE usuario_id='$id'

ORDER BY tickets.id DESC";

$resultado =
mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Historial</title>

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

    margin-bottom:40px;
}

.title h1{

    font-size:50px;
    font-weight:700;
}

.title span{
    color:#00BFFF;
}

/* TABLE */

.table-container{

    background:rgba(255,255,255,.05);

    border:1px solid rgba(255,255,255,.08);

    backdrop-filter:blur(15px);

    border-radius:25px;

    overflow:hidden;

    box-shadow:
    0 0 30px rgba(0,0,0,.5);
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

    font-size:18px;
}

tbody tr{

    border-bottom:
    1px solid rgba(255,255,255,.05);

    transition:.3s;
}

tbody tr:hover{

    background:
    rgba(255,255,255,.03);
}

tbody td{

    padding:20px;

    vertical-align:middle;
}

/* POSTER */

.poster{

    width:70px;
    height:100px;

    border-radius:12px;

    object-fit:cover;
}

/* BADGE */

.badge-custom{

    background:#00BFFF;

    padding:10px 18px;

    border-radius:20px;

    font-size:14px;
}

/* TOTAL */

.total{

    color:#00BFFF;

    font-weight:700;
}

/* BUTTON */

.btn-back{

    display:inline-block;

    margin-top:30px;

    padding:15px 30px;

    border-radius:15px;

    background:
    linear-gradient(45deg,#00BFFF,#7B2CBF);

    color:white;

    text-decoration:none;

    font-weight:600;

    transition:.3s;
}

.btn-back:hover{

    transform:translateY(-4px);

    color:white;

    box-shadow:
    0 0 25px rgba(0,191,255,.6);
}

</style>

</head>
<body>

<div class="title">

<h1>
🎟️ Mi <span>Historial</span>
</h1>

</div>

<div class="table-container">

<table>

<thead>

<tr>

<th>Poster</th>
<th>Película</th>
<th>Asientos</th>
<th>Cantidad</th>
<th>Total</th>
<th>Fecha</th>
<th>Estado</th>

</tr>

</thead>

<tbody>

<?php while($ticket =
mysqli_fetch_assoc($resultado)){ ?>

<tr>

<td>

<img
src="assets/posters/<?php
echo $ticket['poster']; ?>"
class="poster">

</td>

<td>
<?php echo $ticket['titulo']; ?>
</td>

<td>
<?php echo $ticket['asientos']; ?>
</td>

<td>
<?php echo $ticket['cantidad']; ?>
</td>

<td class="total">

$
<?php echo $ticket['total']; ?>
MXN

</td>

<td>
<?php echo $ticket['fecha']; ?>
</td>

<td>

<span class="badge-custom">

Confirmado

</span>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<a href="dashboard.php"
class="btn-back">

<i class="fa-solid fa-arrow-left"></i>

Volver al Dashboard

</a>

</body>
</html>