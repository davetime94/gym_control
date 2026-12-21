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
    private $lastError = '';

    public function __construct(?PDO $db_connection = null) {
        $this->conn = $db_connection;
    }

  
    private function configurarMailer() {
        $mail = new PHPMailer(true);
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST ;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS ;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = SMTP_PORT ;
        $mail->CharSet    = 'UTF-8';

        $fromEmail = SMTP_FROM_EMAIL ;
        $fromName  =  SMTP_FROM_NAME ;
        $mail->setFrom($fromEmail, $fromName);
        $mail->isHTML(true);

        return $mail;
    }

    public function getLastError() {
        return $this->lastError;
    }

    public function enviarCorreo($destinatario, $asunto, $cuerpo) {
        $this->lastError = '';

        if (!filter_var($destinatario, FILTER_VALIDATE_EMAIL)) {
            $this->lastError = 'Destinatario de correo invalido.';
            error_log('Error SMTP: ' . $this->lastError);
            return false;
        }

        if (SMTP_USER === '' || SMTP_PASS === '') {
            $this->lastError = 'SMTP_USER o SMTP_PASS no estan configurados.';
            error_log('Error SMTP: ' . $this->lastError);
            return false;
        }

        try {
            $mail = $this->configurarMailer();
            $mail->addAddress($destinatario);
            $mail->Subject = $asunto;
            $mail->Body    = $cuerpo;

            if ($mail->send()) {
                return true;
            }

            $this->lastError = $mail->ErrorInfo;
        } catch (Exception $e) {
            $this->lastError = $e->getMessage();
        } catch (\Throwable $e) {
            $this->lastError = $e->getMessage();
        }

        error_log('Error SMTP al enviar a ' . $destinatario . ': ' . $this->lastError);
        return false;
    }
}
?>