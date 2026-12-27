<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: "1; mode=block"');
header('Referrer-Policy: strict-origin-when-cross-origin');
?>

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user = currentUser($pdo);
$score = getScore();
$completed = getCompletedCount();

if ($completed >= 1) {
    header('Location: completion.php');
    exit;
}

$state = getChallengeState(1);
$badgeClass = $state;
$badgeText = str_replace('_', ' ', $state);
$icon = $state === 'completed' ? 'OK' : ($state === 'in_progress' ? '~' : ' ');

$linkColor = $state === 'completed' ? '#4dff4d' : ($state === 'in_progress' ? '#ffcc00' : '#888');

?>





<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard CORSLab</title>

    <link rel="stylesheet" href="style.css">

</head>




<body>

<header>
    <h1>CORSLab</h1>

    <div class="score-badge <?= $score >= 100 ? 'complete' : '' ?>">
        <?= $score ?> / 100
    </div>
</header>



<nav>
    <a href="index.php">Home</a>
    <a href="scenarios.php">Scenarios</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="logout.php">Logout</a>
</nav>

<main>
    <div class="card wide">
        <h2>Welcome <?= htmlspecialchars($_SESSION['username']) ?></h2>

        <table>
            <tr>
                <td>Username</td>
                <td><?= htmlspecialchars($_SESSION['username']) ?></td>
            </tr>
            <tr>
                <td>Your API Key</td>
                <td><?= htmlspecialchars($user['api_key']) ?></td>
            </tr>
            <tr>
                <td>Role</td>
                <td><?= htmlspecialchars($_SESSION['role']) ?></td>
            </tr>
            <tr>
                <td>Score</td>
                <td><strong><?= $score ?> / 100</strong></td>
            </tr>
        </table>

        <div class="progress-bar-container">
            <div class="progress-bar-fill" style="width:<?= $score ?>%"></div>
        </div>

        <h3 style="color:#fff;margin-top:24px;">Challenges</h3>

        <div class="status-item">
            <div class="status-label">
                <span style="font-size:16px;">[<?= $icon ?>]</span>

                <a href="challenge1.php" style="color:<?= $linkColor ?>;text-decoration:none;font-weight:bold;">
                    1. CORS With Trusted Insecure Protocols
                </a>

                <span style="font-size:11px;color:#777;">[Hard]</span>
            </div>

            <span class="status-badge <?= $badgeClass ?>"><?= $badgeText ?></span>
        </div>

        <p style="margin-top:18px;">
            <a href="reset.php" class="reset-link">Reset Lab</a>
        </p>
    </div>
</main>



<footer>CORSLab Training Lab</footer>
</body>
</html>

