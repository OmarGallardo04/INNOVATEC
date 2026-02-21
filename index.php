<?php
session_start();

/* Verificar sesión */
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>INNOVATEC - Inicio</title>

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

.navbar h3{
margin:0;
}

/* CONTENIDO INTERNO */
.container{
padding:60px;
text-align:center;
}

.container h1{
font-size:38px;
color:#1e1e2f;
}

.container p{
font-size:18px;
max-width:750px;
margin:20px auto;
color:#555;
line-height:1.6;
}
</style>
</head>

<body>

<!-- ===== MENU LATERAL ===== -->
<div class="sidebar">
<h2>INNOVATEC</h2>
<a href="index.php">Inicio</a>
<a href="perfil.php">Perfil</a>
</div>

<!-- ===== CONTENIDO PRINCIPAL ===== -->
<div class="main">

<div class="navbar">
<h3>Panel Principal</h3>
</div>

<div class="container">
<h1>Sistema de Seguimiento de Proveedores 📦</h1>

<p>
El propósito de este proyecto es desarrollar una plataforma digital que permita
visualizar en tiempo real la ubicación de los paquetes enviados por los proveedores.
</p>

<p>
A través de este sistema, la empresa podrá monitorear el estado de cada envío
y garantizar mayor eficiencia en la cadena de suministro.
</p>
</div>

</div>

</body>
</html>
