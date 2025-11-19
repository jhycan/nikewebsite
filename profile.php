<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['user_id'])){
    header("location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user profile
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Handle profile update
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $birthdate = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    
    $update_sql = "UPDATE users SET fullname=?, birthdate=?, address=?, contact=?, bio=? WHERE id=?";
    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, "sssssi", $fullname, $birthdate, $address, $contact, $bio, $user_id);
    
    if(mysqli_stmt_execute($update_stmt)){
        header("location: profile.php?success=1");
        exit();
    }
}

// Count followers (for future feature)
$followers_count = rand(50, 500); // Placeholder
$following_count = rand(20, 100); // Placeholder
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Nike</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo" onclick="location.href='index.php'">NIKE</div>
            <ul class="nav-menu">
                <li><a href="index.php#home">Home</a></li>
                <li><a href="index.php#products">Products</a></li>
                <li><a href="cart.php">🛒 Cart</a></li>
                <li><a href="profile.php" class="active">👤 Profile</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
                <li><button class="theme-toggle" onclick="toggleTheme()">🌙</button></li>
            </ul>
        </div>
    </nav>

    <div class="page-container">
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-avatar">
                    <div class="avatar-circle"><?php echo strtoupper(substr($user['username'], 0, 1)); ?></div>
                </div>
                <div class="profile-info">
                    <h1><?php echo htmlspecialchars($user['username']); ?></h1>
                    <p class="profile-email">📧 <?php echo htmlspecialchars($user['email']); ?></p>
                    <div class="profile-stats">
                        <div class="stat">
                            <span class="stat-number"><?php echo $followers_count; ?></span>
                            <span class="stat-label">Followers</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number"><?php echo $following_count; ?></span>
                            <span class="stat-label">Following</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">⭐</span>
                            <span class="stat-label">Verified Seller</span>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert-success">✅ Profile updated successfully!</div>
            <?php endif; ?>

            <div class="profile-content">
                <div class="profile-tabs">
                    <button class="tab-btn active" onclick="switchTab('details')">Personal Details</button>
                    <button class="tab-btn" onclick="switchTab('orders')">Order History</button>
                    <button class="tab-btn" onclick="switchTab('settings')">Settings</button>
                </div>

                <div id="details" class="tab-content active">
                    <form action="profile.php" method="POST" class="profile-form">
                        <div class="form-grid">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname'] ?? ''); ?>" placeholder="Enter your full name">
                            </div>
                            <div class="form-group">
                                <label>Birth Date</label>
                                <input type="date" name="birthdate" value="<?php echo htmlspecialchars($user['birthdate'] ?? ''); ?>">
                            </div>
                            <div class="form-group full-width">
                                <label>Full Address</label>
                                <input type="text" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" placeholder="Street, City, State, ZIP">
                            </div>
                            <div class="form-group">
                                <label>Contact Number</label>
                                <input type="tel" name="contact" value="<?php echo htmlspecialchars($user['contact'] ?? ''); ?>" placeholder="+1 (555) 123-4567">
                            </div>
                            <div class="form-group">
                                <label>Member Since</label>
                                <input type="text" value="<?php echo date('F Y', strtotime($user['created_at'])); ?>" disabled>
                            </div>
                            <div class="form-group full-width">
                                <label>Bio / About Me</label>
                                <textarea name="bio" rows="4" placeholder="Tell us about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn-save">Save Changes</button>
                    </form>
                </div>

                <div id="orders" class="tab-content">
                    <div class="orders-list">
                        <div class="order-card">
                            <div class="order-header">
                                <span class="order-number">Order #1001</span>
                                <span class="order-status pending">Pending</span>
                            </div>
                            <p class="order-date">Placed on: Nov 19, 2025</p>
                            <p class="order-total">Total: $150.00</p>
                        </div>
                        <p class="no-orders">Your order history will appear here</p>
                    </div>
                </div>

                <div id="settings" class="tab-content">
                    <div class="settings-section">
                        <h3>Appearance</h3>
                        <div class="setting-item">
                            <div>
                                <strong>Theme</strong>
                                <p>Choose your preferred theme</p>
                            </div>
                            <button class="theme-toggle-large" onclick="toggleTheme()">
                                <span class="theme-icon">🌙</span>
                                <span class="theme-text">Dark Mode</span>
                            </button>
                        </div>
                    </div>
                    <div class="settings-section">
                        <h3>Account Security</h3>
                        <button class="btn-secondary">Change Password</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>