<?php
include 'templates/header.php';

$orderType = isset($_GET['type']) && $_GET['type'] === 'collect' ? 'Click and Collect' : 'Delivery';
?>

<h1 class="order-conf-title">Order Confirmation</h1>

<div class="order-conf-content">
    <p>Thank you! Your <?php echo htmlspecialchars($orderType); ?> order has been placed successfully.</p>
    <p>We have sent a confirmation email to your registered email address.</p>
    <p>If you need to make changes, you can visit your account or contact support.</p>

    <div class="order-conf-actions">
        <a class="order-link" href="accountDash.php">Go to My Account</a>
        <a class="order-link" href="products.php">Continue Shopping</a>
    </div>
</div>

<?php
include 'templates/footer.php';
?>