<?php

session_start();

include("../includes/conexion.php");

$correo = $_POST['correo'];
$password = $_POST['password'];

/* BUSCAR USUARIO */

$sql = "SELECT * FROM usuarios
WHERE correo='$correo'";

$resultado = mysqli_query($conn,$sql);

if(mysqli_num_rows($resultado) > 0){

    $fila = mysqli_fetch_assoc($resultado);

    /* VERIFICAR PASSWORD */

    if(password_verify($password,
    $fila['password'])){

        $_SESSION['id'] = $fila['id'];
        $_SESSION['nombre'] = $fila['nombre'];
        $_SESSION['tipo'] = $fila['tipo'];

        /* ADMIN */

        if($fila['tipo'] == 'admin'){

            header("Location: ../admin.php");

        }else{

            header("Location: ../dashboard.php");

        }

    }else{

        echo "
        <script>

        alert('Contraseña incorrecta');

        window.location='../index.php';

        </script>
        ";

    }

}else{

    echo "
    <script>

    alert('Correo no encontrado');

    window.location='../index.php';

    </script>
    ";

}

?>