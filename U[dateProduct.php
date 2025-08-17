<?php
include("./connection.php");

$name = $_GET["name"];
$price = $_GET["price"];
$category_id = $_GET["category_id"];

$stmt = $pdo->prepare("UPDATE products SET name=?,  price=?, category_id=? WHERE id=?");
$stmt->execute(["$name , $price , $category_id"]);

echo json_encode(["message" => "Product updated"]);
?>
