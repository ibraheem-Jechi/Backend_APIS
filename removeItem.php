<?php
include("./connection.php");
$id = $_GET["id"]
$stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
$stmt->execute(['$id']);

echo json_encode(["message" => "Item removed from cart"]);

