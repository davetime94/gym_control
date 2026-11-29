<?php

class DOA_FunctionsUsers{
    private $conn;

    public function __construct(PDO $db_connection){
        $this->conn = $db_connection;
    }

    // --- FUNCIONES USERS ADMIN ---

    /**
     * Crear un nuevo usuario administrativo o recepcionista.
     */
    public function CreateUserAdmin($gym_id, $nombre, $email, $password_hash, $rol, $status){
        try {
            $stmt = $this->conn->prepare("INSERT INTO users_admin (gym_id, nombre, email, password, rol, status) VALUES (?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$gym_id, $nombre, $email, $password_hash, $rol, $status]);
        } catch (PDOException $e) {
            error_log("Error CreateUserAdmin: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar un usuario por ID y gym_id.
     */
    public function DeleteUserAdmin($id, $gym_id){
        try {
            $stmt = $this->conn->prepare("DELETE FROM users_admin WHERE id = ? AND gym_id = ?");
            return $stmt->execute([$id, $gym_id]);
        } catch (PDOException $e) {
            error_log("Error DeleteUserAdmin: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar los datos de un usuario (con o sin cambio de contraseña).
     */
    public function UpdateUserAdmin($id, $gym_id, $nombre, $email, $rol, $status, $password = null){
        try {
            if (!empty($password)) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $this->conn->prepare("UPDATE users_admin SET nombre=?, email=?, password=?, rol=?, status=? WHERE id=? AND gym_id=?");
                return $stmt->execute([$nombre, $email, $password_hash, $rol, $status, $id, $gym_id]);
            } else {
                $stmt = $this->conn->prepare("UPDATE users_admin SET nombre=?, email=?, rol=?, status=? WHERE id=? AND gym_id=?");
                return $stmt->execute([$nombre, $email, $rol, $status, $id, $gym_id]);
            }
        } catch (PDOException $e) {
            error_log("Error UpdateUserAdmin: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener un usuario específico por ID y gym_id.
     */
    public function GetUserAdminById($id, $gym_id){
        try {
            $stmt = $this->conn->prepare("SELECT id, gym_id, nombre, email, rol, status FROM users_admin WHERE id = ? AND gym_id = ?");
            $stmt->execute([$id, $gym_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error GetUserAdminById: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtener lista de personal (Manager y Receptionist) del gimnasio.
     */
    public function GetUsersByGym($gym_id){
        try {
            $stmt = $this->conn->prepare("SELECT * FROM users_admin WHERE gym_id = ? AND (rol = 'Manager' OR rol = 'Receptionist') ORDER BY id DESC");
            $stmt->execute([$gym_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error GetUsersByGym: " . $e->getMessage());
            return [];
        }
    }
}

?>