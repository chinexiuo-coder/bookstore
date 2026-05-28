<?php
include '../includes/db.php';

header('Content-Type: application/json');

try {

    $stmt = $pdo->prepare("
        DELETE FROM suppliers
        WHERE SupplierID = ?
    ");

    $result = $stmt->execute([
        $_POST['id']
    ]);

    echo json_encode([
        "success" => $result,
        "message" => "Supplier deleted successfully"
    ]);

} catch (PDOException $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}
?>