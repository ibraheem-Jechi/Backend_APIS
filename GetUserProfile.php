<?php
include("./connection.php");
$id = $_GET["id"]
$stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
$stmt->execute(["id"]);

echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));

