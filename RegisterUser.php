<?php
include("./connection.php");



$name = $_GET["name"];
$email = $_GET["email"];
$phone = $_GET["phone"];

$stmt = $pdo->prepare("INSERT INTO users (name, email, phone) VALUES (?, ?, ?)");

if ($stmt->execute([$name, $email, $password])) 

    
