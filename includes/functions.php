<?php
// includes/functions.php
require_once __DIR__ . '/config.php';

function is_logged_in(){
    return !empty($_SESSION['user_id']);
}

function current_user(){
    global $pdo;
    if(!is_logged_in()) return null;
    $stmt = $pdo->prepare("SELECT id, name, email, is_admin FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function require_admin(){
    $user = current_user();
    if(!$user || !$user['is_admin']){
        header('Location: /login.php'); exit;
    }
}

function slugify($text){
    $text = preg_replace('~[^\pL0-9]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    if (empty($text)) return 'n-a';
    return $text;
}