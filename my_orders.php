<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['user_id'])){
    header("location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all orders
$sql = "SELECT o.*, 
        (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
        FROM orders o 
        WHERE o.user_id = ?
        ORDER BY o.created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Nike</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .orders-container {
            max-width: 1000px;
            margin: 120px auto 50px;
            padding: 2rem;
        }
        .order-card {
            background: #fff;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #eee;
        }
        .order-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        .status-processing {
            background: #fff3cd;
            color: #856404;
        }
        .status-shipped {
            background: #d1ecf1;
            color: #0c5460;
        }
        .status-delivered {
            background: #d4edda;
            color: #155724;
        }
        .order-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        .info-item {
            display: flex;
            flex-direction: column;
        }
        .info-label {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        .info-value {
            font-weight: bold;
            font-size: 1.1rem;
        }
        .btn-view-details {
            background: #111;
            color: #fff;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 1rem;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">NIKE</div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#products">Products</a></li>
                <li><a href="cart.php" class="cart-link">🛒 Cart</a></li>
                <li><a href="my_orders.php">My Orders</a></li>
                <li><a href="#">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="orders-container">
        <h1>My Orders</h1>
        
        <?php if(empty($orders)): ?>
            <div class="empty-cart">
                <p>You haven't placed any orders yet</p>
                <a href="index.php#products" class="btn-continue">Start Shopping</a>
            </div>
        <?php else: ?>
            <?php foreach($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <h3>Order #<?php echo $order['id']; ?></h3>
                        <p style="color: #666; margin-top: 0.5rem;">
                            <?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?>
                        </p>
                    </div>
                    <span class="order-status status-<?php echo strtolower($order['order_status']); ?>">
                        <?php echo htmlspecialchars($order['order_status']); ?>
                    </span>
                </div>
                
                <div class="order-info">
                    <div class="info-item">
                        <span class="info-label">Items</span>
                        <span class="info-value"><?php echo $order['item_count']; ?> item(s)</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Total Amount</span>
                        <span class="info-value">$<?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Payment Method</span>
                        <span class="info-value"><?php echo htmlspecialchars($order['payment_method']); ?></span>
                    </div>
                </div>
                
                <a href="order_success.php?order_id=<?php echo $order['id']; ?>" class="btn-view-details">
                    View Details
                </a>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>