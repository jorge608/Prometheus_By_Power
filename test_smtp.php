<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config/bootstrap.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$host = env('SMTP_HOST');
$port = (int)env('SMTP_PORT');
$user = env('SMTP_USER');
$pass = env('SMTP_PASS');
$from = env('SMTP_FROM');
$fromName = env('SMTP_FROM_NAME');

echo "Host: $host\nPort: $port\nUser: $user\nFrom: $from\n";

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = $host;
    $mail->SMTPAuth = true;
    $mail->Username = $user;
    $mail->Password = $pass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $port;
    $mail->CharSet = 'UTF-8';

    $mail->setFrom($from, $fromName);
    $mail->addAddress('20242d062@khipu.edu.pe', 'Prueba Destino');
    $mail->Subject = 'Prueba SMTP CakePHP';
    $mail->isHTML(true);
    $mail->Body = 'Si recibes esto, PHPMailer y SMTP funcionan correctamente.';

    $mail->send();
    echo "OK: correo enviado correctamente\n";
} catch (Exception $e) {
    echo "ERROR: " . $mail->ErrorInfo . "\n";
}