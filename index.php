<?php
session_start();
// Include DB connection
include('connection/Database.php');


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
}

body {
  font-family: Arial, sans-serif;
  line-height: 1.6;
}     

.hr{
    margin: 0.1em 6em;
    height: 3px; /* Adjust thickness */
    background-color: black; /* Set color */
    border: none; 
}
.heding{
    font-size: 25px;
    font-weight: 800;
    margin: 1.3em  3.8em 0.3em 3.8em;
}
.footer_logo{
    width: 160px;
}
 .slider-wrapper {
  position: relative;
  width: 83.4%;
  overflow: hidden;
  margin: 30px auto;
}

.slider-container {
  display: flex;
  transition: transform 0.5s ease;
  gap: 20px;
  scroll-behavior: smooth;
  overflow-x: auto;
  scrollbar-width: none;
}

.slider-container::-webkit-scrollbar {
  display: none;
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
.counts {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
    color: #444;
    margin-top: 10px;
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

.read-more {
  background-color: #007BFF;
  color: white;
  border: none;
  padding: 8px 12px;
  margin-top: 10px;
  width: 100%;
  cursor: pointer;
  border-radius: 8px;
}
/* Grid layout to show 4 equal cards side by side */
.card-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px;
}
.card_3_1 {
  display: flex;
  flex-direction: row;
  background-color: #fff;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
  margin: 20px auto;
  max-width: 900px;
  transition: transform 0.3s ease;
}

.card_3_1:hover {
  transform: translateY(-5px);
}

.card_3_1 img {
  width: 300px;
  height: 100%;
  object-fit: cover;
  flex-shrink: 0;
}

.card-content_3_1 {
  padding: 20px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.date_1 {
  font-size: 14px;
  color: #888;
  margin-bottom: 5px;
}

.title_1 {
  font-size: 22px;
  font-weight: 600;
  color: #222;
  margin: 0 0 10px 0;
}

.description_1 {
  font-size: 16px;
  color: #555;
  line-height: 1.5;
  flex-grow: 1;
}
.logo{
    width: 7%;
   
}
header {

  padding: 5px 40px 2px 40px;
 
}

/* Optional: Responsive style */
@media (max-width: 768px) {
  .card_3_1 {
    flex-direction: column;
  }

  .card_3_1 img {
    width: 100%;
    height: 200px;
  }

  .card-content_3_1 {
    padding: 15px;
  }
}
/* section 4 */
.categories-section {
  background: #f7f7f7;
  padding: 60px 20px;
  border-radius: 20px;
  text-align: center;
  /* box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05); */
  max-width: 1200px;
  margin: 0 auto 30px;
}

.categories-section h2 {
  font-size: 32px;
  margin-bottom: 40px;
  color: #222;
}

.categories-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 30px;
  margin-bottom: 30px;
}

.category-item {
  width: 140px;
  text-align: center;
}

.category-item img {
  width: 100%;
  height: 100px;
  object-fit: cover;
  border-radius: 20px;
  margin-bottom: 10px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
  transition: transform 0.3s;
  cursor: pointer;
}

.category-item img:hover {
  transform: scale(1.05);
}

.category-item p {
  font-size: 14px;
  color: #333;
  font-weight: 500;
}


#explor-Btn{
    display: inline-block;
  padding: 10px 24px;
  color: #5f2cff;
  border: 2px solid #5f2cff;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
  cursor: pointer;
}
#explor-Btn:hover {
  background-color: #5f2cff;
  color: white;
}
/* Modal styling */
/* Modal backdrop */
.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background-color: rgba(0, 0, 0, 0.6);
  animation: fadeIn 0.3s ease-in-out;
}

/* Modal content */
.modal-content {
  background-color: #fff;
  margin: 80px auto;
  padding: 30px;
  width: 90%;
  max-width: 420px;
  border-radius: 16px;
  position: relative;
  box-shadow: 0 15px 30px rgba(0,0,0,0.2);
  animation: slideIn 0.3s ease-in-out;
}

/* Close button */
.close {
  position: absolute;
  top: 3px;
  right: 12px;
  font-size: 26px;
  color: #888;
  cursor: pointer;
  transition: color 0.3s;
}
.close:hover {
  color: #000;
}

