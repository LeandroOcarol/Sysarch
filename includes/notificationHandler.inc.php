<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "message" => "Not authenticated"]);
    exit();
}

require_once "dbh.inc.php";

$user_id = $_SESSION["id"];

// GET: Fetch notifications
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['action'])) {
    
    if ($_GET['action'] === 'get_notifications') {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 15;
        
        $stmt = $pdo->prepare("
            SELECT * FROM notifications
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $stmt->bindParam(1, $user_id, PDO::PARAM_INT);
        $stmt->bindParam(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(["success" => true, "notifications" => $notifications]);
        exit();
    }
    
    if ($_GET['action'] === 'get_unread_count') {
        $stmt = $pdo->prepare("SELECT COUNT(*) as unread FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode(["success" => true, "unread_count" => $result['unread']]);
        exit();
    }
}

// POST: Create notification
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['action'])) {
    
    if ($_POST['action'] === 'create_notification') {
        $target_user = (int)$_POST['user_id'];
        $type = trim($_POST['type']);
        $message = trim($_POST['message']);
        $icon = isset($_POST['icon']) ? trim($_POST['icon']) : '📢';
        
        $stmt = $pdo->prepare("
            INSERT INTO notifications (user_id, type, message, icon)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$target_user, $type, $message, $icon]);
        
        echo json_encode(["success" => true, "message" => "Notification created"]);
        exit();
    }
    
    if ($_POST['action'] === 'mark_as_read') {
        $notification_id = (int)$_POST['notification_id'];
        
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1, last_viewed = NOW() WHERE id = ? AND user_id = ?");
        $stmt->execute([$notification_id, $user_id]);
        
        echo json_encode(["success" => true]);
        exit();
    }
    
    if ($_POST['action'] === 'mark_all_read') {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1, last_viewed = NOW() WHERE user_id = ?");
        $stmt->execute([$user_id]);
        
        echo json_encode(["success" => true]);
        exit();
    }
    
    if ($_POST['action'] === 'delete_notification') {
        $notification_id = (int)$_POST['notification_id'];
        
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
        $stmt->execute([$notification_id, $user_id]);
        
        echo json_encode(["success" => true]);
        exit();
    }
}

echo json_encode(["success" => false, "message" => "Invalid request"]);
