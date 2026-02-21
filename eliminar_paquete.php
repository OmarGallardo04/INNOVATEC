<?php
session_start();
include("conexion.php");

/* Verificar sesión */
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

/* Verificar que venga el id */
if (!isset($_GET['id'])) {
    header("Location: paquetes.php");
    exit();
}

$id = intval($_GET['id']);

/* Eliminar paquete */
$sql = "DELETE FROM paquetes WHERE id = $id";

if ($conexion->query($sql)) {
    header("Location: paquetes.php");
    exit();
} else {
    echo "Error al eliminar el paquete.";
}
?>
