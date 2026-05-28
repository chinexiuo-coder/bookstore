<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    $name = $_POST['CategoryName'];
    $desc = $_POST['Description'];

    $stmt = $pdo->prepare("
        INSERT INTO categories 
        (CategoryName, Description)
        VALUES (?, ?)
    ");

    $result = $stmt->execute([
        $name,
        $desc
    ]);

    echo json_encode([
        "success" => $result,
        "message" => "Category added successfully"
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);

}

?>