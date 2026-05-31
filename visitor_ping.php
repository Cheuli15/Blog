<?php
require_once __DIR__ . '/includes/config.php';
$body = json_decode(file_get_contents('php://input'), true);
$post_id = $body['post_id'] ?? null;
$region = $body['region'] ?? 'Unknown';
$ip = $_SERVER['REMOTE_ADDR'];
$stmt = $pdo->prepare("INSERT INTO visitors (ip, region, post_id) VALUES (?,?,?)");
$stmt->execute([$ip, $region, $post_id]);
http_response_code(204);