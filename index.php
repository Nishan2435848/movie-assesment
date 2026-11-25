<?php
require 'init.php';

// Multi-criteria search
$title = $_GET['title'] ?? '';
$director = $_GET['director'] ?? '';
$genre = $_GET['genre'] ?? '';
$year = $_GET['year'] ?? '';

$sql = "SELECT * FROM movies WHERE 1=1";
$params = [];

if ($title) { $sql .= " AND title LIKE ?"; $params[] = "%$title%"; }
if ($director) { $sql .= " AND director LIKE ?"; $params[] = "%$director%"; }
if ($genre) { $sql .= " AND genre = ?"; $params[] = $genre; }
if ($year) { $sql .= " AND release_year = ?"; $params[] = $year; }

$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$movies = $stmt->fetchAll();

// Fetch unique genres for the dropdown
$genres = $pdo->query("SELECT DISTINCT genre FROM movies")->fetchAll(PDO::FETCH_COLUMN);

echo $twig->render('index.twig', [
    'movies' => $movies,
    'genres' => $genres,
    'search' => compact('title', 'director', 'genre', 'year')
]);
// cleanup
