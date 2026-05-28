<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    $stmt = $pdo->prepare("
        UPDATE orderdetails
        SET
            OrderID = ?,
            ProductID = ?,
            Quantity = ?
        WHERE OrderDetailID = ?
    ");

    $result = $stmt->execute([

        $_POST['OrderID'],
        $_POST['ProductID'],
        $_POST['Quantity'],
        $_POST['OrderDetailID']

    ]);

    echo json_encode([

        "success" => $result,
        "message" => "Order Detail updated successfully"

    ]);

} catch(Exception $e){

    echo json_encode([

        "success" => false,
        "message" => "Error: " . $e->getMessage()

    ]);

}

?>