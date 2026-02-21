<?php
session_start();
include("conexion.php");

/* Verificar sesión */
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

/* Guardar paquete */
if (isset($_POST['guardar'])) {

    $proveedor = $conexion->real_escape_string($_POST['proveedor']);
    $destino = $conexion->real_escape_string($_POST['destino']);
    $fecha_envio = $_POST['fecha_envio'];
    $estado = $_POST['estado'];

    $sql = "INSERT INTO paquetes (proveedor, destino, fecha_envio, estado)
            VALUES ('$proveedor', '$destino', '$fecha_envio', '$estado')";

    if ($conexion->query($sql)) {
        header("Location: paquetes.php");
        exit();
    } else {
        $error = "Error al guardar el paquete.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nuevo Paquete - INNOVATEC</title>

<style>
body{
margin:0;
font-family: Arial, Helvetica, sans-serif;
background-color:#f4f6f9;
display:flex;
}

/* ===== MENU LATERAL ===== */
.sidebar{
width:220px;
background:#1e1e2f;
color:white;
height:100vh;
padding-top:20px;
position:fixed;
}

.sidebar h2{
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
padding:12px 20px;
text-decoration:none;
transition:0.3s;
}

.sidebar a:hover{
background:#34345c;
}

/* ===== CONTENIDO ===== */
.main{
margin-left:220px;
width:100%;
}

/* NAVBAR */
.navbar{
background:white;
padding:15px 20px;
box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

/* CONTENIDO */
.container{
padding:40px;
}

.form-card{
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
max-width:600px;
margin:auto;
}

.form-card h3{
margin-top:0;
}

input, select{
width:100%;
padding:10px;
margin:10px 0;
border-radius:5px;
border:1px solid #ccc;
}

button{
background:#1e1e2f;
color:white;
padding:10px 20px;
border:none;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#34345c;
}

.error{
color:red;
margin-bottom:10px;
}
</style>
</head>

<body>

<!-- ===== MENU LATERAL ===== -->
<div class="sidebar">
<h2>INNOVATEC</h2>
<a href="index.php">Inicio</a>
<a href="perfil.php">Perfil</a>
<a href="paquetes.php">📦 Paquetes</a>
<a href="#">⚙ Configuración</a>
<a href="logout.php">🚪 Cerrar Sesión</a>
</div>

<!-- ===== CONTENIDO ===== -->
<div class="main">

<div class="navbar">
<h3>Registrar Nuevo Paquete</h3>
</div>

<div class="container">

<div class="form-card">

<?php if(isset($error)){ echo "<div class='error'>$error</div>"; } ?>

<h3>Datos del Paquete</h3>

<form method="POST">

<label>Proveedor</label>
<input type="text" name="proveedor" required>

<label>Destino</label>
<input type="text" name="destino" required>

<label>Fecha de Envío</label>
<input type="date" name="fecha_envio" required>

<label>Estado</label>
<select name="estado" required>
<option value="Enviado">Enviado</option>
<option value="En tránsito">En tránsito</option>
<option value="Entregado">Entregado</option>
</select>

<button type="submit" name="guardar">Guardar Paquete</button>

</form>

</div>
</div>

</div>

</body>
</html>
