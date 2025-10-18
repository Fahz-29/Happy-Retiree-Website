<?php
// กำหนดข้อมูลการเชื่อมต่อ MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "HappyRetiree_DB";

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตรวจสอบว่ามีการส่งฟอร์มหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // สร้าง SQL เพื่อตรวจสอบข้อมูลอีเมล
    $sql = "SELECT password FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // หากพบอีเมลในฐานข้อมูล
        $row = $result->fetch_assoc();
        // ตรวจสอบรหัสผ่าน
        if (password_verify($password, $row['password'])) {
            // เข้าสู่ระบบสำเร็จ
            header("Location: welcome.php"); // เปลี่ยนไปยังหน้าที่ต้องการหลังจากเข้าสู่ระบบสำเร็จ
            exit();
        } else {
            // รหัสผ่านไม่ถูกต้อง
            echo "รหัสผ่านหรืออีเมลของท่านไม่ถูกต้อง";
        }
    } else {
        // อีเมลไม่ถูกต้อง
        echo "รหัสผ่านหรืออีเมลของท่านไม่ถูกต้อง";
    }
}

// ปิดการเชื่อมต่อ
$conn->close();
?>



<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เว็บแอปพลิเคชัน</title>
    <link rel="stylesheet" href="Login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <img src="image/logo.png" alt="Logo" class="logo">
            <h1>LOGIN</h1>
            <form method="post" action="login.php"> <!-- ตั้งค่า action ให้ไปยังไฟล์ login.php -->
    <label for="email">EMAIL</label>
    <input type="text" id="email" name="email" placeholder="Enter your email" required>
    
    <label for="password">PASSWORD</label>
    <input type="password" id="password" name="password" placeholder="Enter your password" required>
    
    <button type="submit" class="login-btn">Log in</button>
    
    <a href="#" class="forgot-password">Forgot Password?</a>
    <a href="Register.php" class="signup">Signup !</a>
</form>
        </div>
    </div>
</body>
</html>
