


<?php
session_start();
include 'connection/Database.php'; // Assumes $conn is MySQLi procedural

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Use password_verify to check hashed password
        if (password_verify($password, $row['password'])) {
            // Login successful
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['user_name'] = $row['name'];

            echo "<script>window.location.href = 'view.php';</script>";
            exit();
        } else {
            echo "<script>
                alert('Incorrect password!');
                window.location.href = 'index.php?showLogin=1&error=password';
            </script>";
            exit();
        }
    } else {
        echo "<script>
            alert('Email not found!');
            window.location.href = 'index.php?showLogin=1&error=email';
        </script>";
        exit();
    }
}
?>
