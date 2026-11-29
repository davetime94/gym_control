<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// INCLUDE ALL DATA FILES
foreach (glob(__DIR__ . '/../data/*.php') as $file) {
    include_once($file);
}

// VALIDAR SESIÓN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../app/index.php");
    exit();
}

// IMPLEMENTAR FUNCIONES
$DOA_FunctionsUsers = new DOA_FunctionsUsers($conn);
$DOA_FunctionsBasic = new DOA_FunctionsBasic($conn);



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

    // 3. Generar contraseña temporal y registrar miembro
    $numero_al_azar = mt_rand(1200, 120000);

    //FUNCIÓN CREAR MIEMBRO
    $nuevo_id = $DOA_FunctionsUsers->CreateMember(
        $gym_id,
        $nombre_completo,
        $email,
        $telefono,
        $status_licencia,
        $fecha_vencimiento,
        $foto_path,
        $numero_al_azar
    );

    // 4. Registrar en la Bitácora (Logs)
    if ($nuevo_id) {
        $quien   = $_SESSION['nombre'] ?? 'Sistema';
        $user_id = $_SESSION['user_id'];

        $DOA_FunctionsBasic->insertLog($quien, "Registró nuevo miembro: $nombre_completo (ID: $nuevo_id)", $user_id, $gym_id, "MEMBER_CREATE");

        // 5. Enviar correo de bienvenida con su password (si tiene email)
        if (!empty($email)) {
            $asunto = "Creación de nuevo password";
            $cuerpo = "<h1>Felicidades, se ha creado tu cuenta de miembro.</h1><p>Tu contraseña temporal es: <strong>$numero_al_azar</strong></p>";
            $DOA_FunctionsBasic->sendEmail($email, $asunto, $cuerpo);
        }

        echo "<script>alert('✅ Miembro guardado con éxito. Password creado: $numero_al_azar'); window.location.href = '../app/clientes.php';</script>";
        exit();
    } else {
        echo "<script>alert('❌ Error al guardar el miembro en la base de datos.'); window.history.back();</script>";
        exit();
    }
}
?>