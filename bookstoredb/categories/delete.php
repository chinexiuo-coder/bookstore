<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    if (!isset($_POST['id'])) {
        echo json_encode([
            "message" => "No ID received"
        ]);
        exit;
    }

    $id = $_POST['id'];

    $stmt = $pdo->prepare("
        DELETE FROM categories 
        WHERE CategoryID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode([
        "message" => "Category deleted successfully"
    ]);

} catch (Exception $e) {

    echo json_encode([
        "message" => "Error: " . $e->getMessage()
    ]);

}

?>