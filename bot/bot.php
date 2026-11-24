<?php
// Bot moderateur : examine les signalements AVEC sa session admin.
// Client HTTP simple : ouvre l'URL signalee comme le ferait un navigateur
// connecte (cookie admin conserve entre chaque visite).
$base = 'http://web';
$jar  = '/tmp/bot.jar';
@unlink($jar);

function http($url, $post = null, int $timeout = 10) {
    global $jar;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_COOKIEJAR      => $jar,
        CURLOPT_COOKIEFILE     => $jar,
        CURLOPT_FOLLOWLOCATION => true,
    ]);
    if ($post !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, (string)$body];
}

// Attente du serveur web
do { [$code] = http($base . '/index.php', null, 5); if ($code !== 200) sleep(3); } while ($code !== 200);
echo "[bot] serveur web en ligne\n";

// Connexion moderateur
[$code, ] = http($base . '/login.php', http_build_query(['u' => 'admin', 'p' => 'carthage2024']));
echo "[bot] session moderateur : HTTP $code\n";

$dsn = 'mysql:host=db;dbname=carthage_echo;charset=utf8mb4';
$pdo = null;
for ($i = 0; $i < 45 && !$pdo; $i++) {
    try { $pdo = new PDO($dsn, 'app', 'apppw', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]); }
    catch (PDOException $e) { sleep(1); }
}
if (!$pdo) { fwrite(STDERR, "[bot] DB indisponible\n"); exit(1); }
echo "[bot] DB connectee\n";

function ensureSession() {
    global $base, $jar;
    [$code, ] = http($base . '/login.php', http_build_query(['u' => 'admin', 'p' => 'carthage2024']));
    echo "[bot] session moderateur : HTTP $code\n";
}

while (true) {
    try {
        $r = $pdo->query('SELECT id, url FROM reports WHERE processed = 0 ORDER BY id LIMIT 1')->fetch();
        if ($r) {
            echo "[bot] signalement #{$r['id']} : {$r['url']}\n";
            [$code, $body] = http($base . $r['url']);
            if ($code === 403 || $code === 401) {
                // session perdue (restart du web) : reconnexion puis nouvel essai
                ensureSession();
                [$code, $body] = http($base . $r['url']);
            }
            echo "[bot]   -> HTTP $code (" . strlen($body) . " octets)\n";
            $pdo->prepare('UPDATE reports SET processed = 1 WHERE id = ?')->execute([$r['id']]);
        }
    } catch (Throwable $e) {
        fwrite(STDERR, '[bot] ' . $e->getMessage() . "\n");
    }
    sleep(12);
}
