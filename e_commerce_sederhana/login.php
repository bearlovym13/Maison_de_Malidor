<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        
        if ($user['role'] === 'admin') {
            header('Location: admin.php'); // Admin ke halaman CRUD Produk
        } elseif ($user['role'] === 'seller') {
            header('Location: seller_dashboard.php'); // Seller ke Dashboard Seller
        } else {
            header('Location: index.php'); // Buyer ke Halaman Utama
        }
        exit;
    } else {
        $error = "Username/email atau password salah.";
    }
}
?>

<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Login</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
            <link rel="stylesheet" href="style.css">

            <style>
                /* CSS KHUSUS HALAMAN LOGIN */
                :root {
                    --purple: #9295b7;
                    --dark: #333;
                    --light-bg: #f3f4f6;
                    --white: #fff;
                    --shadow: 0 .5rem 1rem rgba(0,0,0,.1);
                }

                * {
                    margin: 0; padding: 0; box-sizing: border-box;
                    font-family: 'Verdana', sans-serif;
                    text-decoration: none;
                    transition: all .2s linear;
                }

                body {
                    background-color: var(--light-bg);
                }

                /* Header Sederhana */
                header {
                    position: fixed; top: 0; left: 0; right: 0;
                    background: var(--white);
                    padding: 1.5rem 9%;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    z-index: 1000;
                    box-shadow: var(--shadow);
                }

                header .logo {
                    font-size: 2.5rem;
                    color: #90b1cf;
                    font-weight: bolder;
                }

                header .logo span { color: var(--purple); }

                header .navbar a {
                    font-size: 1.7rem;
                    color: var(--dark);
                    margin-left: 2rem;
                }

                header .navbar a:hover { color: var(--purple); }

                /* Container Login di Tengah Layar */
                .login-section {
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 2rem;
                    padding-top: 8rem; /* Jarak agar tidak tertutup header */
                }

                .login-card {
                    background: var(--white);
                    width: 100%;
                    max-width: 450px; /* Batas lebar form */
                    padding: 4rem 3rem;
                    border-radius: 1rem;
                    box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15);
                    text-align: center;
                }

                .login-card h3 {
                    font-size: 2.5rem;
                    color: var(--dark);
                    margin-bottom: 2rem;
                    text-transform: uppercase;
                }

                .login-card .box {
                    width: 100%;
                    padding: 1.2rem 1.4rem;
                    font-size: 1.6rem;
                    color: var(--dark);
                    margin-bottom: 1.5rem;
                    border: .1rem solid rgba(0,0,0,.1);
                    border-radius: .5rem;
                    background: #fafafa;
                }

                .login-card .box:focus {
                    border-color: var(--purple);
                    background: #fff;
                    outline: none;
                }

                .btn {
                    display: inline-block;
                    margin-top: 1rem;
                    padding: 1rem 3rem;
                    border-radius: 5rem;
                    background: var(--dark);
                    color: var(--white);
                    font-size: 1.7rem;
                    cursor: pointer;
                    width: 100%; /* Tombol lebar penuh */
                    border: none;
                }

                .btn:hover {
                    background: var(--purple);
                }

                .error-msg {
                    background: #ffecec;
                    color: red;
                    padding: 1rem;
                    border-radius: .5rem;
                    margin-bottom: 1.5rem;
                    font-size: 1.4rem;
                    border: 1px solid #f5c6cb;
                }

                .register-link {
                    margin-top: 2rem;
                    font-size: 1.4rem;
                    color: #666;
                    display: block;
                }

                .register-link a {
                    color: var(--purple);
                    font-weight: bold;
                }

                .register-link a:hover {
                    text-decoration: underline;
                }
            </style>
        </head>
<body>
    <header>
        <a href="index.php" class="logo">Maison de M'D<span>.</span></a>
        <nav class="navbar">
            <a href="index.php">home</a>
        </nav>
    </header>

    <section class="login">
        <h1 class="heading">Login</h1>
        <div class="container">
            <?php if (isset($error)): ?>
                <p style="color: red; text-align: center;"><?php echo $error; ?></p>
            <?php endif; ?>
            <form action="login.php" method="POST">
                <input type="text" name="username" placeholder="Username or Email" class="box" required>
                <input type="password" name="password" placeholder="Password" class="box" required>
                <input type="submit" value="Login" class="btn">
            </form>
            <p style="text-align: center; margin-top: 1rem;">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
        </div>
    </section>
</body>
</html>