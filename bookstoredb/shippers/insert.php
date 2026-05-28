<?php
include '../includes/db.php';
header('Content-Type: application/json');

try {

    $stmt = $pdo->prepare("
        INSERT INTO shippers (ShipperName, Phone)
        VALUES (?, ?)
    ");

    $stmt->execute([
        $_POST['ShipperName'],
        $_POST['Phone']
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Shipper added successfully"
    ]);

} catch (PDOException $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}
?>