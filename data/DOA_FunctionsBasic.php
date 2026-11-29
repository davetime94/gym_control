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

    public function sendEmail($destinatario, $asunto, $cuerpo){
        $archivo_correo = __DIR__ . '/../services/CorrespondenceService.php';
        if (file_exists($archivo_correo)) {
            require_once $archivo_correo;
            if (function_exists('enviarCorreoGmail')) {
                return enviarCorreoGmail($destinatario, $asunto, $cuerpo);
            }
        }
        return false;
    }
}


?>