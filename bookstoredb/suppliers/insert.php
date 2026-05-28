<?php
include '../includes/db.php';

header('Content-Type: application/json');

try {

    $stmt = $pdo->prepare("
        INSERT INTO suppliers
        (
            SupplierName,
            ContactName,
            Phone,
            City,
            Country,
            Address
        )
        VALUES
        (?,?,?,?,?,?)
    ");

    $result = $stmt->execute([
        $_POST['SupplierName'],
        $_POST['ContactName'],
        $_POST['Phone'],
        $_POST['City'],
        $_POST['Country'],
        $_POST['Address']
    ]);

    echo json_encode([
        "success" => $result,
        "message" => "Supplier added successfully"
    ]);

} catch (PDOException $e) {

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);

}
?>