<?php
include("connect.php"); 

$email = $_POST['email'];
$password = $_POST['password'];

$conn = new mysqli("localhost", "root", "", "registration_form");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("SELECT * FROM register WHERE E_mail = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();

    if (password_verify($password, $data['Password'])) {
        header("Location: home.html");
        exit();
    } else {
        echo "Wrong Password!";
    }

} else {
    echo "Email not found!";
}

?>