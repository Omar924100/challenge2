<?php
require __DIR__ . '/db.php';
session_start();
$st = db()->prepare('SELECT * FROM posts WHERE id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$p = $st->fetch();
if (!$p) { http_response_code(404); die('Message introuvable.'); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><title>Echo — <?= htmlspecialchars($p['title']) ?></title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="card">
  <h1><?= htmlspecialchars($p['title']) ?></h1>
  <p class="muted">par <?= htmlspecialchars($p['author']) ?> — <?= htmlspecialchars($p['created_at']) ?></p>
  <p><?= nl2br(htmlspecialchars($p['body'])) ?></p>
  <p><a href="index.php">retour au forum</a></p>
</div>
</body>
</html>
