<?php

include '../includes/db.php';

/* FETCH SINGLE CUSTOMER */

if(isset($_GET['id'])) {

    $stmt = $pdo->prepare("
        SELECT *
        FROM customers
        WHERE CustomerID = ?
    ");

    $stmt->execute([$_GET['id']]);

    echo json_encode(
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    );

}

/* FETCH ALL CUSTOMERS */

else {

    $stmt = $pdo->query("
        SELECT *
        FROM customers
        ORDER BY CustomerID DESC
    ");

    echo json_encode([

        "data" => $stmt->fetchAll(PDO::FETCH_ASSOC)

    ]);

}

?>