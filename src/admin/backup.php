<?php
require __DIR__ . '/../db.php';
session_start();
if (!isset($_SESSION['user']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    die('Reserve aux administrateurs.');
}
// VULNERABILITE (CSRF) : action sensible declenchee en GET, sans token anti-CSRF
// ni verification de l'entete Origin. Toute page (ou signalement) faisant charger
// cette URL par un administrateur execute l'export.
$dest = $_GET['dest'] ?? '';
$users = db()->query('SELECT username, email, password_hash, role FROM users')->fetchAll(PDO::FETCH_ASSOC);
$export = json_encode([
    'generated_at' => date('c'),
    'by'           => $_SESSION['user'],
    'users'        => $users,
], JSON_PRETTY_PRINT);

if ($dest !== '') {
    $ctx = stream_context_create(['http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\n",
        'content' => $export,
        'timeout' => 5,
    ]]);
    $resp = @file_get_contents($dest, false, $ctx);
    header('Content-Type: text/html; charset=utf-8');
    echo "<p>Export envoye a <code>" . htmlspecialchars($dest) . "</code></p>";
    echo $resp === false ? "<p>(pas de reponse)</p>" : "<pre>" . htmlspecialchars($resp) . "</pre>";
} else {
    header('Content-Type: application/json');
    echo $export;
}
