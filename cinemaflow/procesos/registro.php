<?php

include("../includes/conexion.php");

$nombre   = $_POST['nombre'];
$correo   = $_POST['correo'];
$password = $_POST['password'];


// ENCRIPTAR CONTRASEÑA
$passwordHash = password_hash($password, PASSWORD_DEFAULT);


// VALIDAR SI EL CORREO YA EXISTE
$verificar = mysqli_query($conn, 
"SELECT * FROM usuarios WHERE correo='$correo'");

if(mysqli_num_rows($verificar) > 0){

    echo "
    <script>

        alert('El correo ya está registrado');

        window.location='../registro.php';

    </script>
    ";

    exit();

}


// INSERTAR USUARIO
$sql = "INSERT INTO usuarios(nombre, correo, password)
VALUES('$nombre','$correo','$passwordHash')";


$resultado = mysqli_query($conn, $sql);


// VALIDAR
if($resultado){

    echo "
    <script>

        alert('Usuario registrado correctamente');

        window.location='../index.php';

    </script>
    ";

}else{

    echo "
    <script>

        alert('Error al registrar');

        window.location='../registro.php';

    </script>
    ";

}

?>