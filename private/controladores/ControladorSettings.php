<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Acceso directo no permitido.');
}

// Cargar archivos de datos (conn, security, matrix, DOA_*, FunctionsMail ya incluye PHPMailer en orden correcto)
$fileData = glob(__DIR__ . '/../data/*.php');
foreach ($fileData as $file) {
    include_once($file);
}

$email = $user_data['email'];

$FunctionsMail  = new FunctionsMail($conn);
$FunctionsUsers = new DOA_FunctionsUsers($conn);
$FunctionsBasic = new DOA_FunctionsBasic($conn);

$mensaje   = "";
$mensaje_p = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['update_account'])) {
        $telefono = trim($_POST['telefono'] ?? '');
        $nombre   = trim($_POST['nombre'] ?? '');
        $id       = $_SESSION['user_id'] ?? $_SESSION['id'];
        $gym_id   = $_SESSION['gym_id'] ?? 0;

        $resultado_operacion = $FunctionsUsers->UpdateUserAdminByConfig($nombre, $telefono, $id, $gym_id);
        if($resultado_operacion){
            
            $destinatario = $email;
            $asunto ="Cambio de información básica (Nombre, Correo o Teléfono)";
            $cuerpo = "Hola, se han cambiado los datos de tu información, si tienes alguna duda ingresa el panel para ver más información, Gym Control Managment";
            $FunctionsMail->enviarCorreo($destinatario, $asunto, $cuerpo);


            $quien = $_SESSION['nombre'];
            $descripcion ="Se hizo cambio de información a " . $nombre . " " . $telefono;
            $tipo_log ="Update";
            

            $FunctionsBasic -> insertLog($quien, $descripcion, $_SESSION['user_id'], $_SESSION['gym_id'], $tipo_log);

            
        }

        
    }
}
?>