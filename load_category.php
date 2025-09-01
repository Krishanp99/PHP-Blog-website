<?php
session_start();
include 'connection/Database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();  
} 

$category = isset($_POST['category']) ? trim($_POST['category']) : '';
$all = $_POST['all'] ?? '0';

// Adjust LIMIT logic
$limitClause = ($all == '1') ? '' : 'LIMIT 10';

// Use prepared statement correctly
$sql = "SELECT * FROM posts WHERE category = ? ORDER BY id DESC $limitClause";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $posts = [];
    while ($row = $result->fetch_assoc()) {
        $post_id = $row['id'];

        // Count likes
        $like_sql = "SELECT COUNT(*) AS like_count FROM likes WHERE post_id = ?";
        $like_stmt = $conn->prepare($like_sql);
        $like_stmt->bind_param("i", $post_id);
        $like_stmt->execute();
        $like_result = $like_stmt->get_result();
        $row['like_count'] = $like_result->fetch_assoc()['like_count'];

        // Count comments
        $comment_sql = "SELECT COUNT(*) AS comment_count FROM comments WHERE post_id = ?";
        $comment_stmt = $conn->prepare($comment_sql);
        $comment_stmt->bind_param("i", $post_id);
        $comment_stmt->execute();
        $comment_result = $comment_stmt->get_result();
        $row['comment_count'] = $comment_result->fetch_assoc()['comment_count'];

        $posts[] = $row;
    }

    $featured = $posts[0];
    $others = array_slice($posts, 1);
    ?>

    <!-- Featured -->
    <div class="category-left">
        <img src="photo/<?php echo htmlspecialchars($featured['image']); ?>" class="featured-img" alt="image">
        <span class="cat-tag"><?php echo htmlspecialchars($featured['category']); ?></span>
        <h2><?php echo htmlspecialchars($featured['title']); ?></h2>
        <p><?php echo substr(strip_tags($featured['content']), 0, 120) . '...'; ?></p>
        <span class="meta">Published on : <?php echo $featured['date']; ?></span>
        <a href="user_afterread.php?id=<?php echo $featured['id']; ?>" class="read-more-btn">Continue Reading</a>
    </div>

    <!-- Side Posts -->
    <div class="category-right">
        <?php foreach ($others as $post): ?>
            <div class="side-post">
                <img src="photo/<?php echo htmlspecialchars($post['image']); ?>" class="side-thumb" alt="thumb">
                <div class="side-info">
                    <a href="user_afterread.php?id=<?php echo $post['id']; ?>" class="side-title"><?php echo htmlspecialchars($post['title']); ?></a>
                    <span class="side-date">Published on : <?php echo $post['date']; ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php
} else {
    echo "<p>No posts found in this category.</p>";
}
?>
