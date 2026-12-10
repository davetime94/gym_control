<?php

class DOA_FunctionsBasic{
    private $conn;

    public function __construct(PDO $db_connection){
        $this -> conn = $db_connection;
    }

        public function insertLog($quien, $descripcion, $user_id, $gym_id, $tipo_log){
        try {
            $stmt = $this->conn->prepare("INSERT INTO logs (quien, descripcion, user_id, gym_id, tipo) VALUES (?, ?, ?, ?, ?)");
            return $stmt->execute([
                $quien,
                $descripcion, 
                $user_id, 
                $gym_id, 
                $tipo_log
            ]);
        } catch (PDOException $e) {
            error_log("Error insertLog: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Envía correos electrónicos vía SMTP usando MailServices (FunctionsMail.php).
     */
    public function sendEmail($destinatario, $asunto, $cuerpo){
        require_once __DIR__ . '/FunctionsMail.php';
        if (class_exists('MailServices')) {
            $mailService = new MailServices($this->conn);
            return $mailService->enviarCorreo($destinatario, $asunto, $cuerpo);
        }
        return false;
    }
}


?>