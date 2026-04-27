<?php
// Account dashboard page displaying user orders and account actions.
include 'templates/header.php';
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: account.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_order_id'])) {
    $orderId = (int)$_POST['remove_order_id'];
    $stmt = $pdo->prepare("DELETE FROM orders WHERE orderID = ? AND userID = ? AND DATE(timeSlot) >= CURDATE()");
    $stmt->execute([$orderId, $_SESSION['user_id']]);
}

$userId = $_SESSION['user_id'];
$currentStmt = $pdo->prepare("SELECT * FROM orders WHERE userID = ? AND DATE(timeSlot) >= CURDATE() ORDER BY timeSlot ASC");
$currentStmt->execute([$userId]);
$currentOrders = $currentStmt->fetchAll(PDO::FETCH_ASSOC);

$prevStmt = $pdo->prepare("SELECT * FROM orders WHERE userID = ? AND DATE(timeSlot) < CURDATE() ORDER BY timeSlot DESC");
$prevStmt->execute([$userId]);
$previousOrders = $prevStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="account-title">Your Account</h1>

<div class="dashboard-content">
    <div class="dashboard-grid">
        <div class="dashboard-box">
            <h2>User Information</h2>
            <p><strong>Name:</strong> <?php echo (isset($_SESSION['firstName']) ? htmlspecialchars($_SESSION['firstName']) : '') . " " . (isset($_SESSION['lastName']) ? htmlspecialchars($_SESSION['lastName']) : ''); ?></p>
            <p><strong>Email:</strong> <?php echo isset($_SESSION['userEmail']) ? htmlspecialchars($_SESSION['userEmail']) : ''; ?></p>
            <p><strong>Username:</strong> <?php echo isset($_SESSION['userName']) ? htmlspecialchars($_SESSION['userName']) : ''; ?></p>
            <form action="logout.php" method="POST">
                <button type="submit" class="logout-btn">Log Out</button>
            </form>
        </div>

        <div class="dashboard-box">
            <h2>Current Orders</h2>
            <?php if (empty($currentOrders)): ?>
                <p>You currently have no active orders.</p>
            <?php else: ?>
                <?php foreach ($currentOrders as $order): ?>
                    <div class="order-item">
                        <div>
                            <strong>ID:</strong> <?php echo $order['orderID']; ?><br>
                            <strong>Type:</strong> <?php echo htmlspecialchars($order['deliveryType']); ?><br>
                            <strong>Date:</strong> <?php echo htmlspecialchars($order['timeSlot']); ?><br>
                            <strong>Address:</strong> <?php echo $order['userAddress'] ? htmlspecialchars($order['userAddress']) : 'N/A'; ?><br>
                            <strong>Total:</strong> £<?php echo number_format($order['totalPrice'], 2); ?><br>
                            <strong>Status:</strong> <?php echo htmlspecialchars($order['paymentStatus']); ?>
                        </div>
                        <form method="POST" class="remove-form">
                            <input type="hidden" name="remove_order_id" value="<?php echo $order['orderID']; ?>">
                            <button type="submit" class="remove-order-btn">×</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <a href="order.php" class="order-btn">Go to Order Page</a>
        </div>

        <div class="dashboard-box">
            <h2>Previous Orders</h2>
            <?php if (empty($previousOrders)): ?>
                <p>No previous orders found.</p>
            <?php else: ?>
                <?php foreach ($previousOrders as $order): ?>
                    <div class="order-item">
                        <strong>ID:</strong> <?php echo $order['orderID']; ?>
                        <strong>Type:</strong> <?php echo htmlspecialchars($order['deliveryType']); ?>
                        <strong>Date:</strong> <?php echo htmlspecialchars($order['timeSlot']); ?>
                        <strong>Total:</strong> £<?php echo number_format($order['totalPrice'], 2); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>