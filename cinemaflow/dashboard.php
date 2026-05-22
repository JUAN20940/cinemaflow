<?php

session_start();

include("includes/conexion.php");

if(!isset($_SESSION['id'])){
    header("Location:index.php");
}

$sql = "SELECT * FROM peliculas";
$resultado = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CinemaFlow</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- FontAwesome -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
    overflow-x:hidden;
}

/* NAVBAR */

.navbar{

    position:fixed;
    width:100%;
    z-index:999;

    padding:20px 50px;

    background:rgba(0,0,0,.4);

    backdrop-filter:blur(12px);

}

.logo{

    font-size:32px;
    font-weight:700;

    color:#00BFFF;
}

.logo span{
    color:#E50914;
}

.nav-link{

    color:white !important;

    margin-left:25px;

    font-size:17px;

    transition:.3s;
}

.nav-link:hover{
    color:#00BFFF !important;
}

/* HERO */

.hero{

    height:100vh;

    background:
    linear-gradient(to right,
    rgba(0,0,0,.95),
    rgba(0,0,0,.4)),
    url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1974&auto=format&fit=crop');

    background-size:cover;
    background-position:center;

    display:flex;
    align-items:center;

    padding:0 80px;
}

.hero-content{

    max-width:650px;

    animation:fade 1.2s ease;
}

@keyframes fade{

    from{
        opacity:0;
        transform:translateY(40px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

.hero span{

    color:#00BFFF;

    font-size:18px;
}

.hero h1{

    font-size:90px;
    font-weight:700;

    line-height:90px;

    margin:20px 0;
}

.hero p{

    color:#d1d1d1;

    font-size:20px;

    margin-bottom:35px;
}

/* BUTTONS */

.btn-custom{

    padding:16px 35px;

    border:none;

    border-radius:12px;

    font-weight:600;

    margin-right:15px;

    transition:.3s;
}

.btn-ticket{

    background:linear-gradient(45deg,#00BFFF,#7B2CBF);

    color:white;

    box-shadow:0 0 20px rgba(0,191,255,.5);
}

.btn-ticket:hover{

    transform:translateY(-5px);

    box-shadow:0 0 30px rgba(0,191,255,.8);
}

.btn-trailer{

    background:rgba(255,255,255,.08);

    color:white;

    border:1px solid rgba(255,255,255,.2);

    backdrop-filter:blur(10px);
}

.btn-trailer:hover{
    background:white;
    color:black;
}

/* TITULO */

.section-title{

    padding:50px 60px 20px;
}

.section-title h2{

    font-size:40px;
    font-weight:700;
}

/* MOVIES */

.movies{

    display:flex;

    gap:25px;

    overflow-x:auto;

    padding:20px 60px 80px;

    scroll-behavior:smooth;
}

.movies::-webkit-scrollbar{
    display:none;
}

/* CARD */

.movie-card{

    min-width:280px;

    height:420px;

    position:relative;

    border-radius:25px;

    overflow:hidden;

    transition:.4s;

    cursor:pointer;

    background:#111;
}

.movie-card:hover{

    transform:scale(1.08);

    box-shadow:
    0 0 30px rgba(0,191,255,.4),
    0 0 60px rgba(123,44,191,.4);
}

.movie-card img{

    width:100%;
    height:100%;

    object-fit:cover;
}

/* OVERLAY */

.overlay{

    position:absolute;

    bottom:0;

    width:100%;

    padding:20px;

    background:
    linear-gradient(to top,
    rgba(0,0,0,.95),
    transparent);
}

.overlay h3{

    font-size:26px;
    font-weight:700;
}

.overlay p{

    font-size:14px;

    color:#ccc;

    margin:10px 0;
}

.badge-custom{

    background:#7B2CBF;

    padding:7px 14px;

    border-radius:20px;

    font-size:13px;
}

/* BUTTON */

.buy-btn{

    width:100%;

    margin-top:15px;

    border:none;

    padding:12px;

    border-radius:12px;

    background:linear-gradient(45deg,#00BFFF,#7B2CBF);

    color:white;

    font-weight:600;

    transition:.3s;
}

.buy-btn:hover{

    transform:scale(1.03);
}

/* USER */

.user{

    color:#00BFFF;
    font-weight:600;
}
.admin-btn{

    background:
    linear-gradient(45deg,#E50914,#7B2CBF);

    padding:10px 18px;

    border-radius:12px;

    font-weight:600;

    transition:.3s;

    margin-left:15px;
}

.admin-btn:hover{

    transform:translateY(-3px);

    box-shadow:
    0 0 20px rgba(229,9,20,.5);

    color:white !important;
}
</style>

</head>
<body>

<!-- NAVBAR -->
 

<nav class="navbar navbar-expand-lg">

<div class="container-fluid">

    <a class="navbar-brand logo">
        Cinema<span>Flow</span>
    </a>

    <div>

        <a class="nav-link d-inline" href="">
            Cartelera
        </a>

        <a class="nav-link d-inline" href="">
            Estrenos
        </a>

        <a class="nav-link d-inline" href="">
            Dulcería
        </a>

        <a class="nav-link d-inline" href="">
            Mi Cuenta
        </a>

        <a class="nav-link d-inline user">
            👤 <?php echo $_SESSION['nombre']; ?>
        </a>
        <?php if($_SESSION['tipo'] == 'admin'){ ?>

        <a class="nav-link d-inline admin-btn"
         href="admin.php">

       <i class="fa-solid fa-user-shield"></i>

Panel Admin

</a>

<?php } ?>
        <a class="nav-link d-inline" href="logout.php">
            Salir
        </a>

    </div>

</div>

</nav>

<!-- HERO -->

<section class="hero">

<div class="hero-content">

    <span>
        🔥 Película Destacada
    </span>

    <h1>
        AVENGERS
    </h1>

    <p>
        Vive la experiencia cinematográfica más épica
        con sonido envolvente y salas premium.
    </p>

    <a href="detalle_pelicula.php?id=1"
class="btn-custom btn-ticket text-decoration-none">

<i class="fa-solid fa-ticket"></i>

Comprar Boletos

</a>

        

    <button class="btn-custom btn-trailer">

        <i class="fa-solid fa-play"></i>

        Ver Trailer

    </button>

</div>

</section>

<!-- CARTELERA -->

<div class="section-title">

    <h2>
        🍿 En Cartelera
    </h2>

</div>

<!-- MOVIES -->

<div class="movies">

<?php while($pelicula = mysqli_fetch_assoc($resultado)){ ?>

<div class="movie-card">

    <img src="assets/posters/<?php echo $pelicula['poster']; ?>">

    <div class="overlay">

        <h3>
            <?php echo $pelicula['titulo']; ?>
        </h3>

        <p>
            <?php echo $pelicula['duracion']; ?>
        </p>

        <span class="badge-custom">
            <?php echo $pelicula['clasificacion']; ?>
        </span>

        <a href="detalle_pelicula.php?id=<?php echo $pelicula['id']; ?>" class="buy-btn d-block text-center text-decoration-none">

            <i class="fa-solid fa-ticket"></i>

            Comprar Ticket

        </a>

    </div>

</div>

<?php } ?>

</div>

</body>
</html>