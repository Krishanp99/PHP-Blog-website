<?php
session_start();
require 'connection/Database.php'; // ← your DB connection file

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$user_sql = "SELECT u.name, u.email, up.profile_photo, up.bio FROM users u LEFT JOIN user_profiles up ON u.id = up.user_id
             WHERE u.id = ?";
$stmt = $conn->prepare($user_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Fetch saved posts
$saved_sql = "SELECT posts.* FROM saved_post JOIN posts ON saved_post.post_id = posts.id WHERE saved_post.user_id = ? 
              ORDER BY saved_post.saved_at DESC";
$stmt = $conn->prepare($saved_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$saved_posts = $stmt->get_result();   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Profile</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>
    <link rel="stylesheet" href="indexstyl.css">

    <style>
          * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Rubik", sans-serif;
}

        .profile-container {
            max-width: 1000px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
        }

        .profile-header img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #2196f3;
        }

        .profile-info {
            font-size: 16px;
        }

        .profile-info h2 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }

        .profile-info p {
            color: #666;
        }

        .saved-count {
            margin-top: 10px;
            color: #2196f3;
            font-weight: bold;
        }

        .saved-posts {
            margin-top: 40px;
        }

        .saved-posts h3 {
            font-size: 20px;
            margin-bottom: 20px;
            color: #444;
        }

        .post-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        /* Container for multiple cards */
.post-card-container {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center;
}

/* Individual card styling */
.post-card {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  width: 300px;
  min-height: 450px;
  border: 1px solid #ddd;
  border-radius: 12px;
  overflow: hidden;
  background-color: #fff;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  transition: transform 0.2s ease;
}

.post-card:hover {
  transform: translateY(-5px);
}

/* Image styling */
.post-card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
}

/* Content area */
.post-card-content {
  padding: 16px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  flex-grow: 1;
}

/* Title styling */
.post-card-content h4 {
  margin: 0 0 10px;
  font-size: 1.2rem;
  color: #333;
}

/* Paragraph/content preview */
.post-card-content p {
  flex-grow: 1;
  font-size: 0.95rem;
  color: #555;
  margin-bottom: 16px;
}

/* Button styles */
.remove-btn,
.read-more {
  background-color:rgb(221, 76, 63);
  border: none;
  padding: 8px 12px;
  color: white;
  cursor: pointer;
  border-radius: 6px;
  font-size: 0.9rem;
  transition: background-color 0.2s ease;
  width: 100%;
  margin-bottom: 8px;
}

.remove-btn:hover,
.read-more:hover {
  background-color:rgb(120, 24, 4);
}

        .no-posts {
            color: #999;
            margin-top: 20px;
            font-style: italic;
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
.read-more {
    align-self: flex-start;
    padding: 6px 14px;
    font-size: 13px;
    background-color: #007bff;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.3s ease;
}

.read-more:hover {
    background-color: #0056b3;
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
   
   .post-grid {
    grid-template-columns: repeat(2, 1fr); /* Two posts per row */
    gap: 16px;
  }

  .post-card {
    width: 100%; /* Take full width of grid cell */
    min-height: 380px; /* Slightly shorter */
  }

  .post-card img {
    height: 140px; /* Smaller image */
  }

  .post-card-content {
    padding: 12px;
  }

  .post-card-content h4 {
    font-size: 1rem;
  }

  .post-card-content p {
    font-size: 0.85rem;
    margin-bottom: 12px;
  }

  .read-more,
  .remove-btn {
    padding: 6px 10px;
    font-size: 0.8rem;
    margin-bottom: 6px;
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
 
}
@media (max-width: 360px) {
  
   .logo{
    width: 23%;
   
}

  #loginBtn{
    display: none;
  }
  #signup{
     display: none;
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

  /* section 2 */
  .post-grid {
    grid-template-columns: 1fr; /* One card per row */
    gap: 12px;
  }

  .post-card {
    width: 100%;
    min-height: 320px;
    border-radius: 10px;
  }

  .post-card img {
    height: 120px;
  }

  .post-card-content {
    padding: 10px;
  }

  .post-card-content h4 {
    font-size: 0.95rem;
  }

  .post-card-content p {
    font-size: 0.8rem;
    margin-bottom: 10px;
  }

  .read-more,
  .remove-btn {
    padding: 6px 10px;
    font-size: 0.75rem;
  }

  .saved-posts h3 {
    font-size: 18px;
    text-align: center;
  }

  .profile-container {
    padding: 20px;
    margin: 20px 10px;
  }

  .profile-header {
    flex-direction: column;
    align-items: flex-start;
  }

  .profile-header img {
    width: 80px;
    height: 80px;
  }

  .profile-info h2 {
    font-size: 20px;
  }

  .profile-info p {
    font-size: 14px;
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

    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($user['name']); ?></h2>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
                <div class="saved-count">
                    <?php echo $saved_posts->num_rows; ?> saved post<?php echo $saved_posts->num_rows !== 1 ? 's' : ''; ?>
                </div>
            </div>
        </div>

  <div class="saved-posts">
    <h3>Saved Posts</h3>
    <?php
    $user_id = $_SESSION['user_id'];

    $sql = "SELECT posts.* FROM saved_post JOIN posts ON saved_post.post_id = posts.id WHERE saved_post.user_id = ?"; 
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $saved_posts = $stmt->get_result();

    ?>

    <?php if ($saved_posts->num_rows > 0): ?>
        <div class="post-grid">
            <?php while ($post = $saved_posts->fetch_assoc()): ?>
                <div class="post-card-container">
    <!-- Repeat this .post-card block for each post -->
    <div class="post-card">
        <img src="photo/<?php echo htmlspecialchars($post['image']); ?>" alt="Post Image">
        <div class="post-card-content">
            <h4><?php echo htmlspecialchars($post['title']); ?></h4>
            <p><?php echo substr(strip_tags($post['content']), 0, 80) . '...'; ?></p>

            <form action="save_post.php" method="POST">
                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
               
            </form>

            <a href="user_afterread.php?id=<?php echo $post['id']; ?>">
                <button class="read-more">Read More</button>
            </a>
        </div>
    </div>
</div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="no-posts">You haven't saved any posts yet.</p>
    <?php endif; ?>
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
         //////////////////
      function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
  }
  ////////////////
    </script>
</body>
</html>
