<?php
// เริ่มต้นเซสชัน
session_start();

// ตรวจสอบว่าผู้ใช้เข้าสู่ระบบแล้วหรือไม่
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // ถ้ายังไม่ได้เข้าสู่ระบบ ให้ส่งไปหน้า login
    exit();
}

// กำหนดข้อมูลการเชื่อมต่อ MySQL
$servername = "localhost";  // ชื่อเซิร์ฟเวอร์
$username = "root";         // ชื่อผู้ใช้ MySQL
$password = "";             // รหัสผ่าน MySQL
$dbname = "HappyRetiree_DB";  // ชื่อฐานข้อมูลที่คุณสร้าง

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ดึงข้อมูลผู้ใช้จากฐานข้อมูล
$user_id = $_SESSION['user_id']; // สมมติว่ามี user_id ในเซสชัน
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลส่วนตัว</title>
    <link rel="stylesheet" href="styles.css"> <!-- เชื่อมโยงกับไฟล์ CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .profile-container {
            display: flex; /* ใช้ flexbox เพื่อจัดการ layout */
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .profile-details {
            flex: 2; /* ขยายให้ด้านซ้ายเต็มพื้นที่ */
            padding: 20px;
        }
        .profile-image {
            flex: 1; /* ขยายให้ด้านขวาขนาดคงที่ */
            background-color: #eaeaea; /* สีพื้นหลัง */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .profile-image img {
            width: 150px; /* ขนาดรูปโปรไฟล์ */
            height: 150px;
            border-radius: 50%; /* ทำให้รูปเป็นวงกลม */
            object-fit: cover; /* ปรับขนาดรูปให้พอดีกับกรอบ */
        }
        .profile-image h2 {
            margin-top: 10px;
            font-size: 20px;
        }
        .profile-details p {
            margin: 5px 0;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-details">
            <h1>ข้อมูลส่วนตัว</h1>
            <p><strong>ชื่อ:</strong> <?php echo htmlspecialchars($user['firstname']); ?></p>
            <p><strong>นามสกุล:</strong> <?php echo htmlspecialchars($user['lastname']); ?></p>
            <p><strong>อีเมล:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>วันเกิด:</strong> <?php echo htmlspecialchars(date("d-m-Y", strtotime($user['birthdate']))); ?></p>
            <p><strong>วันที่ลงทะเบียน:</strong> <?php echo htmlspecialchars(date("d-m-Y", strtotime($user['created_at']))); ?></p>
        </div>
        <div class="profile-image">
            <img src="image/profile.jpg" alt="Profile Image"> <!-- เปลี่ยนเป็นเส้นทางรูปโปรไฟล์ที่ถูกต้อง -->
            <h2><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></h2>
        </div>
    </div>
    <div style="margin-top: 20px;">
        <a href="edit_profile.php">แก้ไขข้อมูลส่วนตัว</a>
        <a href="logout.php">ออกจากระบบ</a>
    </div>
</body>
</html>
