<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE)
    session_start();

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: "1; mode=block"');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Ensure session cookie is HTTP-only if not in demo mode
if (ini_get('session.cookie_httponly') === false) {
    ini_set('session.cookie_httponly', true);
}
?>

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid username or password';
}
?>




<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Login CORSLab</title>

    <link rel="stylesheet" href="style.css">
</head>



<body>

<header>
    <h1>CORSLab</h1>

    <div class="score-badge <?= getScore() >= 100 ? 'complete' : '' ?>">
        <?= getScore() ?> / 100
    </div>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="scenarios.php">Scenarios</a>
    <a href="login.php">Login</a>
</nav>

<main>
    <div class="card">
        <h2>Login</h2>

        <?php if ($error): ?>
            <div class="msg error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <p class="small">wiener / peter (this is the account you play as)</p>
        <p class="small">administrator / jT6y_wQ3nRp8 (the account whose key you're after; needed in a second browser context to set up the test, see challenge 1)</p>
    </div>
</main>



<footer>CORSLab Training Lab</footer>

</body>
</html>

































