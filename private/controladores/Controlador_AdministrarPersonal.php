<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Acceso directo no permitido.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//INCLUDE ALL
foreach(glob(__DIR__ . '/../data/*.php') as $file){
    include_once($file);
}

//PONER SESSION
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/app/index.php");
    exit();
}

//IMPLEMENTAR FUNCIONES
$DOA_FunctionsUsers = new DOA_FunctionsUsers($conn);
$DOA_FunctionsBasic = new DOA_FunctionsBasic($conn);

$gym_id = $_SESSION['gym_id'];
$DOA_FunctionsUsers -> GetUsersByGym($gym_id);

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

        if($_SESSION['rol']=='Manager'){

        
            try {
                // AÑADIR USERADMIN
                $DOA_FunctionsUsers->CreateUserAdmin($gym_id, $nombre, $email, $password_hash, $rol, $status);
                
                // VARIABLES PARA LOGS Y FUNCION
                $tipo_log = "USER_CREATE";
                $descripcion = "Se añadió un nuevo usuario al equipo de trabajo: $nombre ($rol)"; 
                $DOA_FunctionsBasic->insertLog($quien, $descripcion, $user_id, $gym_id, $tipo_log);

                // Mensaje en sesión para mostrar tras la redirección
                $_SESSION['mensaje'] = "✅ Usuario creado correctamente";

            } catch (PDOException $e) {
                $_SESSION['mensaje'] = "Error al crear usuario: " . $e->getMessage();
            }

        }else{
            die("No tienes permisos para acceder a esta página");
            exit();
        }

        header("Location: ../../public/app/administar_personal.php");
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
                $DOA_FunctionsUsers->DeleteUserAdmin($id, $gym_id);
                $DOA_FunctionsBasic->insertLog($quien, "Eliminó usuario ID: $id", $user_id, $gym_id, "USER_DELETE");

                $_SESSION['mensaje'] = "🗑️ Usuario eliminado correctamente";
            } catch (PDOException $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
            }
        }

        header("Location: ../../public/app/administar_personal.php");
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
                $password = !empty($_POST['password']) ? $_POST['password'] : null;
                $DOA_FunctionsUsers->UpdateUserAdmin($id, $_SESSION['gym_id'], $nombre, $email, $rol, $status, $password);

                $DOA_FunctionsBasic->insertLog($quien, "Editó usuario ID: $id", $user_id, $gym_id, "USER_UPDATE");
                $_SESSION['mensaje'] = "✏️ Usuario actualizado correctamente";
            } catch (PDOException $e) {
                $_SESSION['mensaje'] = "Error: " . $e->getMessage();
            }
        }

        header("Location: ../../public/app/administar_personal.php");
        exit();
    }
}

// Redirección por defecto si se accede sin POST
header("Location: ../../public/app/administar_personal.php");
exit();
