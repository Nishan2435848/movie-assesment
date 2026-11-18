<?php
require 'init.php'; check_login();
if (isset($_GET['id']) && isset($_GET['csrf']) && $_GET['csrf'] === $_SESSION['csrf']) {
    $stmt = $pdo->prepare("SELECT cover FROM movies WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['id'], $_SESSION['user_id']]);
    $movie = $stmt->fetch();
    
    if ($movie) {
        if ($movie['cover'] && file_exists('uploads/' . $movie['cover'])) {
            unlink('uploads/' . $movie['cover']);
        }
        $stmt = $pdo->prepare("DELETE FROM movies WHERE id = ? AND user_id = ?");
        $stmt->execute([$_GET['id'], $_SESSION['user_id']]);
    }
}
header('Location: index.php'); exit;