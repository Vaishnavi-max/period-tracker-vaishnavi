<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Get today's existing log
$today = date('Y-m-d');
$check_sql = "SELECT * FROM daily_symptoms WHERE user_id = $user_id AND log_date = '$today'";
$check_result = mysqli_query($conn, $check_sql);
$existing_log = mysqli_fetch_assoc($check_result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $log_date = clean_input($_POST['log_date']);
    $mood = clean_input($_POST['mood']);
    $flow = clean_input($_POST['flow']);
    $symptoms = isset($_POST['symptoms']) ? implode(', ', $_POST['symptoms']) : '';
    $notes = clean_input($_POST['notes']);
    
    if ($existing_log) {
        // Update existing log
        $sql = "UPDATE daily_symptoms SET 
                mood = '$mood', 
                flow_intensity = '$flow', 
                symptoms = '$symptoms', 
                notes = '$notes' 
                WHERE user_id = $user_id AND log_date = '$log_date'";
    } else {
        // Insert new log
        $sql = "INSERT INTO daily_symptoms (user_id, log_date, mood, flow_intensity, symptoms, notes) 
                VALUES ($user_id, '$log_date', '$mood', '$flow', '$symptoms', '$notes')";
    }
    
    if (mysqli_query($conn, $sql)) {
        $success = "Symptoms logged successfully!";
        $existing_log = null;
        // Refresh the page to show updated data
        header("Location: log_symptoms.php?success=1");
        exit();
    } else {
        $error = "Error logging symptoms!";
    }
}

if (isset($_GET['success'])) {
    $success = "Symptoms logged successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Symptoms - Period Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1>🌸 Period Tracker</h1>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="log_symptoms.php" class="active">Log Symptoms</a>
                <a href="history.php">History</a>
                <a href="settings.php">Settings</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-box wide">
            <h2>📝 Log Daily Symptoms</h2>
            
            <?php if($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Date:</label>
                    <input type="date" name="log_date" value="<?php echo $today; ?>" max="<?php echo $today; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>How are you feeling? 😊</label>
                    <select name="mood" required>
                        <option value="">Select mood</option>
                        <option value="happy" <?php echo ($existing_log && $existing_log['mood'] == 'happy') ? 'selected' : ''; ?>>😊 Happy</option>
                        <option value="good" <?php echo ($existing_log && $existing_log['mood'] == 'good') ? 'selected' : ''; ?>>🙂 Good</option>
                        <option value="okay" <?php echo ($existing_log && $existing_log['mood'] == 'okay') ? 'selected' : ''; ?>>😐 Okay</option>
                        <option value="sad" <?php echo ($existing_log && $existing_log['mood'] == 'sad') ? 'selected' : ''; ?>>😢 Sad</option>
                        <option value="anxious" <?php echo ($existing_log && $existing_log['mood'] == 'anxious') ? 'selected' : ''; ?>>😰 Anxious</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Flow Intensity 💧</label>
                    <select name="flow" required>
                        <option value="">Select flow</option>
                        <option value="none" <?php echo ($existing_log && $existing_log['flow_intensity'] == 'none') ? 'selected' : ''; ?>>None</option>
                        <option value="spotting" <?php echo ($existing_log && $existing_log['flow_intensity'] == 'spotting') ? 'selected' : ''; ?>>Spotting</option>
                        <option value="light" <?php echo ($existing_log && $existing_log['flow_intensity'] == 'light') ? 'selected' : ''; ?>>Light</option>
                        <option value="medium" <?php echo ($existing_log && $existing_log['flow_intensity'] == 'medium') ? 'selected' : ''; ?>>Medium</option>
                        <option value="heavy" <?php echo ($existing_log && $existing_log['flow_intensity'] == 'heavy') ? 'selected' : ''; ?>>Heavy</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Symptoms (check all that apply):</label>
                    <div class="checkbox-grid">
                        <label><input type="checkbox" name="symptoms[]" value="cramps"> Cramps</label>
                        <label><input type="checkbox" name="symptoms[]" value="headache"> Headache</label>
                        <label><input type="checkbox" name="symptoms[]" value="backache"> Back Pain</label>
                        <label><input type="checkbox" name="symptoms[]" value="bloating"> Bloating</label>
                        <label><input type="checkbox" name="symptoms[]" value="fatigue"> Fatigue</label>
                        <label><input type="checkbox" name="symptoms[]" value="nausea"> Nausea</label>
                        <label><input type="checkbox" name="symptoms[]" value="acne"> Acne</label>
                        <label><input type="checkbox" name="symptoms[]" value="tender_breasts"> Tender Breasts</label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Additional Notes:</label>
                    <textarea name="notes" rows="4" placeholder="Any other notes..."><?php echo $existing_log ? htmlspecialchars($existing_log['notes']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn">Save Log</button>
                <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </form>
        </div>
    </div>
</body>
</html>