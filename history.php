<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];

// Get period history
$period_sql = "SELECT * FROM period_records WHERE user_id = $user_id ORDER BY start_date DESC";
$period_result = mysqli_query($conn, $period_sql);

// Get symptom logs
$symptom_sql = "SELECT * FROM daily_symptoms WHERE user_id = $user_id ORDER BY log_date DESC LIMIT 30";
$symptom_result = mysqli_query($conn, $symptom_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History - Period Tracker</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .history-table {
            width: 100%;
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        th {
            background: #667eea;
            color: white;
            font-weight: 600;
        }
        tr:hover {
            background: #f5f5f5;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1>🌸 Period Tracker</h1>
            <div class="nav-links">
                <a href="dashboard.php">Dashboard</a>
                <a href="log_symptoms.php">Log Symptoms</a>
                <a href="history.php" class="active">History</a>
                <a href="settings.php">Settings</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2 style="color: white; margin-bottom: 25px;">📊 Your History</h2>
        
        <!-- Period History -->
        <div class="history-table">
            <h3 style="color: #667eea; margin-bottom: 20px;">Period Records</h3>
            <table>
                <thead>
                    <tr>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Duration (days)</th>
                        <th>Added On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($period = mysqli_fetch_assoc($period_result)): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($period['start_date'])); ?></td>
                            <td><?php echo $period['end_date'] ? date('M d, Y', strtotime($period['end_date'])) : 'Ongoing'; ?></td>
                            <td>
                                <?php 
                                if($period['end_date']) {
                                    $start = new DateTime($period['start_date']);
                                    $end = new DateTime($period['end_date']);
                                    echo $start->diff($end)->days + 1 . ' days';
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($period['created_at'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Symptom History -->
        <div class="history-table">
            <h3 style="color: #667eea; margin-bottom: 20px;">Recent Symptom Logs</h3>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Mood</th>
                        <th>Flow</th>
                        <th>Symptoms</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($symptom = mysqli_fetch_assoc($symptom_result)): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($symptom['log_date'])); ?></td>
                            <td><?php echo ucfirst($symptom['mood']); ?></td>
                            <td><?php echo ucfirst($symptom['flow_intensity']); ?></td>
                            <td><?php echo $symptom['symptoms'] ?: 'None'; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>