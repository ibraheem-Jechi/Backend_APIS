<?php
include("./connection.php");

$stmt = $pdo->query("SELECT * FROM products");

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
