<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

require_once "includes/dbh.inc.php";

$query = "SELECT *, COALESCE(remaining_sessions, session) AS remaining_sessions_value FROM students WHERE id = ?";
$stmt  = $pdo->prepare($query);
$stmt->execute([$_SESSION["id"]]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

$announcements = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

$hasLoginTime = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'login_time'")->rowCount() > 0;
$hasLogoutTime = $pdo->query("SHOW COLUMNS FROM sit_ins LIKE 'logout_time'")->rowCount() > 0;
$timeInField = $hasLoginTime ? 'login_time' : 'time_in';
$timeOutField = $hasLogoutTime ? 'logout_time' : 'time_out';

$statsQuery = $pdo->prepare("SELECT 
    COUNT(*) as total_completed,
    SUM(TIMESTAMPDIFF(MINUTE, $timeInField, $timeOutField)) as total_minutes,
    MAX(TIMESTAMPDIFF(MINUTE, $timeInField, $timeOutField)) as longest_minutes,
    ROUND(AVG(TIMESTAMPDIFF(MINUTE, $timeInField, $timeOutField)), 2) as avg_minutes
    FROM sit_ins
    WHERE student_id = ? AND status = 'COMPLETED'");
$statsQuery->execute([$_SESSION["id"]]);
$sessionStats = $statsQuery->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCS Sit-in Monitoring System</title>
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <nav style="position: relative;">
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

    <div class="dashboard-container home-layout">

        <!-- Top: 3-column row (Student Info | Announcement | Rules) -->
        <div class="home-top-grid">
        <!-- Student Info Panel -->
        <div class="dashboard-panel">
            <div class="panel-header">Student Information</div>
            <div class="panel-body student-info">
                <div class="student-avatar">
                    <img src="images/students/<?php echo !empty($student['profile_image']) ? htmlspecialchars($student['profile_image']) : 'IMG_Default.jpg'; ?>" alt="Avatar">
                </div>
                <hr>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name']); ?></p>
                <p><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></p>
                <p><strong>Year:</strong> <?php echo htmlspecialchars($student['course_level']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($student['address']); ?></p>
                <p><strong>Session:</strong> <?php echo (int) $student['remaining_sessions_value']; ?></p>
                <p><strong>Points:</strong> <?php echo (int) $student['points']; ?></p>
                <p><strong>Current Status:</strong> 
                    <?php 
                        $currentSitIn = $pdo->prepare("SELECT sit_id FROM sit_ins WHERE student_id = ? AND status = 'ACTIVE' LIMIT 1");
                        $currentSitIn->execute([$_SESSION['id']]);
                        $isActive = $currentSitIn->rowCount() > 0;
                        echo $isActive ? '<span style="color: #4caf50; font-weight: bold;">Sitting In</span>' : '<span style="color: #999;">Not Sitting In</span>';
                    ?>
                </p>
            </div>
        </div>

        <!-- Announcement Panel — live from DB -->
        <div class="dashboard-panel">
            <div class="panel-header">&#128227; Announcement</div>
            <div class="panel-body announcement-body">
                <?php if (empty($announcements)): ?>
                    <p style="font-size:13px; color:rgba(255,255,255,0.4);">No announcements yet.</p>
                <?php else: ?>
                    <?php foreach ($announcements as $i => $a): ?>
                        <?php if ($i > 0): ?><hr><?php endif; ?>
                        <div class="announcement-item">
                            <p class="announcement-meta">
                                <?php echo htmlspecialchars($a['posted_by']); ?> |
                                <?php echo date('Y-M-d', strtotime($a['created_at'])); ?>
                            </p>
                            <div class="announcement-content">
                                <p><?php echo nl2br(htmlspecialchars($a['content'])); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Rules Panel -->
        <div class="dashboard-panel">
            <div class="panel-header">Rules and Regulation</div>
            <div class="panel-body rules-body">
                <p class="rules-institution">University of Cebu<br>COLLEGE OF INFORMATION &amp; COMPUTER STUDIES<br><br>LABORATORY RULES AND REGULATIONS</p>
                <p class="rules-intro">To avoid embarrassment and maintain camaraderie with your friends and superiors at our laboratories, please observe the following:</p>
                <p>1. Maintain silence, proper decorum, and discipline inside the laboratory. Mobile phones, walkmans and other personal pieces of equipment must be switched off.</p>
                <p>2. Games are not allowed inside the lab. This includes computer-related games, card games and other games that may disturb the operation of the lab.</p>
                <p>3. Surfing the Internet is allowed only with the permission of the instructor. Downloading and installing of software are strictly prohibited.</p>
                <p>4. Getting access to other websites not related to the course (especially pornographic and illicit sites) is strictly prohibited.</p>
                <p>5. Deleting computer files and changing the set-up of the computer is a major offense.</p>
                <p>6. Observe computer time usage carefully. A fifteen-minute allowance is given for each use. Otherwise, the unit will be given to those who wish to "sit-in".</p>
                <p>7. Observe proper decorum while inside the laboratory.</p>
                <ul class="rules-sublist">
                    <li>Do not get inside the lab unless the instructor is present.</li>
                    <li>All bags, knapsacks, and the likes must be deposited at the counter.</li>
                    <li>Follow the seating arrangement of your instructor.</li>
                    <li>At the end of class, all software programs must be closed.</li>
                    <li>Return all chairs to their proper places after using.</li>
                </ul>
                <p>8. Chewing gum, eating, drinking, smoking, and other forms of vandalism are prohibited inside the lab.</p>
                <p>9. Anyone causing a continual disturbance will be asked to leave the lab. Acts or gestures offensive to the members of the community, including public display of physical intimacy, are not tolerated.</p>
                <p>10. Persons exhibiting hostile or threatening behavior such as yelling, swearing, or disregarding requests made by lab personnel will be asked to leave the lab.</p>
                <p>11. For serious offense, the lab personnel may call the Civil Security Office (CSU) for assistance.</p>
                <p>12. Any technical problem or difficulty must be addressed to the laboratory supervisor, student assistant or instructor immediately.</p>
                <p class="rules-section-title">DISCIPLINARY ACTION</p>
                <ul class="rules-sublist">
                    <li><strong>First Offense</strong> - The Head or the Dean or OIC recommends to the Guidance Center for a suspension from classes for each offender.</li>
                    <li><strong>Second and Subsequent Offenses</strong> - A recommendation for a heavier sanction will be endorsed to the Guidance Center.</li>
                </ul>
            </div>
        </div>

        </div> <!-- .home-top-grid -->



    </div>

</body>
</html>