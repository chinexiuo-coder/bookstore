<?php

include '../includes/db.php';

header('Content-Type: application/json');

try {

    /* CHECK ID */
    if(isset($_POST['id'])) {

        $id = $_POST['id'];

        /* DELETE CHILD TABLE FIRST (orderdetails) */
        $stmt1 = $pdo->prepare("
            DELETE FROM orderdetails
            WHERE OrderID = ?
        ");
        $stmt1->execute([$id]);

        /* DELETE PARENT TABLE (orders) */
        $stmt2 = $pdo->prepare("
            DELETE FROM orders
            WHERE OrderID = ?
        ");
        $stmt2->execute([$id]);

        echo json_encode([
            "message" => "Order deleted successfully"
        ]);

    } else {

        echo json_encode([
            "message" => "No Order ID received"
        ]);

    }

} catch(Exception $e){

    echo json_encode([
        "message" => "Error: " . $e->getMessage()
    ]);

}

?>