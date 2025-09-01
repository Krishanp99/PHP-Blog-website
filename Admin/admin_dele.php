<?php

include("../connection/Database.php");
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}



if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $query = "SELECT image FROM posts WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $imageFile = $row['image'];
        $imagePath = "../photo/" . $imageFile;

        // Debugging
        echo "Image File: $imageFile<br>";
        echo "Full Path: $imagePath<br>";
        echo "File Exists: " . (file_exists($imagePath) ? 'Yes' : 'No') . "<br>";

        if (!empty($imageFile) && file_exists($imagePath)) {
            if (unlink($imagePath)) {
                echo "Image deleted successfully.<br>";
            } else {
                echo "Image could not be deleted.<br>";
            }
        } else {
            echo "No image found to delete or file does not exist.<br>";
        }

        $sql = "DELETE FROM posts WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            echo "Post deleted successfully.<br>";
            header("Location: admin_view.php?msg=deleted");
            exit();
        } else {
            echo "Error deleting post: " . mysqli_error($conn);
        }
    } else {
        echo "Post not found.";
    }
} else {
    echo "No post ID provided.";
}
?>
