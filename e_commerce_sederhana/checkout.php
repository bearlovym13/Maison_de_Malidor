<?php
session_start();
require 'config.php';

// Cek Login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // 1. Ambil data dari keranjang
    $stmt = $pdo->prepare("SELECT c.*, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($cart_items)) {
        echo "<script>alert('Keranjang belanja Anda kosong!'); window.location='index.php';</script>";
        exit;
    }

    // Mulai Transaksi Database
    $pdo->beginTransaction();

    // 2. Hitung Total Harga
    $total_price = 0;
    foreach ($cart_items as $item) {
        $total_price += $item['price'] * $item['quantity'];
    }

    // 3. Simpan ke tabel 'orders'
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'Pending')");
    $stmt->execute([$user_id, $total_price]);
    $order_id = $pdo->lastInsertId(); // Ambil ID pesanan baru

    // 4. Simpan detail barang ke 'order_items'
    $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cart_items as $item) {
        $stmt_item->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
    }

    // 5. Kosongkan Keranjang user
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);

    // Selesai
    $pdo->commit();

    echo "<script>alert('Pesanan berhasil dibuat! Admin akan segera memprosesnya.'); window.location='index.php';</script>";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "Terjadi kesalahan: " . $e->getMessage();
}
?>
