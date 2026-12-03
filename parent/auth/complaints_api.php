<?php

header('Content-Type: application/json');
require '../../connections/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'guardian') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized Access.']);
    exit;
}

$action = $_GET['action'] ?? '';
$guardian_id = $_SESSION['user_id'];
$guardian_name = $_SESSION['first_name'] . ' ' . $_SESSION['surname']; // or just first_name

if ($action === 'submit') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($subject) || empty($message)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO complaints (guardian_id, guardian_name, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$guardian_id, $guardian_name, $subject, $message]);

        // Optional: Send a notification to admin
        $admin_msg = "New complaint received from $guardian_name: $subject";
        $conn->prepare("INSERT INTO broadcast (recipient, subject, message, user_id, username) VALUES ('admin', 'New Complaint Logged', ?, 1, 'admin')")
             ->execute([$admin_msg]);

        echo json_encode(['status' => 'success', 'message' => 'Complaint submitted successfully.']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to submit complaint.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
}
