<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['user_id'])){
    header("location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
$sql = "SELECT c.quantity, p.* 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$cart_items = mysqli_fetch_all($result, MYSQLI_ASSOC);

if(empty($cart_items)){
    header("location: cart.php");
    exit();
}

$total = 0;
foreach($cart_items as $item){
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Nike</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">NIKE</div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="cart.php">Back to Cart</a></li>
            </ul>
        </div>
    </nav>

    <div class="checkout-container">
        <h1 class="cart-title">Checkout</h1>
        
        <form action="process_order.php" method="POST" class="checkout-form">
            <h2>Shipping Information</h2>
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>
            
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" required>
            </div>
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>Shipping Address</label>
                <textarea name="shipping_address" required placeholder="Enter your complete address"></textarea>
            </div>
            
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" required>
            </div>
            
            <div class="form-group">
                <label>ZIP Code</label>
                <input type="text" name="zip" required>
            </div>
            
            <h2 style="margin-top: 2rem;">Payment Method</h2>
            
            <div class="payment-methods">
                <div class="payment-option" onclick="selectPayment('cod', this)">
                    <input type="radio" name="payment_method" value="Cash on Delivery" id="cod" required>
                    <label for="cod">💵 Cash on Delivery</label>
                </div>
                
                <div class="payment-option" onclick="selectPayment('gcash', this)">
                    <input type="radio" name="payment_method" value="GCash" id="gcash">
                    <label for="gcash">📱 GCash</label>
                </div>
                
                <div class="payment-option" onclick="selectPayment('card', this)">
                    <input type="radio" name="payment_method" value="Credit/Debit Card" id="card">
                    <label for="card">💳 Credit/Debit Card</label>
                </div>
                
                <div class="payment-option" onclick="selectPayment('paypal', this)">
                    <input type="radio" name="payment_method" value="PayPal" id="paypal">
                    <label for="paypal">🅿️ PayPal</label>
                </div>
                
                <div class="payment-option" onclick="selectPayment('paymaya', this)">
                    <input type="radio" name="payment_method" value="PayMaya" id="paymaya">
                    <label for="paymaya">💰 PayMaya</label>
                </div>
                
                <div class="payment-option" onclick="selectPayment('bank', this)">
                    <input type="radio" name="payment_method" value="Bank Transfer" id="bank">
                    <label for="bank">🏦 Bank Transfer</label>
                </div>
            </div>
            
            <div class="cart-summary" style="margin-top: 2rem;">
                <h2>Order Summary</h2>
                <?php foreach($cart_items as $item): ?>
                <div class="summary-row">
                    <span><?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                    <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                </div>
                <?php endforeach; ?>
                <hr>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                <button type="submit" class="btn-checkout">Place Order</button>
            </div>
        </form>
    </div>
    
    <script>
        function selectPayment(id, element) {
            document.querySelectorAll('.payment-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            element.classList.add('selected');
            document.getElementById(id).checked = true;
        }
    </script>
</body>
</html>