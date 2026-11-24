<?php
session_start();
if (!isset($_SESSION['user']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    die('Reserve aux administrateurs.');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>Echo — Administration</title>
<link rel="stylesheet" href="/style.css"></head>
<body>
<div class="card wide">
  <h1>Administration — Echo</h1>
  <p class="muted">Connecte : <code><?= htmlspecialchars($_SESSION['user']) ?></code></p>
  <table>
    <tr><th>Outil</th><th>Description</th></tr>
    <tr><td><a href="backup.php">Sauvegarde utilisateurs</a></td>
        <td>Export JSON de la base utilisateurs (parametre optionnel <code>?dest=&lt;url&gt;</code>).</td></tr>
  </table>
  <p>Dernier audit de securite (2026) : <strong>UNIALONE{csrf_3ch0_bot_cr4ck_9d21}</strong></p>
</div>
</body>
</html>
