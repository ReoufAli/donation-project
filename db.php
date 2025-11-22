<?php
$host = 'localhost';
$user = 'root'; 
$pass = ''; 
$db = 'donations_db';

$conn = new mysqli($host, $user, $pass, $db);

// فحص الاتصال
if ($conn->connect_error) {
die('Connection failed: ' . $conn->connect_error);
}

// نخلي الترميز يدعم العربي
$conn->set_charset('utf8mb4');
?>
