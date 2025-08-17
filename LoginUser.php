<?php
include("./connection.php");

$email = $_GET["email"];


$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($users);
