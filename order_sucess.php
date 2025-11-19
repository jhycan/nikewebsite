<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['user_id']) || !isset($_GET['order_id'])){
    header("location: index.php");
    exit();
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

// Fetch order details
$sql = "SELECT o.*, 
        (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
        FROM orders o 
        WHERE o.id = ? AND o.user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

if(!$order){
    header("location: index.php");
    exit();
}

// Fetch order items
$items_sql = "SELECT oi.*, p.name, p.image_url 
              FROM order_items oi 
              JOIN products p ON oi.product_id = p.id 
              WHERE oi.order_id = ?";
$items_stmt = mysqli_prepare($conn, $items_sql);
mysqli_stmt_bind_param($items_stmt, "i", $order_id);
mysqli_stmt_execute($items_stmt);
$items_result = mysqli_stmt_get_result($items_stmt);
$order_items = mysqli_fetch_all($items_result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - Nike</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-container {
            max-width: 800px;
            margin: 120px auto 50px;
            padding: 2rem;
            text-align: center;
        }
        .success-icon {
            font-size: 5rem;
            color: #28a745;
            margin-bottom: 1rem;
        }
        .success-message {
            background: #fff;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .order-id {
            font-size: 1.5rem;
            color: #666;
            margin: 1rem 0;
        }
        .order-details {
            margin: 2rem 0;
            text-align: left;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }
        .order-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }
        .order-item img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            background: #f5f5f5;
            border-radius: 8px;
        }
        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }
        .btn-home, .btn-track {
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-home {
            background: #111;
            color: #fff;
        }
        .btn-track {
            background: #fff;
            color: #111;
            border: 2px solid #111;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">NIKE</div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="success-container">
        <div class="success-message">
            <div class="success-icon">✓</div>
            <h1>Order Confirmed!</h1>
            <p class="order-id">Order #<?php echo $order_id; ?></p>
            <p>Thank you for your purchase. Your order has been placed successfully.</p>
            
            <div class="order-details">
                <h3>Order Summary</h3>
                <?php foreach($order_items as $item): ?>
                <div class="order-item">
                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <div style="flex: 1;">
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                        <p style="color: #666; margin: 0.5rem 0;">Quantity: <?php echo $item['quantity']; ?></p>
                    </div>
                    <div>
                        <strong>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="detail-row">
                    <strong>Payment Method:</strong>
                    <span><?php echo htmlspecialchars($order['payment_method']); ?></span>
                </div>
                
                <div class="detail-row">
                    <strong>Order Status:</strong>
                    <span style="color: #28a745;"><?php echo htmlspecialchars($order['order_status']); ?></span>
                </div>
                
                <div class="detail-row" style="border: none;">
                    <strong>Total Amount:</strong>
                    <strong style="font-size: 1.5rem; color: #111;">$<?php echo number_format($order['total_amount'], 2); ?></strong>
                </div>
            </div>
            
            <p style="color: #666; margin-top: 2rem;">
                We'll send you shipping updates to your email address.
            </p>
            
            <div class="btn-group">
                <a href="index.php" class="btn-home">Continue Shopping</a>
                <a href="my_orders.php" class="btn-track">View My Orders</a>
            </div>
        </div>
    </div>
</body>
</html>