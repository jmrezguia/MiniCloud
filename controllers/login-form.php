<?php
session_start();

require_once __DIR__ . '/../inc/db.php';

if (isset($_SESSION['user'])) {
    header('Location: /eval(php)/exam-blanc/examphp/index.php?route=login');
    exit;
}

$error = '';

if (!empty($_POST['username']) && !empty($_POST['password'])) {
    $email = trim($_POST['username']);
    $password = trim($_POST['password']);

    $req = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $req->execute([$email]);
    $user = $req->fetch(PDO::FETCH_ASSOC);

    if ($user && $user['password'] === $password) {
        $_SESSION['user'] = $user;
        setcookie('user_email', $user['email'], time() + 3600, '/');
        header('Location: /eval(php)/exam-blanc/examphp/index.php?route=index');
        exit;
    } else {
        $error = 'Identifiants incorrects';
    }
}

$fichier = file_get_contents(__DIR__ . '/../template/login.html');
$fichier = str_replace('{{ error }}', $error, $fichier);

echo $fichier;