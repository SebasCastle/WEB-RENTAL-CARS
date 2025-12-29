<?php
include 'conexion.php';

$marca = $_GET['marca'] ?? '';
$modelo = $_GET['modelo'] ?? '';
$año = $_GET['año'] ?? '';
$precio = $_GET['precio'] ?? '';
$busqueda = $_GET['busqueda'] ?? '';

$sql = "SELECT * FROM vehiculos WHERE disponible=1";
if ($marca) $sql .= " AND marca = '" . mysqli_real_escape_string($conn, $marca) . "'";
if ($modelo) $sql .= " AND modelo = '" . mysqli_real_escape_string($conn, $modelo) . "'";
if ($año) $sql .= " AND año = '" . mysqli_real_escape_string($conn, $año) . "'";
if ($precio) $sql .= " AND precio <= '" . mysqli_real_escape_string($conn, $precio) . "'";
if ($busqueda) {
    $busqueda = mysqli_real_escape_string($conn, $busqueda);
    $sql .= " AND (marca LIKE '%$busqueda%' OR modelo LIKE '%$busqueda%' OR año LIKE '%$busqueda%' OR precio LIKE '%$busqueda%')";
}

$result = mysqli_query($conn, $sql);
$vehiculos = [];
while ($row = mysqli_fetch_assoc($result)) {
    $vehiculos[] = $row;
}
echo json_encode($vehiculos);
?>