/* Tabs */
.modal-tabs {
  display: flex;
  margin-bottom: 20px;
  border-radius: 12px;
  overflow: hidden;
}
.modal-tabs button {
  flex: 1;
  padding: 12px;
  border: none;
  background: #f1f1f1;
  font-weight: bold;
  cursor: pointer;
  transition: background 0.3s;
}
.modal-tabs button:hover {
  background: #e1e1e1;
}
.modal-tabs button.active {
  background: #007bff;
  color: white;
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0 }
  to { opacity: 1 }
}
@keyframes slideIn {
  from { transform: translateY(-30px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

/* Container Style */
#loginForm,
#signupForm {
  background: rgba(255, 255, 255, 0.9);
  padding: 30px;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  max-width: 400px;
  margin: 10px auto;
  animation: fadeIn 0.4s ease-in-out;
}

/* Headings */
#loginForm h2,
#signupForm h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #333;
  font-family: 'Segoe UI', sans-serif;
}

/* Labels */
label {
  display: block;
  margin-bottom: 6px;
  font-weight: 600;
  color: #555;
}

/* Inputs */
input[type="text"],
input[type="email"],
input[type="password"] {
  width: 100%;
  padding: 12px 15px;
  margin-bottom: 20px;
  border: 1px solid #ddd;
  border-radius: 10px;
  font-size: 14px;
  transition: border-color 0.3s, box-shadow 0.3s;
  font-family: 'Segoe UI', sans-serif;
}

input:focus {
  border-color: #007bff;
  outline: none;
  box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
}

/* Buttons */
button[type="submit"] {
  width: 100%;
  padding: 12px;
  border: none;
  background: #007bff;
  color: white;
  font-weight: bold;
  border-radius: 10px;
  font-size: 15px;
  cursor: pointer;
  transition: background 0.3s ease;
}

button[type="submit"]:hover {
  background: #0056b3;
}

/* Link Message */
#loginForm p,
#signupForm p {
  text-align: center;
  margin-top: 10px;
  color: #666;
}

#loginForm p a,
#signupForm p a {
  color: #007bff;
  text-decoration: none;
  font-weight: bold;
}

/* Animation */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Responsive */
@media (max-width: 500px) {
  #loginForm,
  #signupForm {
    padding: 20px;
    margin: 20px;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"] {
    font-size: 13px;
  }

  button[type="submit"] {
    font-size: 14px;
  }
}

/* Button styling */
.s_btn {
  margin-top: 15px;
  margin-bottom: 10px;
  background-color: #007BFF;
  border: none;
  color: white;
  padding: 11px 20px;
  font-size: 16px;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.25s ease;
  user-select: none;
}

.s_btn:hover {
  background-color: #0056b3;
}

