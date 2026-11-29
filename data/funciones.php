<?php

class DOA_Functions{
    private $conn;

    public function __construct(PDO $db_connection){
        $this->conn = $db_connection;
    }

    public function insertLog($quien, $descripcion, $user_id, $gym_id, $tipo_log = "USER_CREATE"){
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
}

?>