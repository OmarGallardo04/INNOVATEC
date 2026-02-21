<?php
session_start();
include("conexion.php");

/* Verificar si el usuario inició sesión */
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id_usuario'];

/* Obtener datos del usuario */
$sql = "SELECT * FROM usuarios WHERE id = $id";
$result = $conexion->query($sql);
$usuario = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Perfil - INNOVATEC</title>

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

/* NAVBAR SUPERIOR */
.navbar{
background:white;
padding:15px 20px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.navbar a{
color:white;
text-decoration:none;
background:#ff4d4d;
padding:8px 15px;
border-radius:5px;
}

/* CONTENIDO INTERNO */
.container{
max-width:900px;
margin:40px auto;
padding:20px;
}

.profile-card{
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
display:flex;
gap:30px;
align-items:center;
}

.profile-img{
width:120px;
height:120px;
border-radius:50%;
background:#1e1e2f;
color:white;
display:flex;
justify-content:center;
align-items:center;
font-size:40px;
font-weight:bold;
}

.profile-info h3{
margin:0;
font-size:24px;
}

.profile-info p{
margin:8px 0;
color:#555;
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

<!-- ===== CONTENIDO PRINCIPAL ===== -->
<div class="main">

<div class="navbar">
<h3>Bienvenido, <?php echo $usuario['usuario']; ?></h3>
</div>

<div class="container">
<div class="profile-card">

<div class="profile-img">
<?php echo strtoupper(substr($usuario['usuario'],0,1)); ?>
</div>

<div class="profile-info">
<h3><?php echo $usuario['usuario']; ?></h3>
<p><strong>Correo:</strong> <?php echo $usuario['correo']; ?></p>
</div>

</div>
</div>

</div>

</body>
</html>

