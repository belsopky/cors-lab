<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE)
    session_start();

$score = getScore();
$completed = getCompletedCount();

if ($completed < 1) {
    header('Location: dashboard.php');
    exit;
}
?>




<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>Congratulations - CORSLab</title>

    <link rel="stylesheet" href="style.css">
</head>


<body>

<header>
    <h1>CORSLab</h1>

    <div class="score-badge complete">
        <?= $score ?> / 100
    </div>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="scenarios.php">Scenarios</a>
    <a href="dashboard.php">Dashboard</a>

    <?php if(isset($_SESSION['username'])): ?>
        <a href="logout.php">Logout</a>
    <?php endif; ?>
</nav>

<main>
    <div class="card wide">
        <div class="completion-container">
            <div class="trophy">TROPHY</div>

            <h1>Congratulations</h1>

            <p>You've finished CORSLab, chaining a CORS misconfiguration through a subdomain XSS bug to steal a key from an account you were never logged into.</p>

            <div class="score-big"><?= $score ?> / 100</div>

            <div class="progress-bar-container" style="max-width:400px;margin:20px auto;">
                <div class="progress-bar-fill" style="width:100%"></div>
            </div>

            <p style="color:#4dff4d;font-weight:bold;">Flag collected</p>

            <p class="small">Keep learning, keep hacking ethically</p>

            <a href="scenarios.php" class="btn">Review Challenge</a>
            <a href="reset.php" class="btn" style="margin-left:10px;background:#2a2a2a;border:1px solid #b30000;">Reset and Play Again</a>
        </div>
    </div>
</main>


<footer>CORSLab Training Lab</footer>

</body>
</html>





