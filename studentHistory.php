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

// Fetch student info
$query = "SELECT * FROM students WHERE id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

$hasLoginTime = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'login_time'")->rowCount() > 0;
$hasTimeIn = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'time_in'")->rowCount() > 0;
$hasLogoutTime = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'logout_time'")->rowCount() > 0;
$hasTimeOut = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'time_out'")->rowCount() > 0;

$loginField = $hasLoginTime ? 'login_time' : ($hasTimeIn ? 'time_in' : 'created_at');
$logoutField = $hasLogoutTime ? 'logout_time' : ($hasTimeOut ? 'time_out' : null);
$orderField = $loginField;

// Fetch all sit-in records for this student
$query = "SELECT * FROM sit_ins WHERE student_id = ? ORDER BY $orderField DESC";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session History | CCS Sit-in Monitoring System</title>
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
        <div class="panel-header">Session History</div>

        <!-- Search & Filter Controls -->
        <div class="table-controls-top">
            <div class="controls-left">
                <input type="text" id="searchInput" class="input-field" placeholder="Search purpose, lab..." oninput="filterTable()">
            </div>
        </div>

        <!-- Records Table -->
        <table class="data-table" id="historyTable">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Purpose</th>
                    <th>Lab</th>
                    <th>Login</th>
                    <th>Logout</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($records)): ?>
                    <tr>
                        <td colspan="8" class="no-data">No session records yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($records as $record): 
                        $loginValue = $record[$loginField] ?? null;
                        $logoutValue = $logoutField ? ($record[$logoutField] ?? null) : null;
                        $duration = 0;
                        if ($loginValue && $logoutValue) {
                            $login = new DateTime($loginValue);
                            $logout = new DateTime($logoutValue);
                            $duration = $logout->diff($login)->format('%h') . 'h ' . $logout->diff($login)->format('%i') . 'm';
                        }
                        
                        // Check if feedback exists
                        $stmt = $pdo->prepare("SELECT id FROM feedback WHERE sit_in_id = ? AND user_id = ?");
                        $stmt->execute([$record['sit_id'], $user_id]);
                        $feedback_exists = $stmt->rowCount() > 0;
                    ?>
                        <tr>
                            <td><?= $loginValue ? date('M d, Y', strtotime($loginValue)) : '-' ?></td>
                            <td><?= htmlspecialchars($record['purpose']) ?></td>
                            <td><?= htmlspecialchars($record['lab']) ?></td>
                            <td><?= $loginValue ? date('H:i', strtotime($loginValue)) : '-' ?></td>
                            <td><?= $logoutValue ? date('H:i', strtotime($logoutValue)) : '-' ?></td>
                            <td><?= $duration ?></td>
                            <td>
                                <span class="status-pill <?= strtolower($record['status']) ?>">
                                    <?= htmlspecialchars($record['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($record['status'] === 'COMPLETED' && !$feedback_exists): ?>
                                    <button type="button" class="btn-small btn-primary" onclick="openFeedbackModal(<?= $record['sit_id'] ?>)">
                                        Leave Feedback
                                    </button>
                                <?php elseif ($feedback_exists): ?>
                                    <span class="badge">✓ Feedback Given</span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

    </div>

    <!-- Feedback Modal -->
    <div id="feedbackModal" class="modal-overlay" style="display: none;">
        <div class="modal-box" style="width:420px;">
            <button class="modal-close" onclick="closeFeedbackModal()">&times;</button>
            <h3 class="modal-title">Leave Feedback</h3>
            <div style="display:flex; flex-direction:column; gap:14px;">
                <div class="modal-field">
                    <label class="modal-label">Rating</label>
                    <div class="rating-stars">
                        <span class="star" onclick="setRating(1)">★</span>
                        <span class="star" onclick="setRating(2)">★</span>
                        <span class="star" onclick="setRating(3)">★</span>
                        <span class="star" onclick="setRating(4)">★</span>
                        <span class="star" onclick="setRating(5)">★</span>
                    </div>
                    <input type="hidden" id="feedbackRating" value="0">
                </div>
                <div class="modal-field">
                    <label class="modal-label">Feedback Message (Optional)</label>
                    <textarea id="feedbackMessage" class="modal-textarea" placeholder="Share your experience..." rows="4"></textarea>
                </div>
                <p id="feedbackMsg" class="modal-error"></p>
                <div class="modal-footer">
                    <button type="button" class="modal-btn-close" onclick="closeFeedbackModal()">Cancel</button>
                    <button type="button" class="modal-btn-primary" onclick="submitFeedback()">Submit Feedback</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentSitInId = 0;

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#historyTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }

        function openFeedbackModal(sitInId) {
            currentSitInId = sitInId;
            document.getElementById('feedbackRating').value = '0';
            document.getElementById('feedbackMessage').value = '';
            document.querySelectorAll('.star').forEach(s => s.style.color = '#ddd');
            document.getElementById('feedbackMsg').textContent = '';
            document.getElementById('feedbackModal').style.display = 'flex';
        }

        function closeFeedbackModal() {
            document.getElementById('feedbackModal').style.display = 'none';
        }

        function setRating(rating) {
            document.getElementById('feedbackRating').value = rating;
            document.querySelectorAll('.star').forEach((s, i) => {
                s.style.color = i < rating ? '#ffc107' : '#ddd';
            });
        }

        function submitFeedback() {
            const rating = parseInt(document.getElementById('feedbackRating').value);
            const message = document.getElementById('feedbackMessage').value.trim();

            if (rating === 0) {
                document.getElementById('feedbackMsg').textContent = 'Please select a rating';
                return;
            }

            const formData = new FormData();
            formData.append('action', 'submit_feedback');
            formData.append('sit_in_id', currentSitInId);
            formData.append('rating', rating);
            formData.append('message', message);

            fetch('includes/feedbackHandler.inc.php', {
                method: 'POST',
                body: formData
            })
            .then(r => {
                if (!r.ok) {
                    throw new Error('Network response was not OK');
                }
                return r.json();
            })
            .then(data => {
                if (data.success) {
                    alert('Feedback submitted successfully!');
                    closeFeedbackModal();
                    location.reload();
                } else {
                    document.getElementById('feedbackMsg').textContent = data.message || 'Error submitting feedback';
                }
            })
            .catch(error => {
                console.error('Feedback submit error:', error);
                document.getElementById('feedbackMsg').textContent = 'Unable to submit feedback. Please try again.';
            });
        }

        window.onclick = function(event) {
            const modal = document.getElementById('feedbackModal');
            if (event.target === modal) {
                closeFeedbackModal();
            }
        }
    </script>

    <style>
        .rating-stars {
            display: flex;
            gap: 10px;
            font-size: 32px;
        }
        .star {
            cursor: pointer;
            color: #ddd;
            transition: color 0.2s;
        }
        .star:hover {
            color: #ffc107;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            background: #4caf50;
            color: white;
            border-radius: 4px;
            font-size: 12px;
        }
        .modal-textarea {
            border: 1px solid #ccc;
            padding: 8px;
            border-radius: 4px;
            font-family: inherit;
            font-size: 14px;
        }
    </style>
</body>
</html>
