<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

require_once "includes/dbh.inc.php";

$user_id = $_SESSION["id"];

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$user_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT lab_number FROM labs ORDER BY lab_number ASC");
$labs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$orderField = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'created_at'")->rowCount() ? 'created_at' : 'sit_id';
$stmt = $pdo->prepare("SELECT * FROM sit_ins WHERE student_id = ? ORDER BY $orderField DESC");
$stmt->execute([$user_id]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation | CCS Sit-in Monitoring System</title>
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <nav>
        <span class="nav-brand">Dashboard</span>
        <ul class="nav-links">
            <?php include 'includes/notificationWidget.php'; ?>
            <li><a href="home.php">Home</a></li>
            <li><a href="editProfile.php">Edit Profile</a></li>
            <li><a href="studentHistory.php">History</a></li>
            <li><a href="sitinReservation.php">Reservation</a></li>
            <li><a href="logout.php">LOG OUT</a></li>
        </ul>
    </nav>

    <div class="full-width-content">
        <div class="panel-header">Lab Reservation</div>

        <div class="dashboard-panel" style="margin-bottom: 20px;">
            <div class="panel-header">Create New Reservation</div>
            <div class="panel-body">
                <form id="reservationForm">
                    <div class="field-group">
                        <label for="purpose">Purpose</label>
                        <input id="purpose" name="purpose" class="modal-input" list="purpose_list_reservation" placeholder="Select or type purpose" required>
                        <datalist id="purpose_list_reservation">
                            <option value="C Programming"></option>
                            <option value="Java Programming"></option>
                            <option value="Research"></option>
                            <option value="Project Work"></option>
                            <option value="Assignments"></option>
                            <option value="Others"></option>
                        </datalist>
                    </div>
                    <div class="field-group">
                        <label for="lab_number">Lab</label>
                        <select id="lab_number" name="lab_number" class="modal-select" required onchange="loadLabSoftware()">
                            <option value="">Select lab</option>
                            <?php foreach ($labs as $lab): ?>
                                <option value="<?= htmlspecialchars($lab['lab_number']) ?>"><?= htmlspecialchars($lab['lab_number']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label for="pc_number">PC Number</label>
                        <select id="pc_number" name="pc_number" class="modal-select" required>
                            <option value="">Select PC</option>
                        </select>
                    </div>
                    <div class="field-group">
                        <label for="reservation_date">Reservation Date</label>
                        <input id="reservation_date" name="reservation_date" type="date" class="input-field" required>
                    </div>
                    <div class="field-group">
                        <label for="reservation_time">Reservation Time</label>
                        <input id="reservation_time" name="reservation_time" type="time" class="input-field" required>
                    </div>
                    <div class="field-group">
                        <label for="student_notes">Notes</label>
                        <textarea id="student_notes" name="student_notes" class="modal-textarea" rows="3" placeholder="Optional notes..."></textarea>
                    </div>
                    <button type="button" class="btn-primary" onclick="submitReservation()">Submit Reservation</button>
                </form>
            </div>
        </div>

        <div class="panel-header">Reservation History</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Purpose</th>
                    <th>Lab</th>
                    <th>PC</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reservations)): ?>
                    <tr>
                        <td colspan="6" class="no-data">No reservation history yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td>
                                <?php
                                    if (!empty($reservation['reservation_date'])) {
                                        echo date('M d, Y', strtotime($reservation['reservation_date']));
                                    } elseif (!empty($reservation['created_at'])) {
                                        echo date('M d, Y', strtotime($reservation['created_at']));
                                    } elseif (!empty($reservation['time_in'])) {
                                        echo date('M d, Y', strtotime($reservation['time_in']));
                                    } else {
                                        echo '-';
                                    }
                                ?>
                            </td>
                            <td><?= htmlspecialchars($reservation['purpose']) ?></td>
                            <td><?= htmlspecialchars($reservation['lab_number']) ?></td>
                            <td><?= htmlspecialchars($reservation['pc_number'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($reservation['reservation_time'] ?? '-') ?></td>
                            <td><span class="status-pill <?= strtolower($reservation['status']) ?>"><?= htmlspecialchars($reservation['status']) ?></span></td>
                            <td>
                                <?php if (strtoupper($reservation['status']) === 'PENDING'): ?>
                                    <div style="display:flex; gap:8px;">
                                        <button class="btn-action btn-edit" title="Edit reservation" type="button">Edit</button>
                                        <button class="btn-action btn-cancel" title="Cancel reservation" type="button">Cancel</button>
                                    </div>
                                <?php else: ?>
                                    <span style="color:rgba(255,255,255,0.6);">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        function loadLabSoftware() {
            const labNumber = document.getElementById('lab_number').value;
            if (!labNumber) return;

            // Load lab software (existing behavior)
            fetch('includes/softwareHandler.inc.php?action=get_lab_software&lab_number=' + encodeURIComponent(labNumber))
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        console.log('Lab software:', data.software);
                    }
                });

            // Load available PCs for selected lab
            fetch('includes/labHandler.inc.php?action=get_available_pcs&lab_number=' + encodeURIComponent(labNumber))
                .then(r => r.json())
                .then(data => {
                    const pcSelect = document.getElementById('pc_number');
                    pcSelect.innerHTML = '<option value="">Select PC</option>';
                    if (data.success && data.pcs && data.pcs.length) {
                        data.pcs.forEach(p => {
                            const opt = document.createElement('option');
                            opt.value = p.pc_number;
                            opt.textContent = p.pc_number;
                            pcSelect.appendChild(opt);
                        });
                    } else {
                        const opt = document.createElement('option');
                        opt.value = '';
                        opt.textContent = 'No available PCs';
                        pcSelect.appendChild(opt);
                    }
                });
        }

        function submitReservation() {
            const form = document.getElementById('reservationForm');
            if (!form.reportValidity()) {
                return;
            }
            const formData = new FormData(form);

            fetch('includes/reservationHandler.inc.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    form.reset();
                } else {
                    alert('Reservation error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Reservation submit error:', error);
                alert('Unable to submit reservation.');
            });
        }
    </script>
</body>
</html>
