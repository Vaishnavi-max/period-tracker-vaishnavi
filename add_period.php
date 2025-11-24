<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $start_date = clean_input($_POST['start_date']);
    $end_date = clean_input($_POST['end_date']);
    
    if (empty($start_date)) {
        $error = "Start date is required!";
    } else {
        $end_date_sql = empty($end_date) ? "NULL" : "'$end_date'";
        
        $sql = "INSERT INTO period_records (user_id, start_date, end_date) 
                VALUES ($user_id, '$start_date', $end_date_sql)";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Period record added successfully!";
            
            // Create reminder for next period
            $user_sql = "SELECT cycle_length FROM users WHERE id = $user_id";
            $user_result = mysqli_query($conn, $user_sql);
            $user = mysqli_fetch_assoc($user_result);
            
            $next_date = date('Y-m-d', strtotime($start_date . ' + ' . $user['cycle_length'] . ' days'));
            $reminder_sql = "INSERT INTO reminders (user_id, reminder_date, reminder_type, message) 
                            VALUES ($user_id, '$next_date', 'period', 'Your period is expected today')";
            mysqli_query($conn, $reminder_sql);
        } else {
            $error = "Error adding record!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Period - Period Tracker</title>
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
                <a href="settings.php">Settings</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-box">
            <h2>📅 Add Period Record</h2>
            
            <?php if($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Start Date:</label>
                    <input type="date" name="start_date" max="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>End Date (optional):</label>
                    <input type="date" name="end_date" max="<?php echo date('Y-m-d'); ?>">
                </div>
                
                <button type="submit" class="btn">Add Period</button>
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </form>
        </div>
    </div>
</body>
</html>