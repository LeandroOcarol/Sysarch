<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}

require_once "includes/dbh.inc.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard | CCS Sit-in Monitoring System</title>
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
    <div class="panel-header">🏆 Leaderboard - Top Students</div>

    <!-- Info Box -->
    <div class="dashboard-panel" style="margin-bottom: 20px;">
        <div class="panel-header">Scoring Algorithm</div>
        <div class="panel-body" style="font-size: 13px; line-height: 1.6;">
            <p><strong>Composite Score = </strong></p>
            <ul style="margin-left: 20px;">
                <li>50% - Unique sit-in dates (daily attendance)</li>
                <li>30% - Total hours spent</li>
                <li>20% - Total sit-in count</li>
            </ul>
        </div>
    </div>

    <!-- Leaderboard Table -->
    <table class="data-table" id="leaderboardTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Profile</th>
                <th>Name</th>
                <th>ID Number</th>
                <th>Course</th>
                <th>Year</th>
                <th>Sessions</th>
                <th>Hours</th>
                <th>Points</th>
                <th>Score</th>
            </tr>
        </thead>
        <tbody id="leaderboardBody">
            <tr>
                <td colspan="10" class="no-data">Loading leaderboard...</td>
            </tr>
        </tbody>
    </table>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadLeaderboard();
    });

    function loadLeaderboard() {
        fetch('includes/leaderboardHandler.inc.php?action=get_leaderboard&limit=50')
            .then(r => r.json())
            .then(data => {
                if (data.success && data.leaderboard.length > 0) {
                    renderLeaderboard(data.leaderboard);
                } else {
                    document.getElementById('leaderboardBody').innerHTML = 
                        '<tr><td colspan="10" class="no-data">No students with completed sit-ins yet.</td></tr>';
                }
            })
            .catch(err => {
                console.error('Error loading leaderboard:', err);
                document.getElementById('leaderboardBody').innerHTML = 
                    '<tr><td colspan="10" class="no-data">Error loading leaderboard.</td></tr>';
            });
    }

    function renderLeaderboard(leaderboard) {
        const tbody = document.getElementById('leaderboardBody');
        tbody.innerHTML = '';

        leaderboard.forEach((entry, index) => {
            const row = document.createElement('tr');
            const medalIcon = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '';
            
            row.innerHTML = `
                <td style="font-weight: bold;">${medalIcon} ${entry.rank}</td>
                <td>
                    <img src="images/students/${entry.profile_image || 'IMG_Default.jpg'}" 
                         style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                </td>
                <td>${entry.name}</td>
                <td>${entry.id_number}</td>
                <td>${entry.course}</td>
                <td>${entry.course_level}</td>
                <td>${entry.total_sessions}</td>
                <td>${entry.total_hours}</td>
                <td>${entry.total_points}</td>
                <td style="font-weight: bold; color: #2196F3;">${entry.composite_score}</td>
            `;
            tbody.appendChild(row);
        });
    }
</script>

<?php include 'includes/modals.php'; ?>

</body>
</html>
