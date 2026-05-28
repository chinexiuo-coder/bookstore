<?php
include '../includes/db.php';

header('Content-Type: application/json');

/* EDIT MODE */
if (isset($_GET['id'])) {

    $stmt = $pdo->prepare("
        SELECT * 
        FROM categories 
        WHERE CategoryID = ?
    ");

    $stmt->execute([$_GET['id']]);

    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}

/* TABLE MODE */
$stmt = $pdo->query("
    SELECT * 
    FROM categories 
    ORDER BY CategoryID DESC
");

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "data" => $data
]);
?>