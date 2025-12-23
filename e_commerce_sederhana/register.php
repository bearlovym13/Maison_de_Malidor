<?php
session_start();
require 'config.php';

// Logika PHP
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $role]);
        header('Location: login.php');
        exit;
    } catch (PDOException $e) {
        $error = "Registrasi gagal: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register - Maison de M'D</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        
        <style>
            /* --- CSS PERBAIKAN (VERSI COMPACT) --- */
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

            /* 1. Header Lebih Ramping */
            header {
                position: fixed; top: 0; left: 0; right: 0;
                background: var(--white);
                padding: 1rem 9%; /* Padding dikurangi */
                display: flex;
                align-items: center;
                justify-content: space-between;
                z-index: 1000;
                box-shadow: var(--shadow);
            }

            header .logo { font-size: 2rem; color: #90b1cf; font-weight: bolder; }
            header .logo span { color: var(--purple); }
            header .navbar a { font-size: 1.5rem; color: var(--dark); margin-left: 2rem; }
            header .navbar a:hover { color: var(--purple); }

            /* 2. Section Utama */
            .register-section {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
                padding-top: 7rem; /* Jarak aman header */
            }

            /* 3. Desain Kartu (DIPERKECIL) */
            .register-card {
                background: var(--white);
                width: 100%;
                max-width: 400px; /* Lebar dikurangi jadi 400px */
                padding: 2rem;    /* Padding dikurangi jadi 2rem */
                border-radius: 1rem;
                box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15);
                text-align: center;
            }

            .register-card h1 {
                font-size: 2.2rem; /* Font judul dikurangi */
                color: var(--dark);
                margin-bottom: 1.5rem;
                text-transform: uppercase;
            }

            /* 4. Input Form (Lebih Pendek) */
            .box {
                width: 100%;
                padding: 1rem;       /* Padding input dikurangi */
                font-size: 1.4rem;   /* Font size input dikurangi */
                color: var(--dark);
                margin-bottom: 1rem; /* Jarak antar input dikurangi */
                border: .1rem solid rgba(0,0,0,.1);
                border-radius: .5rem;
                background: #fafafa;
            }

            .box:focus {
                border-color: var(--purple);
                background: #fff;
                outline: none;
            }

            /* Tombol Register */
            .btn {
                display: inline-block;
                margin-top: 0.5rem;
                padding: 0.8rem 2rem; /* Tombol lebih ramping */
                border-radius: 5rem;
                background: var(--dark);
                color: var(--white);
                font-size: 1.5rem;
                cursor: pointer;
                width: 100%;
                border: none;
            }

            .btn:hover { background: var(--purple); }

            /* Pesan Error */
            .error-msg {
                background: #ffecec;
                color: red;
                padding: 0.8rem;
                border-radius: .5rem;
                margin-bottom: 1rem;
                font-size: 1.2rem;
                border: 1px solid #f5c6cb;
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

        <section class="register-section">
            <div class="register-card">
                <h1 class="heading">Register</h1>
                
                <?php if (isset($error)): ?>
                    <div class="error-msg"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="register.php" method="POST">
                    <input type="text" name="username" placeholder="Username" class="box" required autocomplete="off">
                    <input type="email" name="email" placeholder="Email" class="box" required autocomplete="off">
                    <input type="password" name="password" placeholder="Password" class="box" required>
                    
                    <select name="role" class="box" required>
                        <option value="" disabled selected>Select Role</option>
                        <option value="buyer">Buyer</option>
                        <option value="seller">Seller</option>
                    </select>

                    <input type="submit" value="Register Now" class="btn">
                </form>

                <p style="text-align: center; margin-top: 1.5rem; font-size: 1.3rem;">
                    Sudah punya akun? <a href="login.php" style="color: var(--purple); font-weight: bold;">Login di sini</a>
                </p>
            </div>
        </section>

    </body>
</html>