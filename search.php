<?php
require 'db.php';
header('Content-Type: application/json');

$q = $_GET['q'] ?? '';
if ($q === '') { echo '[]'; exit; }

$stmt = $pdo->prepare("SELECT * FROM movies WHERE title LIKE ? ORDER BY id DESC");
$stmt->execute(["%$q%"]);
echo json_encode($stmt->fetchAll());