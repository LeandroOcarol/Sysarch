<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "message" => "Not authenticated"]);
    exit();
}

require_once "dbh.inc.php";

// GET: Fetch feedback for a sit-in
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['action'])) {
    
    if ($_GET['action'] === 'get_feedback' && isset($_GET['sit_in_id'])) {
        $sit_in_id = (int)$_GET['sit_in_id'];
        
        $stmt = $pdo->prepare("
            SELECT f.*, s.first_name, s.last_name FROM feedback f
            JOIN students s ON f.user_id = s.id
            WHERE f.sit_in_id = ?
        ");
        $stmt->execute([$sit_in_id]);
        $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(["success" => true, "feedbacks" => $feedbacks]);
        exit();
    }
    
    if ($_GET['action'] === 'get_feedback_stats') {
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_feedback,
                AVG(rating) as avg_rating,
                SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star,
                SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star,
                SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star,
                SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star,
                SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star
            FROM feedback
        ");
        $stmt->execute();
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode(["success" => true, "stats" => $stats]);
        exit();
    }
}

// POST: Submit feedback
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'])) {
    
    if ($_POST['action'] === 'submit_feedback') {
        try {
            $sit_in_id = (int)$_POST['sit_in_id'];
            $rating = (int)$_POST['rating'];
            $message = trim($_POST['message'] ?? '');
            $user_id = $_SESSION["id"];
            
            // Validate rating
            if ($rating < 1 || $rating > 5) {
                echo json_encode(["success" => false, "message" => "Invalid rating"]);
                exit();
            }
            
            // Check if sit-in exists and belongs to user
            $stmt = $pdo->prepare("SELECT sit_id FROM sit_ins WHERE sit_id = ? AND student_id = ? AND status = 'COMPLETED'");
            $stmt->execute([$sit_in_id, $user_id]);
            if ($stmt->rowCount() === 0) {
                echo json_encode(["success" => false, "message" => "Sit-in not found or not completed"]);
                exit();
            }
            
            // Check if feedback already exists
            $stmt = $pdo->prepare("SELECT id FROM feedback WHERE sit_in_id = ? AND user_id = ?");
            $stmt->execute([$sit_in_id, $user_id]);
            if ($stmt->rowCount() > 0) {
                echo json_encode(["success" => false, "message" => "Feedback already submitted"]);
                exit();
            }
            
            // Insert feedback
            $stmt = $pdo->prepare("
                INSERT INTO feedback (sit_in_id, user_id, rating, message)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$sit_in_id, $user_id, $rating, $message]);
            
            echo json_encode(["success" => true, "message" => "Feedback submitted successfully"]);
            exit();
        } catch (Exception $e) {
            error_log('Feedback submission error: ' . $e->getMessage());
            // Return error message for debugging (remove in production)
            echo json_encode(["success" => false, "message" => "Unable to submit feedback. Please try again.", "error" => $e->getMessage()]);
            exit();
        }
    }
}

echo json_encode(["success" => false, "message" => "Invalid request"]);
