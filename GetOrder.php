<?php
include("./connection.php");
$order_id = $_GET["order_id"];
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute(['$order_id']);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

