<?php
// Processes order checkout, validates date/stock, creates order record.
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: account.php");
    exit();
}

if (empty($_SESSION['basket'])) {
    header("Location: order.php?status=empty");
    exit();
}

require 'db.php';

$orderType = $_POST['orderType'] ?? '';
$userId = $_SESSION['user_id'];
$timeSlot = $_POST['date'] ?? null;
$userAddress = $orderType === 'delivery' ? trim($_POST['address'] ?? '') : null;

$totalPrice = 0;
foreach ($_SESSION['basket'] as $productId => $quantity) {
    $stmt = $pdo->prepare("SELECT productPrice FROM products WHERE productid = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($product) {
        $totalPrice += $product['productPrice'] * $quantity;
    }
}

if (!$timeSlot || ($orderType !== 'delivery' && $orderType !== 'collect')) {
    header("Location: order.php");
    exit();
}

$selectedDate = DateTime::createFromFormat('Y-m-d', $timeSlot);
$today = new DateTime('today');
if (!$selectedDate || $selectedDate < $today) {
    header("Location: order.php?status=past");
    exit();
}

foreach ($_SESSION['basket'] as $productId => $quantity) {
    $stmt = $pdo->prepare("SELECT stockLevel FROM products WHERE productid = ?");
    $stmt->execute([$productId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $available = $row ? intval($row['stockLevel']) : null;
    if ($available === null || $available < intval($quantity)) {
        header("Location: order.php?status=nosupply");
        exit();
    }
}

// stock already reserved at add-to-basket, no secondary decrement here

$stmt = $pdo->prepare("INSERT INTO orders (userID, deliveryType, userAddress, timeSlot, totalPrice, paymentStatus) VALUES (?, ?, ?, ?, ?, 'pending')");
$stmt->execute([$userId, $orderType, $userAddress, $timeSlot, $totalPrice]);

$_SESSION['basket'] = [];

$redirectType = $orderType === 'collect' ? 'collect' : 'delivery';
header("Location: orderConf.php?type={$redirectType}");
exit();
?>