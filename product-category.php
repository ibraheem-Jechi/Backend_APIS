<?php
include("./connection.php");
$category_id = $_GET["category_id"]
$stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ?");
$stmt->execute(["category_id"]]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
