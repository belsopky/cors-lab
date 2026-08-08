<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE)
    session_start();
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>CORSLab</title>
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

    <?php if(isset($_SESSION['username'])): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    <?php endif; ?>
</nav>



<main>
    <div class="card">
        <h2>صلِّ على النبي </h2>


        <p>
            A CTF style training lab for CORS misconfigurations One hard
            challenge: a subdomain with a reflected XSS bug chained through a
            CORS policy that trusts that subdomain over both HTTP and HTTPS to
            steal an API key that belongs to an account you aren't logged into
        </p>

        <div class="progress-bar-container">
            <div class="progress-bar-fill" style="width:<?= getScore() ?>%"></div>
        </div>

        <p class="small" style="text-align:center;">
            <?= getCompletedCount() ?> / 1 Challenges Completed
        </p>

        <p class="small">Start from <a href="scenarios.php">Scenarios</a></p>

        <p class="small">
            Want to wipe everything and start over? <a href="reset.php">Reset Lab</a>
        </p>
    </div>

</main>






<footer>CORSLab Training Lab</footer>

</body>
</html>



