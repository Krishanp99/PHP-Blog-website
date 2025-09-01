<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Include DB connection
include('../connection/Database.php');

// Check if 'id' is set in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $post_id = $_GET['id'];

    // Fetch the post from database
    $query = "SELECT * FROM posts WHERE id = $post_id"; 
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $post = mysqli_fetch_assoc($result);
    } else {
        echo "<p style='color:red; text-align:center;'>Post not found.</p>";
        exit;
    }
} else {
    echo "<p style='color:red; text-align:center;'>Invalid Post ID.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($post['title']); ?></title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f0f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border-radius: 12px;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .post-meta {
            color: #888;
            margin-bottom: 20px;
        }

        .post-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .post-content {
            font-size: 18px;
            line-height: 1.6;
            color: #333;
        }

        .post-content img {
            max-width: 100%;
            border-radius: 8px;
        }

        .back-btn {
            display: block;
            width: fit-content;
            margin: 30px auto 0;
            padding: 10px 20px;
            background-color: #6c63ff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .back-btn:hover {
            background-color: #574fd6;
        }
    </style>
</head>
<body>

<div class="container">
    <img src="../photo/<?php echo htmlspecialchars($post['image']); ?>" class="post-image" alt="Post Image">

    <h1><?php echo htmlspecialchars($post['title']); ?></h1>
    <div class="post-meta">
        Published on: <?php echo htmlspecialchars($post['date']); ?>
    </div>
    <div class="post-content">
        <?php echo $post['content']; ?>
    </div>
    <a href="admin_view.php" class="back-btn">← Back to Posts</a>
</div>

</body>
</html>
