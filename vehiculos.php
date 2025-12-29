<!DOCTYPE html>
<html lang="en">
<?php include 'header.php'; ?>
<?php include 'conexion.php'; ?>
<?php
//si no tiene sesion iniciada
if (!isset($_SESSION['nombre'])) {
    header('Location: login.php');
    exit;
}
$title = "Vehículos";
?>
<title><?php echo $title; ?></title>
<body>
<main>
    <h2>Filtrar</h2>
    <p style="text-align: center;">Aquí puedes ver todos los vehículos disponibles para renta.</p>
    <form id="filtroForm" method="GET" style="padding: 20px;">
    <label for="marca">Marca:</label>
    <select id="marca" name="marca">
        <option value="">Todas</option>
        <?php
        $marcas = mysqli_query($conn, "SELECT DISTINCT marca FROM vehiculos");
        while ($m = mysqli_fetch_assoc($marcas)) {
            echo "<option value='{$m['marca']}'>{$m['marca']}</option>";
        }
        ?>
    </select>
    <label for="modelo">Modelo:</label>
    <select id="modelo" name="modelo">
        <option value="">Todos</option>
        <?php
        $modelos = mysqli_query($conn, "SELECT DISTINCT modelo FROM vehiculos");
        while ($mo = mysqli_fetch_assoc($modelos)) {
            echo "<option value='{$mo['modelo']}'>{$mo['modelo']}</option>";
        }
        ?>
    </select>
    <label for="año">Año:</label>
    <select id="año" name="año">
        <option value="">Todos</option>
        <?php
        $años = mysqli_query($conn, "SELECT DISTINCT año FROM vehiculos");
        while ($a = mysqli_fetch_assoc($años)) {
            echo "<option value='{$a['año']}'>{$a['año']}</option>";
        }
        ?>
    </select>
    <label for="precio">Precio máximo:</label>
    <input type="number" id="precio" name="precio">
    <label for="busqueda">Buscar:</label>
    <input type="text" id="busqueda" name="busqueda" placeholder="Buscar..." style="margin-bottom: 20px;">
    <button type="button" id="filtrarBtn">Filtrar</button>
</form>
</main>
<section>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Año</th>
                <th>Precio</th>
                <th>Imagen</th>
            </tr>
        </thead>
        <tbody id="vehiculosBody">
            <!-- Aquí se llenarán los vehículos filtrados -->
        </tbody>
    </table>
</section>
<section>
        <h2>Reservar</h2>
    <p style="text-align: center;">Aquí puedes ver todos los vehículos disponibles para renta.</p>
    <form action="reservar" method="post" id="form-reserva">
        <label for="vehiculo">Selecciona un vehículo:</label>
        <select id="vehiculo" name="vehiculo">
            <?php
            $sql = "SELECT * FROM vehiculos WHERE disponible = 1";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row['idvehiculos'] . "'>" . $row['marca'] . " " . $row['modelo'] . "</option>";
            }
            ?>
        </select>
        <label for="inicio">Fecha de inicio:</label>
        <input type="date" id="inicio" name="inicio" required>
        <label for="fin">Fecha de fin:</label>
        <input type="date" id="fin" name="fin" required style="margin-bottom: 20px;">
        <button type="submit">Reservar</button>
    </form>
</section>

<footer>
    <p>&copy; 2023 Renta de Carros XYZ. Todos los derechos reservados.</p>
</footer>
<script src="script.js"></script>
</body>
</html>