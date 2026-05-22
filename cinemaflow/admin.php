<?php

session_start();

include("includes/conexion.php");

if(!isset($_SESSION['id'])){
    header("Location:index.php");
}

if($_SESSION['tipo'] != 'admin'){
    header("Location:dashboard.php");
}

/* TOTAL PELICULAS */

$peliculas =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM peliculas")
);

/* TOTAL USUARIOS */

$usuarios =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM usuarios")
);

/* TOTAL TICKETS */

$tickets =
mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM tickets")
);

/* GANANCIAS */

$ventas =
mysqli_query($conn,
"SELECT SUM(total) as total FROM tickets");

$totalVentas =
mysqli_fetch_assoc($ventas);

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Panel</title>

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

    display:flex;
}

/* SIDEBAR */

.sidebar{

    width:280px;

    height:100vh;

    background:
    rgba(255,255,255,.05);

    border-right:
    1px solid rgba(255,255,255,.08);

    backdrop-filter:blur(20px);

    padding:30px;

    position:fixed;
}

.logo{

    font-size:35px;

    font-weight:700;

    margin-bottom:50px;

    color:#00BFFF;
}

.logo span{
    color:#E50914;
}

.menu{

    display:flex;

    flex-direction:column;

    gap:20px;
}

.menu a{

    padding:15px 20px;

    border-radius:15px;

    color:white;

    text-decoration:none;

    transition:.3s;
}

.menu a:hover{

    background:
    linear-gradient(45deg,
    #00BFFF,
    #7B2CBF);

    transform:translateX(5px);
}

/* CONTENT */

.content{

    margin-left:280px;

    width:100%;

    padding:40px;
}

/* TITLE */

.title h1{

    font-size:50px;
    font-weight:700;
}

.title span{
    color:#00BFFF;
}

/* CARDS */

.cards{

    display:grid;

    grid-template-columns:
    repeat(4,1fr);

    gap:25px;

    margin-top:40px;
}

.card-box{

    background:
    rgba(255,255,255,.05);

    border:
    1px solid rgba(255,255,255,.08);

    backdrop-filter:blur(20px);

    border-radius:25px;

    padding:30px;

    transition:.3s;
}

.card-box:hover{

    transform:translateY(-8px);

    box-shadow:
    0 0 30px rgba(0,191,255,.2);
}

.card-box i{

    font-size:40px;

    margin-bottom:20px;

    color:#00BFFF;
}

.card-box h2{

    font-size:40px;

    font-weight:700;
}

.card-box p{
    color:#bbb;
}

/* QUICK ACTIONS */

.actions{

    margin-top:50px;
}

.actions h2{

    margin-bottom:25px;

    font-size:35px;

    font-weight:700;
}

.buttons{

    display:flex;

    gap:20px;

    flex-wrap:wrap;
}

.btn-action{

    padding:18px 30px;

    border-radius:18px;

    background:
    linear-gradient(45deg,
    #00BFFF,
    #7B2CBF);

    color:white;

    text-decoration:none;

    font-weight:600;

    transition:.3s;
}

.btn-action:hover{

    transform:translateY(-5px);

    color:white;

    box-shadow:
    0 0 25px rgba(0,191,255,.5);
}

</style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">

Cinema<span>Flow</span>

</div>

<div class="menu">

<a href="">
<i class="fa-solid fa-chart-line"></i>
 Dashboard
</a>

<a href="peliculas_admin.php">
<i class="fa-solid fa-film"></i>
 Películas
</a>

<a href="">
<i class="fa-solid fa-calendar"></i>
 Funciones
</a>

<a href="">
<i class="fa-solid fa-users"></i>
 Usuarios
</a>

<a href="">
<i class="fa-solid fa-ticket"></i>
 Tickets
</a>

<a href="dashboard.php">
<i class="fa-solid fa-house"></i>
 Volver
</a>

</div>

</div>

<!-- CONTENT -->

<div class="content">

<div class="title">

<h1>
👑 Admin <span>Dashboard</span>
</h1>

</div>

<!-- CARDS -->

<div class="cards">

<div class="card-box">

<i class="fa-solid fa-film"></i>

<h2>
<?php echo $peliculas; ?>
</h2>

<p>
Películas
</p>

</div>

<div class="card-box">

<i class="fa-solid fa-users"></i>

<h2>
<?php echo $usuarios; ?>
</h2>

<p>
Usuarios
</p>

</div>

<div class="card-box">

<i class="fa-solid fa-ticket"></i>

<h2>
<?php echo $tickets; ?>
</h2>

<p>
Tickets Vendidos
</p>

</div>

<div class="card-box">

<i class="fa-solid fa-dollar-sign"></i>

<h2>

$
<?php
echo number_format(
$totalVentas['total'],
2
);
?>

</h2>

<p>
Ganancias
</p>

</div>

</div>

<!-- ACTIONS -->

<div class="actions">

<h2>
⚡ Acciones rápidas
</h2>

<div class="buttons">

<a href="agregar_pelicula.php"
class="btn-action">

<i class="fa-solid fa-plus"></i>

Agregar Película

</a>

<a href="crear_funcion.php"
class="btn-action">

<i class="fa-solid fa-calendar-plus"></i>

Crear Función

</a>

<a href="estadisticas.php"
class="btn-action">

<i class="fa-solid fa-chart-column"></i>

Ver Estadísticas

</a>

</div>

</div>

</div>

</body>
</html>