<?php
session_start();
include ('../common/db.php'); // make sure $conn is defined here

if (isset($_POST['signup'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Get the next available ID
    $id_query = "SELECT MAX(id) as max_id FROM users";
    $id_result = mysqli_query($conn, $id_query);
    $row = mysqli_fetch_assoc($id_result);
    $next_id = ($row['max_id'] == NULL) ? 1 : $row['max_id'] + 1;

    // Insert with explicit ID
    $sql = "INSERT INTO users (id, username, email, password) VALUES ('$next_id', '$username', '$email', '$hashed_password')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        $_SESSION["user"] = ["username"=>$username,"email"=>$email,"id"=>$next_id];
        header("Location: ../index.php");
        exit(); // Important: stop script execution after redirect
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
} 
else if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // Don't escape this - we need raw password for verification
    
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Password is correct, set session and redirect
            $_SESSION["user"] = ["username"=>$user['username'],"email"=>$user['email'],"id"=>$user['id']];
            header("Location: ../index.php");
            exit(); // Important: stop script execution after redirect
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found with that email.";
    }
} 
else if (isset($_GET['logout'])) { // Simplified condition
    // Clear all session data
    session_unset();
    session_destroy();
    
    // Start a new session for flash messages if needed
    session_start();
    
    header("Location: ../index.php");
    exit(); // Important: stop script execution after redirect
}
?>