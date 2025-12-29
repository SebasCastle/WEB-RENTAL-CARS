<?php
session_start();
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./styles.css">
    <title>Renta de Carros XYZ</title>
</head>
<header>
    <nav>
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="Conocenos.php">Conócenos</a></li>
            <li><a href="contacto.php">Contacto</a></li>
            <li><a href="vehiculos.php">Vehículos</a></li>
            <li><a href="registro.php">Registro</a></li>
            <?php if (isset($_SESSION['nombre'])): ?>
        <li class="dropdown">
            <a href="#">Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?></a>
            <ul class="dropdown-content">
                <li><a href="logout.php">Cerrar Sesión</a></li>
            </ul>
        </li>
        <?php if ($_SESSION['rol'] === 'admin'): ?>
            <li><a href="usuarios.php">Usuarios</a></li>
        <?php endif; ?>
    <?php else: ?>
        <li><a href="login.php">Iniciar Sesión</a></li>
    <?php endif; ?>
        </ul>
    </nav>
</header>