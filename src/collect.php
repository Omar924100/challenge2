<?php
// Stockage "attaquant" (simulation) : tout POST est archive, lisible publiquement en GET.
$dir = __DIR__ . '/collect';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $n = count(glob("$dir/sub_*.txt")) + 1;
    file_put_contents(sprintf('%s/sub_%03d.txt', $dir, $n), file_get_contents('php://input'));
    header('Content-Type: text/plain');
    echo "Archive sur le serveur de l'attaquant. Consultable sur /collect.php\n";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>Stockage attaquant</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="card wide">
  <h1>Stockage de l'attaquant (simulation)</h1>
  <p class="muted">Toute donnee POSTee sur cette page est archivee et publiquement consultable.</p>
  <?php foreach (glob("$dir/sub_*.txt") ?: [] as $f): ?>
    <h2><?= htmlspecialchars(basename($f)) ?></h2>
    <pre><?= htmlspecialchars(file_get_contents($f)) ?></pre>
  <?php endforeach; ?>
</div>
</body>
</html>
