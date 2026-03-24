<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = new mysqli("localhost", "root", "", "contactus1");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $name = isset($_POST['Name']) ? htmlspecialchars($_POST['Name']) : '';
    $email = isset($_POST['Email']) ? htmlspecialchars($_POST['Email']) : '';
    $user_message = isset($_POST['Message']) ? htmlspecialchars($_POST['Message']) : '';

    if (empty($name) || empty($email) || empty($user_message)) {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_form (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $user_message);

        if ($stmt->execute()) {
            $message = "Thank you! Your message has been sent successfully.";
        } else {
            $message = "Error submitting message: " . $stmt->error;
        }

        $stmt->close();
    }

    $conn->close();
}
?>

