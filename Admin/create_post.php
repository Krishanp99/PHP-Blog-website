<?php
$conn = new mysqli("localhost", "root", "", "tinkbloge");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
} 

// Handle post submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin_id = $_SESSION['admin_id'] ;  // set this during admin login
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $status = $_POST['status'];
    $date = date('Y-m-d');

    // Handle image upload
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($image_tmp, "../photo/$image");



    // Insert query
    $stmt = $conn->prepare("INSERT INTO posts (admin_id, title, content, category, image, date, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $admin_id, $title, $content, $category, $image, $date, $status);

    if ($stmt->execute()) {
        echo "<p style='color:green; text-align:center;'>Post added successfully!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error adding post.</p>";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>
   
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }

        /* Header Styling */
        header {
            background-color: #ffffff;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #4b35ef;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        nav a {
            text-decoration: none;
            color: #444;
            font-weight: 500;
        }

        .input-1 {
            padding: 5px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .login {
            background-color: #4b35ef;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Form Container */
        .post-form-container {
            max-width: 600px;
            background: white;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .post-form-container h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        .post-form-container form {
            display: flex;
            flex-direction: column;
        }

        .post-form-container label {
            font-weight: 500;
            margin-bottom: 5px;
            color: #555;
        }

        .post-form-container input[type="text"],
        .post-form-container textarea,
        .post-form-container select,
        .post-form-container input[type="file"] {
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .post-form-container textarea {
            resize: vertical;
        }

        .post-form-container input[type="submit"] {
            background-color: #4b35ef;
            color: white;
            font-weight: bold;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .post-form-container input[type="submit"]:hover {
            background-color: #3724c9;
        }

        /* Footer Section */
        .footer {
            background-color: #111;
            color: white;
            padding: 40px 20px 20px;
        }

        .footer-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            max-width: 1200px;
            margin: auto;
        }

        .footer-about,
        .footer-categories,
        .footer-newsletter {
            flex: 1;
            min-width: 250px;
            margin: 10px;
        }

        .footer-about h2,
        .footer-categories h3,
        .footer-newsletter h3 {
            margin-bottom: 15px;
        }

        .footer-categories ul {
            list-style: none;
            padding: 0;
        }

        .footer-categories ul li {
            margin-bottom: 10px;
        }

        .footer-categories .anchor {
            color: #ccc;
            text-decoration: none;
        }

        .footer-newsletter input[type="text"],
        .footer-newsletter input[type="email"] {
            padding: 10px;
            width: 100%;
            margin-bottom: 10px;
            border: none;
            border-radius: 5px;
        }

        .footer-newsletter button {
            background: #4b35ef;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #aaa;
        }

        .blog-content h2 {
    font-size: 24px;
    margin-top: 20px;
    border-bottom: 2px solid #eee;
    padding-bottom: 5px;
    color: #333;
}
.blog-content ul {
    margin: 10px 0;
    padding-left: 20px;
    list-style-type: disc;
}
.blog-content li {
    margin-bottom: 8px;
}
.blog-content strong {
    font-weight: bold;
    color: #222;
}
.blog-content p {
    line-height: 1.6;
    margin-bottom: 15px;
}

    </style>
</head>
<body>

<!-- Header -->
<header>
    <div class="logo">THINKFLOW</div>
    <nav>
        <a href="admin_view.php">Blog</a>
        <a href="#">Category</a>
        <input class="input-1" type="text" placeholder="Search">
        <a href="admin_login.php"><button class="login">Logout</button></a>
    </nav>
</header>


<!-- Form Section -->
<div class="post-form-container">
    <h2>Add New Blog Post</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" required>

        <label for="content">Content:</label>
        <textarea name="content" id="content" rows="10"></textarea>

        <label>Category:</label>
        <select name="category" required>
            <option value="Life">Life</option>
            <option value="Technology">Technology</option>
            <option value="Programming">Programming</option>
            <option value="Business">Business</option>
            <option value="Health">Health</option>
            <option value="Culture">Culture</option>
            <option value="History">History</option>
            <option value="Education">Education</option>
            <option value="Cryptocurrency">Cryptocurrency</option>
            <option value="Food">Food</option>
        </select>

        <label>Image:</label>
        <input type="file" name="image" accept="image/*" required>

        <label>Status:</label>
        <select name="status" required>
            <option value="published">Published</option>
            <option value="draft">Draft</option>
        </select>

        <input type="submit" value="Add Post">
    </form>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-about">
            <h2><span class="logo">THINKFLOW</span></h2>
            <p>Lorem, ipsum dolor sit amet consectetur adipiscing elit...</p>
        </div>

        <div class="footer-categories">
            <h3>Categories</h3>
            <div class="category-columns">
                <ul>
                    <li><a class="anchor" href="#">Technology</a></li>
                    <li><a class="anchor" href="#">Programming</a></li>
                    <li><a class="anchor" href="#">Business</a></li>
                    <li><a class="anchor" href="#">Life</a></li>
                    <li><a class="anchor" href="#">Health</a></li>
                    <li><a class="anchor" href="#">Culture</a></li>
                </ul>
                <ul>
                    <li><a class="anchor" href="#">History</a></li>
                    <li><a class="anchor" href="#">Education</a></li>
                    <li><a class="anchor" href="#">Cryptocurrency</a></li>
                    <li><a class="anchor" href="#">Food</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-newsletter">
            <h3>Newsletter</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>
            <input type="text" placeholder="Your name">
            <input type="email" placeholder="Email address">
            <button>Subscribe →</button>
        </div>
    </div>

    <div class="footer-bottom">
        <p>Copyright ©2025 | All Right Reserved</p>
    </div>
</footer>
<script src="./ckeditor/ckeditor/ckeditor.js"></script>


<script>
    CKEDITOR.replace('content', {
        removePlugins: 'exportpdf'
    });

    
</script>

</body>
</html>
