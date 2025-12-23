<?php
session_start();
require 'config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - Maison de M'D</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="index.php" class="logo">Maison de M'D<span>.</span></a>
        <nav class="navbar">
            <a href="index.php">home</a>
            <a href="cart.php" class="fas fa-shopping-cart"></a>
        </nav>
    </header>

    <section class="product-detail">
        <div class="container">
            <div class="image">
                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
            </div>
            <div class="content">
                <h1><?php echo $product['name']; ?></h1>
                <p class="category">Category: <?php echo $product['category_name']; ?></p>
                <p class="price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
                <p class="stock">Stock: <?php echo $product['stock']; ?></p>
                <p class="description"><?php echo $product['description']; ?></p>
                <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" class="btn">Add to Cart</a>
            </div>
        </div>
    </section>
</body>
</html>