.s_btn:active {
  background-color: #003d80;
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
}
@media (max-width: 360px) {

   .logo{
    width: 23%;
   
}

  
  /* section 2 */
  .section2{
    margin: 20px 20px;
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
   
  }

  .sec2-text h1 {
    font-size: 24px;
    line-height: 1.4;
  }

  .sec2-text p {
    font-size: 16px;
    margin-top: 10px;
  }
  /* section 3 */
  .hr{
    margin: 0.1em 2em;
    height: 3px; /* Adjust thickness */
    background-color: black; /* Set color */
    border: none; 
}
.heding{
    font-size: 15px;
    font-weight: 800;
    margin: 1.3em  3.8em 0.3em 2.2em;
}
#loginForm,
#signupForm {
  background: rgba(255, 255, 255, 0.9);
  padding: 40px;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  margin: 10px;
  animation: fadeIn 0.4s ease-in-out;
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
          
          <button id="loginBtn">Login</button>
          
           <!-- Login/Signup Modal -->

<div id="loginModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <div class="modal-tabs">
      <button id="showLogin" class="active">Login</button>
      <button id="showSignup">Signup</button>
    </div>

    <div id="loginForm">
      <h2>Login</h2>
      <form action="login.php" method="POST">
        <label for="name">Email</label>
        <input type="text" name="email" placeholder="Email"  required><br>
        <label for="name">Password</label>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
        <div>
      <p>Don't have an account? Register Please</p>
    </div>
      </form>
    </div>

    <div id="signupForm" style="display: none;">
      <h2>Signup</h2>
      <form action="register.php" method="POST">
         <label for="name">Username</label>
        <input type="text" name="name" placeholder="Username" required><br>
         <label for="name">Email</label>
        <input type="email" name="email" placeholder="Email" required><br>
         <label for="name">Password</label>

<input type="text" name="password" id="password" onkeyup="validatePassword(this)" required>
<small id="password-msg"></small>
<br>
<button type="button" class="s_btn" onclick="suggestPassword()">Suggest Strong Password</button>

        <button type="submit">Signup</button>
        <div >
        <p>Already have an account? Login Please</a></p>
        </div>
      </form>
    </div>
  </div>
</div>

            <a ><button id="signup">Signup</button></a>
        </nav>
    </header>

    <!-- section 2 -->

    <div class="section2">
  <div class="sec2-content">
    <div class="sec2-text">
      <h1>The right place <br>for you <br>to read various blog</h1>
      <p>Read interesting, fun, educational <br>and more in various categories</p>
      <a id="explore-btn">Start Reading</a>


    </div>
    <div class="sec2image">
      <img src="photo/reading1.png" alt="Reading Image">
    </div>
  </div>
</div>


    <!-- section 3 -->

      <h3 class="heding">Latest Articles</h3>
<hr class="hr">

<div class="slider-wrapper">
  <div class="slider-container" id="slider">
    <?php
    $sql = "SELECT * FROM posts ORDER BY id DESC LIMIT 9";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $post_id = $row['id'];

            // Count comments
            $comment_res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM comments WHERE post_id = $post_id");
            $comment_count = mysqli_fetch_assoc($comment_res)['total'];

            // Count likes
            $like_res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM likes WHERE post_id = $post_id");
            $like_count = mysqli_fetch_assoc($like_res)['total'];
    ?>
    <div class="card">
      <img src="photo/<?php echo htmlspecialchars($row['image']); ?>" alt="image">
      <div class="card-content">
        <h5 class="date">Published on: <?php echo htmlspecialchars($row['date']); ?></h5>
        <h3 class="title"><?php echo htmlspecialchars($row['title']); ?></h3>
        <p class="description">
          <?php echo substr(strip_tags($row['content']), 0, 100) . '...'; ?>
        </p>

        <!-- Like and Comment Counts -->
        <div class="counts">
          <span><i class="fas fa-heart"></i> <?php echo $like_count; ?></span>
          <span><i class="fas fa-comment"></i> <?php echo $comment_count; ?></span>
        </div>

        <a href="user_read.php?id=<?php echo $post_id; ?>">
          <button class="read-more">Read More</button>
        </a>
      </div>
    </div>
    <?php
        }
    } else {
        echo "<p>No posts available.</p>";
    }
    ?>
  </div>
</div>


     <!-- section 4 -->

     <section class="categories-section">
  <h2>Popular Categories</h2>
  <div class="categories-grid">
    <div class="category-item">
      <img src="photo/technology.jpg" alt="Technology">
      <p>Technology & Innovation</p>
    </div>
    <div class="category-item">
      <img src="photo/lifestyle.jpg" alt="Lifestyle">
      <p>Lifestyle</p>
    </div>
    <div class="category-item">
      <img src="photo/food.jpg" alt="Food">
      <p>Food</p>
    </div>
    <div class="category-item">
      <img src="photo/design.jpg" alt="Designs & Developments">
      <p>Designs & Developments</p>
    </div>
    <div class="category-item">
      <img src="photo/entertainment.jpg" alt="Entertainment">
      <p>Entertainment</p>
    </div>
    <div class="category-item">
      <img src="photo/education.jpg" alt="Education">
      <p>Education</p>
    </div>
  </div>
  <a  id="explor-Btn" >Start Reading</a>
