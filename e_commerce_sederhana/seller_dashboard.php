<?php
session_start();
// Cek akses: hanya seller
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller') {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        .dashboard-container { padding: 5rem 9%; text-align: center; }
        .dashboard-menu { display: flex; gap: 2rem; justify-content: center; margin-top: 3rem; flex-wrap: wrap;}
        .menu-box { border: 1px solid #ccc; padding: 3rem; border-radius: 1rem; width: 25rem; box-shadow: 0 .5rem 1rem rgba(0,0,0,.1); }
        .menu-box h3 { font-size: 2rem; margin-bottom: 1rem; color: #333; }
        .menu-box i { font-size: 4rem; color: #9295b7; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <header>
        <a href="#" class="logo">Seller Panel<span>.</span></a>
        <nav class="navbar">
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <section class="dashboard-container">
        <h1 class="heading">Welcome, <span><?php echo $_SESSION['username']; ?></span></h1>
        
        <div class="dashboard-menu">
            <div class="menu-box">
                <i class="fas fa-box-open"></i>
                <h3>Manage Products</h3>
                <p>Add, Update, or Delete your products.</p>
                <a href="admin.php" class="btn">Go to Products</a>
            </div>

            <div class="menu-box">
                <i class="fas fa-shopping-bag"></i>
                <h3>Incoming Orders</h3>
                <p>View orders from buyers.</p>
                <a href="manage_orders.php" class="btn">View Orders</a>
            </div>
        </div>
    </section>
</body>
</html>