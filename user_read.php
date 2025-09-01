<?php
session_start();
include('connection/Database.php'); 

// Validate post ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid post ID.";
    exit();
}

$post_id = $_GET['id'];

// Fetch post from database
$sql = "SELECT * FROM posts WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $post_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

if (!$post) {
    echo "Post not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?></title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>
    <link rel="stylesheet" href="indexstyl.css">
    <style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: Arial, sans-serif;
  line-height: 1.6;
}
 .post-container {
    max-width: 900px;
    margin: 50px auto;
    padding: 30px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #2c3e50;
}

.post-title {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 2px;
}

.post-date {
    color: #888;
    font-size: 0.95rem;
}

.post-image img {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
    border-radius: 10px;
    margin: 30px 0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.post-content {
    
    line-height: 1.5;                /* Reduced from 1.8 */
    font-size: 1.05rem;              /* Slightly smaller */
    color: #333;
    background-color: #f9f9f9;
    padding: 20px;                   /* Reduced padding */
    border-radius: 10px;
    box-shadow: 0 0 6px rgba(0, 0, 0, 0.04);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 800px;
    word-wrap: break-word;
    
}


.back-btn {
    margin-top: 20px;
    padding: 12px 25px;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.3s ease;
}

.back-btn:hover {
    background: #2980b9;
}
.video-wrapper {
  position: relative;
  padding-bottom: 56.25%; /* 16:9 aspect ratio */
  height: 0;
  overflow: hidden;
  max-width: 100%;
  background-color: #000;
  border-radius: 10px;
}

.video-wrapper iframe,
.video-wrapper video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border: none;
}

.important-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px 20px;
}

.important-note {
  background-color: #fff4e5;
  border-left: 6px solid #ff9800;
  padding: 20px 30px;
  border-radius: 10px;
  font-size: 1rem;
  color: #4a3c1a;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
  max-width: 600px;
  text-align: center;
}

.highlight-word {
  background-color: #ffd180;
  padding: 2px 6px;
  border-radius: 4px;
  font-weight: 600;
  color: #5c3a00;
}
.logo{
    width: 7%;
   
}
header {

  padding: 5px 40px 2px 40px;
 
}
.footer_logo{
    width: 160px;
}

@media (max-width: 768px) {

  /* ============ NAVBAR ============ */
.logo{
    width: 9.3%;
   
}
header {

  padding: 5px 40px 2px 40px;
 
}
 .menu-icon {
    display: block;
    font-size: 28px;
    cursor: pointer;
    color: white;
  }

  .nav-links {
    display: none;
    flex-direction: column;
    background-color: #333;
    width: 100%;
    position: absolute;
    top: 60px;
    left: 0;
    padding: 10px 0;
    z-index: 1000;
  }

  .nav-links.active {
    display: flex;
  }

  .nav-links a,
  .nav-links button,
  .nav-links input {
    margin: 10px 20px;
  }
  .input-1 {
    display: none;
  } 
  #loginBtn, #signup{
    border: none;
    font-size: 18px;
  } 
   /* section 2 */
    .post-container {
    margin: 20px 15px;
    padding: 35px;
    }

  /* footer section */

  .footer-container {
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 20px;
    gap: 30px;
  }

  .footer-about,
  .footer-categories,
  .footer-newsletter {
    width: 100%;
    max-width: 500px;
  }

  .footer-categories .category-columns {
    flex-direction: column;
    
  }

  .footer-newsletter input[type="text"],
  .footer-newsletter input[type="email"] {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    box-sizing: border-box;
  }

  .footer-newsletter button {
    padding: 10px 20px;
    background-color: #007bff;
    border: none;
    color: white;
    cursor: pointer;
    border-radius: 5px;
  }

  .footer-bottom {
    text-align: center;
    padding: 15px 0;
    font-size: 14px;
  }
    #loginBtn{
    display: none;
  }
  #signup{
     display: none;
  }
}
@media (max-width: 360px) {

   .logo{
    width: 23%;
   
}

.post-container {
    
    margin: 35px auto;
    padding: 18px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #2c3e50;
}

.post-title {
    font-size: 1.2rem;
    font-weight: bold;
    margin-bottom: 2px;
}

.post-date {
    color: #888;
    font-size: 0.75rem;
}

.post-image img {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
    border-radius: 10px;
    margin: 30px 0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}
.post-content {
    
    line-height: 1.5;                /* Reduced from 1.8 */
    font-size: 0.85rem;              /* Slightly smaller */
    color: #333;
    background-color: #f9f9f9;
    padding: 13px;                   /* Reduced padding */
    border-radius: 10px;
    box-shadow: 0 0 6px rgba(0, 0, 0, 0.04);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 800px;
    word-wrap: break-word;
    
}
.back-btn {
    margin-top: 20px;
    padding: 7px 14px;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 0.7rem;
    cursor: pointer;
    transition: background 0.3s ease;
}
.video-wrapper {
    border-radius: 8px;
    margin: 5px 0;
  }
  #loginBtn{
    display: none;
  }
  #signup{
     display: none;
  }
}
    </style>
