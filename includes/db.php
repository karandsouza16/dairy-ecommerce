<?php
$host = "localhost";
$username = "root";
$password = ""; 
$database = "dairy_ecommerce";
$port = 8080; 

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die(" Connection failed: " . $conn->connect_error);
} else {
    // echo " Database connected successfully!";
}
?>
