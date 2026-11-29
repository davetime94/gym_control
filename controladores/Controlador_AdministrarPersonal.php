<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//INCLUDE ALL
foreach(glob(__DIR__ . '/../data/*.php') as $file){
    include_once($file);
}

//PONER SESSION
if (!isset($_SESSION['user_id'])) {
    header("Location: ../app/index.php");
    exit();
}

//IMPLEMENTAR FUNCIONES
$DOA_Functions = new DOA_Functions($conn);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    //VARIABLES
    $gym_id = $_SESSION['gym_id'];
    $quien = $_SESSION['nombre'] ?? 'Sistema';
    $user_id = $_SESSION['user_id'];
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? ''; // Poner auto generador
    $rol = $_POST['rol'] ?? 'Receptionist'; 
    $status = 1;
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $mensaje_crear = "Creó usuario: $nombre ($rol)";

    if (isset($_POST['crear'])) {
        try {
            $stmt = $conn->prepare("INSERT INTO users_admin (gym_id, nombre, email, password, rol, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$gym_id, $nombre, $email, $password_hash, $rol, $status]);  
            
            $tipo_log="USER_CREATE";
            $descripcion="Se añadió un nuevo usuario al team de equipo de trabajo -" . " " . $id . " " .  $nombre .  " " . $rol; 
            
            $DOA_Functions->insertLog($quien, $descripcion, $user_id, $gym_id, $tipo_log);

            $_SESSION['mensaje'] = "✅ Usuario creado correctamente";
        } catch (PDOException $e) {
            $_SESSION['mensaje'] = "Error al crear usuario: " . $e->getMessage();
        }

        header("Location: ../app/administar_personal.php");
        exit();
    }

    // --- 2. ELIMINAR COLABORADOR ---
    if (isset($_POST['eliminar'])) {

        $id = $_POST['id'] ?? null;

        // No permitir auto-eliminación
        if ($id == $_SESSION['user_id']) {
            $_SESSION['mensaje'] = "⚠️ No puedes eliminarte a ti mismo";
        } else {
            try {
                $stmt = $conn->prepare("DELETE FROM users_admin WHERE id = ? AND gym_id = ?");
                $stmt->execute([$id, $_SESSION['gym_id']]);

                $DOA_Functions->insertLog($quien, "Eliminó usuario ID: $id", $user_id, $gym_id, "USER_DELETE");
                $_SESSION['mensaje'] = "🗑️ Usuario eliminado correctamente";
            } catch (PDOException $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
            }
        }

        header("Location: ../app/administar_personal.php");
        exit();
    }

    // --- 3. EDITAR COLABORADOR ---
    if (isset($_POST['editar'])) {
        $id = $_POST['id'] ?? null;
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $rol = $_POST['rol'] ?? 'Receptionist';
        $status = $_POST['status'] ?? 1;

        // No permitir auto-edición desde este panel
        if ($id == $_SESSION['user_id']) {
            $_SESSION['mensaje'] = "⚠️ No puedes editarte a ti mismo desde este panel";
        } else {
            try {
                if (!empty($_POST['password'])) {
                    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users_admin SET nombre=?, email=?, password=?, rol=?, status=? WHERE id=? AND gym_id=?");
                    $stmt->execute([$nombre, $email, $password_hash, $rol, $status, $id, $_SESSION['gym_id']]);
                } else {
                    $stmt = $conn->prepare("UPDATE users_admin SET nombre=?, email=?, rol=?, status=? WHERE id=? AND gym_id=?");
                    $stmt->execute([$nombre, $email, $rol, $status, $id, $_SESSION['gym_id']]);
                }

                $DOA_Functions->insertLog($quien, "Editó usuario ID: $id", $user_id, $gym_id, "USER_UPDATE");
                $_SESSION['mensaje'] = "✏️ Usuario actualizado correctamente";
            } catch (PDOException $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
            }
        }

        header("Location: ../app/administar_personal.php");
        exit();
    }
}

// Redirección por defecto si se accede sin POST
header("Location: ../app/administar_personal.php");
exit();
