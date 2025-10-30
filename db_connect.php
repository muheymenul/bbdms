<?php
// db_connect.php
// এখানে ডাটাবেস কানেকশন সেটআপ
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "bloodbank";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>