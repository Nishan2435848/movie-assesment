<?php
require 'init.php'; check_login();
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$movie = $stmt->fetch();
if (!$movie) { die("Not found."); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $newCover = upload_image($_FILES['cover'] ?? [], $movie['cover']);
    $stmt = $pdo->prepare("UPDATE movies SET title=?, director=?, genre=?, release_year=?, rating=?, description=?, cover=? WHERE id=? AND user_id=?");
    $stmt->execute([
        $_POST['title'], 
        $_POST['director'], 
        $_POST['genre'], 
        $_POST['release_year'], 
        $_POST['rating'], 
        $_POST['description'], 
        $newCover, 
        $id, 
        $_SESSION['user_id']
    ]);
    header('Location: index.php'); exit;
}
echo $twig->render('form.twig', ['movie' => $movie]);