<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST['usuario'];
    $correo = $_POST['correo'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Verificar si el correo ya existe
    $verificar = "SELECT * FROM usuarios WHERE correo='$correo'";
    $resultado = $conexion->query($verificar);

    if ($resultado->num_rows > 0) {

        echo "<script>alert('Este correo ya está registrado');</script>";

    } else {

        $sql = "INSERT INTO usuarios (usuario, correo, password)
                VALUES ('$usuario', '$correo', '$password')";

        if ($conexion->query($sql) === TRUE) {

            $_SESSION['id_usuario'] = $conexion->insert_id;
            $_SESSION['usuario'] = $usuario;

            header("Location: perfil.php");
            exit();

        } else {
            echo "Error: " . $conexion->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Cuenta</title>

<style>
body{
margin:0;
font-family: Arial;
background: linear-gradient(135deg, #f6c23e, #e74a3b);
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}
.form-container{
background:white;
padding:40px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
width:320px;
text-align:center;
}
input{
width:100%;
padding:10px;
margin:10px 0;
border-radius:5px;
border:1px solid #ccc;
}
button{
width:100%;
padding:10px;
background:#e74a3b;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}
button:hover{
background:#c0392b;
}
a{
display:block;
margin-top:15px;
text-decoration:none;
color:#e74a3b;
}
</style>
</head>

<body>
<div class="form-container">
<h2>Crear Cuenta 📝</h2>

<form method="POST">
<input type="text" name="usuario" placeholder="Usuario" required>
<input type="email" name="correo" placeholder="Correo" required>
<input type="password" name="password" placeholder="Contraseña" required>
<button type="submit">Registrarse</button>
</form>

<a href="index.php">Volver al inicio</a>
</div>
</body>
</html>
