<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    /* GET DATA */

    $id = $_POST['ProductID'];

    $productName = $_POST['ProductName'];
    $categoryID  = $_POST['CategoryID'];
    $unit        = $_POST['Unit'];
    $price       = $_POST['Price'];

    /* UPDATE QUERY */

    $sql = "
        UPDATE products SET
            ProductName = ?,
            CategoryID = ?,
            Unit = ?,
            Price = ?
        WHERE ProductID = ?
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $productName,
        $categoryID,
        $unit,
        $price,
        $id
    ]);

    echo json_encode([
        "message" => "Product updated successfully"
    ]);

} catch(Exception $e){

    echo json_encode([
        "message" => "Error: " . $e->getMessage()
    ]);

}

?>