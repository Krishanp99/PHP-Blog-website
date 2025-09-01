<?php
session_start();
include('connection/Database.php'); 


if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
} 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Homepage</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>
    <link rel="stylesheet" href="indexstyl.css">

    <style>

        * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Rubik", sans-serif; 
}

/* Category Bar */
.category-bar {
    margin: 1em 6em ;
    display: flex;
    gap: 19px;
    padding: 10px 0;
    border-bottom: 2.5px solid #ddd;
    margin-bottom: 20px;
}
.category-bar a,
.category-bar span {
    text-decoration: none;
    font-weight: bold;
    color: #333;
    padding: 6px 12px;
    border-radius: 20px;
}
.category-bar .active {
    background-color: #222;
    color: white;
}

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

.featured-img {
    width: 100%;
    max-height: 250px;
    object-fit: cover;
    border-radius: 12px;
}

.cat-tag {
    background-color: #f0f0f0;
    color: #444;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 13px;
    display: inline-block;
    width: fit-content;
}

.category-left h2 {
    font-size: 20px;
    margin: 5px 0;
    line-height: 1.3;
    color: #222;
}

.category-left p {
    font-size: 14px;
    color: #555;
    line-height: 1.5;
}

.meta {
    font-size: 12px;
    color: #888;
}

.meta-icons {
    font-size: 14px;
    color: #666;
    display: flex;
    gap: 10px;
    align-items: center;
}

.read-more-btn {
    align-self: flex-start;
    padding: 6px 14px;
    font-size: 13px;
    background-color: #007bff;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    transition: background 0.3s ease;
}

