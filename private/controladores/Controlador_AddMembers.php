<?php

if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Acceso directo no permitido.');
}


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// INCLUDE ALL DATA FILES
foreach (glob(__DIR__ . '/../data/*.php') as $file) {
    include_once($file);
}

// VALIDAR SESIÓN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../public/app/index.php");
    exit();
}

$DOA_FunctionsUsers = new DOA_FunctionsUsers($conn);
$DOA_FunctionsBasic = new DOA_FunctionsBasic($conn);
$FunctionsMail = new FunctionsMail($conn);



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if(isset($_POST['guardar_miembro'])){
    
    $gym_id            = $_SESSION['gym_id'];
    $nombre_completo   = trim($_POST['nombre_completo'] ?? '');
    $email             = trim($_POST['email'] ?? '');
    $telefono          = trim($_POST['telefono'] ?? '');
    $status_licencia   = $_POST['status_licencia'] ?? 'Vencida';
    $fecha_vencimiento = $_POST['fecha_vencimiento'] ?? date('Y-m-d');
    $foto_path         = trim($_POST['foto_path'] ?? '');

    // 2. Verificar si el email ya existe en este gimnasio (evitar duplicados)
    if (!empty($email) && $DOA_FunctionsUsers->MemberEmailExists($email, $gym_id)) {
        echo "<script>alert('⚠️ El correo ya está registrado en este gimnasio.'); window.history.back();</script>";
        exit();
    }


    //FUNCIÓN CREAR MIEMBRO
    $nuevo_id = $DOA_FunctionsUsers->CreateMember(
        $gym_id,
        $nombre_completo,
        $email,
        $telefono,
        $status_licencia,
        $fecha_vencimiento,
        $foto_path,
        null
    );

    // 4. Registrar en la Bitácora (Logs)
    if ($nuevo_id) {
        $quien   = $_SESSION['nombre'] ?? 'Sistema';
        $user_id = $_SESSION['user_id'];

        $DOA_FunctionsBasic->insertLog($quien, "Registró nuevo miembro: $nombre_completo (ID: $nuevo_id)", $user_id, $gym_id, "MEMBER_CREATE");

        // 5. Enviar correo de bienvenida con su password (si tiene email)
        if (!empty($email)) {
            $asunto = "Creación de nuevo password";
            $cuerpo = "<h1>Felicidades, has sido añadido como miebro!.</p>";
            $DOA_FunctionsBasic->sendEmail($email, $asunto, $cuerpo);
        }



        exit();
    } else {
        echo "<script>alert('❌ Error al guardar el miembro en la base de datos.'); window.history.back();</script>";
        exit();
    }
}
}
?>