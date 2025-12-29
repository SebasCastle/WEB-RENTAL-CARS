<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Habilitar CORS
header('Access-Control-Allow-Origin: *');
header('Content-Type: text/plain');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recibir y validar datos
    $vehiculo = $_POST['vehiculo'] ?? '';
    $inicio = $_POST['inicio'] ?? '';
    $fin = $_POST['fin'] ?? '';
    
    // Validar que los datos no estén vacíos
    if (empty($vehiculo) || empty($inicio) || empty($fin)) {
        http_response_code(400);
        echo 'Datos incompletos';
        exit;
    }
    
    // Validar fechas
    $today = date('Y-m-d');
    if ($inicio < $today || $fin < $today) {
        http_response_code(400);
        echo 'Las fechas deben ser posteriores a hoy';
        exit;
    }
    
    if ($inicio > $fin) {
        http_response_code(400);
        echo 'La fecha de inicio debe ser anterior a la fecha fin';
        exit;
    }

    try {
        $mail = new PHPMailer(true);
        // Configuración del servidor
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sebastiancastillozamudio@gmail.com';
        $mail->Password   = 'slendkwuxtqkhdmu';
        $mail->SMTPSecure = 'ssl';
        $mail->Port       = 465;

        // Destinatarios
        $mail->setFrom('sebastiancastillozamudio@gmail.com', 'Sistema de Reservas');
        $mail->addAddress('sebastiancastillozamudio@gmail.com');

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = 'Nueva Reservación';
        $mail->Body    = "
            <h2>Nueva Reservación Realizada</h2>
            <p><strong>Vehículo ID:</strong> {$vehiculo}</p>
            <p><strong>Vehículo:</strong> {$vehiculo['marca']} {$vehiculo['modelo']}</p>
            <p><strong>Fecha Inicio:</strong> {$inicio}</p>
            <p><strong>Fecha Fin:</strong> {$fin}</p>
            <p><strong>Fecha de Reserva:</strong> " . date('Y-m-d H:i:s') . "</p>
        ";
        
        $mail->AltBody = "Reservacion - Vehículo: {$vehiculo}, Inicio: {$inicio}, Fin: {$fin}";

        if ($mail->send()) {
            echo 'Reserva procesada y correo enviado correctamente';
        } else {
            http_response_code(500);
            echo 'Error al enviar el correo';
        }
        
    } catch (Exception $e) {
        http_response_code(500);
        echo "Error: {$e->getMessage()}";
    }
} else {
    http_response_code(405);
    echo 'Método no permitido';
}
?>