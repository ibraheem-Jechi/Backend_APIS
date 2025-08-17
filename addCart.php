<?php
include("./connection.php");

$user_id = $_GET["user_id"];
$product_id = $_GET["product_id"];


$stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, ) VALUES (?, ?)");
$stmt->execute(['$user_id''$product_id']);

echo json_encode(["message" => "Item added to cart"]);

