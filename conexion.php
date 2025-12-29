<?php
    $host = "localhost";
    $user = "root"; // Usuario por defecto en XAMPP
    $pass = "sebas1234"; // Contraseña por defecto
    $db = "renta_carros";
    $conn = mysqli_connect($host, $user, $pass, $db);
    if (!$conn) {
        die("Error en la conexión: " . mysqli_connect_error());
    } else {
        // echo "<script>console.log('Conexión exitosa');</script>";
    }
    ?>