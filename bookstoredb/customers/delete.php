<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    /* CHECK IF ID EXISTS */

    if(!isset($_POST['id']) || empty($_POST['id'])) {

        echo json_encode([
            "message" => "No Customer ID received"
        ]);

        exit;
    }

    /* GET CUSTOMER ID */

    $id = $_POST['id'];

    /* DELETE CUSTOMER */

    $stmt = $pdo->prepare("
        DELETE FROM customers
        WHERE CustomerID = ?
    ");

    $stmt->execute([$id]);

    $rows = $stmt->rowCount();

    /* SUCCESS */

    if($rows > 0) {

        echo json_encode([

            "message" => "Customer deleted successfully"

        ]);

    }

    /* NO RECORD FOUND */

    else {

        echo json_encode([

            "message" => "No customer record deleted"

        ]);

    }

}

/* ERROR */

catch(Exception $e) {

    echo json_encode([

        "message" => "Error: " . $e->getMessage()

    ]);

}

?>