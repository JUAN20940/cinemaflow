<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location:index.php");
}
$cantidad = $_GET['cantidad'];
$pelicula = $_GET['pelicula'];
$totalGeneral = $_GET['total'];
$adulto = $_GET['adulto'];
$nino = $_GET['nino'];
$mayor = $_GET['mayor'];
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Seleccionar Asientos</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- FontAwesome -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{

    background:
    radial-gradient(circle at top,
    #1b1b1b,
    #050505);

    color:white;

    min-height:100vh;

    overflow-x:hidden;
}

/* HEADER */

.header{

    padding:30px 60px;

    display:flex;

    justify-content:space-between;

    align-items:center;
}

.logo{

    font-size:34px;
    font-weight:700;

    color:#00BFFF;
}

.logo span{
    color:#E50914;
}

.movie-info{

    display:flex;
    gap:20px;
    align-items:center;
}

.poster{

    width:90px;
    height:120px;

    border-radius:15px;

    overflow:hidden;

    box-shadow:0 0 20px rgba(0,0,0,.6);
}

.poster img{

    width:100%;
    height:100%;
    object-fit:cover;
}

.details h2{

    font-size:30px;
    font-weight:700;
}

.details p{
    color:#bbb;
}

/* SCREEN */

.screen-container{

    display:flex;
    justify-content:center;

    margin-top:20px;
}

.screen{

    width:70%;
    height:100px;

    background:
    linear-gradient(to bottom,
    #fff,
    #777);

    border-radius:50%;

    box-shadow:
    0 0 40px white,
    0 0 80px rgba(255,255,255,.5);

    text-align:center;

    line-height:100px;

    color:black;

    font-weight:700;

    letter-spacing:5px;

    transform:perspective(500px) rotateX(-20deg);
}

/* CINEMA */

.cinema{

    display:flex;
    flex-direction:column;
    align-items:center;

    margin-top:60px;

    gap:15px;
}

.row-seat{

    display:flex;
    gap:15px;
}

/* SEATS */

.seat{

    width:45px;
    height:45px;

    border-radius:12px 12px 8px 8px;

    background:#2e2e2e;

    cursor:pointer;

    transition:.3s;

    position:relative;

    box-shadow:
    inset 0 -5px 0 rgba(0,0,0,.4);

}

.seat::before{

    content:'';

    position:absolute;

    width:35px;
    height:8px;

    background:#444;

    top:-6px;
    left:5px;

    border-radius:10px;
}

.seat:hover{

    transform:translateY(-5px);

    box-shadow:
    0 0 15px rgba(0,191,255,.6);
}

.selected{

    background:#00BFFF;

    box-shadow:
    0 0 20px rgba(0,191,255,.9),
    0 0 40px rgba(0,191,255,.5);
}

.occupied{

    background:#E50914;

    cursor:not-allowed;

    opacity:.8;
}

/* LEGEND */

.legend{

    display:flex;

    justify-content:center;

    gap:40px;

    margin-top:40px;
}

.item{

    display:flex;
    align-items:center;
    gap:10px;
}

.color{

    width:25px;
    height:25px;

    border-radius:8px;
}

.available{
    background:#2e2e2e;
}

.selected-color{
    background:#00BFFF;
}

.occupied-color{
    background:#E50914;
}

/* SUMMARY */

.summary{

    width:450px;

    margin:50px auto;

    background:rgba(255,255,255,.05);

    border:1px solid rgba(255,255,255,.08);

    backdrop-filter:blur(20px);

    border-radius:25px;

    padding:35px;

    box-shadow:
    0 0 30px rgba(0,0,0,.4);
}

.summary h2{

    text-align:center;

    margin-bottom:30px;

    font-weight:700;
}

.line{

    display:flex;

    justify-content:space-between;

    margin-bottom:20px;

    font-size:18px;
}

.buy-btn{

    width:100%;

    padding:16px;

    border:none;

    border-radius:15px;

    background:
    linear-gradient(45deg,
    #00BFFF,
    #7B2CBF);

    color:white;

    font-size:18px;

    font-weight:600;

    margin-top:20px;

    transition:.3s;
}

.buy-btn:hover{

    transform:translateY(-4px);

    box-shadow:
    0 0 25px rgba(0,191,255,.7);
}

</style>

</head>
<body>

<!-- HEADER -->

<div class="header">

    <div class="logo">
        Cinema<span>Flow</span>
    </div>

    <div class="movie-info">

        <div class="poster">

            <img src="assets/posters/b1.jpg">

        </div>

        <div class="details">

            <h2>
                Avengers
            </h2>

            <p>
                Sala 5 • 8:30 PM • VIP
            </p>

        </div>

    </div>

</div>

<!-- SCREEN -->

<div class="screen-container">

    <div class="screen">
        SCREEN
    </div>

</div>

<!-- LEGEND -->

<div class="legend">

    <div class="item">

        <div class="color available"></div>

        Disponible

    </div>

    <div class="item">

        <div class="color selected-color"></div>

        Seleccionado

    </div>

    <div class="item">

        <div class="color occupied-color"></div>

        Ocupado

    </div>

</div>

<!-- CINEMA -->

<div class="cinema">

<?php

for($fila=1; $fila<=7; $fila++){

    echo "<div class='row-seat'>";

    for($col=1; $col<=10; $col++){

        $ocupado = rand(1,10) <= 2 ? "occupied" : "";

        echo "<div class='seat $ocupado'></div>";

    }

    echo "</div>";
}

?>

</div>

<!-- SUMMARY -->

<div class="summary">

    <h2>
        🎟️ Resumen
    </h2>

    <div class="line">

        <span>
            Asientos
        </span>

        <span id="cantidad">
            0
        </span>

    </div>

    <div class="line">

        <span>
            Precio
        </span>

       <div>

<p>
Adultos:
<?php echo $adulto; ?>
</p>

<p>
Niños:
<?php echo $nino; ?>
</p>

<p>
Adulto Mayor:
<?php echo $mayor; ?>
</p>

</div>

    </div>

    <div class="line">

        <span>
            Total
        </span>

        <span>
            $
            <span id="total">
                0
            </span>
            MXN
        </span>

    </div>

    <form action="procesos/comprar.php" method="POST">

<input type="hidden"
name="pelicula_id"
value="<?php echo $pelicula; ?>">

<input type="hidden"
name="cantidad"
value="<?php echo $cantidad; ?>">

<input type="hidden"
name="total"
value="<?php echo $totalGeneral; ?>">

<input type="hidden"
name="asientos"
id="asientosInput">

<button class="buy-btn">

        <i class="fa-solid fa-ticket"></i>

        Confirmar Compra

    </form>

</div>

<script>

const seats =
document.querySelectorAll('.seat:not(.occupied)');

const cantidad =
<?php echo $cantidad; ?>;

const cantidadText =
document.getElementById('cantidad');

const total =
document.getElementById('total');



seats.forEach(seat => {

    seat.addEventListener('click', () => {

        const seleccionados =
        document.querySelectorAll('.seat.selected');

        if(
            seleccionados.length >= cantidad &&
            !seat.classList.contains('selected')
        ){

            alert(
            "Solo puedes seleccionar "
            + cantidad +
            " asientos");

            return;

        }

        seat.classList.toggle('selected');

        actualizar();

    });

});

function actualizar(){

    const seleccionados =
    document.querySelectorAll('.seat.selected');

    cantidadText.innerText =
seleccionados.length;

let lista = [];

seleccionados.forEach((seat,index)=>{

    lista.push("A"+(index+1));

});

document.getElementById(
'asientosInput'
).value = lista.join(',');

    total.innerText =
<?php echo $totalGeneral; ?>;

}

</script>

</body>
</html>