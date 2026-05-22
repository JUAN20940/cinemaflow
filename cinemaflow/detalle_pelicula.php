<?php
session_start();

include("includes/conexion.php");

if(!isset($_SESSION['id'])){
    header("Location:index.php");
    exit;
}

// Sanitizar id
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM peliculas WHERE id='$id'";
$resultado = mysqli_query($conn, $sql);

if(!$resultado || mysqli_num_rows($resultado) == 0){
    echo "Película no encontrada.";
    exit;
}

$pelicula = mysqli_fetch_assoc($resultado);

// Obtener todas las funciones ordenadas por fecha y horario
$funciones_all = mysqli_query($conn,
    "SELECT * FROM funciones
     WHERE pelicula_id='$id'
     ORDER BY fecha ASC, horario ASC"
);

// Agrupar por fecha
$grupos = [];
if($funciones_all){
    while($row = mysqli_fetch_assoc($funciones_all)){
        $grupos[$row['fecha']][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo htmlspecialchars($pelicula['titulo']); ?></title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- FontAwesome -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
/* (mantengo tu CSS original) */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}
body{
    background:#070707;
    color:white;
}
/* HERO */
.hero{
    min-height:100vh;
    background:
    linear-gradient(to right,
    rgba(0,0,0,.95),
    rgba(0,0,0,.7)),
    url('assets/posters/<?php echo htmlspecialchars($pelicula['poster']); ?>');
    background-size:cover;
    background-position:center;
    padding:60px;
}
/* CONTENT */
.content{
    display:flex;
    gap:50px;
    align-items:center;
    margin-top:80px;
}
/* POSTER */
.poster{
    width:320px;
    height:470px;
    border-radius:25px;
    overflow:hidden;
    box-shadow:
    0 0 40px rgba(0,0,0,.7);
}
.poster img{
    width:100%;
    height:100%;
    object-fit:cover;
}
/* INFO */
.info{
    max-width:700px;
}
.info h1{
    font-size:70px;
    font-weight:700;
}
.info p{
    color:#d1d1d1;
    margin:25px 0;
    line-height:30px;
    font-size:18px;
}
/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
    margin-top:30px;
}
.card-info{
    background:rgba(255,255,255,.06);
    border:1px solid rgba(255,255,255,.08);
    backdrop-filter:blur(10px);
    border-radius:18px;
    padding:20px;
}
.card-info h5{
    color:#00BFFF;
}
/* HORARIOS */
.section{
    margin-top:50px;
}
.section h3{
    margin-bottom:20px;
    font-size:32px;
    font-weight:700;
}
.days{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}
.day{
    padding:15px 25px;
    background:#111;
    border-radius:15px;
    border:1px solid rgba(255,255,255,.08);
    cursor:pointer;
    transition:.3s;
}
.day:hover{
    background:#00BFFF;
    transform:translateY(-4px);
}
/* HORAS */
.hours{
    display:flex;
    gap:15px;
    margin-top:20px;
    flex-wrap:wrap;
}
.hour{
    padding:15px 30px;
    background:
    linear-gradient(45deg,#00BFFF,#7B2CBF);
    border-radius:15px;
    cursor:pointer;
    transition:.3s;
    font-weight:600;
}
.hour:hover{
    transform:scale(1.05);
}
/* TICKETS */
.tickets{
    margin-top:60px;
    background:rgba(255,255,255,.05);
    border-radius:25px;
    padding:35px;
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,.08);
}
.ticket-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}
.controls{
    display:flex;
    align-items:center;
    gap:15px;
}
.btn-number{
    width:40px;
    height:40px;
    border:none;
    border-radius:10px;
    background:#00BFFF;
    color:white;
    font-size:20px;
    font-weight:bold;
}
.count{
    font-size:20px;
    width:30px;
    text-align:center;
}
.total{
    margin-top:30px;
    font-size:30px;
    font-weight:700;
    text-align:right;
}
/* BUTTON */
.btn-next{
    width:100%;
    margin-top:30px;
    padding:18px;
    border:none;
    border-radius:18px;
    background:
    linear-gradient(45deg,#00BFFF,#7B2CBF);
    color:white;
    font-size:20px;
    font-weight:600;
    transition:.3s;
}
.btn-next:hover{
    transform:translateY(-5px);
    box-shadow:
    0 0 25px rgba(0,191,255,.6);
}
</style>

</head>
<body>

<div class="hero">
  <div class="content">

    <!-- POSTER -->
    <div class="poster">
      <img src="assets/posters/<?php echo htmlspecialchars($pelicula['poster']); ?>" alt="<?php echo htmlspecialchars($pelicula['titulo']); ?>">
    </div>

    <!-- INFO -->
    <div class="info">
      <h1><?php echo htmlspecialchars($pelicula['titulo']); ?></h1>

      <p><?php echo htmlspecialchars($pelicula['descripcion']); ?></p>

      <!-- GRID INFO -->
      <div class="grid">
        <div class="card-info">
          <h5>Título Original</h5>
          <p><?php echo htmlspecialchars($pelicula['titulo_original']); ?></p>
        </div>

        <div class="card-info">
          <h5>Clasificación</h5>
          <p><?php echo htmlspecialchars($pelicula['clasificacion']); ?></p>
        </div>

        <div class="card-info">
          <h5>Género</h5>
          <p><?php echo htmlspecialchars($pelicula['genero']); ?></p>
        </div>

        <div class="card-info">
          <h5>Director</h5>
          <p><?php echo htmlspecialchars($pelicula['director']); ?></p>
        </div>

        <div class="card-info">
          <h5>Actores</h5>
          <p><?php echo htmlspecialchars($pelicula['actores']); ?></p>
        </div>

        <div class="card-info">
          <h5>Duración</h5>
          <p><?php echo htmlspecialchars($pelicula['duracion']); ?></p>
        </div>
      </div>

      <!-- DIAS -->
      <div class="section">
        <h3>📅 Días Disponibles</h3>
        <div class="days">
          <?php if(!empty($grupos)): ?>
            <?php foreach($grupos as $fecha => $funcs): ?>
              <div class="day" data-fecha="<?php echo htmlspecialchars($fecha); ?>">
                📅 <?php echo htmlspecialchars($fecha); ?>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <p>No hay funciones disponibles.</p>
          <?php endif; ?>
        </div>
      </div>

      <!-- HORARIOS (agrupados por fecha) -->
      <div class="section">
        <h3>⏰ Horarios</h3>
        <div class="hours" id="hoursContainer">
          <?php if(!empty($grupos)): ?>
            <?php foreach($grupos as $fecha => $funcs): ?>
              <div style="width:100%; margin-top:18px;">
                <h4 style="margin:8px 0 12px;"><?php echo htmlspecialchars($fecha); ?></h4>
                <?php foreach($funcs as $f): ?>
                  <div class="hour" onclick="seleccionarFuncion(<?php echo intval($f['id']); ?>)">
                    ⏰ <?php echo date("g:i A", strtotime($f['horario'])); ?><br>
                    🎬 <?php echo htmlspecialchars($f['sala']); ?>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- FUNCION SELECCIONADA (hidden) -->
      <input type="hidden" id="funcion_id" value="">

    </div> <!-- /info -->

    <!-- TICKETS -->
    <div class="tickets">
      <h3>🎟️ Selecciona tus boletos</h3>

      <!-- ADULTO -->
      <div class="ticket-row">
        <div>
          <h5>Adulto</h5>
          <p>$120 MXN</p>
        </div>
        <div class="controls">
          <button class="btn-number" onclick="menos('adulto',120)">-</button>
          <div class="count" id="adulto">0</div>
          <button class="btn-number" onclick="mas('adulto',120)">+</button>
        </div>
      </div>

      <!-- NIÑO -->
      <div class="ticket-row">
        <div>
          <h5>Niño</h5>
          <p>$80 MXN</p>
        </div>
        <div class="controls">
          <button class="btn-number" onclick="menos('nino',80)">-</button>
          <div class="count" id="nino">0</div>
          <button class="btn-number" onclick="mas('nino',80)">+</button>
        </div>
      </div>

      <!-- MAYOR -->
      <div class="ticket-row">
        <div>
          <h5>Adulto Mayor</h5>
          <p>$70 MXN</p>
        </div>
        <div class="controls">
          <button class="btn-number" onclick="menos('mayor',70)">-</button>
          <div class="count" id="mayor">0</div>
          <button class="btn-number" onclick="mas('mayor',70)">+</button>
        </div>
      </div>

      <div class="total">
        Total: $ <span id="total">0</span> MXN
      </div>

      <button onclick="continuar()" class="btn-next">Continuar a Asientos 🎬</button>
    </div> <!-- /tickets -->

  </div> <!-- /content -->
</div> <!-- /hero -->

<script>
    // Variables globales
    let funcionSeleccionada = 0;
    let total = 0;

    function seleccionarFuncion(id){
        funcionSeleccionada = id;
        document.getElementById('funcion_id').value = id;
        // Opcional: resaltar el horario seleccionado (puedes mejorar el estilo)
        document.querySelectorAll('.hour').forEach(el => el.style.outline = 'none');
        const el = event.currentTarget || event.srcElement;
        if(el) el.style.outline = '3px solid rgba(255,255,255,0.15)';
    }

    function continuar(){
        let adulto = parseInt(document.getElementById('adulto').innerText) || 0;
        let nino = parseInt(document.getElementById('nino').innerText) || 0;
        let mayor = parseInt(document.getElementById('mayor').innerText) || 0;
        let cantidad = adulto + nino + mayor;

        if(cantidad <= 0){
            alert("Selecciona al menos un boleto");
            return;
        }

        if(funcionSeleccionada == 0){
            alert("Selecciona un horario");
            return;
        }

        // Pelicula id (desde PHP)
        let pelicula = <?php echo intval($pelicula['id']); ?>;

        // Redirigir con parámetros (incluye funcion_id)
        const params = new URLSearchParams({
            cantidad: cantidad,
            total: total,
            adulto: adulto,
            nino: nino,
            mayor: mayor,
            funcion_id: funcionSeleccionada,
            pelicula_id: pelicula
        });

        window.location = "seleccionar_asientos.php?" + params.toString();
    }

    function mas(tipo, precio){
        let cantidad = document.getElementById(tipo);
        cantidad.innerText = parseInt(cantidad.innerText) + 1;
        total += precio;
        actualizar();
    }

    function menos(tipo, precio){
        let cantidad = document.getElementById(tipo);
        if(parseInt(cantidad.innerText) > 0){
            cantidad.innerText = parseInt(cantidad.innerText) - 1;
            total -= precio;
            actualizar();
        }
    }

    function actualizar(){
        document.getElementById('total').innerText = total;
    }
</script>

</body>
</html>
