<?php
// ===============================
// 📁 Thêm danh mục mới (categories/add.php)
// ===============================

// Gọi các file cần thiết
include '../../config.php';          // Cấu hình kết nối CSDL
include '../../utils/response.php';  // Hàm phản hồi JSON
include '../../auth.php';            // Kiểm tra đăng nhập

// -------------------------------
// 🧱 Kiểm tra người dùng đã đăng nhập hay chưa
// -------------------------------
if (!isset($_SESSION['user_id'])) {
    responseJSON(false, "Bạn chưa đăng nhập");
    exit;
}

$user_id = $_SESSION['user_id']; // Lấy ID người dùng từ session

// -------------------------------
// 📥 Nhận dữ liệu gửi từ client (JSON)
// -------------------------------
$data = json_decode(file_get_contents("php://input"), true);
$name = trim($data['name'] ?? ''); // Lấy tên danh mục, loại bỏ khoảng trắng

// -------------------------------
// ⚠️ Kiểm tra dữ liệu đầu vào
// -------------------------------
if ($name === '') {
    responseJSON(false, "Tên danh mục không được để trống");
    exit;
}

// -------------------------------
// 💾 Thực hiện thêm danh mục vào CSDL
// -------------------------------
try {
    // Chuẩn bị câu truy vấn an toàn
    $stmt = $conn->prepare("INSERT INTO categories (user_id, name) VALUES (?, ?)");
    if (!$stmt) {
        throw new Exception("Lỗi prepare: " . $conn->error);
    }

    // Gán giá trị cho các tham số (user_id: int, name: string)
    $stmt->bind_param("is", $user_id, $name);

    // Thực thi câu truy vấn
    if (!$stmt->execute()) {
        throw new Exception("Lỗi execute: " . $stmt->error);
    }

    // Đóng statement sau khi sử dụng
    $stmt->close();

    // -------------------------------
    // ✅ Trả phản hồi thành công
    // -------------------------------
    responseJSON(true, "Thêm danh mục thành công");

} catch (Exception $e) {
    // -------------------------------
    // ❌ Bắt lỗi và trả phản hồi JSON
    // -------------------------------
    responseJSON(false, "Lỗi server: " . $e->getMessage());
}
