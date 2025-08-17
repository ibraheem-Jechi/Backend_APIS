<?php
include("./connection.php");
$id = $_GET["id"]
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([['id']]);

echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
?>
