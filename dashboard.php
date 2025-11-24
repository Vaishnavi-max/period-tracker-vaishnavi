<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];

// Get user info
$user_sql = "SELECT * FROM users WHERE id = $user_id";
$user_result = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_result);

// Get last period date
$period_sql = "SELECT * FROM period_records WHERE user_id = $user_id ORDER BY start_date DESC LIMIT 1";
$period_result = mysqli_query($conn, $period_sql);
$last_period = mysqli_fetch_assoc($period_result);

// Calculate predictions
$next_period = null;
$ovulation_start = null;
$ovulation_end = null;
$days_until = null;

if ($last_period) {
    $last_date = new DateTime($last_period['start_date']);
    $today = new DateTime();
    $next_period = clone $last_date;
    $next_period->modify('+' . $user['cycle_length'] . ' days');
    
    $interval = $today->diff($next_period);
    $days_until = $interval->days;
    if ($next_period < $today) {
        $days_until = -$days_until;
    }
    
    // Ovulation typically occurs 14 days before next period
    $ovulation_start = clone $next_period;
    $ovulation_start->modify('-16 days');
    $ovulation_end = clone $next_period;
    $ovulation_end->modify('-12 days');
}

// Get mood data for chart (last 30 days)
$mood_sql = "SELECT log_date, mood FROM daily_symptoms 
             WHERE user_id = $user_id AND log_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
             ORDER BY log_date";
$mood_result = mysqli_query($conn, $mood_sql);
$mood_data = mysqli_fetch_all($mood_result, MYSQLI_ASSOC);

// Get flow data
$flow_sql = "SELECT log_date, flow_intensity FROM daily_symptoms 
             WHERE user_id = $user_id AND log_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
             ORDER BY log_date";
$flow_result = mysqli_query($conn, $flow_sql);
$flow_data = mysqli_fetch_all($flow_result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Period Tracker</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1>🌸 Period Tracker</h1>
            <div class="nav-links">
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="log_symptoms.php">Log Symptoms</a>
                <a href="history.php">History</a>
                <a href="settings.php">Settings</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container dashboard">
        <h2>Welcome, <?php echo htmlspecialchars($user['username']); ?>! 👋</h2>
        
        <!-- Prediction Cards -->
        <div class="card-grid">
            <div class="card prediction-card">
                <h3>📅 Next Period</h3>
                <?php if ($next_period): ?>
                    <p class="big-text"><?php echo $next_period->format('M d, Y'); ?></p>
                    <p class="small-text">
                        <?php 
                        if ($days_until > 0) {
                            echo "in $days_until days";
                        } elseif ($days_until == 0) {
                            echo "Today!";
                        } else {
                            echo abs($days_until) . " days overdue";
                        }
                        ?>
                    </p>
                <?php else: ?>
                    <p>No data yet. <a href="add_period.php">Add your last period</a></p>
                <?php endif; ?>
            </div>
            
            <div class="card prediction-card">
                <h3>🌟 Ovulation Window</h3>
                <?php if ($ovulation_start): ?>
                    <p class="big-text"><?php echo $ovulation_start->format('M d'); ?> - <?php echo $ovulation_end->format('M d'); ?></p>
                    <p class="small-text">Fertile days</p>
                <?php else: ?>
                    <p>Add period data to see ovulation window</p>
                <?php endif; ?>
            </div>
            
            <div class="card prediction-card">
                <h3>⏱️ Cycle Length</h3>
                <p class="big-text"><?php echo $user['cycle_length']; ?> days</p>
                <p class="small-text">Average cycle</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-section">
            <div class="chart-container">
                <h3>😊 Mood Tracker</h3>
                <canvas id="moodChart"></canvas>
            </div>
            
            <div class="chart-container">
                <h3>💧 Flow Intensity</h3>
                <canvas id="flowChart"></canvas>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h3>Quick Actions</h3>
            <div class="action-buttons">
                <a href="add_period.php" class="btn btn-primary">Add Period Date</a>
                <a href="log_symptoms.php" class="btn btn-secondary">Log Today's Symptoms</a>
            </div>
        </div>
    </div>

    <script>
        // Mood Chart
        const moodData = <?php echo json_encode($mood_data); ?>;
        const moodLabels = moodData.map(d => d.log_date);
        const moodValues = moodData.map(d => {
            const moods = {happy: 5, good: 4, okay: 3, sad: 2, anxious: 1};
            return moods[d.mood] || 3;
        });

        new Chart(document.getElementById('moodChart'), {
            type: 'line',
            data: {
                labels: moodLabels,
                datasets: [{
                    label: 'Mood',
                    data: moodValues,
                    borderColor: '#ff6b9d',
                    backgroundColor: 'rgba(255, 107, 157, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 5,
                        ticks: {
                            callback: function(value) {
                                const labels = ['', 'Anxious', 'Sad', 'Okay', 'Good', 'Happy'];
                                return labels[value];
                            }
                        }
                    }
                }
            }
        });

        // Flow Chart
        const flowData = <?php echo json_encode($flow_data); ?>;
        const flowLabels = flowData.map(d => d.log_date);
        const flowValues = flowData.map(d => {
            const flows = {heavy: 4, medium: 3, light: 2, spotting: 1, none: 0};
            return flows[d.flow_intensity] || 0;
        });

        new Chart(document.getElementById('flowChart'), {
            type: 'bar',
            data: {
                labels: flowLabels,
                datasets: [{
                    label: 'Flow Intensity',
                    data: flowValues,
                    backgroundColor: '#c77dff'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 4,
                        ticks: {
                            callback: function(value) {
                                const labels = ['None', 'Spotting', 'Light', 'Medium', 'Heavy'];
                                return labels[value];
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>