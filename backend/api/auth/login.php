<?php
// =======================
// 🔐 XỬ LÝ ĐĂNG NHẬP NGƯỜI DÙNG
// =======================

// Bắt đầu session (để lưu thông tin người dùng)
session_start();

// Gọi file cấu hình & hàm hỗ trợ phản hồi JSON
include '../../config.php';
include '../../utils/response.php';

// =======================
// 📥 NHẬN DỮ LIỆU TỪ FRONTEND
// =======================

// Lấy dữ liệu JSON từ body của request
$data = json_decode(file_get_contents("php://input"), true);

// Lấy username và password, loại bỏ khoảng trắng đầu/cuối
$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

// Kiểm tra dữ liệu đầu vào
if (!$username || !$password) {
    responseJSON(false, "Vui lòng nhập đầy đủ thông tin");
}

// =======================
// 🔎 KIỂM TRA TÀI KHOẢN TRONG DATABASE
// =======================

// Chuẩn bị truy vấn (chống SQL Injection)
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
if (!$stmt) {
    responseJSON(false, "Lỗi hệ thống: " . $conn->error);
}

$stmt->bind_param("s", $username);
$stmt->execute();

// Lấy kết quả truy vấn
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// =======================
// ✅ XÁC THỰC MẬT KHẨU
// =======================

if ($user && password_verify($password, $user['password'])) {
    // Lưu thông tin đăng nhập vào session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];

    // Gửi phản hồi thành công về frontend
    responseJSON(true, "Đăng nhập thành công", [
        "id" => $user['id'],
        "username" => $user['username'],
        "session_id" => session_id() // Có thể dùng để debug
    ]);

} else {
    // Nếu sai mật khẩu hoặc tài khoản không tồn tại
    responseJSON(false, "Sai tài khoản hoặc mật khẩu");
}
