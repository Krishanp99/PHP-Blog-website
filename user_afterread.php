<?php
session_start();
include('connection/Database.php'); 

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
} 

// Validate post ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid post ID.";
    exit();
}


$user_name = $_SESSION['user_name'] ?? 'Guest';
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
    <title>Blog Reading Page </title>
    <link rel="stylesheet" href="indexstyl.css">
    <style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
   font-family: "Rubik", sans-serif;
}

.post-container {
    max-width: 800px;
    margin: 2rem auto;
    padding: 20px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    font-family: "Segoe UI", sans-serif;
}

.post-image img {
    width: 100%;
    height: auto;
    border-radius: 12px;
    object-fit: cover;
}

.post-header {
    margin-top: 1.5rem;
    border-bottom: 1px solid #eee;
    padding-bottom: 0.5rem;
}

.post-title {
    font-size: 2rem;
    margin: 0;
    color: #2c3e50;
}

.post-date {
    color: #888;
    font-size: 0.9rem;
}

.post-content {
    margin-top: 1.5rem;
    line-height: 1.8;
    font-size: 1.1rem;
    color: #333;
}

.post-footer {
    margin-top: 2rem;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    font-weight: bold;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    margin: 0.5rem 0.5rem 1rem 0;
}

.back-btn {
    margin-right: 1.5em;
    padding: 10px 20px;
    background-color: #34495e;
    color: #fff;
    cursor: pointer;
    
}
.bac-btn {
    margin-right: 1.5em;
    padding: 10px 20px;
    background-color: transparent;
    color: #3498db;
    border: 2px solid #3498db;
    cursor: pointer;
    
}

.back-btn:hover {
    background-color: #2c3e50;
}

.likebtn {
    background-color: transparent;
    color: #3498db;
    border: 2px solid #3498db;
}

.likebtn.liked {
    color: #e74c3c;
    border-color: #e74c3c;
}

.likebtn:hover {
    background-color: rgba(52, 152, 219, 0.1);
}

#commentForm {
    margin-top: 1.5rem;
}

#commentText {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 1rem;
    margin-bottom: 0.5rem;
    resize: vertical;
}

.comment-submit-btn {
    background-color: #2ecc71;
    color: white;
}

.comment-submit-btn:hover {
    background-color: #27ae60;
}

.comments {
    margin-top: 2rem;
    padding-top: 1rem;
    border-top: 1px solid #eee;
}

.comment {
    background-color: #f9f9f9;
    border-left: 5px solid #3498db;
    padding: 10px 15px;
    margin-bottom: 10px;
    border-radius: 6px;
}

.comment strong {
    color: #2c3e50;
}


@media (max-width: 600px) {
    .post-title {
        font-size: 1.5rem;
    }

    .btn {
        width: 100%;
        text-align: center;
    }
}

.heart {
    color: #3498db;
}

.like-btn.liked .heart {
    color: #e74c3c;
}

    /* comment  */
    /* Comment Section */
#commentSection {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 12px;
    padding: 20px;
    margin-top: 30px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

#commentSection h3 {
    font-size: 22px;
    margin-bottom: 20px;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
    color: #333;
}

/* Form Styling */
form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    resize: vertical;
    font-size: 15px;
    margin-bottom: 10px;
    font-family: inherit;
    background: #f9f9f9;
}

form button {
    background-color: #007bff;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.2s ease;
}

form button:hover {
    background-color: #0056b3;
}

/* Comment Block */
.comment {
    border: 1px solid #eee;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 15px;
    background-color: #fefefe;
    position: relative;
}

.comment strong {
    color: #222;
    font-weight: 600;
}

.comment p {
    margin: 8px 0 12px;
    color: #444;
    line-height: 1.4;
}

/* Comment Actions */
.comment-actions {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
}

.comment-actions button {
    background-color: transparent;
    border: none;
    color: #007bff;
    cursor: pointer;
    font-size: 14px;
    padding: 0;
    transition: color 0.2s;
}

.comment-actions button:hover {
    color: #0056b3;
    text-decoration: underline;
}

/* Replies */
.reply {
    margin-left: 30px;
    padding-left: 15px;
    border-left: 2px solid #ddd;
    margin-top: 12px;
}

.replies {
    margin-top: 10px;
}

/* Reply Form */
.reply-form {
    margin-top: 10px;
}

.reply-form textarea {
    background: #f1f1f1;
}

