<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    if(!isset($_POST['id']) || empty($_POST['id'])) {
        echo json_encode([
            "success" => false,
            "message" => "No ID received"
        ]);
        exit;
    }

    $stmt = $pdo->prepare("
        DELETE FROM orderdetails
        WHERE OrderDetailID = ?
    ");

    $result = $stmt->execute([$_POST['id']]);

    if($result){

        echo json_encode([
            "success" => true,
            "message" => "Order Detail deleted successfully"
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Failed to delete Order Detail"
        ]);

    }

} catch(Exception $e){

    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);

}

?>