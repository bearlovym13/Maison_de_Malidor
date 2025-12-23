<?php
session_start();
require 'config.php';

// Handle pencarian
$search = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';

// Query produk
$query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
if ($search) {
    $query .= " AND p.name LIKE :search";
}
if ($category_filter) {
    $query .= " AND p.category_id = :category";
}
$stmt = $pdo->prepare($query);
if ($search) {
    $stmt->bindValue(':search', '%' . $search . '%');
}
if ($category_filter) {
    $stmt->bindValue(':category', $category_filter);
}
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Query kategori untuk filter
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Maison de MaliDor</title>

    <!-- font awesome cdn link -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    />

    <!-- custom css file link -->
    <link rel="stylesheet" href="style.css" />
  </head>

  <body>
    <!-- Header Section Starts -->
    <header>
      <input type="checkbox" name="" id="toggler" />
      <label for="toggler" class="fas fa-bars"></label>
      <a href="#" class="logo">Maison de MaliDor<span>.</span></a>

      <nav class="navbar">
        <a href="#home">home</a>
        <a href="#about">about</a>
        <a href="#products">products</a>
        <a href="#contact">contact</a>
      </nav>

      <?php if (isset($_SESSION['user_id'])): ?>
        <span style="font-size: 1.8rem; color: #666;">Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>!</span>
      <?php endif; ?>

      <form action="index.php" method="GET" class="search-form">
          <input type="search" name="keyword" placeholder="search here..." id="search-box" value="<?php echo htmlspecialchars($search); ?>">
          <label for="search-box" class="fas fa-search"></label>
      </form>

      <div class="icons">
          <a href="#" class="fas fa-heart"></a>
          <a href="cart.php" class="fas fa-shopping-cart"></a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <a href="admin.php" class="fas fa-cog" title="Manage Products"></a>  <!-- Ikon settings untuk admin -->
        <?php endif; ?>
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="logout.php" class="fas fa-sign-out-alt"></a>
        <?php else: ?>
          <a href="login.php" class="fas fa-user"></a>
        <?php endif; ?>
      </div>
    </header>

    <!-- Header Section Ends -->

    <!-- Home Section Starts-->
    <section class="home" id="home">
      <div class="content">
        <h3>cat n kpop</h3>
        <span>another level of cuteness</span>
        <p>
          Hadirkan gaya kiyowo untuk anabul kesayanganmu! Temukan koleksi aksesoris kucing paling aesthetic dan merchandise unik yang menggabungkan demam K-Pop dengan kelucuan tiada tara. Bikin anabulmu tampil beda dan makin slay!
        </p>
        <a href="#" class="btn">shop now</a>
      </div>
    </section>
    <!-- Home Section Ends-->

    <!-- About Section Starts-->
    <section class="about" id="about">
      <h1 class="heading"><span> about </span> us</h1>
      <div class="row">
        <div class="video-container">
          <video src="images/about-vid.mp4" loop autoplay muted></video>
          <h3>Best Products Sellers</h3>
        </div>

        <div class="content">
          <h3>why choose us?</h3>
          <p>
            Kami mengerti bahwa kebahagiaan itu sederhana merchandise lucu yang meningkatkan mood mu dan dengkuran kucing kesayangan. Maison De M'D hadir sebagai one-stop shop untuk melengkapi koleksi merchandise lucu milikmu sekaligus memanjakan 'majikan' berbulumu dengan perlengkapan terbaik
          </p>
          <p>
            Stand Hard, Purr Loud!!
          </p>
          <a href="#" class="btn">learn more</a>
        </div>
      </div>
    </section>
    <!-- About Section Ends-->

    <!-- icons Section Starts-->
    <section class="icons-container">
      <div class="icons">
        <img src="images/icon-1.jpg" alt="" />
        <div class="info">
          <h3>free delivery</h3>
          <span>for all products</span>
        </div>
      </div>

      <div class="icons">
        <img src="images/icon-2.jpg" alt="" />
        <div class="info">
          <h3>5 days returns</h3>
          <span>money back guarantee</span>
        </div>
      </div>

      <div class="icons">
        <img src="images/icon-3.jpg" alt="" />
        <div class="info">
          <h3>secure payment</h3>
          <span>protected by E-Wallet</span>
        </div>
      </div>

      <div class="icons">
        <img src="images/icon-4.jpg" alt="" />
        <div class="info">
          <h3>Offer & Gift</h3>
          <span>for all products</span>
        </div>
      </div>
    </section>
    <!-- icons Section Ends-->

    <!-- Product Section Starts -->
     <section class="products" id="products">
      <h1 class="heading"> latest <span>Products</span> </h1>

        <!-- FILTER KATEGORI -->
        <div style="text-align: center; margin-bottom: 2rem;">
            <form method="GET" style="display: inline-block;">
                <select name="category" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="box-container">
            <?php foreach ($products as $product): ?>
                <div class="box">
                    <div class="image">
                        <img src="<?php echo $product['image']; ?>" alt="">
                        <div class="icons">
                            <a href="#" class="fas fa-heart"></a>
                            <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" class="cart-btn">add to cart</a>
                            <a href="#" class="fas fa-share"></a>
                        </div>
                    </div>
                    <div class="content">
                        <h3><?php echo $product['name']; ?></h3>
                        <p><?php echo substr($product['description'], 0, 50); ?>...</p>
                        <div class="price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></div>
                        <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
     </section>
     <!-- Product Section Ends -->

     <!-- Contact Section Starts-->
      <section class="contact" id="contact">
        <h1 class="heading"> <span> contact </span> us </h1>
        <div class="row">
          <form action="send_message.php" method="POST">
            <input type="text" name="name" placeholder="name" class="box" required>
            <input type="email" name="email" placeholder="email" class="box" required>
            <input type="number" name="number" placeholder="number" class="box" required>
            <textarea name="message" class="box" placeholder="message" cols="30" rows="10" required></textarea>
            <input type="submit" value="send message" class="btn">
          </form>

          <div class="image">
            <img src="images/contact-1.png" alt="">
          </div>
        </div>
      </section>
     <!-- Contact Section Ends-->
  </body>
</html>