.reply-form button {
    margin-top: 5px;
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

 /* save button */
 
.save-btn {
  background-color: #eee;
  border: none;
  padding: 10px 18px;
  border-radius: 5px;
  cursor: pointer;
  font-weight: 500;
  color: #333;
  margin-top: 10px;
}
.save-btn.saved {
  background-color: #ffd180;
  color: #5c3a00;
}
.save-btn .bookmark {
  margin-right: 6px;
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

@media screen and (max-width: 360px) {

     .logo{
    width: 23%;
   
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
    form {
        width: 100%;
        box-sizing: border-box;
    }

    textarea {
        width: 100%;
        box-sizing: border-box;
        font-size: 14px;
        padding: 8px;
        resize: vertical;
    }

    button {
        font-size: 14px;
        padding: 8px 12px;
        margin-top: 6px;
        max-width: 100%;
        white-space: nowrap;
    }

    .comment {
        width: 100%;
        box-sizing: border-box;
        padding: 10px;
        margin-top: 10px;
        background: #f9f9f9;
        border-radius: 8px;
        overflow-wrap: break-word;
        word-wrap: break-word;
        word-break: break-word;
    }

    .comment-actions {
        display: flex;
        flex-direction: row;
        gap: 10px;
        flex-wrap: nowrap; /* Keeps buttons side by side */
        justify-content: flex-start;
        margin-top: 6px;
    }

    .replies {
        padding-left: 15px;
        margin-top: 10px;
        border-left: 2px solid #ddd;
    }

    .comment strong {
        font-size: 14px;
    }

    .comment p {
        font-size: 14px;
        margin: 6px 0;
    }

    #commentSection h3 {
        font-size: 16px;
        margin-top: 20px;
    }

    /* Optional: style nested reply forms too */
    form[id^="reply-form-"] {
        margin-top: 8px;
    }
    .post-content {
    margin-top: 1.5rem;
    line-height: 1.8;
    font-size: 0.9rem;
    color: #333;
}
.post-title {
    font-size: 1.5rem;
    margin: 0;
    color: #2c3e50;
}

.post-date {
    color: #888;
    font-size: 0.7rem;
}
.post-container {
    max-width: 800px;
    margin: 1.6rem auto;
    padding: 20px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    font-family: "Segoe UI", sans-serif;
}
.video-wrapper {
    border-radius: 8px;
    margin: 5px 0;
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
        <a href="view.php"><button class="bac-btn">← Back to Homepage</button></a>

        <?php
$user_id = $_SESSION['user_id'] ?? 0; // Ensure user is logged in

// Check if the user already liked this post
$like_check = "SELECT * FROM likes WHERE user_id=? AND post_id=?";
$like_stmt = $conn->prepare($like_check);
$like_stmt->bind_param("ii", $user_id, $post_id);
$like_stmt->execute();
$liked = $like_stmt->get_result()->num_rows > 0;

// Get total like count
$like_count = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE post_id=$post_id")->fetch_assoc()['total'];

// Get all comments
$comments = $conn->query("SELECT * FROM comments WHERE post_id=$post_id ORDER BY date DESC");
?>

<!-- Like Button -->
<button id="likeBtn" class="btn like-btn <?= $liked ? 'liked' : '' ?>" onclick="likePost(<?= $post_id ?>)">
    <span class="heart">❤️</span> Like (<span id="likeCount"><?= $like_count ?></span>)
</button>

<!-- //////////// save button //////////// -->

<?php
// Check if post is already saved
$save_stmt = $conn->prepare("SELECT * FROM saved_post WHERE user_id = ? AND post_id = ?");
$save_stmt->bind_param("ii", $user_id, $post_id);
$save_stmt->execute();
$is_saved = $save_stmt->get_result()->num_rows > 0;
?>

<!-- Save Button -->
<button 
  id="saveBtn<?= $post_id ?>" 
  class="btn save-btn <?= $is_saved ? 'saved' : '' ?>" 
  onclick="toggleSave(<?= $post_id ?>)">
  <span class="bookmark">🔖</span>
</button>

<!-- Comment Form -->

<form onsubmit="submitComment(event, <?= $post_id ?>)">
    <textarea id="commentText" placeholder="Write a comment..." required></textarea>
    <button type="submit">Post Comment</button>
</form>

<!-- Comment Display Section -->
<div id="commentSection">
    <h3>Comments</h3>
    <?php while ($row = $comments->fetch_assoc()): ?>
        <?php if ($row['parent_id'] == null): ?>
            <div class="comment" id="comment-<?= $row['id'] ?>">
                <strong><?= htmlspecialchars($row['user_name']) ?></strong>
                <p id="comment-text-<?= $row['id'] ?>"><?= htmlspecialchars($row['comment']) ?></p>

                <div class="comment-actions">
                    <button onclick="showReplyForm(<?= $row['id'] ?>, '<?= $row['user_name'] ?>')">Reply</button>
                    <?php if ($row['user_id'] == $_SESSION['user_id']): ?>
                    
                        <button onclick="deleteComment(<?= $row['id'] ?>)">Delete</button>
                    <?php endif; ?>
                </div>

                <!-- Reply Form -->
                <form id="reply-form-<?= $row['id'] ?>" onsubmit="submitReply(event, <?= $post_id ?>, <?= $row['id'] ?>)" style="display:none;">
                    <textarea id="reply-text-<?= $row['id'] ?>" placeholder="Reply..." required></textarea>
                    <button type="submit">Reply</button>
                </form>

                <!-- Replies -->
                <div class="replies" id="replies-<?= $row['id'] ?>"></div>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>
</div>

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
    /////////
    function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");
  }

//// like add 
function likePost(postId) {
    const likeBtn = document.getElementById('likeBtn');
    fetch('user_like.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'post_id=' + postId
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const likeCount = document.getElementById('likeCount');
            likeCount.textContent = data.likeCount;
            likeBtn.classList.toggle('liked', data.liked);
        } else {
            alert(data.message || 'Something went wrong.');
        }
    });
}

///////////// save button //////////////

function toggleSave(postId) {
  const btn = document.getElementById('saveBtn' + postId);
  const isSaved = btn.classList.contains('saved');

  // Optimistic UI toggle
  btn.classList.toggle('saved');

  // Send AJAX request to server
  fetch('save_post.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: `post_id=${postId}&action=${isSaved ? 'unsave' : 'save'}`
  })
  .then(response => response.json())
  .then(data => {
    if (!data.success) {
      // Revert UI if server failed
      btn.classList.toggle('saved');
      alert('Failed to update save status.');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    // Revert UI if there's an error
    btn.classList.toggle('saved');
    alert('Something went wrong. Please try again.');
  });
}

// comment section 

function createCommentHTML(id, name, text, isOwner, parentId = null) {
    return `
        <div class="comment" id="comment-${id}">
            <strong>${name}</strong>
            <p id="comment-text-${id}">${text}</p>
            <div class="comment-actions">
                <button onclick="showReplyForm(${id}, '${name}')">Reply</button>
                ${isOwner ? `
                    <button onclick="deleteComment(${id})">Delete</button>` : ''}
            </div>
            <form id="reply-form-${id}" onsubmit="submitReply(event, ${postId}, ${id})" style="display:none;">
                <textarea id="reply-text-${id}" placeholder="Reply..." required></textarea>
                <button type="submit">Reply</button>
            </form>
            <div class="replies" id="replies-${id}"></div>
        </div>`;
}

let postId = <?= $post_id ?>; // Injected from PHP

function submitComment(e, postId) {
    e.preventDefault();
    const commentText = document.getElementById('commentText').value.trim();
    if (!commentText) return;

    fetch('user_comment.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'post_id=' + postId + '&comment=' + encodeURIComponent(commentText)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const html = createCommentHTML(data.comment_id, data.user_name, data.comment, true);
            document.getElementById('commentSection').insertAdjacentHTML('beforeend', html);
            document.getElementById('commentText').value = '';
        } else {
            alert(data.message || 'Failed to comment');
        }
    });
}

