<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    /* INSERT CUSTOMER */

    $stmt = $pdo->prepare("
        INSERT INTO customers
        (CustomerName, ContactName, Address, City, Country)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([

        $_POST['CustomerName'],
        $_POST['ContactName'],
        $_POST['Address'],
        $_POST['City'],
        $_POST['Country']

    ]);

    echo json_encode([
        "message" => "Customer added successfully"
    ]);

}

/* ERROR HANDLING */

catch(Exception $e) {

    echo json_encode([
        "message" => "Error: " . $e->getMessage()
    ]);

}

?>