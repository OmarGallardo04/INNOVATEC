<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {

        $fila = $resultado->fetch_assoc();

        if (password_verify($password, $fila['password'])) {

            $_SESSION['id_usuario'] = $fila['id'];
            $_SESSION['usuario'] = $fila['usuario'];

            header("Location: perfil.php");
            exit();

        } else {
            $error = "Contraseña incorrecta";
        }

    } else {
        $error = "Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Iniciar Sesión</title>

<style>
body{
margin:0;
font-family: Arial, Helvetica, sans-serif;
background: linear-gradient(135deg, #4e73df, #1cc88a);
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
width:300px;
text-align:center;
}
h2{
margin-bottom:20px;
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
background:#4e73df;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}
button:hover{
background:#2e59d9;
}
a{
display:block;
margin-top:15px;
text-decoration:none;
color:#4e73df;
}
.error{
color:red;
margin-bottom:10px;
}
</style>
</head>
<body>

<div class="form-container">
<h2>Iniciar Sesión 🔐</h2>

<?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

<form method="POST">
<input type="email" name="correo" placeholder="Correo" required>
<input type="password" name="password" placeholder="Contraseña" required>
<button type="submit">Entrar</button>
</form>

<a href="index.php">Volver al inicio</a>
<a href="registro.php">Crear Cuenta</a>
</div>

</body>
</html>
