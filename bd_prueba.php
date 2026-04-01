<?php 
$servidor = "localhost";
$usuario = "root";
$clave = "";
$bd = "utesa";

$enlace = mysqli_connect($servidor, $usuario, $clave, $bd) or die("Error de coneccion");

// Verificar si la conexión falló
if (!$enlace) {
    die("Error de conexión: " . mysqli_connect_error());
}

if(isset($_POST['enviar'])){
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $matricula = $_POST['matricula'];
    
    $sql = mysqli_query($enlace ,"INSERT INTO estudiantes
    VALUES (NULL, '$nombre', '$apellido', '$email', '$telefono', '$matricula')");
    
    mysqli_close($enlace);
    header("Location: estudiantes.php");
}


?>






