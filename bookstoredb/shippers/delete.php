<?php
include '../includes/db.php';
header('Content-Type: application/json');

try {

    $stmt = $pdo->prepare("
        DELETE FROM shippers 
        WHERE ShipperID = ?
    ");

    $stmt->execute([$_POST['id']]);

    echo json_encode([
        "success" => true,
        "message" => "Shipper deleted successfully"
    ]);

} catch (PDOException $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>