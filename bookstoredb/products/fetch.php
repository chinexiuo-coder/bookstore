<?php

include '../includes/db.php';

/* SINGLE PRODUCT (FOR EDIT) */

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $stmt = $pdo->prepare("
        SELECT *
        FROM products
        WHERE ProductID = ?
    ");

    $stmt->execute([$id]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

}

/* ALL PRODUCTS (FOR DATATABLE) */

else {

    $stmt = $pdo->query("
        SELECT 
            products.*,
            categories.CategoryName
        FROM products
        LEFT JOIN categories
        ON products.CategoryID = categories.CategoryID
        ORDER BY products.ProductID DESC
    ");

    echo json_encode([
        "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ]);

}

?>