<?php 
    if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
        http_response_code(403);
        exit('Acceso directo no permitido.');
    }

    require_once __DIR__ . '/../data/conn.php'; 
    require_once __DIR__ . '/../data/security.php';






    // LÓGICA DE ESTADÍSTICAS (Resumen de Hoy)
    $hoy = date('Y-m-d');
    $stmtTotal = $conn->prepare("SELECT COUNT(*) as total FROM access_logs WHERE DATE(fecha_hora) = ? AND gym_id = ?");
    $stmtTotal->execute([$hoy, $_SESSION['gym_id']]);
    $totalHoy = $stmtTotal->fetchColumn();

    $stmtExitos = $conn->prepare("SELECT COUNT(*) FROM access_logs WHERE DATE(fecha_hora) = ? AND acceso_concedido = 1 AND gym_id = ?");
    $stmtExitos->execute([$hoy, $_SESSION['gym_id']]);
    $exitosHoy = $stmtExitos->fetchColumn();

    $denegadosHoy = $totalHoy - $exitosHoy;
?>