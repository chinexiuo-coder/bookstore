<?php
include '../includes/db.php';

header('Content-Type: application/json');

try {

    /* SINGLE EMPLOYEE (EDIT MODE) */
    if (isset($_GET['id'])) {

        $stmt = $pdo->prepare("
            SELECT * 
            FROM employees 
            WHERE EmployeeID = ?
        ");

        $stmt->execute([$_GET['id']]);

        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        exit;
    }

    /* ALL EMPLOYEES (DATATABLE MODE) */
    $stmt = $pdo->query("
        SELECT * 
        FROM employees 
        ORDER BY EmployeeID DESC
    ");

    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "data" => $employees
    ]);

} catch (PDOException $e) {

    echo json_encode([
        "data" => [],
        "error" => $e->getMessage()
    ]);
}
?>