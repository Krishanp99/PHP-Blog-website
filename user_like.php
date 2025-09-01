<?php
session_start();
include("connection/Database.php");


if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$post_id = intval($_POST['post_id'] ?? 0);

if ($post_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid post']);
    exit;
}

// Check if already liked
$sql = "SELECT * FROM likes WHERE user_id = ? AND post_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $post_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Unlike
    $conn->query("DELETE FROM likes WHERE user_id = $user_id AND post_id = $post_id");
    $liked = false;
} else {
    // Like
    $conn->query("INSERT INTO likes (user_id, post_id) VALUES ($user_id, $post_id)");
    $liked = true;
}

// Count total likes
$count = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE post_id = $post_id")->fetch_assoc()['total'];

echo json_encode(['success' => true, 'likeCount' => $count, 'liked' => $liked]);
