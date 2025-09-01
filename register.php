<?php
session_start();
include "connection/Database.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($name) && !empty($email) && !empty($password)) {
        // Validate password format
        if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#+\-_])[A-Za-z\d@$!%*?&#+\-_]{8,}$/", $password)) {
            echo "<script>alert('Password must be at least 8 characters and include a lowercase letter, uppercase letter, number, and symbol.'); window.location.href='register.php';</script>";
            exit();
        }

        $check_sql = "SELECT * FROM users WHERE name = ? OR email = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "ss", $name, $email);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {
            echo "<script>alert('Name or email already taken.'); window.location.href='register.php';</script>";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert_sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $insert_stmt = mysqli_prepare($conn, $insert_sql);
            mysqli_stmt_bind_param($insert_stmt, "sss", $name, $email, $hashed_password);

            if (mysqli_stmt_execute($insert_stmt)) {
                echo "<script>alert('Registered successfully!'); window.location.href='index.php?showLogin=1';</script>";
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
