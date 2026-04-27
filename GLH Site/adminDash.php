<?php
include 'templates/header.php';
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'producer') {
    header('Location: account.php');
    exit();
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header('Location: account.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_stock']) && isset($_POST['product_id']) && isset($_POST['stock'])) {
        $stmt = $pdo->prepare('UPDATE products SET stockLevel = ? WHERE productid = ?');
        $stmt->execute([intval($_POST['stock']), intval($_POST['product_id'])]);
    }

    if (isset($_POST['edit_product']) && isset($_POST['product_id'])) {
        $stmt = $pdo->prepare('UPDATE products SET productName = ?, productDescription = ?, productPrice = ?, productImage = ?, stockLevel = ?, ingredientInfo = ?, allergenInfo = ?, nutritionInfo = ? WHERE productid = ?');
        $stmt->execute([
            trim($_POST['productName']),
            trim($_POST['productDescription']),
            floatval($_POST['productPrice']),
            trim($_POST['productImage']),
            intval($_POST['stock']),
            trim($_POST['ingredientInfo'] ?? ''),
            trim($_POST['allergenInfo'] ?? ''),
            trim($_POST['nutritionInfo'] ?? ''),
            intval($_POST['product_id'])
        ]);
    }

    if (isset($_POST['add_product'])) {
        $stmt = $pdo->prepare('INSERT INTO products (productName, productDescription, productPrice, productImage, stockLevel, ingredientInfo, allergenInfo, nutritionInfo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            trim($_POST['newName']),
            trim($_POST['newDescription']),
            floatval($_POST['newPrice']),
            trim($_POST['newImage']),
            intval($_POST['newStock']),
            trim($_POST['newIngredientInfo']),
            trim($_POST['newAllergenInfo']),
            trim($_POST['newNutritionInfo'])
        ]);
    }

    if (isset($_POST['mark_paid']) && isset($_POST['order_id'])) {
        $stmt = $pdo->prepare('UPDATE orders SET paymentStatus = "paid" WHERE orderID = ?');
        $stmt->execute([intval($_POST['order_id'])]);
    }

    header('Location: adminDash.php');
    exit();
}

$productsStmt = $pdo->query('SELECT * FROM products ORDER BY productid ASC');
$products = $productsStmt->fetchAll(PDO::FETCH_ASSOC);

$incomingStmt = $pdo->query('SELECT o.orderID,o.userID,o.orderDate,o.deliveryType,o.userAddress,o.timeSlot,o.totalPrice,o.paymentStatus,u.userName FROM orders o JOIN users u ON o.userID = u.userID WHERE o.paymentStatus = "pending" ORDER BY o.timeSlot ASC');
$incomingOrders = $incomingStmt->fetchAll(PDO::FETCH_ASSOC);

$allOrdersStmt = $pdo->query('SELECT o.orderID,o.userID,o.orderDate,o.deliveryType,o.userAddress,o.timeSlot,o.totalPrice,o.paymentStatus,u.userName FROM orders o JOIN users u ON o.userID = u.userID WHERE o.paymentStatus = "paid" ORDER BY o.orderDate DESC');
$allOrders = $allOrdersStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="adminLogout">
    <a class="logoutLink" href="adminDash.php?action=logout">Logout</a>
</div>

<?php
$view = isset($_GET['view']) ? $_GET['view'] : 'products';
$views = ['products', 'incoming', 'all'];
if (!in_array($view, $views, true)) {
    $view = 'products';
}
?>

<h1 class="account-title">Producer Dashboard</h1>

