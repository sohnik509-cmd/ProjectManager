<?php

$host = "localhost";      // server name
$user = "root";           // default XAMPP user
$password = "";           // default password (empty in XAMPP)
$database = "project_management";  // database name

// Create connection
$conn = mysqli_connect($host, $user, $password, $database);

// Check connection
if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>