<!-- update_cart.php -->
<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['user_id'])){
    header("location: index.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $cart_id = $_POST['cart_id'];
    $action = $_POST['action'];
    
    if($action == 'increase'){
        $sql = "UPDATE cart SET quantity = quantity + 1 WHERE id = ?";
    } else {
        $sql = "UPDATE cart SET quantity = GREATEST(1, quantity - 1) WHERE id = ?";
    }
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $cart_id);
    mysqli_stmt_execute($stmt);
}

header("location: cart.php");
exit();
?>

<!-- remove_from_cart.php -->
<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['user_id'])){
    header("location: index.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $cart_id = $_POST['cart_id'];
    
    $sql = "DELETE FROM cart WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $cart_id);
    mysqli_stmt_execute($stmt);
}

header("location: cart.php");
exit();
?>

<!-- add_to_cart.php -->
<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['user_id'])){
    header("location: index.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    
    // Check if item already in cart
    $check_sql = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "ii", $user_id, $product_id);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);
    
    if(mysqli_num_rows($result) > 0){
        // Update quantity
        $row = mysqli_fetch_assoc($result);
        $update_sql = "UPDATE cart SET quantity = quantity + 1 WHERE id = ?";
        $update_stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($update_stmt, "i", $row['id']);
        mysqli_stmt_execute($update_stmt);
    } else {
        // Insert new item
        $insert_sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)";
        $insert_stmt = mysqli_prepare($conn, $insert_sql);
        mysqli_stmt_bind_param($insert_stmt, "ii", $user_id, $product_id);
        mysqli_stmt_execute($insert_stmt);
    }
}

header("location: index.php?added=success");
exit();
?>