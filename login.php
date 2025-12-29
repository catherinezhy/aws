<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
header('Content-Type: text/html; charset=utf-8');

// ====== RDS INFO (SỬA Ở ĐÂY) ======
$servername = "database-server-lad7.cetjedgwlgms.us-east-1.rds.amazonaws.com";
$dbuser     = "admin";
$dbpass     = "hea122003";   // mật khẩu RDS của em
$dbname     = "myDB";        // tên DB của em (ví dụ lab7db thì đổi lại)

// ====== CONNECT ======
$message = "";
try {
    $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("❌ Lỗi kết nối DB: " . htmlspecialchars($e->getMessage()));
}

// ====== HANDLE LOGIN ======
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $u = $_POST["username"] ?? "";
    $p = $_POST["password"] ?? "";

    // dùng prepared statement (đỡ lỗi + an toàn)
    $stmt = $conn->prepare("SELECT * FROM User WHERE username=? AND password=?");
    $stmt->bind_param("ss", $u, $p);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows > 0) {
        $message = "✅ Bạn đã đăng nhập thành công";
    } else {
        $message = "❌ Bạn đã đăng nhập không thành công";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <title>Đăng nhập</title>
</head>
<body>
  <h2>Đăng nhập</h2>

  <form method="post">
    <label>Tên đăng nhập:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Mật khẩu:</label><br>
    <input type="password" name="password" required><br><br>

    <input type="submit" value="Đăng nhập">
  </form>

  <p><?php echo $message; ?></p>
</body>
</html>
