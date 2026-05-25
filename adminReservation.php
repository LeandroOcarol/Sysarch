<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "admin") {
    header("Location: index.php");
    exit();
}

require_once "includes/dbh.inc.php";

$reservations = $pdo->query("SELECT si.*, s.first_name, s.last_name, s.id_number FROM sit_ins si JOIN students s ON si.student_id = s.id WHERE si.status = 'PENDING' ORDER BY si.sit_id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations | CCS Sit-in Monitoring System</title>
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
    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:10px;">
        <div class="panel-header">Pending Reservations</div>
        <div style="display:flex; gap:8px;">
            <button class="btn-add" onclick="openLabModal()">Add / Edit Lab</button>
            <button class="btn-add" onclick="openSoftwareModal()">Add New Software</button>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Reservation ID</th>
                <th>Student</th>
                <th>ID Number</th>
                <th>Purpose</th>
                <th>Lab</th>
                <th>PC</th>
                <th>Reservation</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($reservations)): ?>
                <tr>
                    <td colspan="9" class="no-data">No pending reservations.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($reservations as $res): ?>
                    <tr>
                        <td><?= $res['sit_id'] ?></td>
                        <td><?= htmlspecialchars($res['first_name'] . ' ' . $res['last_name']) ?></td>
                        <td><?= htmlspecialchars($res['id_number']) ?></td>
                        <td><?= htmlspecialchars($res['purpose']) ?></td>
                        <td><?= htmlspecialchars($res['lab']) ?></td>
                        <td><?= htmlspecialchars($res['pc_number'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($res['reservation_date']) ?> <?= htmlspecialchars($res['reservation_time']) ?></td>
                        <td><span class="status-pill pending">Pending</span></td>
                        <td>
                            <div style="display:flex; gap:8px;">
                                <button class="btn-approve" onclick="respondReservation(<?= $res['sit_id'] ?>, 'APPROVED')">Approve</button>
                                <button class="btn-reject" onclick="respondReservation(<?= $res['sit_id'] ?>, 'CANCELLED')">Reject</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    function respondReservation(id, status) {
        if (!confirm('Are you sure?')) return;

        const formData = new FormData();
        formData.append('action', 'respond_reservation');
        formData.append('sit_id', id);
        formData.append('status', status);

        fetch('includes/adminReservationHandler.inc.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message || 'Reservation updated');
            if (data.success) {
                location.reload();
            }
        });
    }
</script>

<?php include 'includes/modals.php'; ?>

</body>
</html>