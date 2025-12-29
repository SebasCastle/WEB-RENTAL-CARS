<?php
$host = "localhost";
$user = "root"; // Usuario por defecto en XAMPP
$pass = "sebas1234"; // Contraseña por defecto
$db = "renta_carros";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
die("Error en la conexión: " . mysqli_connect_error());
} else {
    echo "<script>console.log('Conexión exitosa');</script>";
mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html lang="en">
<?php include 'header.php'; ?>
<body>
    <main>
        <h1>Bienvenido a Renta de Carros XYZ</h1>
        <p>Ofrecemos una amplia gama de vehículos para satisfacer todas tus necesidades de transporte.</p>
        <section>
            <h2>Nuestros Servicios</h2>
            <ul>
                <li>Renta diaria y semanal</li>
                <li>Asistencia en carretera 24/7</li>
                <li>Opciones de seguro flexibles</li>
            </ul>
        </section>
        <img src="./imgs/Alquiler-de-carros-en-rionegro-12-scaled.webp" alt="">
    </main>

    <footer>
        <p>&copy; 2023 Renta de Carros XYZ. Todos los derechos reservados.</p>
        <p>Contacto: <a href="mailto:info@rentalcarxyz.com">info@rentalcarxyz.com</a></p>
        <p>Teléfono: +1 (555) 987-6543</p>
    </footer>
    
</body>
</html>