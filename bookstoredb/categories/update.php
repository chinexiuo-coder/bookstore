<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    $id = $_POST['CategoryID'];
    $name = $_POST['CategoryName'];
    $desc = $_POST['Description'];

    $stmt = $pdo->prepare("
        UPDATE categories 
        SET CategoryName = ?, Description = ?
        WHERE CategoryID = ?
    ");

    $result = $stmt->execute([
        $name,
        $desc,
        $id
    ]);

    echo json_encode([
        "success" => $result,
        "message" => "Category updated successfully"
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);

}

?>