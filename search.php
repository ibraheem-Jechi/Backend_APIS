<?php
include("./connection.php");

$search = "%" . $_GET['keyword'] . "%";
$stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ?");
$stmt->execute([$search]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

