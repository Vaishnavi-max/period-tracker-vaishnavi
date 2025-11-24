<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean_input($_POST['username']);
    $email = clean_input($_POST['email']);
    $password = $_POST['password'];
    $phone = clean_input($_POST['phone']);
    $cycle_length = intval($_POST['cycle_length']);
    
    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (username, email, password, phone, cycle_length) 
                VALUES ('$username', '$email', '$hashed_password', '$phone', $cycle_length)";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Registration successful! Please login.";
        } else {
            $error = "Username or email already exists!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Period Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>🌸 Period Tracker Registration</h2>
            
            <?php if($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" required>
                </div>
                
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label>Phone (for SMS reminders):</label>
                    <input type="tel" name="phone" placeholder="+1234567890">
                </div>
                
                <div class="form-group">
                    <label>Average Cycle Length (days):</label>
                    <input type="number" name="cycle_length" value="28" min="21" max="35" required>
                </div>
                
                <button type="submit" class="btn">Register</button>
            </form>
            
            <p class="text-center">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</body>
</html>