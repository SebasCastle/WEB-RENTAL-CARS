<?php
include 'conexion.php';
include 'header.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}


$sql = "SELECT * FROM usuarios";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<body>
    <h1>Administrar Usuarios</h1>
    <main>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['correo']; ?></td>
            <td><?php echo $row['rol']; ?></td>
            <td>
                <a class="btn" href="editar_usuario.php?id=<?php echo $row['id']; ?>">Editar</a>
                <a class="btn" href="eliminar_usuario.php?id=<?php echo $row['id']; ?>">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    </main>
</body>
</html>

<?php
mysqli_close($conn);
?>

<script>
function confirmarEliminacion(id) {
    if (confirm("¿Estás seguro de que deseas eliminar este usuario?")) {
        window.location.href = 'eliminar_usuario.php?id=' + id;
    }
}
</script>