<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "message" => "Not authenticated"]);
    exit();
}

require_once "dbh.inc.php";

$user_id = $_SESSION["id"];

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['action'])) {
    
    // Get complete dashboard summary for student
    if ($_GET['action'] === 'get_dashboard_summary') {
        
        $stmt = $pdo->prepare("
            SELECT 
                -- Session counts
                COUNT(DISTINCT si.sit_id) as total_sessions_completed,
                SUM(TIMESTAMPDIFF(MINUTE, si.login_time, si.logout_time)) as total_minutes,
                MAX(TIMESTAMPDIFF(MINUTE, si.login_time, si.logout_time)) as longest_session_minutes,
                ROUND(AVG(TIMESTAMPDIFF(MINUTE, si.login_time, si.logout_time)), 0) as avg_session_minutes,
                COUNT(DISTINCT DATE(si.login_time)) as unique_sitin_dates,
                -- Grouping by purpose (top 1)
                (SELECT purpose FROM sit_ins si2 WHERE si2.student_id = ? AND si2.status = 'COMPLETED'
                 GROUP BY si2.purpose ORDER BY COUNT(*) DESC LIMIT 1) as most_common_purpose,
                -- Grouping by lab (top 1)
                (SELECT lab_number FROM sit_ins si3 WHERE si3.student_id = ? AND si3.status = 'COMPLETED'
                 GROUP BY si3.lab_number ORDER BY COUNT(*) DESC LIMIT 1) as most_used_lab
            FROM sit_ins si
            WHERE si.student_id = ? AND si.status = 'COMPLETED'
        ");
        $stmt->execute([$user_id, $user_id, $user_id]);
        $session_stats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get user info
        $stmt = $pdo->prepare("
            SELECT remaining_sessions, points FROM students WHERE id = ?
        ");
        $stmt->execute([$user_id]);
        $user_info = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Calculate stats
        $total_completed = (int)($session_stats['total_sessions_completed'] ?? 0);
        $remaining = (int)($user_info['remaining_sessions'] ?? 30);
        $max_sessions = 30;
        $used_sessions = $max_sessions - $remaining;
        $completion_percentage = $max_sessions > 0 ? round(($used_sessions / $max_sessions) * 100, 2) : 0;
        
        // Get top 5 purposes
        $stmt = $pdo->prepare("
            SELECT purpose, COUNT(*) as count
            FROM sit_ins
            WHERE student_id = ? AND status = 'COMPLETED'
            GROUP BY purpose
            ORDER BY count DESC
            LIMIT 5
        ");
        $stmt->execute([$user_id]);
        $top_purposes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get recent 5 sessions
        $stmt = $pdo->prepare("
            SELECT 
                sit_id,
                purpose,
                lab_number,
                DATE(login_time) as session_date,
                TIME_FORMAT(login_time, '%H:%i') as login_time,
                TIME_FORMAT(logout_time, '%H:%i') as logout_time,
                CONCAT(
                    FLOOR(TIMESTAMPDIFF(MINUTE, login_time, logout_time) / 60),
                    'h ',
                    MOD(TIMESTAMPDIFF(MINUTE, login_time, logout_time), 60),
                    'm'
                ) as duration,
                status
            FROM sit_ins
            WHERE student_id = ? AND status = 'COMPLETED'
            ORDER BY login_time DESC
            LIMIT 5
        ");
        $stmt->execute([$user_id]);
        $recent_sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get lab breakdown
        $stmt = $pdo->prepare("
            SELECT lab_number, COUNT(*) as count
            FROM sit_ins
            WHERE student_id = ? AND status = 'COMPLETED'
            GROUP BY lab_number
            ORDER BY count DESC
        ");
        $stmt->execute([$user_id]);
        $lab_breakdown = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $summary = [
            "total_sessions" => $total_completed,
            "total_hours" => round(($session_stats['total_minutes'] ?? 0) / 60, 2),
            "longest_session" => $session_stats['longest_session_minutes'] ?? 0,
            "avg_session_minutes" => $session_stats['avg_session_minutes'] ?? 0,
            "remaining_sessions" => $remaining,
            "used_sessions" => $used_sessions,
            "completion_percentage" => $completion_percentage,
            "most_used_lab" => $session_stats['most_used_lab'] ?? 'N/A',
            "most_common_purpose" => $session_stats['most_common_purpose'] ?? 'N/A',
            "points" => $user_info['points'] ?? 0,
            "top_purposes" => $top_purposes,
            "recent_sessions" => $recent_sessions,
            "lab_breakdown" => $lab_breakdown
        ];
        
        echo json_encode(["success" => true, "summary" => $summary]);
        exit();
    }
    
    // Get recent sessions for display
    if ($_GET['action'] === 'get_recent_sessions') {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
        
        $stmt = $pdo->prepare("
            SELECT 
                sit_id,
                purpose,
                lab_number,
                DATE(login_time) as session_date,
                TIME_FORMAT(login_time, '%H:%i') as login_time,
                TIME_FORMAT(logout_time, '%H:%i') as logout_time,
                CONCAT(
                    FLOOR(TIMESTAMPDIFF(MINUTE, login_time, logout_time) / 60),
                    'h ',
                    MOD(TIMESTAMPDIFF(MINUTE, login_time, logout_time), 60),
                    'm'
                ) as duration,
                status
            FROM sit_ins
            WHERE student_id = ? AND status = 'COMPLETED'
            ORDER BY login_time DESC
            LIMIT ?
        ");
        $stmt->bindParam(1, $user_id, PDO::PARAM_INT);
        $stmt->bindParam(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(["success" => true, "sessions" => $sessions]);
        exit();
    }
}

echo json_encode(["success" => false, "message" => "Invalid request"]);
