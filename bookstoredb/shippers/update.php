<?php
include '../includes/db.php';
header('Content-Type: application/json');

try {

    $stmt = $pdo->prepare("
        UPDATE shippers SET
            ShipperName = ?,
            Phone = ?
        WHERE ShipperID = ?
    ");

    $stmt->execute([
        $_POST['ShipperName'],
        $_POST['Phone'],
        $_POST['ShipperID']
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Shipper updated successfully"
    ]);

} catch (PDOException $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}
?>