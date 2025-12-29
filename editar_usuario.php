<?php
// editar_usuario
include 'conexion.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM usuarios WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $usuario = mysqli_fetch_assoc($result);
}
?>

<form method="POST" action="">
    <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>
    <label for="correo">Correo:</label>
    <input type="email" name="correo" value="<?php echo $usuario['correo']; ?>" required>
    <label for="rol">Rol:</label>
    <select name="rol" required>
        <option value="admin" <?php echo ($usuario['rol'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
        <option value="usuario" <?php echo ($usuario['rol'] === 'usuario') ? 'selected' : ''; ?>>Usuario</option>
    </select>
    <input type="submit" value="Actualizar">
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $rol = $_POST['rol'];

    $sql = "UPDATE usuarios SET nombre = '$nombre', correo = '$correo', rol = '$rol' WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: usuarios.php");
        exit();
    } else {
        echo "Error al actualizar el usuario: " . mysqli_error($conn);
    }
}
?>