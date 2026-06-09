<?php
require_once '/opt/lampp/htdocs/PracticasProfecionales/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable('/opt/lampp/htdocs/PracticasProfecionales');
$dotenv->load();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);
try {
    $mail->SMTPDebug  = 2; // Muestra todo el proceso SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $_ENV['SMTP_USER'];
    $mail->Password   = $_ENV['SMTP_PASS'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    $mail->setFrom($_ENV['SMTP_USER'], 'Test');
    $mail->addAddress($_ENV['SMTP_USER']); // se manda a sí mismo
    $mail->Subject = 'Test SMTP';
    $mail->Body    = 'Funciona!';
    $mail->send();
    echo 'Correo enviado OK';
} catch (Exception $e) {
    echo 'Error: ' . $mail->ErrorInfo;
}
?>