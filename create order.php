<?php
include("./connection.php");

$user_id = $_GET["user_id"];

$stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
$stmt->execute(['$user_id']);


echo json_encode(["message" => "Order created", "order_id" => $order_id]);
?>
