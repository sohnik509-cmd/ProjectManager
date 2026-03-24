 <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<?php
// db.php include karo for database connection
include 'db.php';
session_start();

// Redirect if already logged in
if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit();
}

// Login processing
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // simple SQL (use prepared statements in real project)
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['name'];
        header("Location: dashboard.php");
        exit();
    }else{
        $error = "Invalid Email or Password";
    }
}
?>