<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CinemaFlow | Registro</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins',sans-serif;
        }

        body{
            height:100vh;

            display:flex;
            justify-content:center;
            align-items:center;

            background:
            linear-gradient(rgba(0,0,0,.8), rgba(0,0,0,.9)),
            url('https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=1974&auto=format&fit=crop');

            background-size:cover;
            background-position:center;
        }

        .register-box{

            width:450px;
            padding:40px;

            background:rgba(255,255,255,.08);

            backdrop-filter:blur(15px);

            border-radius:20px;

            box-shadow:0 0 30px rgba(0,0,0,.5);

            color:white;

            animation:aparecer 1s ease;
        }

        @keyframes aparecer{

            from{
                opacity:0;
                transform:translateY(30px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }

        }

        .logo{
            text-align:center;
            margin-bottom:25px;
        }

        .logo h1{
            font-size:38px;
            color:#00BFFF;
            font-weight:bold;
        }

        .logo span{
            color:#E50914;
        }

        .form-control{
            height:50px;
            background:#1f1f1f;
            border:none;
            color:white;
            border-radius:10px;
        }

        .form-control:focus{
            background:#1f1f1f;
            color:white;
            border:1px solid #00BFFF;
            box-shadow:none;
        }

        .btn-register{

            width:100%;
            height:50px;

            border:none;
            border-radius:10px;

            background:linear-gradient(45deg,#00BFFF,#7B2CBF);

            color:white;
            font-weight:bold;

            transition:.3s;
        }

        .btn-register:hover{
            transform:scale(1.03);
        }

        .link{
            text-align:center;
            margin-top:20px;
        }

        .link a{
            color:#00BFFF;
            text-decoration:none;
        }

    </style>

</head>
<body>

    <div class="register-box">

        <div class="logo">
            <h1>Cinema<span>Flow</span></h1>
            <p>Crea tu cuenta 🎬</p>
        </div>

        <form action="procesos/registro.php" method="POST">

            <div class="mb-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Correo</label>
                <input type="email" name="correo" class="form-control" required>
            </div>

            <div class="mb-4">
                <label>Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn-register">
                <i class="fa-solid fa-user-plus"></i>
                Registrarse
            </button>

        </form>

        <div class="link">
            ¿Ya tienes cuenta?
            <a href="index.php">Iniciar Sesión</a>
        </div>

    </div>

</body>
</html>