<?php
// Order page for basket review and placing delivery/click-and-collect orders.
include 'templates/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: account.php');
    exit();
}

// Initialize basket if not exists
if (!isset($_SESSION['basket'])) {
    $_SESSION['basket'] = [];
}

$orderEmpty = empty($_SESSION['basket']);
?>

<h1 class="order-title">Your Order</h1>

<?php if (isset($_GET['status']) && $_GET['status'] === 'empty'): ?>
    <p style="text-align:center; color:#c0392b;">Your basket is empty. Add items first before placing an order.</p>
<?php elseif (isset($_GET['status']) && $_GET['status'] === 'past'): ?>
    <p style="text-align:center; color:#c0392b;">Order Placement Failed. Date in the past.</p>
<?php elseif (isset($_GET['status']) && $_GET['status'] === 'nosupply'): ?>
    <p style="text-align:center; color:#c0392b;">No supply available for one or more items.</p>
<?php elseif (isset($_GET['status']) && $_GET['status'] === 'cancelled'): ?>
    <p style="text-align:center; color:#27ae60;">Order cancelled. Reserved stock returned.</p>
<?php endif; ?>

<div class="order-content">
    <div class="order-column basket-column">
        <h2>Your Basket</h2>
        <?php if ($orderEmpty): ?>
            <p>Your basket is empty. Please add products from <a href="products.php">Products</a> before placing an order.</p>
        <?php else: ?>
            <ul>
                <?php
                require 'db.php';
                $total = 0;
                foreach ($_SESSION['basket'] as $productId => $quantity) {
                    $stmt = $pdo->prepare("SELECT productName, productPrice FROM products WHERE productid = ?");
                    $stmt->execute([$productId]);
                    $product = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($product) {
                        $subtotal = $product['productPrice'] * $quantity;
                        $total += $subtotal;
                        echo "<li>{$product['productName']} - Quantity: $quantity - £" . number_format($subtotal, 2) . "</li>";
                    }
                }
                ?>
            </ul>
            <p><strong>Total: £<?php echo number_format($total, 2); ?></strong></p>
        <?php endif; ?>
    </div>

    <?php if (!$orderEmpty): ?>
        <div class="order-column delivery-column">
            <h2>Order for Delivery</h2>
            <form action="processOrder.php" method="POST">
                <input type="hidden" name="orderType" value="delivery">
                <label for="deliveryAddress">Delivery Address:</label>
                <textarea id="deliveryAddress" name="address" required></textarea>
                <label for="deliveryDate">Delivery Date:</label>
                <input id="deliveryDate" type="date" name="date" required>
                <button type="submit">Place Delivery Order</button>
            </form>
        </div>

        <div class="order-column collect-column">
            <h2>Click and Collect</h2>
            <form action="processOrder.php" method="POST">
                <input type="hidden" name="orderType" value="collect">
                <label for="collectDate">Collection Date:</label>
                <input id="collectDate" type="date" name="date" required>
                <button type="submit">Place Collection Order</button>
            </form>
        </div>

        <div class="order-column cancel-column">
            <h2>Cancel Order</h2>
            <form action="cancelOrder.php" method="POST">
                <button type="submit" style="background:#c0392b;color:#fff;padding:10px 20px;border:none;border-radius:6px;cursor:pointer;">Cancel and Restore Stock</button>
            </form>
        </div>
    <?php endif; ?>

</div>

<?php
include 'templates/footer.php';
?>