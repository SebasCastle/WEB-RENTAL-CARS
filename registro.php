 <!DOCTYPE html>
 <?php include 'header.php'; ?>
 <body>
    <h1>Registro</h1>
    <form action="registro.php" method="POST">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="email" name="correo" placeholder="Correo" required>
        <input type="password" name="contrasena" placeholder="Contraseña" required>
        <select name="rol" required>
        <option value="">Seleccione un rol</option>
        <option value="cliente">Cliente</option>
        <option value="admin">Administrador</option>
        </select>
        <button type="submit" name="registrar">Registrar</button>
        <P>Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></P>

    </form>
 </body>
 </html>
 
 <?php
    include 'conexion.php';

    if (isset($_POST['registrar'])) {
        //variables
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $pass = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
        $rol = $_POST['rol'];
        //si ya existe el usuario mandar mensaje
        $sql = "SELECT * FROM usuarios WHERE correo = '$correo'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('El correo ya está registrado.');</script>";
        } else {
            if (!in_array($rol, ['cliente', 'admin'])) {
                $sql = "INSERT INTO usuarios (nombre, correo, contrasena, rol) VALUES ('$nombre', '$correo', '$pass', '$rol')";
            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Usuario registrado con éxito.');</script>";
            } else {
    echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
            }
        }
    }
}
?>