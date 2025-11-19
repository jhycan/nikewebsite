<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['user_id'])){
    header("location: index.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user_id = $_SESSION['user_id'];
    
    // Get form data
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $zip = mysqli_real_escape_string($conn, $_POST['zip']);
    $shipping_address = mysqli_real_escape_string($conn, $_POST['shipping_address']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    // Create complete address
    $complete_address = "Name: " . $full_name . "\nPhone: " . $phone . "\nEmail: " . $email . "\nAddress: " . $shipping_address . "\nCity: " . $city . "\nZIP: " . $zip;
    
    // Get cart items and calculate total
    $cart_sql = "SELECT c.*, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?";
    $cart_stmt = mysqli_prepare($conn, $cart_sql);
    mysqli_stmt_bind_param($cart_stmt, "i", $user_id);
    mysqli_stmt_execute($cart_stmt);
    $cart_result = mysqli_stmt_get_result($cart_stmt);
    
    $total_amount = 0;
    $cart_items = [];
    while($item = mysqli_fetch_assoc($cart_result)){
        $cart_items[] = $item;
        $total_amount += $item['price'] * $item['quantity'];
    }
    
    if(empty($cart_items)){
        header("location: cart.php");
        exit();
    }
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Insert order
        $order_sql = "INSERT INTO orders (user_id, total_amount, payment_method, shipping_address, order_status) VALUES (?, ?, ?, ?, 'Processing')";
        $order_stmt = mysqli_prepare($conn, $order_sql);
        mysqli_stmt_bind_param($order_stmt, "idss", $user_id, $total_amount, $payment_method, $complete_address);
        mysqli_stmt_execute($order_stmt);
        
        $order_id = mysqli_insert_id($conn);
        
        // Insert order items
        $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $item_stmt = mysqli_prepare($conn, $item_sql);
        
        foreach($cart_items as $item){
            mysqli_stmt_bind_param($item_stmt, "iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
            mysqli_stmt_execute($item_stmt);
            
            // Update product stock
            $update_stock = "UPDATE products SET stock = stock - ? WHERE id = ?";
            $stock_stmt = mysqli_prepare($conn, $update_stock);
            mysqli_stmt_bind_param($stock_stmt, "ii", $item['quantity'], $item['product_id']);
            mysqli_stmt_execute($stock_stmt);
        }
        
        // Clear cart
        $clear_cart = "DELETE FROM cart WHERE user_id = ?";
        $clear_stmt = mysqli_prepare($conn, $clear_cart);
        mysqli_stmt_bind_param($clear_stmt, "i", $user_id);
        mysqli_stmt_execute($clear_stmt);
        
        // Commit transaction
        mysqli_commit($conn);
        
        // Redirect to success page
        header("location: order_success.php?order_id=" . $order_id);
        exit();
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "Error processing order: " . $e->getMessage();
    }
}

header("location: checkout.php");
exit();
?>