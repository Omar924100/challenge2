<?php
require __DIR__ . '/db.php';
session_start();
$me = $_SESSION['user'] ?? null;
$st = db()->query('SELECT id, author, title, LEFT(body, 120) AS preview, created_at FROM posts ORDER BY id DESC');
$posts = $st->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><title>Echo — Forum interne</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="card wide">
  <h1>Echo</h1>
  <p class="muted">Forum interne — Carthage Systems
  <?php if ($me): ?> | connecte : <code><?= htmlspecialchars($me) ?></code>
  (<a href="index.php?logout=1">deconnexion</a>)<?php else: ?>
  | <a href="login.php">connexion</a><?php endif; ?></p>
  <ul class="menu">
    <li><a href="search.php">Recherche</a></li>
    <li><a href="report.php">Signaler un contenu aux moderateurs</a></li>
  </ul>
  <table>
    <tr><th>#</th><th>Auteur</th><th>Sujet</th><th>Apercu</th></tr>
    <?php foreach ($posts as $p): ?>
    <tr>
      <td><?= (int)$p['id'] ?></td>
      <td><?= htmlspecialchars($p['author']) ?></td>
      <td><a href="post.php?id=<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['title']) ?></a></td>
      <td><?= htmlspecialchars($p['preview']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <p class="muted">Les moderateurs examinent les signalements en priorite absolue — parfois trop vite.</p>
</div>
</body>
</html>
