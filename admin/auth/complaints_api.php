<?php
header('Content-Type: application/json');
require '../../connections/db.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'super'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized Access.']);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'resolve') {
    $complaint_id = intval($_POST['complaint_id'] ?? 0);
    $admin_reply = trim($_POST['admin_reply'] ?? '');

    if ($complaint_id === 0 || empty($admin_reply)) {
        echo json_encode(['status' => 'error', 'message' => 'Please provide a reply.']);
        exit;
    }

    try {
        // Fetch the complaint first to get the guardian
        $stmt = $conn->prepare("SELECT * FROM complaints WHERE id = ?");
        $stmt->execute([$complaint_id]);
        $complaint = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$complaint) {
            echo json_encode(['status' => 'error', 'message' => 'Complaint not found.']);
            exit;
        }

        // Update the complaint
        $update = $conn->prepare("UPDATE complaints SET status = 'resolved', admin_reply = ? WHERE id = ?");
        $update->execute([$admin_reply, $complaint_id]);

        // Fetch the user_id (username) of the guardian for the notification
        $g_stmt = $conn->prepare("SELECT id, user_id FROM users WHERE id = ?");
        $g_stmt->execute([$complaint->guardian_id]);
        $guardian = $g_stmt->fetch(PDO::FETCH_OBJ);

        if ($guardian) {
            $msg = "Your complaint regarding '{$complaint->subject}' has been resolved. Reply: {$admin_reply}";
            $conn->prepare("INSERT INTO broadcast (recipient, subject, message, user_id, username) VALUES (?, 'Complaint Resolved', ?, ?, ?)")
                 ->execute([$guardian->user_id, $msg, $guardian->id, $guardian->user_id]);
        }

        echo json_encode(['status' => 'success', 'message' => 'Complaint resolved successfully.']);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo json_encode(['status' => 'error', 'message' => 'Failed to resolve complaint.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
}
