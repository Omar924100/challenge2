<?php
require __DIR__ . '/db.php';
session_start();
$err = $ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $url = trim($_POST['url'] ?? '');
    $who = $_SESSION['user'] ?? 'anonyme';
    if ($url === '' || $url[0] !== '/') {
        $err = "Signalement invalide : l'URL doit etre un chemin interne commencant par '/'.";
    } else {
        $st = db()->prepare('INSERT INTO reports (url, reporter, processed) VALUES (?, ?, 0)');
        $st->execute([$url, $who]);
        $ok = 'Signalement enregistre. Un moderateur le consulte sous peu.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><title>Echo — Signalement</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="card">
  <h1>Signaler un contenu</h1>
  <p class="muted">Chemin interne a faire examiner par un moderateur (ex : /post.php?id=12).
  Les moderateurs ouvrent le lien signale avec leur session admin.</p>
  <?php if ($err): ?><p class="alert"><?= htmlspecialchars($err) ?></p><?php endif; ?>
  <?php if ($ok): ?><p class="ok"><?= htmlspecialchars($ok) ?></p><?php endif; ?>
  <form method="post" action="report.php">
    <label>Chemin <input name="url" placeholder="/post.php?id=1" required></label>
    <button>Signaler</button>
  </form>
  <p><a href="index.php">retour</a></p>
</div>
</body>
</html>
