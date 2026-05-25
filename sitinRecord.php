<?php
session_start();
if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}
require_once("includes/dbh.inc.php");

$stmt = $pdo->query("
    SELECT * FROM sit_ins
    WHERE status = 'COMPLETED'
    ORDER BY sit_id DESC
");

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sit-in Records</title>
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

    <div class="panel-header">SIT-IN RECORDS</div>

    <!-- SEARCH + SHOW ENTRIES (KEPT UNCHANGED) -->
    <div class="table-controls">

        <div class="field-group">
            <input type="text" id="tableSearchSitRecord" oninput="filterSitRecordTable()" placeholder="Search...">
        </div>
    </div>

    <!-- TABLE -->
    <table class="data-table">

        <thead>
            <tr>
                <th>Sit ID</th>
                <th>Student ID</th>
                <th>Purpose</th>
                <th>Lab</th>
                <th>Time In</th>
                <th>Time Out</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody id="sitRecordTableBody">
        <?php if (count($rows) > 0): ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $row['sit_id'] ?></td>
                    <td><?= $row['student_id'] ?></td>
                    <td><?= $row['purpose'] ?></td>
                    <td><?= $row['lab'] ?></td>
                    <td><?= isset($row['time_in']) ? $row['time_in'] : '-' ?></td>
                    <td><?= isset($row['time_out']) ? $row['time_out'] : '-' ?></td>
                    <td>
                        <span class="status-pill <?= strtolower($row['status']) ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="no-data">No data available</td>
            </tr>
        <?php endif; ?>
        </tbody>

    </table>

    <!-- PAGINATION (KEPT UNCHANGED) -->
    <div class="pagination">
        <button class="pagination-btn">&lt;</button>
        <button class="pagination-btn">1</button>
        <button class="pagination-btn">&gt;</button>
    </div>

</div>

<!-- MODALS (UNCHANGED) -->
<?php include 'includes/modals.php'; ?>

<script>
function filterSitRecordTable() {
    const q = document.getElementById('tableSearchSitRecord').value.toLowerCase();
    const tbody = document.getElementById('sitRecordTableBody');
    if (!tbody) return;
    Array.from(tbody.querySelectorAll('tr')).forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
</script>
</body>
</html>
