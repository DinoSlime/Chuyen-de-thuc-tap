<?php
// =======================
// 📝 XỬ LÝ ĐĂNG KÝ NGƯỜI DÙNG
// =======================

// Khởi tạo session (nếu chưa có)
session_start();

// Nạp file cấu hình và tiện ích
include '../../config.php';         // Kết nối database
include '../../utils/response.php'; // Hàm phản hồi JSON

// Nhận dữ liệu JSON từ frontend (fetch POST)
$data = json_decode(file_get_contents("php://input"), true);

// Lấy và làm sạch dữ liệu người dùng nhập
$username         = trim($data['username'] ?? '');
$email            = trim($data['email'] ?? '');
$password         = trim($data['password'] ?? '');
$confirmPassword  = trim($data['confirmPassword'] ?? '');

// =======================
// 🔎 1️⃣ KIỂM TRA DỮ LIỆU NHẬP
// =======================
if (!$username || !$email || !$password || !$confirmPassword) {
    responseJSON(false, "Vui lòng nhập đầy đủ thông tin");
}

if ($password !== $confirmPassword) {
    responseJSON(false, "Mật khẩu nhập lại không khớp");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    responseJSON(false, "Email không hợp lệ");
}

// =======================
// 🔍 2️⃣ KIỂM TRA TÊN ĐĂNG NHẬP / EMAIL ĐÃ TỒN TẠI
// =======================
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();

$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $stmt->close();
    responseJSON(false, "Tên đăng nhập hoặc email đã tồn tại");
}
$stmt->close();

// =======================
// 🔐 3️⃣ MÃ HÓA MẬT KHẨU VÀ LƯU VÀO DATABASE
// =======================
$hashed = password_hash($password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashed);

if ($stmt->execute()) {
    responseJSON(true, "Đăng ký thành công");
} else {
    responseJSON(false, "Lỗi khi đăng ký: " . $stmt->error);
}

// Đóng kết nối
$stmt->close();
$conn->close();
