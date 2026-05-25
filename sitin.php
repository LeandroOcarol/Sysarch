<?php
session_start();
if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}
require_once("includes/dbh.inc.php");

$stmt = $pdo->query("
    SELECT * FROM sit_ins
    WHERE status = 'ACTIVE'
    ORDER BY sit_id DESC
");

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Current Sit-in</title>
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

    <div class="panel-header">CURRENT SIT-IN</div>

    <!-- SEARCH + SHOW ENTRIES (KEPT UNCHANGED) -->
    <div class="table-controls">
        <div class="field-group" style="flex:1; min-width:240px;">
            <input type="text" id="tableSearchSit" class="input-field" oninput="filterSitTable()" placeholder="Search...">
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
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="sitTableBody">
        <?php if (count($rows) > 0): ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $row['sit_id'] ?></td>
                    <td><?= $row['student_id'] ?></td>
                    <td><?= $row['purpose'] ?></td>
                    <td><?= $row['lab'] ?></td>
                    <td><span class="status-pill active"><?= htmlspecialchars($row['status']) ?></span></td>

                    <!-- ACTION -->
                    <td>
                        <button type="button" class="btn-signout" onclick="logoutSitin(<?= $row['sit_id'] ?>)">
                            Sign Out
                        </button>
                    </td>

                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="no-data">No data available</td>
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
<script src="includes/modals.js"></script>
<script>
function filterSitTable() {
    const q = document.getElementById('tableSearchSit').value.toLowerCase();
    const tbody = document.getElementById('sitTableBody');
    if (!tbody) return;
    Array.from(tbody.querySelectorAll('tr')).forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
</script>

</body>
</html>