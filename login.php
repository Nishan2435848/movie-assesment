<?php
require 'init.php';
$error = '';

if (isset($_POST['username'])) {
    verify_csrf();
    if (!verify_captcha($_POST['captcha'] ?? '')) {
        $error = "Incorrect Captcha!";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$_POST['username']]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($_POST['password'], $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php'); exit;
        } else {
            $error = "Invalid credentials.";
        }
    }
}
echo $twig->render('login.twig', ['error' => $error, 'captcha_word' => generate_captcha()]);
// session check