.read-more-btn:hover {
    background-color: #0056b3;
}
/* Right: Side List */
.category-right { 
    width: 50%;
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.side-post {
     background:rgb(246, 246, 246);
    border-radius: 5px;
    padding: 7px;
    box-shadow: 0 4px 12px rgba(125, 125, 125, 0.08);
    display: flex;
    gap: 10px;
}
.side-thumb {
    width: 80px;
    height: 60px;
    object-fit: cover;
    border-radius: 5px;
}
.side-info {
    gap: 5px;
    display: flex;
    flex-direction: column;
}
.side-title {
    font-size: 15px;
    font-weight: bold;
    color: #222;
    text-decoration: none;
}
.side-date {
    font-size: 12px;
    color: #777;
}

/* View All */
.view-all-wrapper {
    text-align: center;
    margin-top: 30px;
}
.view-all-btn {
    padding: 8px 16px;
    background-color: #0066ff;
    color: white;
    border-radius: 5px;
    text-decoration: none;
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

  .logo{
    width: 9.3%;
   
}
header {

  padding: 5px 40px 2px 40px;
 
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
  /* CATEGORY BAR - scrollable pills */
    .category-bar {
        margin: 16px 40px;
        display: flex;
        overflow-x: auto;
        white-space: nowrap;
        padding: 10px;
        gap: 8px;
        background-color: #f8f8f8;
        border-bottom: none;
    }

    .category-bar::-webkit-scrollbar {
        display: none;
    }

    .category-bar a,
    .category-bar span {
        display: inline-block;
        padding: 6px 12px;
        font-size: 14px;
        border-radius: 20px;
        background-color: #e0e0e0;
        color: #333;
        text-decoration: none;
        flex-shrink: 0;
    }

    .category-bar .active {
        background-color: #333;
        color: #fff;
    }

    /* CATEGORY LAYOUT */
    .category-layout {
        margin:  16px 40px;
        display: flex;
        flex-direction: column;
        gap: 20px;
        padding: 12px;
    }

    /* Featured Post */
    .category-left {
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
        background-color: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 10px;
    }

    .category-left img.featured-img {
        width: 100%;
        border-radius: 8px;
    }

    .category-left .cat-tag {
        background: #333;
        color: #fff;
        font-size: 12px;
        padding: 2px 8px;
        border-radius: 12px;
        margin-top: 8px;
        display: inline-block;
    }

    .category-left h2 {
        font-size: 18px;
        margin: 10px 0 6px;
    }

    .category-left p {
        font-size: 14px;
        color: #555;
    }

    .category-left .meta {
        font-size: 12px;
        color: #888;
    }

    .read-more-btn {
        display: inline-block;
        margin-top: 10px;
        padding: 6px 12px;
        font-size: 14px;
        background-color: #007BFF;
        color: white;
        border-radius: 6px;
        text-decoration: none;
    }

    /* Other Posts - horizontal scrollable cards */
    .category-right {
        margin:  8px 20px;
        display: flex;
        gap: 12px;
        padding-bottom: 8px;
    }

    .category-right::-webkit-scrollbar {
        display: none;
    }

    .side-post {
        min-width: 220px;
        flex-shrink: 0;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .side-post img.side-thumb {
        width: 100%;
        height: 120px;
        object-fit: cover;
    }

    .side-info {
        padding: 8px;
    }

    .side-title {
        font-size: 14px;
        font-weight: 600;
        color: #222;
        text-decoration: none;
        display: block;
        margin-bottom: 4px;
    }

    .side-date {
        font-size: 12px;
        color: #666;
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

    <div class="section2">
  <div class="sec2-content">
    <div class="sec2-text">
      <h1>The right place <br>for you <br>to read various blog</h1>
      <p>Read interesting, fun, educational <br>and more in various categories</p>
    </div>
    <div class="sec2image">
      <img src="photo/reading1.png" alt="Reading Image">
    </div>
  </div>
</div>

  <!-- section 3  Technology -->

 <?php
include 'connection/Database.php';

$category = 'Technology'; // Set dynamically as needed

// Get posts in this category
$sql = "SELECT * FROM posts WHERE category='$category' ORDER BY id DESC LIMIT 10";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $posts = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $post_id = $row['id'];

        // Likes
        $like_sql = "SELECT COUNT(*) AS like_count FROM likes WHERE post_id = $post_id";
        $like_result = mysqli_query($conn, $like_sql);
        $row['like_count'] = mysqli_fetch_assoc($like_result)['like_count'];

        // Comments
        $comment_sql = "SELECT COUNT(*) AS comment_count FROM comments WHERE post_id = $post_id";
        $comment_result = mysqli_query($conn, $comment_sql);
        $row['comment_count'] = mysqli_fetch_assoc($comment_result)['comment_count'];

        $posts[] = $row;
    }

    $featured = $posts[0]; // First post is featured
    $others = array_slice($posts, 1); // Rest go to sidebar
    ?>

    <!-- CATEGORY BAR -->
    <div class="category-bar">
    <span class="active" id="current-category"><?php echo htmlspecialchars($category); ?></span>
    <a href="#" class="cat-link" data-category="Education">Education</a>
    <a href="#" class="cat-link" data-category="life">life</a>
    <a href="#" class="cat-link" data-category="Food">Food</a>
    <a href="#" class="cat-link" data-category="Entertainment">Entertainment</a>
    <a href="#" class="cat-link" data-category="Business">Business</a>
    <a href="#" class="cat-link" data-category="Programming">Programming</a>
    <a href="#" class="cat-link" data-category="Culture">Culture</a>
    <a href="#" class="cat-link" data-category="Technology">Technology</a>
    <a href="#" class="cat-link" data-category="Cryptocurrency">Cryptocurrency</a>
    <a href="#" class="cat-link" data-category="History">History</a>
   
</div>

    <!-- CATEGORY SECTION LAYOUT -->
    <div class="category-layout">
        <!-- LEFT: FEATURED POST -->
        <div class="category-left">
            <img src="photo/<?php echo htmlspecialchars($featured['image']); ?>" class="featured-img" alt="image">
            <span class="cat-tag"><?php echo htmlspecialchars($featured['category']); ?></span>
            <h2><?php echo htmlspecialchars($featured['title']); ?></h2>
            <p><?php echo substr(strip_tags($featured['content']), 0, 120) . '...'; ?></p>
            <span class="meta">Published on : <?php echo $featured['date']; ?></span>
        <a href="user_afterread.php?id=<?php echo $featured['id']; ?>" class="read-more-btn">Continue Reading</a>
        </div>

        <!-- RIGHT: POST LIST -->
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
    </div>

    <?php
include 'connection/Database.php';

if (isset($_GET['category'])) {
    $category = $_GET['category'];

    $sql = "SELECT * FROM posts WHERE category = '$category' ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    // Display all posts...
}
?>

<!-- VIEW ALL -->
   <div class="view-all-wrapper">
    <button id="viewAllBtn" class="view-all-btn" data-category="<?php echo htmlspecialchars($category); ?>">
        View All Posts in <span id="btnCategory"><?php echo htmlspecialchars($category); ?></span>
    </button>
</div>
    
<?php
} else {
    echo "<p>No posts found in this category.</p>";
}
?>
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

function scrollSlider(direction) {
    const slider = document.getElementById('postSlider');
    const scrollAmount = 320 * direction; // Adjust scroll step
    slider.scrollBy({
        left: scrollAmount,
        behavior: 'smooth'
    });
}

// section 3 script

document.querySelectorAll('.cat-link').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const category = this.dataset.category;

        // Update the visible category name
        document.getElementById('current-category').textContent = category;
        document.getElementById('btnCategory').textContent = category;
        document.getElementById('viewAllBtn').dataset.category = category;

        // Fetch the new category posts (limit 10)
        fetch('load_category.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'category=' + encodeURIComponent(category)
        })
        .then(res => res.text())
        .then(html => {
            document.querySelector('.category-layout').innerHTML = html;
        });
    });
});

// Handle View All button
document.getElementById('viewAllBtn').addEventListener('click', function() {
    const category = this.dataset.category;

    fetch('load_category.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'category=' + encodeURIComponent(category) + '&all=1'
    })
    .then(res => res.text())
    .then(html => {
        document.querySelector('.category-layout').innerHTML = html;
    });
});


document.getElementById('viewAllBtn').addEventListener('click', function () {
    const category = this.dataset.category;
    // Redirect to category_posts.php with the selected category
    window.location.href = 'category_posts.php?category=' + encodeURIComponent(category);
});

</script>

</body>
</html>