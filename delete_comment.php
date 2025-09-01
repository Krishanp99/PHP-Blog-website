<?php
include 'connection/Database.php';
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

// Validate POST data
$comment_id = $_POST['comment_id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$comment_id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid comment ID']);
    exit;
}

// Prepare and execute delete query
$stmt = $conn->prepare("DELETE FROM comments WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $comment_id, $user_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Delete failed']);
}
?>
