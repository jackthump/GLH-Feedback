<?php
// Products catalog page listing all available items.
include 'templates/header.php'; ?>
<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="products-title">Products</h1>

<div class="products-grid">

<?php foreach ($products as $p): ?>
    <a class="product-card" href="product.php?id=<?php echo $p['productid']; ?>">
        <img class="product-card-img" src="/static-images/<?php echo $p['productImage']; ?>" alt="Product Image">
        <h2 class="product-card-name"><?php echo $p['productName']; ?></h2>
        <p class="product-card-desc"><?php echo $p['productDescription']; ?></p>
    </a>
<?php endforeach; ?>

</div>

<?php include 'templates/footer.php'; ?>
