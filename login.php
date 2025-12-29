<!DOCTYPE html>
<html lang="en">
<?php include 'header.php'; ?>
<body>
    <h1>Iniciar Sesión</h1>
    <form action="login.php" method="POST">
        <label for="correo">Correo:</label>
        <input type="email" name="correo" placeholder="Correo" required>
        <label for="contrasena">Contraseña:</label>
        <input type="password" name="contrasena" placeholder="Contraseña" required>
        <button type="submit" name="ingresar">Ingresar</button>
        <P>regístrate <a href="registro.php">aquí</a></P>
    </form>
</body>
</html>

<?php
include "conexion.php";
if (isset($_POST["ingresar"])) {
    $correo = $_POST['correo'];
    $pass = $_POST['contrasena'];
    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
if ($user && password_verify($pass, $user['contrasena'])) {
    $_SESSION['nombre'] = $user['nombre'];
    $_SESSION['rol'] = $user['rol'];
    echo "Bienvenido, " . $user['nombre'] . " Rol: " . $user['rol'];
} else {
    echo "Correo o contraseña incorrectos.";
}
}
?>