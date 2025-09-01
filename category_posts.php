<?php
session_start();
include 'connection/Database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}  

$category = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

if (empty($category)) {
    echo "<p>No category selected.</p>";
    exit;
}

$sql = "SELECT * FROM posts WHERE category='$category' ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
     <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($category); ?> Posts</title>
     <link rel="stylesheet" href="indexstyl.css">
    <style>
        
 * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Rubik", sans-serif;

}


.card-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 24px;
    max-width: 1300px;
    margin: 0 auto;
}

.card {
  min-width: 300px;
  max-width: 300px;
  background: #fff;
  border-radius: 15px;
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
  overflow: hidden;
  flex-shrink: 0;
}

.card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
}

.card-content {
  padding: 15px;
}
.date {
  font-size: 13px;
  color: #888;
  margin-bottom: 8px;
}
.title {
  font-size: 17px;
  font-weight: 600;
  color: #222;
  margin-bottom: 8px;
  line-height: 1.3;
  height: 44px; /* 2 lines max */
  overflow: hidden;
  text-overflow: ellipsis;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}
.description {
  font-size: 14px;
  color: #555;
  line-height: 1.5;
  height: 60px; /* Limit height for 3 lines */
  overflow: hidden;
  text-overflow: ellipsis;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  margin-bottom: 15px;
}

.card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.read-more {
    background: #007bff;
    color: white;
    border: none;
    padding: 8px 16px;
    font-size: 14px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.read-more:hover {
    background: #0056b3;
}

.icons {
    display: flex;
    gap: 12px;
    font-size: 14px;
    color: #555;
}

.like-icon,
.comment-icon {
    display: flex;
    align-items: center;
    gap: 4px;
}
.h2{

    margin: 30px 300px 20px 125px;
}
.search-button {
    padding: 8px 16px;
    background-color: #0077cc;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.search-button:hover {
    background-color: #005fa3;
}

.search-button:active {
    background-color: #004c85;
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
  
  #loginBtn, #signup{
    border: none;
    font-size: 18px;
  } 
   /* section 2 */
   .section2{
    margin: 40px 50px;
  }
  .sec2-content {
    display: flex;
    flex-direction: column-reverse; /* puts image on top, text below */
    align-items: center;
    text-align: center;
    gap: 20px;
    padding: 20px;
  }

  .sec2image img {
    width: 100%;
    max-width: 350px;
    height: auto;
  }

  .sec2-text h1 {
    font-size: 24px;
    line-height: 1.4;
  }

  .sec2-text p {
    font-size: 16px;
    margin-top: 10px;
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

   /* section 3 */
   /* Main Layout */
.category-layout {
    margin: 1em 6em ;
    display: flex;
    gap: 40px;
}

/* Left: Featured Post */
.category-left {
    background:rgb(246, 244, 244);
    border-radius: 16px;
    padding: 16px;
    box-shadow: 0 4px 12px rgba(124, 124, 124, 0.08);
    max-width: 100%;
    width: 50%;
    display: flex;
    flex-direction: column;
    gap: 10px;
    font-family: 'Segoe UI', sans-serif;
}
.category-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
        padding: 10px;
    }

    .category-bar span,
    .category-bar a {
        font-size: 14px;
        padding: 6px 10px;
    }

.side-thumb {
    width: 100%;
   
    object-fit: cover;
    border-radius: 5px;
}

.side-title {
    font-size: 13px;
    font-weight: bold;
    color: #222;
    text-decoration: none;
}
.side-date {
    font-size: 10px;
    color: #777;
}
}
 @media (max-width: 360px) {

   .logo{
    width: 23%;
   
}

 .h2{
    margin: 20px 80px 20px 50px;
    font-size: 18px;
}
.input-1{
  padding: 7px 9px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 11px;
  outline: none;
  transition: 0.3s;
  }
  .search-button{
     font-size: 11px;
     padding: 7px 9px;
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
            
            <a href="view.php">Home</a>
            <a href="user_profile.php">My Profile</a>
            
            <form action="search.php" method="GET" class="search-form">
    <input class="input-1" type="text" name="q" placeholder="Search blog posts..." required>
    <button type="submit" class="search-button">Search</button>
       </form>
       
          <a href="index.php"><button  class="logout">Login Out</button></a>
    </header>

    <!-- section 2 -->

<h2 class="h2">All Posts in "<?php echo htmlspecialchars($category); ?>"</h2>

<div class="card-container">
<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $post_id = $row['id'];

        // Count likes
        $like_sql = "SELECT COUNT(*) AS like_count FROM likes WHERE post_id = $post_id";
        $like_result = mysqli_query($conn, $like_sql);
        $like_row = mysqli_fetch_assoc($like_result);
        $like_count = $like_row['like_count'];

        // Count comments
        $comment_sql = "SELECT COUNT(*) AS comment_count FROM comments WHERE post_id = $post_id";
        $comment_result = mysqli_query($conn, $comment_sql);
        $comment_row = mysqli_fetch_assoc($comment_result);
        $comment_count = $comment_row['comment_count'];
        ?>
        
        <div class="card">
    <img src="photo/<?php echo htmlspecialchars($row['image']); ?>" alt="Post Image">
    <div class="card-content">
        <div>
            <h3 class="title"><?php echo htmlspecialchars($row['title']); ?></h3>
            <p class="date">Published on: <?php echo htmlspecialchars($row['date']); ?></p>
            <p class="description"><?php echo substr(strip_tags($row['content']), 0, 100) . '...'; ?></p>
        </div>
        <div class="card-footer">
            <a href="user_afterread.php?id=<?php echo $post_id; ?>">
                <button class="read-more">Read More</button>
            </a>
           
        </div>
    </div>
</div>

        <?php
    }
} else {
    echo "<p style='text-align:center;'>No posts found in this category.</p>"; 
}
?>
</div>


        <!-- Footer section eka  -->

        <footer class="footer">
        <div class="footer-container">
            <!-- Left Section - Company Info -->
            <div class="footer-about">
                  <img src="logo_poto/logo_2.png" class="footer_logo" alt="footer_image">
                <p>Read interesting, fun, educational <br>and more in various categories</p>
              
            </div>

             <div class="footer-categories">
                <h3>Categories</h3>
                <div class="category-columns">
                    <ul>
                    <li> Technology</li>
                     <li>Programming</li>
                     <li>Designs </li>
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
<?php if (isset($_GET['subscribed'])): ?>
    <script>
        <?php if ($_GET['subscribed'] === '1'): ?>
            alert('You have been subscribed!');
        <?php elseif ($_GET['subscribed'] === 'invalid'): ?>
            alert('Invalid email address.');
        <?php endif; ?>
    </script>
<?php endif; ?>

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
