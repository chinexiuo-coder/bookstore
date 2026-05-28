<?php
include '../includes/db.php';

header('Content-Type: application/json');

try {

    $stmt = $pdo->prepare("
        INSERT INTO employees 
        (LastName, FirstName, BirthDate)
        VALUES (?, ?, ?)
    ");

    $result = $stmt->execute([
        $_POST['LastName'],
        $_POST['FirstName'],
        $_POST['BirthDate']
    ]);

    echo json_encode([
        "status" => "success",
        "success" => $result,
        "message" => "Employee added successfully"
    ]);

} catch (PDOException $e) {

    echo json_encode([
        "status" => "error",
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>