<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["id"]) || $_SESSION["role"] !== "admin") {
    echo json_encode(["success" => false, "message" => "Not authorized"]);
    exit();
}

require_once "dbh.inc.php";

// POST: Award reward points
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'])) {
    
    if ($_POST['action'] === 'award_points') {
        $sit_in_id = (int)$_POST['sit_in_id'];
        $points = (int)$_POST['points'] ?? 0;
        
        if ($points < 0 || $points > 1) {
            echo json_encode(["success" => false, "message" => "Points must be 0 or 1"]);
            exit();
        }
        
        // Get student_id from sit_in
        $stmt = $pdo->prepare("SELECT student_id FROM sit_ins WHERE sit_id = ?");
        $stmt->execute([$sit_in_id]);
        $sit_in = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$sit_in) {
            echo json_encode(["success" => false, "message" => "Sit-in not found"]);
            exit();
        }
        
        $student_id = $sit_in['student_id'];
        
        // Update reward points on sit_in record
        $stmt = $pdo->prepare("UPDATE sit_ins SET reward_points = ? WHERE sit_id = ?");
        $stmt->execute([$points, $sit_in_id]);
        
        // Update user points
        $stmt = $pdo->prepare("UPDATE students SET points = points + ? WHERE id = ?");
        $stmt->execute([$points, $student_id]);
        
        // Check if points >= 3, convert to session
        $stmt = $pdo->prepare("SELECT points FROM students WHERE id = ?");
        $stmt->execute([$student_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $total_points = $user['points'];
        
        if ($total_points >= 3) {
            $conversions = intdiv($total_points, 3);
            $remaining_points = $total_points % 3;
            
            $stmt = $pdo->prepare("
                UPDATE students 
                SET points = ?, remaining_sessions = remaining_sessions + ?
                WHERE id = ?
            ");
            $stmt->execute([$remaining_points, $conversions, $student_id]);
        }
        
        echo json_encode(["success" => true, "message" => "Points awarded"]);
        exit();
    }
    
    if ($_POST['action'] === 'adjust_sessions') {
        $student_id = (int)$_POST['student_id'];
        $sessions = (int)$_POST['sessions'];
        
        $stmt = $pdo->prepare("UPDATE students SET remaining_sessions = ? WHERE id = ?");
        $stmt->execute([$sessions, $student_id]);
        
        echo json_encode(["success" => true, "message" => "Sessions adjusted"]);
        exit();
    }
    
    if ($_POST['action'] === 'complete_sitin') {
        $sit_in_id = (int)$_POST['sit_in_id'];
        
        // Get student_id
        $stmt = $pdo->prepare("SELECT student_id FROM sit_ins WHERE sit_id = ?");
        $stmt->execute([$sit_in_id]);
        $sit_in = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$sit_in) {
            echo json_encode(["success" => false, "message" => "Sit-in not found"]);
            exit();
        }
        
        $student_id = $sit_in['student_id'];
        
        // Mark as completed and record time_out (and logout_time) at the moment Save Points is clicked
        $stmt = $pdo->prepare("UPDATE sit_ins SET status = 'COMPLETED', logout_time = NOW(), time_out = NOW() WHERE sit_id = ?");
        $stmt->execute([$sit_in_id]);
        
        // Decrement remaining_sessions by 1
        $stmt = $pdo->prepare("UPDATE students SET remaining_sessions = GREATEST(remaining_sessions - 1, 0) WHERE id = ?");
        $stmt->execute([$student_id]);
        
        // Create notification for student
        $stmt = $pdo->prepare("
            INSERT INTO notifications (user_id, type, message, icon)
            VALUES (?, 'sit_in_logout', 'Your sit-in session has been logged out', '🚪')
        ");
        $stmt->execute([$student_id]);
        
        echo json_encode(["success" => true, "message" => "Sit-in completed"]);
        exit();
    }
}

echo json_encode(["success" => false, "message" => "Invalid request"]);
