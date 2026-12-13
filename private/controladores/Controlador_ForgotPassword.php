
<?php 
require_once __DIR__ . '/../../private/data/config.php';
require_once __DIR__ . '/../../private/data/conn.php';
require_once __DIR__ . '/../../private/data/FunctionsMail.php';
require_once __DIR__ . '/../../private/data/DOA_FunctionsUsers.php';


$FunctionsMail = new FunctionsMail($conn);
$userFunction = new DOA_FunctionsUsers($conn);

$message_creating = "";
$status_creating = "";
$status_user = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);


    $stmt = $conn->prepare("
        SELECT id, email
        FROM users_admin
        WHERE email = ?
        AND telefono = ?
        LIMIT 1
    ");

    $stmt->execute([
        $email,
        $telefono
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        $status_creating=0;
        $status_user = "Información incorrecta";

    } else {
        $caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $password_temporal = "";

        for ($i = 0; $i < 12; $i++) {
            $password_temporal .= $caracteres[random_int(0, strlen($caracteres) - 1)];
        }



        try {
        $cuerpo ="Tu contraseña temporal es: " . $password_temporal . " </br>Inicia sesión con tu contraseña temporal y después cambiala!";
        $FunctionsMail ->enviarCorreo($user['email'], 'Tu contraseña de recuperación es...', $cuerpo);




        $password_hash = password_hash(
            $password_temporal,
            PASSWORD_DEFAULT
        );

            //Actualizar la contraseña
            $passwordUpdated = $userFunction -> UpdateUserAdminPassword($password_hash, $user['id']);



    
            $status_creating = 1;
            $message_creating = "Correo enviado correctamente";
        } catch(Exception $e) {
            $status_creating = 0;
            $message_creating = "Error al enviar correo";
        }
    }
}



?>