</section>

  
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
                     <li>Designs </li>
                     <li>Life</li>
                     <li>Health</li>
                     <li>Culture</li> 
                    </ul>

                    <ul>
                    <li>History</li>
                    <li>Education</li>
                    <li>Fun</li>
                    <li>Food</li>    
                    </ul>
                </div>
            </div>


            
            <!-- Right Section - Newsletter -->
            <div class="footer-newsletter">
                <h3>Newsletter</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>

                <form action="subscribe.php" method="POST">
    <input type="email" name="email" placeholder="Email address" required>
    <button type="submit_1">Subscribe →</button>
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

            </div>
        </div>

        <!-- Bottom Section - Social Media -->
        <div class="footer-bottom">
            <p>Copyright ©2025 | All Right Reserved</p>
          
        </div>
    </footer>
    <script>
       
       /////////////  navbar ///////////
function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active"); 
  }

///////////////  

  const slider = document.getElementById('slider');
  
  const cardWidth = 320; // Adjust based on actual card width + gap
  let scrollPosition = 0;

  // Auto-slide every 4 seconds
  setInterval(() => {
    if (scrollPosition < slider.scrollWidth - slider.clientWidth) { 
      scrollPosition += cardWidth;
    } else {
      scrollPosition = 0;
    }
    slider.scrollTo({
      left: scrollPosition,
      behavior: 'smooth'
    });
  }, 3000); // 3 seconds       


  // login form 

document.addEventListener('DOMContentLoaded', function () {
  const loginBtn = document.getElementById('loginBtn');
  const signupBtn = document.getElementById('signup');
  const modal = document.getElementById('loginModal');
  const closeBtn = document.querySelector('.close');
  const showLogin = document.getElementById('showLogin');
  const showSignup = document.getElementById('showSignup');
  const loginForm = document.getElementById('loginForm');
  const signupForm = document.getElementById('signupForm');

  if (loginBtn) {
    loginBtn.addEventListener('click', () => {
      modal.style.display = 'block';
    });
  }
  if (signupBtn) {
    signupBtn.addEventListener('click', () => {
      modal.style.display = 'block';
    });
  }
 
  closeBtn.addEventListener('click', () => {
    modal.style.display = 'none';
  });

  window.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.style.display = 'none';
    }
  });

  showLogin.addEventListener('click', () => {
    loginForm.style.display = 'block';
    signupForm.style.display = 'none';
    showLogin.classList.add('active');
    showSignup.classList.remove('active');
  });

  showSignup.addEventListener('click', () => {
    loginForm.style.display = 'none';
    signupForm.style.display = 'block';
    showSignup.classList.add('active');
    showLogin.classList.remove('active');
  });
});


document.getElementById('explore-btn').addEventListener('click', function() {
  document.getElementById('loginModal').style.display = 'block';
});
document.getElementById('explor-Btn').addEventListener('click', function() {
  document.getElementById('loginModal').style.display = 'block';
});

////////////// register 

function validatePassword(input) {
    const password = input.value;
    const msg = document.getElementById('password-msg');
    const regex = {
        length: /.{8,}/,
        upper: /[A-Z]/,
        lower: /[a-z]/,
        number: /[0-9]/,
        symbol: /[\W_]/
    };

    let valid = true;
    let message = "✅ Password strength okay.";
    
    if (!regex.length.test(password)) {
        message = "❌ At least 8 characters.";
        valid = false;
    } else if (!regex.upper.test(password)) {
        message = "❌ At least one uppercase letter.";
        valid = false;
    } else if (!regex.lower.test(password)) {
        message = "❌ At least one lowercase letter.";
        valid = false;
    } else if (!regex.number.test(password)) {
        message = "❌ At least one number.";
        valid = false;
    } else if (!regex.symbol.test(password)) {
        message = "❌ At least one special character.";
        valid = false;
    }

    msg.textContent = message;
    msg.style.color = valid ? "green" : "red";
}

function suggestPassword() {
    const chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+";
    let pass = "";
    for (let i = 0; i < 12; i++) {
        pass += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.getElementById('password').value = pass;
    validatePassword(document.getElementById('password'));
}
</script>

<?php session_destroy(); ?>
</body>
</html>