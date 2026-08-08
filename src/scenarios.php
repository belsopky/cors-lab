<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE)
    session_start();
?>


<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>Scenarios - CORSLab</title>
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
    <div class="card wide">
        <h2>Scenarios</h2>

        <div class="scenario-box">
            <h3>
                1. CORS With Trusted Insecure Protocols
                <span style="color:#4dff4d;font-size:12px;">[1000 pts] [Hard]</span>
            </h3>

            <p>
                The main site trusts any subdomain regardless of protocol 
                A reflected XSS bug on the subdomain is the way in
            </p>

            <a href="challenge1.php" class="start-link">Start Chalenge</a>
        </div>

    </div>
</main>




<footer>CORSLab Training Lab</footer>

</body>
</html>



