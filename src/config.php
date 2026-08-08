<?php

$dbPath = __DIR__ . '/db.sqlite';
$exists = file_exists($dbPath);

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e)

{
    die('Could not connect to the database: ' . $e->getMessage());
}

if (!$exists) {
    $pdo->exec("CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        api_key TEXT NOT NULL,
        role TEXT DEFAULT 'user',
        created_at TEXT DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        stock INTEGER DEFAULT 0
    )");


    $stmt = $pdo->prepare(
        "INSERT INTO users (username,password,api_key,role) VALUES (?,?,?,?)"
    );


    $stmt->execute([
        'wiener',
        password_hash('peter', PASSWORD_DEFAULT),
        bin2hex(random_bytes(16)),
        'user'
    ]);

    $stmt->execute([
        'carlos',
        password_hash('montoya', PASSWORD_DEFAULT),
        bin2hex(random_bytes(16)),
        'user'
    ]);

    $stmt->execute([
        'administrator',
        password_hash('jT6y_wQ3nRp8', PASSWORD_DEFAULT),
        bin2hex(random_bytes(16)),
        'admin'
    ]);

    $stmt = $pdo->prepare("INSERT INTO products (name, stock) VALUES (?, ?)");
    $stmt->execute(['Laptop Stand', 42]);
    $stmt->execute(['Mechanical Keyboard', 17]);
    $stmt->execute(['USB-C Hub', 8]);
    $stmt->execute(['Desk Lamp', 0]);
}


function getChallengeState($id)
{
    $executed = isChallengeExecuted($id);
    $uploaded = isChallengeUploaded($id);

    if ($executed) return 'completed';
    if ($uploaded) return 'in_progress';

    return 'not_started';
}


function isChallengeExecuted($id)
{
    if (isset($_SESSION['executed'][$id])) return true;

    $marker = __DIR__ . '/.markers/' . $id . '.json';

    if (file_exists($marker)) {
        $data = json_decode(file_get_contents($marker), true);
        return !empty($data);
    }

    return false;
}

function isChallengeUploaded($id)
{
    if (isset($_SESSION['uploaded'][$id])) return true;

    $marker = __DIR__ . '/.uploads/' . $id . '.json';

    if (file_exists($marker)) {
        $data = json_decode(file_get_contents($marker), true);
        return !empty($data);
    }

    return false;
}

function getExecutionFile($id)
{
    if (isset($_SESSION['last_execution'][$id])) {
        return $_SESSION['last_execution'][$id];
    }

    $marker = __DIR__ . '/.markers/' . $id . '.json';

    if (file_exists($marker)) {
        $data = json_decode(file_get_contents($marker), true);
        return $data['file'] ?? '';
    }

    return '';
}

function markChallengeAttempted($id, $note)
{
    $_SESSION['uploaded'][$id] = true;

    $dir = __DIR__ . '/.uploads';

    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }

    @file_put_contents(
        "{$dir}/{$id}.json",
        json_encode([
            'time' => date('c'),
            'note' => $note
        ])
    );
}

function markChallengeSolved($id, $note)
{
    $_SESSION['executed'][$id] = true;
    $_SESSION['last_execution'][$id] = $note;

    $dir = __DIR__ . '/.markers';

    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }

    @file_put_contents(
        "{$dir}/{$id}.json",
        json_encode([
            'time' => date('c'),
            'file' => $note
        ])
    );
}

function getScore()
{
    return isChallengeExecuted(1) ? 100 : 0;
}

function getCompletedCount()
{
    return isChallengeExecuted(1) ? 1 : 0;
}

function currentUser($pdo)
{
    if (!isset($_SESSION['user_id'])) return null;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function isTrustedOrigin($origin)
{
    return (bool) preg_match(
        '#^https?://([a-z0-9-]+\.)?zdomain\.test(:[0-9]+)?$#i',
        $origin
    );
}




