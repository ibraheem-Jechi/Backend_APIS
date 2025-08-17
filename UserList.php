<?php
include("./connection.php");
$user_id = $_GET["user_id"];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt->execute(['user_id']);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

