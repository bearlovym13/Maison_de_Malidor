<?php
session_start();
require 'config.php';

// Cek akses Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Ambil semua data pesanan + nama user
$query = "SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC";
$orders = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Admin - Incoming Orders</title>
        <style>
            :root { --purple: #9295b7; --dark: #333; --white: #fff; }
            body { font-family: 'Verdana', sans-serif; background: #f5f5f5; padding: 20px; }
            .container { max-width: 1000px; margin: 0 auto; background: var(--white); padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
            h1 { text-align: center; color: var(--dark); margin-bottom: 20px; }
            .btn-back { display: inline-block; padding: 10px 20px; background: var(--purple); color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
            
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
            th { background: var(--purple); color: white; }
            
            /* Dropdown Detail Item */
            details { cursor: pointer; }
            summary { font-weight: bold; color: var(--purple); outline: none; }
            .item-list { background: #f9f9f9; padding: 10px; margin-top: 5px; border-radius: 5px; font-size: 0.9em; }
        </style>
    </head>

    <body>

        <div class="container">
            <h1>Incoming Orders</h1>
            <a href="admin.php" class="btn-back">Back to Products</a>

            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Buyer</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Items (Click to View)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['username']); ?></td>
                            <td>Rp <?php echo number_format($order['total_price'], 0, ',', '.'); ?></td>
                            <td><span style="padding: 5px 10px; background: #eee; border-radius: 5px;"><?php echo $order['status']; ?></span></td>
                            <td><?php echo $order['created_at']; ?></td>
                            <td>
                                <?php
                                    // Query detail barang per order
                                    $stmt_detail = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                                    $stmt_detail->execute([$order['id']]);
                                    $items = $stmt_detail->fetchAll(PDO::FETCH_ASSOC);
                                ?>
                                <details>
                                    <summary>View <?php echo count($items); ?> Items</summary>
                                    <div class="item-list">
                                        <?php foreach ($items as $item): ?>
                                            - <?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)<br>
                                        <?php endforeach; ?>
                                    </div>
                                </details>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </body>
</html>