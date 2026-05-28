<?php

include '../includes/db.php';

header('Content-Type: application/json');

/* FETCH SINGLE ORDER DETAIL */
if(isset($_GET['id'])){

    $stmt = $pdo->prepare("
        SELECT *
        FROM orderdetails
        WHERE OrderDetailID = ?
    ");

    $stmt->execute([$_GET['id']]);

    echo json_encode(
        $stmt->fetch(PDO::FETCH_ASSOC)
    );

    exit;
}

/* FETCH ALL ORDER DETAILS (WITH JOIN) */
$stmt = $pdo->query("
    SELECT 
        orderdetails.OrderDetailID,
        orderdetails.OrderID,
        orderdetails.ProductID,
        products.ProductName,
        orderdetails.Quantity
    FROM orderdetails
    LEFT JOIN products 
    ON orderdetails.ProductID = products.ProductID
    ORDER BY orderdetails.OrderDetailID DESC
");

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "data" => $data
]);

?>