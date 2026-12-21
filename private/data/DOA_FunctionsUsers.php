<?php

class DOA_FunctionsUsers{
    private $conn;

    public function __construct(PDO $db_connection){
        $this->conn = $db_connection;
    }


    //USERS ADMIN
    public function CreateUserAdmin($gym_id, $nombre, $email, $password_hash, $rol, $status){
        try {
            $stmt = $this->conn->prepare("INSERT INTO users_admin (gym_id, nombre, email, password, rol, status) VALUES (?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$gym_id, $nombre, $email, $password_hash, $rol, $status]);
        } catch (PDOException $e) {
            error_log("Error CreateUserAdmin: " . $e->getMessage());
            return false;
        }
    }

  
    public function DeleteUserAdmin($id, $gym_id){
        try {
            $stmt = $this->conn->prepare("DELETE FROM users_admin WHERE id = ? AND gym_id = ?");
            return $stmt->execute([$id, $gym_id]);
        } catch (PDOException $e) {
            error_log("Error DeleteUserAdmin: " . $e->getMessage());
            return false;
        }
    }

    public function UpdateUserAdminPassword($password_hash, $id){
        $stmt = $this->conn->prepare("UPDATE users_admin SET password = ? WHERE id = ?");
        $stmt->execute([ $password_hash, $id]);
        $PasswordUpdated_result = $stmt;
        return $PasswordUpdated_result;
        exit();
    }

   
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

    public function UpdateUserAdminByConfig($nombre,  $telefono, $id, $gym_id){
       
        $stmt = $this->conn->prepare("UPDATE users_admin SET nombre=?, telefono = ?  WHERE id = ? AND gym_id=?");
        return $stmt->execute([ $nombre, $telefono, $id, $gym_id]);
        
        error_log("Error UpdateUserAdmin: " . $e->getMessage());
        
    }
 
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


    public function GetUserAdminByEmail_Phone($email, $telefono){
        $stmt = $this->conn->prepare("SELECT * FROM users_admin WHERE email = ? AND telefono = ?");
        $stmt->execute([$email, $telefono]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    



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

    // =========================================================================
    // FUNCIONES MIEMBROS / CLIENTES (MEMBERS)
    // =========================================================================

   
    public function MemberEmailExists($email, $gym_id){
        try {
            $stmt = $this->conn->prepare("SELECT id FROM members WHERE email = ? AND gym_id = ? LIMIT 1");
            $stmt->execute([$email, $gym_id]);
            return (bool)$stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error MemberEmailExists: " . $e->getMessage());
            return false;
        }
    }

   
    public function CreateMember($gym_id, $nombre_completo, $email, $telefono, $status_licencia, $fecha_vencimiento, $foto_path = '', $password = null){
        try {
            $password_hash = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;
            $sql = "INSERT INTO members (
                        gym_id,
                        nombre_completo,
                        email,
                        telefono,
                        status_licencia,
                        fecha_vencimiento,
                        foto_path,
                        password,
                        created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $gym_id,
                $nombre_completo,
                $email,
                $telefono,
                $status_licencia,
                $fecha_vencimiento,
                $foto_path,
                $password_hash
            ]);

            return (int)$this->conn->lastInsertId();
        } catch (PDOException $e) {
            error_log("Error CreateMember: " . $e->getMessage());
            return false;
        }
    }

  
    public function SetMemberPassword($member_id, $password){
        try {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("UPDATE members SET password = ? WHERE id = ?");
            return $stmt->execute([$password_hash, $member_id]);
        } catch (PDOException $e) {
            error_log("Error SetMemberPassword: " . $e->getMessage());
            return false;
        }
    }


    
}

?>