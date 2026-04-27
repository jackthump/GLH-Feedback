<?php
// Single product detail page with add-to-basket control.
include 'templates/header.php'; ?>
<?php
require 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<h1>No product selected</h1>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE productid = ?");
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$p) {
    echo "<h1>Product not found</h1>";
    exit;
}

$loggedIn = isset($_SESSION['user_id']);
?>

<h1 class="product-title"><?php echo $p['productName']; ?></h1>

<div class="product-layout">

    <div class="product-left">
        <img class="product-main-img" src="/static-images/<?php echo $p['productImage']; ?>" alt="product1">

        <?php if ($loggedIn): ?>
        <div class="product-buy-box">
            <p class="stock-level">Stock: <?php echo $p['stockLevel']; ?></p>
            <form action="addToBasket.php" method="POST">
                <label for="quantity">Quantity</label>
                <div class="quantity-box">
                    <input id="quantity" type="number" name="quantity" value="1" min="1" max="<?php echo $p['stockLevel']; ?>">
                </div>
                <input type="hidden" name="productId" value="<?php echo $id; ?>">
                <button type="submit" class="add-basket-btn">Add to Basket</button>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <div class="product-right">

        <div class="product-info-box">
            <h3>Description & Price</h3>
            <p><?php echo $p['productDescription']; ?></p>
            <p><strong>£<?php echo $p['productPrice']; ?></strong></p>
        </div>

        <div class="product-info-box">
            <h3>Ingredients / Allergens</h3>
            <p><strong>Ingredients:</strong> <?php echo $p['ingredientInfo']; ?></p>
            <p><strong>Allergens:</strong> <?php echo $p['allergenInfo']; ?></p>
        </div>

        <div class="product-info-box">
            <h3>Nutritional Information</h3>
            <p><?php echo $p['nutritionInfo']; ?></p>
        </div>

    </div>

</div>

<?php include 'templates/footer.php'; ?>
