<?php
session_start();
require 'db.php';

if (isset($_SESSION['basket']) && !empty($_SESSION['basket'])) {
    foreach ($_SESSION['basket'] as $productId => $quantity) {
        $stmt = $pdo->prepare("UPDATE products SET stockLevel = stockLevel + ? WHERE productid = ?");
        $stmt->execute([$quantity, $productId]);
    }

    $_SESSION['basket'] = [];
}

header('Location: order.php?status=cancelled');
exit();
?>