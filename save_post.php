<?php
session_start();
header('Content-Type: application/json');
require 'connection/Database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id'] ?? 0);
$action = $_POST['action'] ?? ''; // <-- grab action from JS

if (!$post_id || !in_array($action, ['save', 'unsave'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

if ($action === 'save') {
    $save = $conn->prepare("INSERT INTO saved_post (user_id, post_id) VALUES (?, ?)");
    $save->bind_param("ii", $user_id, $post_id);
    if ($save->execute()) {
        echo json_encode(['success' => true, 'action' => 'saved']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database insert failed']);
    }
} elseif ($action === 'unsave') {
    $delete = $conn->prepare("DELETE FROM saved_post WHERE user_id = ? AND post_id = ?");
    $delete->bind_param("ii", $user_id, $post_id);
    if ($delete->execute()) {
        echo json_encode(['success' => true, 'action' => 'unsaved']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database delete failed']);
    }
}
exit;
