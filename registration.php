<?php
include("connect.php");
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// password hash
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$conn = new mysqli("localhost", "root", "", "registration_form");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// check email already exists
$stmt = $conn->prepare("SELECT * FROM register WHERE E_mail = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Email already registered!";
} else {

    $stmt = $conn->prepare("INSERT INTO register (name, E_mail, Password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashed_password);

    if ($stmt->execute()) {
        echo "Registration Successful!";
    } else {
        echo "Error: " . $stmt->error;
    }
}

?>