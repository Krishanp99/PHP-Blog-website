<?php
session_start();
include "../connection/Database.php";

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
} 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = $_POST['name'];
    $password = $_POST['password'];

    // Basic validation
    if (!empty($name) && !empty($password)) {

        // Check if name already exists (password shouldn't be checked for duplicates!)
        $check_sql = "SELECT * FROM admin WHERE name = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "s", $name);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {
            echo "<script>alert('Name already taken.');</script>";
        } else {
            // Hash the password before saving
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert_sql = "INSERT INTO admin (name, password) VALUES (?, ?)";
            $insert_stmt = mysqli_prepare($conn, $insert_sql);
            mysqli_stmt_bind_param($insert_stmt, "ss", $name, $hashed_password);

            if (mysqli_stmt_execute($insert_stmt)) {
                echo "<script>alert('Registered successfully!'); window.location.href='admin_login.php';</script>";
                exit();
            } else {
                echo "<script>alert('Error during registration.');</script>";
            }
        }
    } else {
        echo "<script>alert('Please fill all fields.');</script>";
    }
}
?>






<!-- 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Registration</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #f9f9f9;
      display: flex;
      height: 100vh;
      align-items: center;
      justify-content: center;
      margin: 0;
    }

    .register-container {
      background: #fff;
      padding: 40px;
      width: 100%;
      max-width: 450px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .register-container h2 {
      text-align: center;
      margin-bottom: 25px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #2ecc71;
      color: #fff;
      font-size: 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background-color: #27ae60;
    }

    .message {
      text-align: center;
      color: red;
      margin-top: 15px;
    }

    .login-link {
      text-align: center;
      margin-top: 15px;
    }

    .login-link a {
      color: #2ecc71;
      text-decoration: none;
      font-size: 16px;
    }

    .login-link a:hover {
      color: #27ae60;
    }
  </style>
</head>
<body>

  <div class="register-container">
    <h2>Admin Registration</h2>
    <form action="admin_register.php" method="POST">
      <div class="form-group">
        <label for="name">name</label>
        <input type="text" name="name" id="name" required placeholder="Enter name">
      </div>

     

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required placeholder="Enter password">
      </div>

      <button type="submit">Register</button>
    </form>

    <div class="login-link">
      <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
  </div>

  <?php session_destroy(); ?>
</body>
</html> -->
