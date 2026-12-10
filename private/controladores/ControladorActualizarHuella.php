<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    http_response_code(403);
    exit('Acceso directo no permitido.');
}

require_once __DIR__ . '/../data/conn.php';

if(!isset($_SESSION['gym_id'])){
    header("location: ../../public/app/index.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'];
    $huella = $_POST['huella'];
    
    $sql = "UPDATE members SET huella = ? WHERE id = ? AND gym_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$huella, $id, $_SESSION['gym_id']]);
    
    header("location: ../../public/app/clientes.php");
    exit;
}
?>