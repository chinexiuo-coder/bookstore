<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    $stmt = $pdo->prepare("
        INSERT INTO orderdetails
        (
            OrderID,
            ProductID,
            Quantity
        )
        VALUES
        (
            ?, ?, ?
        )
    ");

    $result = $stmt->execute([
        $_POST['OrderID'],
        $_POST['ProductID'],
        $_POST['Quantity']
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Order Detail added successfully"
    ]);

} catch(Exception $e){

    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);

}

?>