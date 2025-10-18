<?php
$servername = "localhost";  // หรือใช้ชื่อเซิร์ฟเวอร์ที่เชื่อมต่อ
$username = "root";         // ชื่อผู้ใช้ของ MySQL
$password = "";             // รหัสผ่านของ MySQL (ตามค่าเริ่มต้นของ XAMPP/MAMP/WAMP)
$dbname = "HappyRetiree_DB";  // ชื่อฐานข้อมูลที่คุณสร้าง

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully";
?>