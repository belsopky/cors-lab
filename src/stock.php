<?php
require_once 'config.php';

if (session_status() === PHP_SESSION_NONE)
    session_start();

$productId = $_GET['productId'] ?? '1';
$storeId = $_GET['storeId'] ?? '1';


$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([(int)$productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

$stockCount = $product ? $product['stock'] : 0;
?>




<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Stock Check</title>
    <link rel="stylesheet" href="style.css">
</head>



<body>
    <header>
        <h1>CORSLab Stock Checker</h1>
    </header>

    
    <main>
        <div class="card">
            <h2>Stock Availability</h2>

            <p>Checking stock for product <?= $productId ?> at store <?= htmlspecialchars($storeId) ?></p>
            <p><?= $stockCount ?> unit(s) available.</p>
        </div>
    </main>

    <footer>stock.zdomain.test</footer>
</body>
</html>



