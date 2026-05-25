<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}

require_once "includes/dbh.inc.php";

// Get feedback statistics
$stmt = $pdo->query("
    SELECT 
        COUNT(*) as total_feedback,
        AVG(rating) as avg_rating,
        SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star,
        SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star,
        SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star,
        SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star,
        SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star
    FROM feedback
");
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Determine available lab field
$labField = 'si.lab';
$labColumnExists = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'lab_number'")->rowCount() > 0;
if ($labColumnExists) {
    $labField = 'si.lab_number';
}

// Get recent feedback
$stmt = $pdo->prepare("
    SELECT 
        f.id,
        f.rating,
        f.message,
        f.created_at,
        s.first_name,
        s.last_name,
        si.purpose,
        {$labField} AS lab_number
    FROM feedback f
    JOIN students s ON f.user_id = s.id
    JOIN sit_ins si ON f.sit_in_id = si.sit_id
    ORDER BY f.created_at DESC
    LIMIT 20
");
$stmt->execute();
$recent_feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Reports | CCS Sit-in Monitoring System</title>
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<nav>
    <span class="nav-brand">Admin Dashboard</span>
    <ul class="nav-links">
        <li><a href="admin.php">Home</a></li>     
        <li><a href="adminStudent.php">Students</a></li>
        <li><a href="sitin.php">Sit-in</a></li>
        <li><a href="sitinRecord.php">View Sit-in Records</a></li>
        <li><a href="adminReports.php">Sit-in Reports</a></li>
        <li><a href="adminFeedbackReports.php">Feedback Reports</a></li>
        <li><a href="adminLeaderboard.php">Leaderboard</a></li>
        <li><a href="adminReservation.php">Reservation</a></li>
        <li><a href="logout.php">LOG OUT</a></li>
    </ul>
</nav>

<div class="full-width-content">
    <div class="panel-header">📊 Feedback Analysis</div>

    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
        
        <div class="dashboard-panel">
            <div class="panel-header" style="font-size: 14px;">Total Feedback</div>
            <div class="panel-body" style="text-align: center;">
                <div style="font-size: 36px; font-weight: bold; color: #2196F3;">
                    <?= $stats['total_feedback'] ?? 0 ?>
                </div>
            </div>
        </div>

        <div class="dashboard-panel">
            <div class="panel-header" style="font-size: 14px;">Average Rating</div>
            <div class="panel-body" style="text-align: center;">
                <div style="font-size: 36px; font-weight: bold; color: #ff9800;">
                    <?= number_format($stats['avg_rating'] ?? 0, 2) ?>
                </div>
                <div style="font-size: 20px;">⭐</div>
            </div>
        </div>

    </div>

    <!-- Rating Distribution -->
    <div class="dashboard-panel" style="margin-bottom: 30px;">
        <div class="panel-header">Rating Distribution</div>
        <div class="panel-body">
            <div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px;">
                <div style="text-align: center;">
                    <div style="font-size: 28px; font-weight: bold; color: #4caf50;">
                        <?= $stats['five_star'] ?? 0 ?>
                    </div>
                    <div style="font-size: 12px; color: #999;">5 ⭐</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 28px; font-weight: bold; color: #8bc34a;">
                        <?= $stats['four_star'] ?? 0 ?>
                    </div>
                    <div style="font-size: 12px; color: #999;">4 ⭐</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 28px; font-weight: bold; color: #ffc107;">
                        <?= $stats['three_star'] ?? 0 ?>
                    </div>
                    <div style="font-size: 12px; color: #999;">3 ⭐</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 28px; font-weight: bold; color: #ff9800;">
                        <?= $stats['two_star'] ?? 0 ?>
                    </div>
                    <div style="font-size: 12px; color: #999;">2 ⭐</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 28px; font-weight: bold; color: #f44336;">
                        <?= $stats['one_star'] ?? 0 ?>
                    </div>
                    <div style="font-size: 12px; color: #999;">1 ⭐</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Feedback Table -->
    <div class="panel-header" style="margin-bottom: 15px;">Recent Feedback (Last 20)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Student</th>
                <th>Purpose</th>
                <th>Lab</th>
                <th>Rating</th>
                <th>Feedback Message</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($recent_feedback)): ?>
                <tr>
                    <td colspan="6" class="no-data">No feedback yet.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($recent_feedback as $fb): ?>
                    <tr>
                        <td><?= date('M d, Y H:i', strtotime($fb['created_at'])) ?></td>
                        <td><?= htmlspecialchars($fb['first_name'] . ' ' . $fb['last_name']) ?></td>
                        <td><?= htmlspecialchars($fb['purpose']) ?></td>
                        <td><?= htmlspecialchars($fb['lab_number']) ?></td>
                        <td>
                            <div style="font-size: 14px;">
                                <?php for ($i = 0; $i < $fb['rating']; $i++): ?>
                                    ⭐
                                <?php endfor; ?>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($fb['message'] ?? '(No message)') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?php include 'includes/modals.php'; ?>

</body>
</html>
