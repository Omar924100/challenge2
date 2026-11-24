<?php
require __DIR__ . '/db.php';
session_start();
$q = $_GET['q'] ?? '';
$results = [];
if ($q !== '') {
    $st = db()->prepare('SELECT id, title, author FROM posts WHERE title LIKE ? OR body LIKE ?');
    $st->execute(["%$q%", "%$q%"]);
    $results = $st->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><title>Echo — Recherche</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="card">
  <h1>Recherche</h1>
  <form method="get" action="search.php">
    <input name="q" value="<?= $q ?>" placeholder="mots-cles...">
    <button>Chercher</button>
  </form>
  <!-- ATTENTION : la valeur de recherche est rendue telle quelle (XSS reflechie) -->
  <h2>Resultats pour <b><?= $q ?></b></h2>
  <table>
    <tr><th>#</th><th>Auteur</th><th>Sujet</th></tr>
    <?php foreach ($results as $r): ?>
    <tr><td><?= (int)$r['id'] ?></td><td><?= htmlspecialchars($r['author']) ?></td>
    <td><a href="post.php?id=<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['title']) ?></a></td></tr>
    <?php endforeach; ?>
  </table>
  <p><a href="index.php">retour</a></p>
</div>
</body>
</html>
