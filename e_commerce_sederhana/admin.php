<?php
session_start();
require 'config.php';

// Cek login dan role admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'seller')) {
    header('Location: login.php');
    exit;
}

// Handle CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        // Tambah produk
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['description'], $_POST['price'], $_POST['image'], $_POST['category_id']]);
        header('Location: admin.php');  // Redirect untuk refresh
    } elseif (isset($_POST['update_product'])) {
        // Update produk
        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, image=?, category_id=? WHERE id=?");
        $stmt->execute([$_POST['name'], $_POST['description'], $_POST['price'], $_POST['image'], $_POST['category_id'], $_POST['id']]);
        header('Location: admin.php');
    } elseif (isset($_POST['delete_product'])) {
        // Hapus produk
        $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
        $stmt->execute([$_POST['id']]);
        header('Location: admin.php');
    }
}

// Query produk dan kategori
$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id")->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>Admin - Manage Products</title>
            <style>
                :root {
                    --purple: #9295b7;
                    --dark: #333;
                    --light-bg: #f5f5f5;
                    --white: #fff;
                    --border: rgba(0, 0, 0, 0.1);
                }

                body {
                    font-family: Verdana, Geneva, Tahoma, sans-serif;
                    background-color: var(--light-bg);
                    margin: 0;
                    padding: 20px;
                    color: var(--dark);
                }

                /* Container Utama */
                .admin-container {
                    max-width: 1200px;
                    margin: 0 auto;
                    background: var(--white);
                    padding: 30px;
                    border-radius: 10px;
                    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
                }

                /* Header & Navigasi */
                h1, h2 {
                    text-align: center;
                    color: var(--dark);
                    margin-bottom: 20px;
                    text-transform: capitalize;
                }

                h1 { font-size: 2.5rem; margin-top: 0; }
                h2 { font-size: 1.8rem; color: var(--purple); margin-top: 30px; border-bottom: 2px solid var(--purple); padding-bottom: 10px; display: inline-block; }

                .nav-links {
                    text-align: right;
                    margin-bottom: 20px;
                }

                .nav-links a {
                    text-decoration: none;
                    color: var(--white);
                    background: var(--purple);
                    padding: 10px 20px;
                    border-radius: 5px;
                    font-size: 14px;
                    margin-left: 10px;
                    transition: 0.3s;
                }

                .nav-links a:hover {
                    background: var(--dark);
                }

                /* Form Tambah Produk */
                .form-container {
                    background: #fff;
                    border: 1px solid var(--border);
                    padding: 20px;
                    border-radius: 8px;
                    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
                    margin-bottom: 40px;
                }

                form input, form textarea, form select {
                    width: 100%;
                    padding: 12px;
                    margin: 10px 0;
                    border: 1px solid var(--border);
                    border-radius: 5px;
                    font-size: 14px;
                    box-sizing: border-box; /* Agar padding tidak merusak lebar */
                    font-family: inherit;
                }

                form input:focus, form textarea:focus, form select:focus {
                    border-color: var(--purple);
                    outline: none;
                }

                button[type="submit"] {
                    background: var(--dark);
                    color: white;
                    padding: 12px 30px;
                    border: none;
                    border-radius: 50px;
                    cursor: pointer;
                    font-size: 16px;
                    margin-top: 10px;
                    transition: 0.3s;
                }

                button[type="submit"]:hover {
                    background: var(--purple);
                }

                /* Tabel Produk */
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                    background: var(--white);
                    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
                }

                th, td {
                    padding: 15px;
                    text-align: left;
                    border-bottom: 1px solid #ddd;
                    vertical-align: top; /* Agar konten ada di atas */
                }

                th {
                    background-color: var(--purple);
                    color: white;
                    font-weight: normal;
                    text-transform: uppercase;
                    font-size: 14px;
                }

                tr:hover {
                    background-color: #fafafa;
                }

                /* Styling Kolom Actions (Form Edit di dalam tabel) */
                td form {
                    display: flex;
                    flex-direction: column;
                    gap: 5px;
                }

                td form input, td form textarea, td form select {
                    margin: 2px 0;
                    padding: 8px;
                    font-size: 13px;
                    border: 1px solid #ccc;
                }

                /* Tombol Update & Delete di dalam tabel */
                td button[name="update_product"] {
                    background: var(--purple);
                    padding: 8px;
                    font-size: 13px;
                    border-radius: 5px;
                    width: 100%;
                    margin-top: 5px;
                }

                td button[name="delete_product"] {
                    background: #e74c3c; /* Merah untuk hapus */
                    padding: 8px;
                    font-size: 13px;
                    border-radius: 5px;
                    width: 100%;
                    margin-top: 5px;
                }

                td button:hover {
                    opacity: 0.8;
                }

                /* Responsif untuk layar kecil */
                @media (max-width: 768px) {
                    .admin-container { padding: 10px; }
                    th, td { padding: 10px 5px; font-size: 12px; }
                    input, select, textarea { font-size: 12px; }
                }
            </style>
</head>
<body>
    <div class="admin-container">
    <h1>Manage Products</h1>

    <div class="nav-link">
        <a href="logout.php">Logout</a>
        <a href="seller_dashboard.php">Back to Dashboard</a>
        <a href="admin_orders.php">View Orders</a>
    </div>

    <!-- Form Tambah Produk -->
     <div class="form-container">
        <h2>Add New Product</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Product Name" required><br>
            <textarea name="description" placeholder="Description" required></textarea><br>
            <input type="number" step="0.01" name="price" placeholder="Price" required><br>
            <input type="text" name="image" placeholder="Image URL" required><br>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                <?php endforeach; ?>
            </select><br>
            <button type="submit" name="add_product">Add Product</button>
        </form>
     </div>

    <!-- Daftar Produk -->
    <h2>Existing Products</h2>
    <div style="overflow-x: auto;">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td><?php echo $product['name']; ?></td>
                    <td><?php echo $product['description']; ?></td>
                    <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                    <td><?php echo $product['category_name']; ?></td>
                    <td>

                        <!-- Form Edit (inline) -->
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                            <textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                            <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
                            <input type="text" name="image" value="<?php echo htmlspecialchars($product['image']); ?>" required>
                            <select name="category_id" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" name="update_product">Update</button>
                        </form>

                        <!-- Form Hapus -->
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                            <button type="submit" name="delete_product">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </body>
</html>