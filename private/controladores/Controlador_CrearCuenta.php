<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Acceso directo no permitido.');
}
require_once __DIR__ . '/../../private/data/config.php';
require_once __DIR__ . '/../../private/data/conn.php';
require_once __DIR__ . '/../../private/data/FunctionsMail.php';
require_once __DIR__ . '/../../private/data/DOA_FunctionsUsers.php';


$FunctionsMail = new FunctionsMail($conn);
$userFunction = new DOA_FunctionsUsers($conn);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$FunctionsMail = new FunctionsMail($conn);

// Si el usuario ya está logueado, lo mandamos a su panel
if (isset($_SESSION['id']) || isset($_SESSION['user_id'])) {
    header("Location: clientes.php");
    exit();
}

$error_mensaje = "";
$exito_mensaje = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ---------------------------------------------------------
    // ACCION 1: PROCESAR EL PIN DE VERIFICACIÓN (Paso 2)
    // ---------------------------------------------------------
    if (isset($_POST['verificar_pin']) && isset($_SESSION['registro_temp'])) {


        $codigo_ingresado = trim($_POST['codigo_auth']);
        $datos_temporales = $_SESSION['registro_temp'];

        if ($codigo_ingresado === $datos_temporales['codigo_seguridad']) {
            // CÓDIGO CORRECTO: PROCEDEMOS A INSERTAR EN LA BASE DE DATOS
            try {
                $conn->beginTransaction();

                // 1. CREAR EL GIMNASIO PRIMERO
                $nombre_gym_defecto = "Gym de " . $datos_temporales['nombre'];
                $stmtGym = $conn->prepare("INSERT INTO gyms (nombre_gym, plan_saas, telefono_contacto) VALUES (?, ?, ?)");
                $stmtGym->execute([$nombre_gym_defecto, 'Free', $datos_temporales['telefono']]);
                $nuevo_gym_id = $conn->lastInsertId();

                // 2. CREAR EL USUARIO ADMINISTRADOR ASOCIADO
                $pass_hash = password_hash($datos_temporales['password'], PASSWORD_DEFAULT);
                $sqlUser = "INSERT INTO users_admin (gym_id, nombre, email, password, rol, status) VALUES (?, ?, ?, ?, ?, ?)";
                $stmtUser = $conn->prepare($sqlUser);
                
                // Asignamos el rol de Manager
                $stmtUser->execute([
                    $nuevo_gym_id,
                    $datos_temporales['nombre'],
                    $datos_temporales['email'],
                    $pass_hash,
                    'Manager',
                    1
                ]);

                $conn->commit();

                // ------------------------------------------------------------------
                // ENVIAR CORREO DE BIENVENIDA (Envuelto en su propio try/catch)
                // ------------------------------------------------------------------
                $destinatario = $datos_temporales['email'];
                $asunto = "Bienvenido a tu app de administración de gimnasios";
                $rutaPlantilla = __DIR__ . '/../../public/MailTemplates/welcome.html';
                $cuerpo = file_get_contents($rutaPlantilla);
                $FunctionsMail->enviarCorreo($destinatario, $asunto, $cuerpo);
                
            

                // Limpiamos la sesión temporal
                unset($_SESSION['registro_temp']);

                // REDIRECCIÓN A ÉXITO
                header("Location: index.php");
                exit();


            } catch (PDOException $e) {
                $conn->rollBack();
                $error_mensaje = "Error al crear la cuenta: " . $e->getMessage();
            }
        } else {
            // CÓDIGO INCORRECTO
            $_SESSION['registro_temp']['intentos'] += 1;
            
            if ($_SESSION['registro_temp']['intentos'] >= 3) {
                unset($_SESSION['registro_temp']); // Destruir la sesión si falla mucho
                $error_mensaje = "Demasiados intentos fallidos. Por seguridad, debes registrarte de nuevo.";
            } else {
                $error_mensaje = "Código incorrecto. Intento " . $_SESSION['registro_temp']['intentos'] . " de 3.";
            }
        }
    }

    // ---------------------------------------------------------
    // ACCIÓN 2: PROCESAR EL FORMULARIO DE REGISTRO INICIAL (Paso 1)
    // ---------------------------------------------------------
    elseif (isset($_POST['registrar_usuario'])) {
        $nombre = trim($_POST['nombre']);
        $email = trim($_POST['email']);
        $telefono = trim($_POST['telefono']);
        $pass1 = $_POST['pass1'];
        $pass2 = $_POST['pass2'];

        if ($pass1 !== $pass2) {
            $error_mensaje = "Las contraseñas no coinciden.";
        } else {
            try {
                // VALIDACIÓN MEJORADA: No crear cuenta si nombre, email o teléfono ya existen.
                // Asegurándonos de pasar los 3 parámetros correctamente al execute()
                $checkUser = $conn->prepare("SELECT id FROM users_admin WHERE email = ? OR telefono = ? OR nombre = ?");
                $checkUser->execute([$email, $telefono, $nombre]);
                
                if ($checkUser->fetch()) {
                    $error_mensaje = "Los datos ingresados (Nombre, Correo o Teléfono) ya están vinculados a una cuenta existente.";
                } else {
                    // Generar código
                    $codigo_verificacion = sprintf("%06d", mt_rand(1, 999999));

                    // Enviar Correo con PHPMailer
                    $mail = new PHPMailer(true);
                    try {
                        // Enviar correo eléctronico con el código de seguridad
                        $destinatario = $email;
                        $asunto="Código de verificación";
                        $cuerpo="Ya casi terminas tu proceso de registro, tu código de verificación es: " . $codigo_verificacion . ", es válido por los próximos 5 minutos";
                        if (!$FunctionsMail->enviarCorreo($destinatario, $asunto, $cuerpo)) {
                            $error_mensaje = "No se pudo enviar el código de verificación. " . $FunctionsMail->getLastError();
                        } else {
                            // Guardar en sesión temporal y recargar página para mostrar el paso 2
                            $_SESSION['registro_temp'] = [
                                'nombre' => $nombre,
                                'email' => $email,
                                'telefono' => $telefono,
                                'password' => $pass1,
                                'codigo_seguridad' => $codigo_verificacion,
                                'intentos' => 0
                            ];

                            header("Location: crear_cuenta.php");
                            exit();
                        }
                        
                    } catch (Exception $e) {
                        $error_mensaje = "No se pudo enviar el correo de verificación. Por favor verifica que el correo sea válido.";
                    }
                }
            } catch (PDOException $e) {
                $error_mensaje = "Error de conexión: " . $e->getMessage();
            }
        }
    }
}