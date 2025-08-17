<?php
include("./connection.php");
$name = $_GET["name"];
$price = $_GET["price"];
$category_id = $_GET["category_id"];

$stmt = $pdo->prepare("INSERT INTO products (name,  price, category_id) VALUES (?, ?, ?)");
$stmt->execute(["$name , $price , $category_id"]);

echo json_encode(["message" => "Product added"]);

