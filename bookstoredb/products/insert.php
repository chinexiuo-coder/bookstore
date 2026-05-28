<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    /* GET DATA */

    $productName = $_POST['ProductName'];
    $categoryID  = $_POST['CategoryID'];
    $unit        = $_POST['Unit'];
    $price       = $_POST['Price'];

    /* INSERT QUERY */

    $sql = "
        INSERT INTO products
        (ProductName, CategoryID, Unit, Price)
        VALUES (?, ?, ?, ?)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $productName,
        $categoryID,
        $unit,
        $price
    ]);

    echo json_encode([
        "message" => "Product added successfully"
    ]);

} catch(Exception $e){

    echo json_encode([
        "message" => "Error: " . $e->getMessage()
    ]);

}

?>