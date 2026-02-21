<?php
session_start();
include("conexion.php");

/* Verificar sesión */
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: paquetes.php");
    exit();
}

$id = intval($_GET['id']);

/* Obtener paquete */
$sql = "SELECT * FROM paquetes WHERE id = $id";
$result = $conexion->query($sql);
$paquete = $result->fetch_assoc();

/* Actualizar estado */
if (isset($_POST['actualizar'])) {

    $estado = $_POST['estado'];

    $update = "UPDATE paquetes SET estado='$estado' WHERE id=$id";

    if ($conexion->query($update)) {
        header("Location: paquetes.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Estado - INNOVATEC</title>

<style>
body{
margin:0;
font-family: Arial, Helvetica, sans-serif;
background-color:#f4f6f9;
display:flex;
}

/* SIDEBAR */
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
}

.sidebar a:hover{
background:#34345c;
}

.main{
margin-left:220px;
width:100%;
}

.navbar{
background:white;
padding:15px 20px;
box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.container{
padding:40px;
}

.card{
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
max-width:500px;
margin:auto;
}

select{
width:100%;
padding:10px;
margin:15px 0;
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
</style>
</head>

<body>

<div class="sidebar">
<h2>INNOVATEC</h2>
<a href="index.php">Inicio</a>
<a href="perfil.php">Perfil</a>
<a href="paquetes.php">📦 Paquetes</a>
<a href="logout.php">🚪 Cerrar Sesión</a>
</div>

<div class="main">

<div class="navbar">
<h3>Editar Estado del Paquete #<?php echo $paquete['id']; ?></h3>
</div>

<div class="container">
<div class="card">

<form method="POST">

<label>Seleccionar Nuevo Estado</label>

<select name="estado" required>
<option value="Enviado" <?php if($paquete['estado']=="Enviado") echo "selected"; ?>>Enviado</option>
<option value="En tránsito" <?php if($paquete['estado']=="En tránsito") echo "selected"; ?>>En tránsito</option>
<option value="Entregado" <?php if($paquete['estado']=="Entregado") echo "selected"; ?>>Entregado</option>
</select>

<button type="submit" name="actualizar">Actualizar Estado</button>

</form>

</div>
</div>

</div>

</body>
</html>
