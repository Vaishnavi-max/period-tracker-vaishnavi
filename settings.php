<!-- settings.php -->
<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Get user data
$user_sql = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cycle_length = intval($_POST['cycle_length']);
    $period_duration = intval($_POST['period_duration']);
    $phone = clean_input($_POST['phone']);
    
    $update_sql = "UPDATE users SET 
                   cycle_length = $cycle_length,
                   period_duration = $period_duration,
                   phone = '$phone'
                   WHERE id = $user_id";
    
    if (mysqli_query($conn, $update_sql)) {
        $success = "Settings updated successfully!";
    } else {
        $error = "Error updating settings!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Period Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1>🌸 Period Tracker</h1>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="log_symptoms.php">Log Symptoms</a>
                <a href="history.php">History</a>
                <a href="settings.php" class="active">Settings</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-box">
            <h2>⚙️ Account Settings</h2>
            
            <?php if($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                </div>
                
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                </div>
                
                <div class="form-group">
                    <label>Phone Number (for SMS):</label>
                    <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" placeholder="+1234567890">
                </div>
                
                <div class="form-group">
                    <label>Average Cycle Length (days):</label>
                    <input type="number" name="cycle_length" value="<?php echo $user['cycle_length']; ?>" min="21" max="35" required>
                </div>
                
                <div class="form-group">
                    <label>Typical Period Duration (days):</label>
                    <input type="number" name="period_duration" value="<?php echo $user['period_duration']; ?>" min="3" max="10" required>
                </div>
                
                <button type="submit" class="btn">Save Changes</button>
            </form>
        </div>
    </div>
</body>
</html>
