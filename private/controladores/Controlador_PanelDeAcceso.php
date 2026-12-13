<?php


include_once __dir__ . "data/conn.php";



require_once __DIR__ . '/../../private/data/security.php';
require_once __DIR__ . '/../../private/data/matrix.php';
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Acceso directo no permitido.');
}
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $numero_buscador = trim($_POST['numero_buscador']);
    $conn->beginTransaction();

    $stmt = $conn->prepare("SELECT * FROM members WHERE id = ? AND gym_id = ?");
    $stmt->execute([$numero_buscador, $_SESSION['gym_id']]);
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    if($resultado){
        if($resultado['status_licencia'] == 'Activa'){
            $mensaje = "ACCESO PERMITIDO";
            $color = "#00e676"; // Verde vibrante / Neón
            $clase_status = "status-approved";
            $icono_status = "✓";
            $valor = 1;
            
        } else {
            $mensaje = "ACCESO DENEGADO";
            $color = "#ff3860"; // Rojo carmesí vibrante
            $clase_status = "status-denied";
            $icono_status = "✕";
            $valor = 0;
        }

        // Registrar en logs generales
        $stmtLog = $conn->prepare("INSERT INTO logs (quien, descripcion, user_id, gym_id, tipo) VALUES (?, ?, ?, ?, ?)");
        $stmtLog->execute([
            "Sistema de Acceso",
            "Intento de entrada: " . $resultado['nombre_completo'] . " (" . $mensaje . ")",
            $_SESSION['user_id'],
            $_SESSION['gym_id'],
            "Acceso"
        ]);

        // Registrar en access_logs
        $stmt_log_acceso = $conn->prepare("INSERT INTO access_logs (gym_id, member_id, acceso_concedido) VALUES (?,?,?)");
        $stmt_log_acceso->execute([
            $_SESSION['gym_id'],
            $resultado['id'],
            $valor           
        ]);

        $conn->commit();
    } else {
        $mensaje = "CLIENTE NO ENCONTRADO";
        $color = "#cbd5e1"; // Gris plata de alta visibilidad
        $clase_status = "status-unknown";
        $icono_status = "?";
        $conn->rollBack();
    }
}
?>