</head>
<body>

<!-- section 1 -->
<header>
        <img src="logo_poto/logo_2.png" class="logo" alt="logo image">
        <div class="menu-icon" onclick="toggleMenu()">☰</div>
        <nav class="nav-links" id="navLinks">
            
             <a href="index.php">Home</a>
            <a href="about.html">About us</a>
           
        </nav>
    </header>

    <!-- section 2 -->
     
<div class="post-container">
    <div class="post-image">
        <img src="photo/<?php echo htmlspecialchars($post['image']); ?>" alt="Post Image">
    </div>

    <div class="post-header">
        <h1 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h1>
        <p class="post-date">published on: <?php echo htmlspecialchars($post['date']); ?></p>
    </div>

    <div class="post-content">
       <?php echo $post['content']; ?>
    </div>

    <div class="post-footer">
        <a href="index.php"><button class="back-btn">← Back to Homepage</button></a>
        
    </div>
</div>

<div class="important-wrapper">
  <div class="important-note">
    <strong>Important:</strong> If you want to read all the blog posts, go to the <span class="highlight-word">Home page </span>, please <span class="highlight-word">sign up</span> and <span class="highlight-word">login</span>.
  </div>
</div>


    <!-- Footer section eka  -->

        <footer class="footer">
        <div class="footer-container">
            <!-- Left Section - Company Info -->
            <div class="footer-about">
                  <img src="logo_poto/logo_2.png" class="footer_logo" alt="footer_image">
                <p>Read interesting, fun, educational <br>and more in various categories</p>
              
            </div>

            <!-- Middle Section - Categories -->
            <div class="footer-categories">
                <h3>Categories</h3>
                <div class="category-columns">
                    <ul>
                    <li> Technology</li>
                     <li>Programming</li>
                     <li>Business</li>
                     <li>Life</li>
                     <li>Health</li>
                     <li>Culture</li>
                    </ul>

                    <ul>
                    <li>History</li>
                    <li>Education</li>
                    <li>Cryptocurrency</li>
                    <li>Food</li>
                        
                    </ul>
                </div>
            </div>

            <!-- Right Section - Newsletter -->
            <div class="footer-newsletter">
                <h3>Newsletter</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>

                 <form method="POST" >
  <input type="email" name="email" placeholder="Email address" required>
  <button type="submit">Subscribe →</button>
</form>
                       
<?php if (isset($_GET['subscribed'])): ?>
    <script>
        <?php if ($_GET['subscribed'] === '1'): ?>
            alert('You have been subscribed!');
        <?php elseif ($_GET['subscribed'] === 'invalid'): ?>
            alert('Invalid email address.');
        <?php endif; ?>
    </script>
<?php endif; ?>

<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Redirect with an error flag
        header('Location: index.php?subscribed=invalid');
        exit;
    }

    // Check if already subscribed
    $stmt = $conn->prepare("SELECT id FROM subscribers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
        $stmt->bind_param("s", $email);
        $stmt->execute();
    }

}
?>

            </div>
        </div>

        <!-- Bottom Section - Social Media -->
        <div class="footer-bottom">
            <p>Copyright ©2025 | All Right Reserved</p>
          
        </div>
    </footer>
    <script>
        function toggleMenu() {
        document.getElementById("navLinks").classList.toggle("active");
         }
    </script>
</body>
</html>
