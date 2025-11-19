<?php
session_start();
require_once "config.php";

// Fetch products from database
$sql = "SELECT * FROM products ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nike - Just Do It</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">NIKE</div>
            <ul class="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#products">Products</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="cart.php" class="cart-link">Cart</a></li>
                    <li><a href="my_orders.php">My Orders</a></li>
                    <li><a href="#">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></a></li>
                    <li><a href="logout.php" class="btn-logout">Logout</a></li>
                <?php else: ?>
                    <li><a href="#" class="btn-login" onclick="openModal('login')">Login</a></li>
                    <li><a href="#" class="btn-signup" onclick="openModal('signup')">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="hero-title">JUST DO IT</h1>
            <p class="hero-subtitle">Experience the latest Nike innovations</p>
            <button class="btn-cta" onclick="location.href='#products'">Shop Now</button>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <h2 class="section-title">Featured Shoes</h2>
        <div class="products-grid">
            <?php foreach($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p class="product-desc"><?php echo htmlspecialchars($product['description']); ?></p>
                <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
                <p class="stock">Stock: <?php echo $product['stock']; ?> available</p>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <form action="add_to_cart.php" method="POST" class="add-cart-form">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" class="btn-add">Add to Cart</button>
                    </form>
                <?php else: ?>
                    <button class="btn-add" onclick="openModal('login')">Login to Add</button>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('login')">&times;</span>
            <h2>Login</h2>
            <form id="loginForm" action="login.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn-submit">Login</button>
            </form>
            <p class="switch-form">Don't have an account? <a href="#" onclick="switchModal('login', 'signup')">Sign Up</a></p>
        </div>
    </div>

    <!-- Signup Modal -->
    <div id="signupModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('signup')">&times;</span>
            <h2>Sign Up</h2>
            <form id="signupForm" action="signup.php" method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit" class="btn-submit">Sign Up</button>
            </form>
            <p class="switch-form">Already have an account? <a href="#" onclick="switchModal('signup', 'login')">Login</a></p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>