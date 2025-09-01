<?php
session_start();
include("connection/Database.php");

ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_name'])) {
    echo json_encode(['success' => false, 'message' => 'You must log in to comment']);
    exit;
}

// Sanitize and validate inputs
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$comment = trim($_POST['comment'] ?? '');
$post_id = intval($_POST['post_id'] ?? 0);
$parent_id = isset($_POST['parent_id']) && $_POST['parent_id'] !== '' ? intval($_POST['parent_id']) : null;

if ($post_id <= 0 || $comment === '') {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$comment = htmlspecialchars($comment, ENT_QUOTES);
$date = date('Y-m-d H:i:s');

// Prepare SQL with optional parent_id
$sql = "INSERT INTO comments (post_id, user_id, user_name, comment, date, parent_id)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param("iisssi", $post_id, $user_id, $user_name, $comment, $date, $parent_id);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'comment' => $comment,
        'user_name' => $user_name,
        'date' => $date,
        'comment_id' => $stmt->insert_id,
        'parent_id' => $parent_id
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'DB Error: ' . $stmt->error]);
}
?>