<div class="dashboard-content">
    <div class="dashboard-grid">
        <div class="dashboard-box">
            <h2>Menu</h2>
            <ul class="adminMenu">
                <li><a href="adminDash.php?view=products" class="<?php echo $view==='products' ? 'active' : ''; ?>">Manage Products</a></li>
                <li><a href="adminDash.php?view=incoming" class="<?php echo $view==='incoming' ? 'active' : ''; ?>">View Incoming Orders</a></li>
                <li><a href="adminDash.php?view=all" class="<?php echo $view==='all' ? 'active' : ''; ?>">View All Orders</a></li>
            </ul>
        </div>

        <div class="dashboard-box adminMainBox">
            <?php if ($view === 'products'): ?>
                <h2>Products</h2>
                <h3>Add New Product</h3>
                <form method="POST">
                    <label for="newName">Name</label>
                    <input id="newName" name="newName" placeholder="Name" required>

                    <label for="newPrice">Price</label>
                    <input id="newPrice" name="newPrice" type="number" step="0.01" placeholder="Price" required>

                    <label for="newStock">Stock</label>
                    <input id="newStock" name="newStock" type="number" placeholder="Stock" required>

                    <label for="newImage">Image filename</label>
                    <input id="newImage" name="newImage" placeholder="Image filename" required>

                    <label for="newDescription">Description</label>
                    <textarea id="newDescription" name="newDescription" placeholder="Description" required></textarea>

                    <label for="newIngredientInfo">Ingredients</label>
                    <textarea id="newIngredientInfo" name="newIngredientInfo" placeholder="Ingredients" required></textarea>

                    <label for="newAllergenInfo">Allergens</label>
                    <textarea id="newAllergenInfo" name="newAllergenInfo" placeholder="Allergens" required></textarea>

                    <label for="newNutritionInfo">Nutrition</label>
                    <textarea id="newNutritionInfo" name="newNutritionInfo" placeholder="Nutrition" required></textarea>

                    <button type="submit" name="add_product" class="add-product-btn">Add Product</button>
                </form>

                <h3>Existing Products</h3>
                <?php if (empty($products)): ?>
                    <p>No products available.</p>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product-row">
                            <div class="product-summary">
                                <strong>#<?php echo $product['productid']; ?></strong> 
                                <?php echo htmlspecialchars($product['productName']); ?>
                                <br>£<?php echo number_format($product['productPrice'], 2); ?>
                                <br>stock: <?php echo isset($product['stockLevel']) ? $product['stockLevel'] : '0'; ?>
                                <p><?php echo htmlspecialchars($product['productDescription']); ?></p>
                            </div>

                            <div class="product-actions">
                                <form method="POST" class="action-form">
                                    <input type="hidden" name="product_id" value="<?php echo $product['productid']; ?>">
                                    <label for="stock-<?php echo $product['productid']; ?>">Stock</label>
                                    <input id="stock-<?php echo $product['productid']; ?>" class="action-input" name="stock" type="number" value="<?php echo isset($product['stockLevel']) ? $product['stockLevel'] : '0'; ?>">
                                    <button type="submit" name="update_stock" class="action-btn">Update Stock</button>
                                </form>

                                <form method="POST" class="action-form">
                                    <input type="hidden" name="product_id" value="<?php echo $product['productid']; ?>">
                                    <label for="productName-<?php echo $product['productid']; ?>">Name</label>
                                    <input id="productName-<?php echo $product['productid']; ?>" class="action-input" name="productName" value="<?php echo htmlspecialchars($product['productName']); ?>" required>

                                    <label for="productPrice-<?php echo $product['productid']; ?>">Price</label>
                                    <input id="productPrice-<?php echo $product['productid']; ?>" class="action-input" name="productPrice" type="number" step="0.01" value="<?php echo $product['productPrice']; ?>" required>

                                    <label for="productImage-<?php echo $product['productid']; ?>">Image filename</label>
                                    <input id="productImage-<?php echo $product['productid']; ?>" class="action-input" name="productImage" value="<?php echo htmlspecialchars($product['productImage']); ?>" required>

                                    <label for="stock-edit-<?php echo $product['productid']; ?>">Stock</label>
                                    <input id="stock-edit-<?php echo $product['productid']; ?>" class="action-input" name="stock" type="number" value="<?php echo isset($product['stockLevel']) ? $product['stockLevel'] : '0'; ?>" required>

                                    <label for="productDescription-<?php echo $product['productid']; ?>">Description</label>
                                    <textarea id="productDescription-<?php echo $product['productid']; ?>" class="action-textarea" name="productDescription" required><?php echo htmlspecialchars($product['productDescription']); ?></textarea>

                                    <label for="ingredientInfo-<?php echo $product['productid']; ?>">Ingredients</label>
                                    <textarea id="ingredientInfo-<?php echo $product['productid']; ?>" class="action-textarea" name="ingredientInfo" placeholder="Ingredients"><?php echo htmlspecialchars($product['ingredientInfo']); ?></textarea>

                                    <label for="allergenInfo-<?php echo $product['productid']; ?>">Allergens</label>
                                    <textarea id="allergenInfo-<?php echo $product['productid']; ?>" class="action-textarea" name="allergenInfo" placeholder="Allergens"><?php echo htmlspecialchars($product['allergenInfo']); ?></textarea>

                                    <label for="nutritionInfo-<?php echo $product['productid']; ?>">Nutrition</label>
                                    <textarea id="nutritionInfo-<?php echo $product['productid']; ?>" class="action-textarea" name="nutritionInfo" placeholder="Nutrition"><?php echo htmlspecialchars($product['nutritionInfo']); ?></textarea>

                                    <button type="submit" name="edit_product" class="action-btn">Save Changes</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            <?php elseif ($view === 'incoming'): ?>
                <h2>Incoming Orders (Pending)</h2>
                <?php if (empty($incomingOrders)): ?>
                    <p>No pending incoming orders.</p>
                <?php else: ?>
                    <?php foreach ($incomingOrders as $order): ?>
                        <div class="order-item">
                            <div>
                                <strong>Order #<?php echo $order['orderID']; ?></strong><br>
                                User: <?php echo htmlspecialchars($order['userName']); ?><br>
                                Type: <?php echo htmlspecialchars($order['deliveryType']); ?><br>
                                Date: <?php echo htmlspecialchars($order['timeSlot']); ?><br>
                                Total: £<?php echo number_format($order['totalPrice'], 2); ?><br>
                                Status: <?php echo htmlspecialchars($order['paymentStatus']); ?>
                            </div>
                            <form method="POST" class="mark-paid-form">
                                <input type="hidden" name="order_id" value="<?php echo $order['orderID']; ?>">
                                <button type="submit" name="mark_paid" class="mark-paid-btn" title="Mark as paid">✓</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            <?php elseif ($view === 'all'): ?>
                <h2>All Orders</h2>
                <?php if (empty($allOrders)): ?>
                    <p>No orders found.</p>
                <?php else: ?>
                    <?php foreach ($allOrders as $order): ?>
                        <div class="order-item">
                            <strong>#<?php echo $order['orderID']; ?></strong>
                            <?php echo htmlspecialchars($order['userName']); ?>
                            <?php echo htmlspecialchars($order['deliveryType']); ?>
                            <?php echo htmlspecialchars($order['timeSlot']); ?>
                            £<?php echo number_format($order['totalPrice'], 2); ?>
                            <?php echo htmlspecialchars($order['paymentStatus']); ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>