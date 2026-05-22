<?php

session_start();

include("includes/conexion.php");

if($_SESSION['tipo'] != 'admin'){
    header("Location:dashboard.php");
}

$peliculas =
mysqli_query($conn,
"SELECT * FROM peliculas");

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Crear Función</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

body{

    background:#070707;

    color:white;

    font-family:'Poppins',sans-serif;

    padding:40px;
}

/* BOX */

.box{

    max-width:700px;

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

    margin-bottom:35px;
}

.title h1{

    font-size:45px;

    font-weight:700;
}

.title span{
    color:#00BFFF;
}

/* INPUTS */

.input-box{

    margin-bottom:25px;
}

.input-box label{

    display:block;

    margin-bottom:10px;

    color:#ccc;
}

.input-box input,
.input-box select{

    width:100%;

    padding:15px;

    border:none;

    border-radius:15px;

    background:
    rgba(255,255,255,.06);

    color:white;

    outline:none;
}

/* BUTTON */

.btn-save{

    width:100%;

    padding:18px;

    border:none;

    border-radius:18px;

    background:
    linear-gradient(45deg,#00BFFF,#7B2CBF);

    color:white;

    font-size:18px;

    font-weight:600;
}

</style>

</head>
<body>

<div class="box">

<div class="title">

<h1>
📅 Crear <span>Función</span>
</h1>

</div>

<form
action="procesos/guardar_funcion.php"
method="POST">

<!-- PELICULA -->

<div class="input-box">

<label>Película</label>

<select name="pelicula_id" required>

<option value="">
Selecciona una película
</option>

<?php while($p =
mysqli_fetch_assoc($peliculas)){ ?>

<option
value="<?php echo $p['id']; ?>">

<?php echo $p['titulo']; ?>

</option>

<?php } ?>

</select>

</div>

<!-- FECHA -->

<div class="input-box">

<label>Fecha</label>

<input
type="date"
name="fecha"
required>

</div>

<!-- HORARIO -->

<div class="input-box">

<label>Horario</label>

<input
type="time"
name="horario"
required>

</div>

<!-- SALA -->

<div class="input-box">

<label>Sala</label>

<select name="sala" required>

<option>Sala 1</option>
<option>Sala 2</option>
<option>Sala 3</option>
<option>VIP</option>

</select>

</div>

<!-- PRECIO -->

<div class="input-box">

<label>Precio Base</label>

<input
type="number"
name="precio"
required>

</div>

<button class="btn-save">

🎬 Guardar Función

</button>

</form>

</div>

</body>
</html>