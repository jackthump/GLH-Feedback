<?php
// Handles adding a product to the shopping basket and reserving stock.
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $productId = $_POST['productId'];
    $quantity = (int)$_POST['quantity'];

    if ($quantity > 0) {
        
        $stmt = $pdo->prepare("SELECT stockLevel FROM products WHERE productid = ?");
        $stmt->execute([$productId]);
        $stock = $stmt->fetchColumn();

        if ($stock >= $quantity) {
            // Reserve stock when adding to basket
            $stmt = $pdo->prepare("UPDATE products SET stockLevel = stockLevel - ? WHERE productid = ?");
            $stmt->execute([$quantity, $productId]);

            if (!isset($_SESSION['basket'])) {
                $_SESSION['basket'] = [];
            }
            if (isset($_SESSION['basket'][$productId])) {
                $_SESSION['basket'][$productId] += $quantity;
            } else {
                $_SESSION['basket'][$productId] = $quantity;
            }
        } else {
            header("Location: order.php?status=nosupply");
            exit();
        }
    }
}

header("Location: order.php");
exit();
?>