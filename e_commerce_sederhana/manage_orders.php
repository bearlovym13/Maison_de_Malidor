<?php
session_start();
require 'config.php';

// Cek akses seller
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller') {
    header('Location: login.php');
    exit;
}

// Ambil data order beserta nama pembeli
$query = "SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
$orders = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .back-btn { padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;}
    </style>
</head>
<body>
    <h1>Incoming Orders</h1>
    <a href="seller_dashboard.php" class="back-btn">Back to Dashboard</a>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Buyer Name</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($orders as $order): ?>
        <tr>
            <td><?php echo $order['id']; ?></td>
            <td><?php echo htmlspecialchars($order['username']); ?></td>
            <td>Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?></td>
            <td><?php echo $order['status']; ?></td>
            <td><?php echo $order['created_at']; ?></td>
            <td>
                <a href="#">View Items</a> 
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>