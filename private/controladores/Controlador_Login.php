<?php

require_once __DIR__ . '/../../private/data/config.php';
require_once __DIR__ . '/../../private/data/conn.php';
require_once __DIR__ . '/../../private/data/FunctionsMail.php';
require_once __DIR__ . '/../../private/data/DOA_FunctionsUsers.php';

$FunctionsMail = new FunctionsMail($conn);
$userFunction = new DOA_FunctionsUsers($conn);

$mensaje="";

if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Owner') {
        header("Location: public/app/manager.php");
    } else {
        header("Location: public/app/clientes.php");
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
    $password = isset($_POST['password']) ? (string) $_POST['password'] : '';
    $telefono = isset($_POST['telefono']) ? trim((string) $_POST['telefono']) : '';

    if ($email === '' || $password === '' || $telefono === '') {
        $mensaje = "Complete todos los campos.";
    } else {
        // Buscar usuario por correo, email and telefono
        $user = $userFunction->GetUserAdminByEmail_Phone($email, $telefono);


        if (!$user) {
            $mensaje = "Revise su información, usuario no encontrado!";
        } else {
            // ¿La cuenta está bloqueada?
            if (!empty($user['bloqueado_hasta'])) {
                $bloqueadoHasta = strtotime($user['bloqueado_hasta']);

                if ($bloqueadoHasta > time()) {
                    $minutos = ceil(($bloqueadoHasta - time()) / 60);
                    $mensaje = "Tu cuenta está bloqueada. Intenta nuevamente en $minutos minuto(s).";
                } else {
                    $stmt = $conn->prepare("
                        UPDATE users_admin
                        SET intentos_fallidos = 0,
                            bloqueado_hasta = NULL
                        WHERE id = ?
                    ");
                    $stmt->execute([$user['id']]);

                    $user['intentos_fallidos'] = 0;
                    $user['bloqueado_hasta'] = null;
                }
            }

            //Limpiar intentos fallidos
            if (empty($mensaje) && password_verify($password, (string) $user['password'])) {
                $stmt = $conn->prepare(" UPDATE users_admin SET intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = ?");
                $stmt->execute([$user['id']]);

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['gym_id'] = $user['gym_id'];
                $_SESSION['nombre'] = $user['nombre'];
                $_SESSION['rol'] = $user['rol'];
                $_SESSION['status'] = $user['status'];

                $cuerpo = "Hola, se ha iniciado sesión en tu cuenta";
                $FunctionsMail->enviarCorreo($user['email'], "Login detectado", $cuerpo);

                if (isset($user['rol']) && $user['rol'] === 'Owner') {
                    header("Location: public/app/manager.php");
                } else {
                    header("Location: public/app/clientes.php");
                }
                exit();
            } elseif (empty($mensaje)) {
                $intentos = (int) ($user['intentos_fallidos'] ?? 0) + 1;

                if ($intentos >= 5) {
                    $stmt = $conn->prepare("
                        UPDATE users_admin
                        SET intentos_fallidos = ?,
                            bloqueado_hasta = DATE_ADD(NOW(), INTERVAL 5 MINUTE)
                        WHERE id = ?
                    ");
                    $stmt->execute([$intentos, $user['id']]);

                    $mensaje = "Has superado los 5 intentos permitidos. Tu cuenta ha sido bloqueada durante 5 minutos.";
                } else {
                    $stmt = $conn->prepare("
                        UPDATE users_admin
                        SET intentos_fallidos = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$intentos, $user['id']]);

                    $restantes = 5 - $intentos;
                    $mensaje = "Contraseña incorrecta. Quedan " . $restantes . " intentos.";
                }
            }
        }
    }
}

?>