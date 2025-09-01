<?php
include 'connection/Database.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$comment_id = $_POST['comment_id'] ?? '';
$new_comment = trim($_POST['comment'] ?? '');

if (!$comment_id || !$new_comment) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid input']);
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("UPDATE comments SET comment = ? WHERE id = ? AND user_id = ?");
if ($stmt->execute([$new_comment, $comment_id, $user_id])) {
    echo json_encode(['status' => 'success', 'comment' => htmlspecialchars($new_comment)]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Update failed']);
}


$id = $_POST['id'];
$comment = $_POST['comment'];
$user_id = $_SESSION['user_id'];
$edited_at = date("Y-m-d H:i:s");

$stmt = $conn->prepare("UPDATE comments SET comment = ?, edited_at = ? WHERE id = ? AND user_id = ?");
$stmt->bind_param("ssii", $comment, $edited_at, $id, $user_id);
$stmt->execute();
