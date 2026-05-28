<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    /* UPDATE CUSTOMER */

    $stmt = $pdo->prepare("
        UPDATE customers SET
            CustomerName = ?,
            ContactName = ?,
            Address = ?,
            City = ?,
            Country = ?
        WHERE CustomerID = ?
    ");

    $stmt->execute([

        $_POST['CustomerName'],
        $_POST['ContactName'],
        $_POST['Address'],
        $_POST['City'],
        $_POST['Country'],
        $_POST['CustomerID']

    ]);

    echo json_encode([
        "message" => "Customer updated successfully"
    ]);

}

/* ERROR HANDLING */

catch(Exception $e) {

    echo json_encode([
        "message" => "Error: " . $e->getMessage()
    ]);

}

?>