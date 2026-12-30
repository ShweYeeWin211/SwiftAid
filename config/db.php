<?php
// SwiftAid - MySQL Database Connection (XAMPP)

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "swiftaid_db";

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Database ချိတ်ဆက်မှု မအောင်မြင်ပါ: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>