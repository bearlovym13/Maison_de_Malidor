<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT c.*, p.name, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Maison de M'D</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="index.php" class="logo">Maison de M'D<span>.</span></a>
        <nav class="navbar">
            <a href="index.php">home</a>
        </nav>
    </header>

    <section class="cart">
        <h1 class="heading">Shopping <span>Cart</span></h1>
        <div class="container">
            <?php if (empty($cart_items)): ?>
                <p>Your cart is empty.</p>
            <?php else: ?>
                <div class="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="item">
                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                            <div class="info">
                                <h3><?php echo $item['name']; ?></h3>
                                <p>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?> x <?php echo $item['quantity']; ?></p>
                                <p>Total: Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></p>
                            </div>
                            <a href="remove_from_cart.php?id=<?php echo $item['id']; ?>" class="btn">Remove</a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="total">
                    <h2>Total: Rp <?php echo number_format($total, 0, ',', '.'); ?></h2>
                    <a href="checkout.php" class="btn">Checkout</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</body>
</html>