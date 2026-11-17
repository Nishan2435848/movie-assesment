<?php
require 'init.php'; check_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $cover = upload_image($_FILES['cover'] ?? []);
    $stmt = $pdo->prepare("INSERT INTO movies (user_id, title, director, genre, release_year, rating, description, cover) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->execute([
        $_SESSION['user_id'], 
        $_POST['title'], 
        $_POST['director'], 
        $_POST['genre'], 
        $_POST['release_year'], 
        $_POST['rating'], 
        $_POST['description'], 
        $cover
    ]);
    header('Location: index.php'); exit;
}
echo $twig->render('form.twig', ['movie' => null]);