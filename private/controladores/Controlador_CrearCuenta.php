<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Acceso directo no permitido.');
}

require_once __DIR__ . '/../data/conn.php';
require_once __DIR__ . '/../data/FunctionsMail.php';


require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';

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
                try {
                    $mailBienvenida = new PHPMailer(true);

                    $mailBienvenida->CharSet = 'UTF-8';
                    $mailBienvenida->Encoding = 'base64';

                    $mailBienvenida->isSMTP();
                    $mailBienvenida->Host = SMTP_HOST;
                    $mailBienvenida->SMTPAuth = true;
                    $mailBienvenida->Username = SMTP_USER;
                    $mailBienvenida->Password = SMTP_PASS;
                    $mailBienvenida->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mailBienvenida->Port = SMTP_PORT;

                    $mailBienvenida->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
                    $mailBienvenida->addAddress($datos_temporales['email']);
                    
                    $mailBienvenida->isHTML(true);
                    $mailBienvenida->Subject = "¡Bienvenido! Tu cuenta ha sido creada"; // Asunto corregido
                    
                    $mailBienvenida->Body = "
                        <div style='font-family: Arial, sans-serif; max-width: 500px; margin: 0 auto; border: 1px solid #e0e5f2; border-radius: 15px; padding: 30px; background-color: #ffffff; box-shadow: 0 10px 25px rgba(0,0,0,0.05);'>
                            <h2 style='color: #4361ee; text-align: center; margin-top: 0; font-size: 26px; letter-spacing: -0.5px;'>Gym Control</h2>
                            <div style='text-align: center; margin: 25px 0;'>
                                <div style='background-color: #e0fcf1; color: #05cd99; width: 70px; height: 70px; line-height: 70px; border-radius: 50%; font-size: 35px; display: inline-block;'>
                                    🎉
                                </div>
                            </div>
                            <h3 style='color: #2b3674; text-align: center; font-size: 22px; margin-bottom: 15px;'>¡Felicidades, " . htmlspecialchars($datos_temporales['nombre']) . "!</h3>
                            <p style='color: #2b3674; font-size: 15px; line-height: 1.6; text-align: center; margin-bottom: 25px;'>
                                Tu cuenta y el perfil de tu gimnasio han sido creados exitosamente. Estamos muy emocionados de tenerte con nosotros y listos para ayudarte a llevar tu gestión al siguiente nivel.
                            </p>
                            <div style='text-align: center; margin: 30px 0;'>
                                <a href='https://tudominio.com/index.php' style='background-color: #4361ee; color: #ffffff; padding: 14px 30px; text-decoration: none; border-radius: 12px; font-weight: bold; font-size: 16px; display: inline-block;'>
                                    Ir a mi Dashboard
                                </a>
                            </div>
                            <p style='color: #a3aed0; font-size: 12px; text-align: center; margin-bottom: 0; border-top: 1px solid #e0e5f2; padding-top: 20px; line-height: 1.5;'>
                                ¿Necesitas ayuda para arrancar? Responde a este correo y nuestro equipo de soporte te guiará en tus primeros pasos. <br><br>
                                © " . date('Y') . " Gym Control
                            </p>
                        </div>
                    ";

                    // ¡Esta es la línea que faltaba!
                    $mailBienvenida->send();

                } catch (Exception $e) {
                    error_log("Error enviando correo de bienvenida a: " . $datos_temporales['email']);
                }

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
                        $destinatario="";
                        $asunto="Código de verificación";
                        $cuerpo="Ya casi terminas tu proceso de registro, tu código de verificación es: " . $codigo_verificacion . ", es válido por los próximos 5 minutos";
                        $FunctionsMail -> enviarCorreo($destinatario, $asunto, $cuerpo);

                       
                       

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