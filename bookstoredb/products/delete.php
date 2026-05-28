<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    /* DELETE PRODUCT */

    $stmt = $pdo->prepare("
        DELETE FROM products 
        WHERE ProductID = ?
    ");

    $stmt->execute([$_POST['id']]);

    $rows = $stmt->rowCount();

    if($rows > 0){

        echo json_encode([
            "message" => "Product deleted successfully"
        ]);

    } else {

        echo json_encode([
            "message" => "No product deleted (ID not found)"
        ]);

    }

} catch(Exception $e){

    echo json_encode([
        "message" => "Error: " . $e->getMessage()
    ]);

}

?>