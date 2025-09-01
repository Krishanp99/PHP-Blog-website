<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include('../connection/Database.php');

// Check if post ID is passed
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $post_id = $_GET['id'];

    // Fetch the post data to fill in the form
    $query = "SELECT * FROM posts WHERE id = $post_id";
    $result = mysqli_query($conn, $query);
    $post = mysqli_fetch_assoc($result);
} else {
    echo "Invalid post ID.";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
     $category =  mysqli_real_escape_string($conn, $_POST['category']);

    // Check for new image
    if (!empty($_FILES['image']['name'])) {
        $img_name = $_FILES['image']['name'];
        $img_tmp = $_FILES['image']['tmp_name'];
        $upload_dir = "../photo/";
        move_uploaded_file($img_tmp, $upload_dir . $img_name);

        // Optional: delete old image
        $old_image = "../photo/" . $post['image'];
        if (file_exists($old_image)) unlink($old_image);

        $query = "UPDATE posts SET title='$title', content='$content', status='$status', category='$category', image='$img_name' WHERE id=$post_id";
    } else {
        $query = "UPDATE posts SET title='$title', content='$content',  status='$status', category='$category' WHERE id=$post_id";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: admin_view.php?updated=success");
        exit;
    } else {
        echo "Error updating post: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Post</title>
    <style>
        body {
            font-family: Arial;
            background: #f9f9f9;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        input[type="text"], textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }

        input[type="file"] {
            margin-bottom: 20px;
        }

        button {
            padding: 10px 20px;
            background: #6c63ff;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #574fd6;
        }

        .preview {
            margin-bottom: 20px;
        }

        .preview img {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Update Post</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Title</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>

        <label>Content</label>
        <textarea name="content" rows="6" required><?php echo ($post['content']); ?></textarea>

        <label>Status</label>
        <select name="status" required>
            <option value="active" <?php if($post['status'] === 'active') echo 'selected'; ?>>Active</option>
            <option value="inactive" <?php if($post['status'] === 'inactive') echo 'selected'; ?>>Inactive</option>
        </select>

        <label>Category:</label>
         <select name="category" required>
            <option value="Life" <?php if($post['category'] === 'Life') echo 'selected'; ?> >Life</option>
            <option value="Technology" <?php if($post['category'] === 'Technology') echo 'selected'; ?>>Technology</option>
            <option value="Programming" <?php if($post['category'] === 'Programming') echo 'selected'; ?>>Programming</option>
            <option value="Business" <?php if($post['category'] === 'Business') echo 'selected'; ?>>Business</option>
            <option value="Health" <?php if($post['category'] === 'Health') echo 'selected'; ?>>Health</option>
            <option value="Culture" <?php if($post['category'] === 'Culture') echo 'selected'; ?>>Culture</option>
            <option value="History" <?php if($post['category'] === 'History') echo 'selected'; ?>>History</option>
            <option value="Education" <?php if($post['category'] === 'Education') echo 'selected'; ?>>Education</option>
            <option value="Cryptocurrency" <?php if($post['category'] === 'Cryptocurrency') echo 'selected'; ?>>Cryptocurrency</option>
            <option value="Food" <?php if($post['category'] === 'Food') echo 'selected'; ?>>Food</option>
        </select>

        <div class="preview">
            <p>Current Image:</p>
            <img src="../photo/<?php echo htmlspecialchars($post['image']); ?>" alt="Post Image">
        </div>

        <label>Change Image (optional):</label>
        <input type="file" name="image">

        <button type="submit">Update Post</button>
    </form>
</div>

<script src="./ckeditor/ckeditor/ckeditor.js"></script>


<script>
    CKEDITOR.replace('content', {
        removePlugins: 'exportpdf'
    });
</script>

</body>
</html>
