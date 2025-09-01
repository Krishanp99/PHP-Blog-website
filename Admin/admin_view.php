<?php
$conn = mysqli_connect("localhost", "root", "", "tinkbloge");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
session_start();

if(!isset($_SESSION['admin_id'])){
   header('location:admin_login.php');
}

// Fetch all posts ordered by category and then by date
$sql = "SELECT * FROM posts ORDER BY category, date DESC";
$result = mysqli_query($conn, $sql);

// Organize posts by category
$posts_by_category = [];

while ($row = mysqli_fetch_assoc($result)) {
    $category = $row['category'];
    $posts_by_category[$category][] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - View Posts</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"/>
    <link rel="stylesheet" href="../indexstyl.css">
    <style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Rubik", sans-serif; 
}
     
   body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f2f3f5;
    margin: 0;
    padding: 0;
}

.card-container {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    padding: 0 20px 40px;
}

.card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    overflow: hidden;
    width: 260px;
    display: flex;
    flex-direction: column;
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-5px);
}

.card img {
    width: 100%;
    height: 140px;
    object-fit: cover;
}

.card-content {
    padding: 15px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex-grow: 1;
}

.card-content .title {
    font-size: 16px;
    font-weight: bold;
    color: #333;
    margin: 10px 0 5px;
    height: 42px;
    overflow: hidden;
}

.card-content .date {
    font-size: 12px;
    color: #888;
    margin-bottom: 10px;
}

.card-content .description {
    font-size: 13px;
    color: #555;
    height: 48px;
    overflow: hidden;
}

.counts {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
    color: #444;
    margin-top: 10px;
}

.card-footer {
    margin-top: 15px;
    display: flex;
    gap: 8px;
    justify-content: space-between;
    flex-wrap: wrap;
}

.card-footer button {
    flex: 1;
    padding: 8px;
    border: none;
    border-radius: 6px;
    color: white;
    font-weight: bold;
    font-size: 12px;
    cursor: pointer;
    transition: background-color 0.2s;
}

.read-more {
    background-color: #007bff;
}

.read-more:hover {
    background-color: #0056b3;
}

.edit-btn {
    background-color: #ffc107;
}

.edit-btn:hover {
    background-color: #e0a800;
}

.delete-btn {
    background-color: #dc3545;
}

.delete-btn:hover {
    background-color: #bd2130;
}

/* Heading style */
.h2 {
    text-align: center;
    font-size: 22px;
    color: #007bff;
    margin: 30px 0 10px;
    border-bottom: 2px solid #007bff;
    display: inline-block;
    padding-bottom: 5px;
}
.login {
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  cursor: pointer;
  font-weight: 500;
  transition: background-color 0.3s ease;
}

/* Login Button Style */
.login{
  background-color: transparent;
  color: #ffffff;
  border: 1.5px solid #ebe6f9;
}

.login:hover {
  background-color: #ffffff;
  color: #000000;
}
</style>

</head>
<body>

<!-- section 1 -->
<header>
        <div class="logo">THINKFLOW</div>
        <nav>
            <a href="admin_view.php">Home</a>
            <a href="create_post.php">Write</a>
            
           <form action="admin_search.php" method="GET" class="search-form">
           <input class="input-1" type="text" name="q" placeholder="Search blog posts..." required>
           <button type="submit" class="login">Search</button>
           </form>

            <a href="admin_login.php"><button class="login">Logout</button></a> 
        </nav>
</header>

           <!-- section 2 -->
            
<h1>Your Posts</h1>

<?php foreach ($posts_by_category as $category => $posts): ?>
    <h2 class="h2">All Posts in "<?php echo htmlspecialchars($category); ?>"</h2>

    <div class="card-container">
        <?php foreach ($posts as $row): 
            $post_id = $row['id'];

            // Count comments
            $comment_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM comments WHERE post_id = $post_id");
            $comment_count = mysqli_fetch_assoc($comment_res)['total'];

            // Count likes
            $like_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM likes WHERE post_id = $post_id");
            $like_count = mysqli_fetch_assoc($like_res)['total'];
        ?>
        <div class="card">
            <img src="../photo/<?php echo htmlspecialchars($row['image']); ?>" alt="Post Image">
            <div class="card-content">
                <div>
                    <h3 class="title"><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p class="date">Published on: <?php echo htmlspecialchars($row['date']); ?></p>
                    <p class="description"><?php echo substr(strip_tags($row['content']), 0, 100) . '...'; ?></p>
                    <div class="counts">
                        <span><i class="fas fa-heart"></i> <?php echo $like_count; ?></span>
                        <span><i class="fas fa-comment"></i> <?php echo $comment_count; ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="adm_readpo.php?id=<?php echo $post_id; ?>">
                        <button class="read-more">View</button>
                    </a>
                    <a href="admin_upd.php?id=<?php echo $post_id; ?>">
                        <button class="edit-btn">Edit</button>
                    </a>
                    <a href="admin_dele.php?id=<?php echo $post_id; ?>" onclick="return confirm('Are you sure you want to delete this post?')">
                        <button class="delete-btn">Delete</button>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>
v
<!-- Footer section -->
<footer class="footer">
    <div class="footer-container">
        <!-- Company Info -->
        <div class="footer-about">
            <h2><span class="logo">THINKFLOW</span></h2>
            <p>Lorem, ipsum dolor sit amet consectetur adipiscing elit...</p>
        </div>

        <!-- Categories -->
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

        <!-- Newsletter -->
        <div class="footer-newsletter">
            <h3>Newsletter</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>
            <input type="text" placeholder="Your name">
            <input type="email" placeholder="Email address">
            <button class="explore-btn">Subscribe →</button>
        </div>
    </div>

    <div class="footer-bottom">
        <p>Copyright ©2025 | All Right Reserved</p>
    </div>
</footer>

</body>
</html>

<?php mysqli_close($conn); ?>
