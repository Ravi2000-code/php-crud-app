<?php
// config.php
$host = 'localhost';
$user = 'root';
$pass = '';      // default for XAMPP; change if you set a password
$db   = 'crud_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
