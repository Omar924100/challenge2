<?php
require __DIR__ . '/db.php';
session_start();
$err = '';

if (isset($_GET['logout'])) { session_destroy(); header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['u'] ?? '');
    $p = $_POST['p'] ?? '';
    // Requete preparee ici : la difficulte n'est pas l'injection SQL
    $st = db()->prepare('SELECT * FROM users WHERE username = ? AND password_hash = MD5(?)');
    $st->execute([$u, $p]);
    $row = $st->fetch();
    if ($row) {
        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header('Location: index.php');
        exit;
    }
    $err = 'Identifiants invalides.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8"><title>Echo — Connexion</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="card">
  <h1>Echo</h1>
  <p class="muted">Forum interne — Carthage Systems</p>
  <?php if ($err): ?><p class="alert"><?= htmlspecialchars($err) ?></p><?php endif; ?>
  <form method="post" action="login.php">
    <label>Identifiant <input name="u" required autofocus></label>
    <label>Mot de passe <input name="p" type="password" required></label>
    <button>Se connecter</button>
  </form>
  <p class="muted">Compte de demonstration : <code>guest</code> / <code>guest123</code></p>
</div>
</body>
</html>
