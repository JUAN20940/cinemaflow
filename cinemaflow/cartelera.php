<?php

session_start();

include("includes/conexion.php");

if(!isset($_SESSION['id'])){
    header("Location: index.php");
}

$sql = "SELECT * FROM peliculas";
$resultado = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cartelera | CinemaFlow</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background:#0f0f0f;
            color:white;
            font-family:Poppins;
        }

        .titulo{

            text-align:center;
            margin:40px 0;

        }

        .titulo h1{
            color:#00BFFF;
            font-weight:bold;
        }

        .card-movie{

            background:#1a1a1a;

            border-radius:20px;

            overflow:hidden;

            transition:.3s;

            box-shadow:0 0 20px rgba(0,0,0,.5);

        }

        .card-movie:hover{

            transform:translateY(-10px) scale(1.03);

        }

        .card-movie img{

            width:100%;
            height:400px;

            object-fit:cover;

        }

        .contenido{

            padding:20px;

        }

        .contenido h3{
            font-size:22px;
            font-weight:bold;
        }

        .badge-custom{

            background:#7B2CBF;

            padding:8px 15px;

            border-radius:20px;

            font-size:14px;
        }

        .btn-comprar{

            width:100%;
            margin-top:15px;

            border:none;

            padding:12px;

            border-radius:10px;

            background:linear-gradient(45deg,#00BFFF,#7B2CBF);

            color:white;

            font-weight:bold;

            transition:.3s;
        }

        .btn-comprar:hover{

            transform:scale(1.03);

        }

    </style>

</head>
<body>

    <div class="container">

        <div class="titulo">

            <h1>
                🎬 Cartelera CinemaFlow
            </h1>

            <p>
                Disfruta las mejores películas
            </p>

        </div>

        <div class="row">

            <?php while($pelicula = mysqli_fetch_assoc($resultado)){ ?>

                <div class="col-md-4 mb-4">

                    <div class="card-movie">

                        <img src="assets/posters/<?php echo $pelicula['poster']; ?>">

                        <div class="contenido">

                            <h3>
                                <?php echo $pelicula['titulo']; ?>
                            </h3>

                            <p>
                                <?php echo $pelicula['descripcion']; ?>
                            </p>

                            <div class="d-flex justify-content-between">

                                <span class="badge-custom">
                                    ⏰ <?php echo $pelicula['duracion']; ?>
                                </span>

                                <span class="badge-custom">
                                    🎟️ <?php echo $pelicula['clasificacion']; ?>
                                </span>

                            </div>

                            <button class="btn-comprar">

                                <i class="fa-solid fa-ticket"></i>

                                Comprar Ticket

                            </button>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    </div>

</body>
</html>