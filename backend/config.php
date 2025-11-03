<?php
// =======================
// ⚙️ CẤU HÌNH KẾT NỐI DATABASE
// =======================

// Thông tin máy chủ MySQL web deploy
$host = "sql100.infinityfree.com";       // 🔹 Tên host (thường là localhost)
$user = "if0_40100882";            // 🔹 Tên người dùng MySQL
$pass = "UhXuxGpaSYub";                // 🔹 Mật khẩu (điền nếu có)
$db   = "if0_40100882_testwebnhacnho";    // 🔹 Tên cơ sở dữ liệu


// localhost
//$host = "localhost"; 
//$user = "root"; 
//$pass = ""; 
//$db   = "if0_40100882_testwebnhacnho";

// =======================
// 🔗 TẠO KẾT NỐI VỚI MYSQL (MySQLi - hướng đối tượng)
// =======================
$conn = new mysqli($host, $user, $pass, $db);

// Kiểm tra lỗi kết nối
if ($conn->connect_error) {
    die("❌ Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập bảng mã UTF-8 để xử lý tiếng Việt có dấu
$conn->set_charset("utf8mb4");

// =======================
// ⚠️ CẤU HÌNH XỬ LÝ LỖI
// =======================

// Tắt hiển thị lỗi trực tiếp ra trình duyệt (bảo mật hơn)
//ini_set('display_errors', 0);
//ini_set('display_startup_errors', 0);

// Bật ghi log lỗi vào file
//ini_set('log_errors', 1);
error_reporting(E_ALL);

// Đường dẫn file log (sẽ lưu lỗi PHP tại đây)
// 👉 đảm bảo file `php-error.log` tồn tại hoặc PHP có quyền ghi file
//ini_set('error_log', __DIR__ . '/php-error.log');

?>
