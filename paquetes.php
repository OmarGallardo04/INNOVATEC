<?php
session_start();
include("conexion.php");

/* Verificar sesión */
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

/* Obtener paquetes */
$sql = "SELECT * FROM paquetes ORDER BY id DESC";
$result = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Paquetes - INNOVATEC</title>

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
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.btn{
    background:#1e1e2f;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
}

.btn:hover{
    background:#34345c;
}

/* CONTENIDO */
.container{
    padding:40px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:8px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

th, td{
    padding:12px;
    text-align:center;
}

th{
    background:#1e1e2f;
    color:white;
}

tr:nth-child(even){
    background:#f2f2f2;
}

.estado{
    padding:5px 10px;
    border-radius:15px;
    color:white;
    font-size:13px;
}

.enviado{ background:#3498db; }
.transito{ background:#f39c12; }
.entregado{ background:#2ecc71; }
</style>

<script>
function confirmarEliminar() {
    return confirm("⚠️ ¿Seguro que deseas eliminar este paquete?");
}
</script>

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
<h3>Gestión de Paquetes</h3>
<a href="crear_paquete.php" class="btn">+ Nuevo Paquete</a>
</div>

<div class="container">

<table>
<tr>
<th>ID</th>
<th>Proveedor</th>
<th>Destino</th>
<th>Fecha Envío</th>
<th>Estado</th>
<th>Acciones</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['proveedor']; ?></td>
<td><?php echo $row['destino']; ?></td>
<td><?php echo $row['fecha_envio']; ?></td>

<td>
<span class="estado 
<?php 
if($row['estado']=="Enviado") echo "enviado";
elseif($row['estado']=="En tránsito") echo "transito";
elseif($row['estado']=="Entregado") echo "entregado";
?>">
<?php echo $row['estado']; ?>
</span>
</td>

<td>
<a href="editar_estado.php?id=<?php echo $row['id']; ?>" class="btn">
Editar Estado
</a>
<a href="eliminar_paquete.php?id=<?php echo $row['id']; ?>" class="btn" style="background:#e74c3c; margin-left:5px;" onclick="return confirmarEliminar();">
Eliminar
</a>
</td>

</tr>
<?php } ?>

</table>

</div>
</div>

</body>
</html>
