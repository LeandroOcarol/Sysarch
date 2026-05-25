<?php
session_start();
header('Content-Type: application/json');

require_once "dbh.inc.php";

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['action'])) {
    
    if ($_GET['action'] === 'get_leaderboard') {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;
        
        $query = "
            SELECT 
                s.id,
                s.id_number,
                CONCAT(s.first_name, ' ', s.last_name) as name,
                s.course,
                s.course_level,
                s.profile_image,
                COUNT(DISTINCT si.sit_id) as total_sessions,
                COUNT(DISTINCT DATE(si.login_time)) as unique_dates,
                SUM(TIMESTAMPDIFF(MINUTE, si.login_time, si.logout_time)) as total_minutes,
                ROUND(SUM(TIMESTAMPDIFF(MINUTE, si.login_time, si.logout_time)) / 60, 2) as total_hours,
                s.points as total_points,
                -- Scoring Algorithm:
                -- 50% unique dates, 30% total hours, 20% total sessions
                ROUND(
                    (COUNT(DISTINCT DATE(si.login_time)) / NULLIF(
                        (SELECT COUNT(DISTINCT DATE(si2.login_time)) FROM sit_ins si2), 0
                    ) * 50) +
                    (SUM(TIMESTAMPDIFF(MINUTE, si.login_time, si.logout_time)) / 60 / NULLIF(
                        (SELECT SUM(TIMESTAMPDIFF(MINUTE, si3.login_time, si3.logout_time)) / 60 FROM sit_ins si3), 0
                    ) * 30) +
                    (COUNT(DISTINCT si.sit_id) / NULLIF(
                        (SELECT COUNT(DISTINCT si4.sit_id) FROM sit_ins si4), 0
                    ) * 20),
                    2
                ) as composite_score
            FROM students s
            LEFT JOIN sit_ins si ON s.id = si.student_id AND si.status = 'COMPLETED'
            GROUP BY s.id
            HAVING total_sessions > 0
            ORDER BY composite_score DESC, total_hours DESC
            LIMIT ?
        ";
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $leaderboard = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Add ranking
        foreach ($leaderboard as &$entry) {
            $entry['rank'] = array_search($entry, $leaderboard, true) + 1;
        }
        
        echo json_encode(["success" => true, "leaderboard" => $leaderboard]);
        exit();
    }
    
    if ($_GET['action'] === 'get_student_stats' && isset($_GET['student_id'])) {
        $student_id = (int)$_GET['student_id'];
        
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(DISTINCT si.sit_id) as total_sessions,
                COUNT(DISTINCT DATE(si.login_time)) as unique_dates,
                MIN(si.login_time) as first_sitin,
                MAX(si.login_time) as last_sitin,
                SUM(TIMESTAMPDIFF(MINUTE, si.login_time, si.logout_time)) as total_minutes,
                MAX(TIMESTAMPDIFF(MINUTE, si.login_time, si.logout_time)) as longest_session,
                ROUND(AVG(TIMESTAMPDIFF(MINUTE, si.login_time, si.logout_time)), 2) as avg_session_minutes,
                GROUP_CONCAT(DISTINCT si.purpose SEPARATOR ', ') as purposes
            FROM sit_ins si
            WHERE si.student_id = ? AND si.status = 'COMPLETED'
        ");
        $stmt->execute([$student_id]);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get remaining sessions and points
        $stmt = $pdo->prepare("SELECT remaining_sessions, points FROM students WHERE id = ?");
        $stmt->execute([$student_id]);
        $user_info = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $combined = array_merge($stats, $user_info);
        
        echo json_encode(["success" => true, "stats" => $combined]);
        exit();
    }
    
    if ($_GET['action'] === 'get_purpose_distribution') {
        $stmt = $pdo->query("
            SELECT 
                purpose,
                COUNT(*) as count,
                ROUND(COUNT(*) * 100 / (SELECT COUNT(*) FROM sit_ins), 2) as percentage
            FROM sit_ins
            WHERE status = 'COMPLETED'
            GROUP BY purpose
            ORDER BY count DESC
            LIMIT 5
        ");
        $purposes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(["success" => true, "purposes" => $purposes]);
        exit();
    }
    
    if ($_GET['action'] === 'get_lab_distribution') {
        $stmt = $pdo->query("
            SELECT 
                lab_number,
                COUNT(*) as count,
                ROUND(COUNT(*) * 100 / (SELECT COUNT(*) FROM sit_ins), 2) as percentage
            FROM sit_ins
            WHERE status = 'COMPLETED'
            GROUP BY lab_number
            ORDER BY count DESC
        ");
        $labs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(["success" => true, "labs" => $labs]);
        exit();
    }
}

echo json_encode(["success" => false, "message" => "Invalid request"]);
