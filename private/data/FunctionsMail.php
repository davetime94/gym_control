<?php 
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

require_once __DIR__ . '/../../private/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../../private/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../../private/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;








class FunctionsMail {
    private $conn;

    public function __construct(?PDO $db_connection = null) {
        $this->conn = $db_connection;
    }

  
    private function configurarMailer() {
        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        $mail->isSMTP();
        $mail->Host       = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = defined('SMTP_USER') ? SMTP_USER : ($_ENV['MAIL_USERNAME'] ?? '');
        $mail->Password   = defined('SMTP_PASS') ? SMTP_PASS : ($_ENV['MAIL_PASSWORD'] ?? '');
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = defined('SMTP_PORT') ? SMTP_PORT : 465;
        $mail->CharSet    = 'UTF-8';

        $fromEmail = defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : $mail->Username;
        $fromName  = defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : 'Gym Management';
        $mail->setFrom($fromEmail, $fromName);
        $mail->isHTML(true);

        return $mail;
    }

   
    public function enviarCorreo($destinatario, $asunto, $cuerpo) {
        try {
            $mail = $this->configurarMailer();
            $mail->addAddress($destinatario);
            $mail->Subject = $asunto;
            $mail->Body    = $cuerpo;

            return $mail->send();
        } catch (Exception $e) {
            error_log("Error en MailServices::enviarCorreo: " . $e->getMessage());
            return false;
        }
    }
}
?>