function showReplyForm(commentId, userName) {
    document.querySelectorAll("[id^='reply-form-']").forEach(form => form.style.display = 'none');
    const form = document.getElementById(`reply-form-${commentId}`);
    const textarea = document.getElementById(`reply-text-${commentId}`);
    form.style.display = 'block';
    textarea.placeholder = "Replying to " + userName + "...";
    textarea.focus();
}

function submitReply(event, postId, parentId) {
    event.preventDefault();
    const textarea = document.getElementById(`reply-text-${parentId}`);
    const replyText = textarea.value.trim();
    if (!replyText) return;

    fetch('user_comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `post_id=${postId}&comment=${encodeURIComponent(replyText)}&parent_id=${parentId}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const html = createCommentHTML(data.comment_id, data.user_name, data.comment, true, parentId);
            document.getElementById(`replies-${parentId}`).insertAdjacentHTML('beforeend', html);
            textarea.value = '';
            document.getElementById(`reply-form-${parentId}`).style.display = 'none';
        } else {
            alert(data.message);
        }
    });
}


function deleteComment(commentId) {
    if (!confirm("Delete this comment?")) return;

    fetch('delete_comment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'comment_id=' + commentId
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            document.getElementById(`comment-${commentId}`).remove();
        } else {
            alert(data.message);
        }
    });
}
</script>

</body>
</html>
