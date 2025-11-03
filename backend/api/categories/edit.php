<?php
// ===============================
// 📁 Sửa danh mục (categories/edit.php)
// ===============================

// Gọi các file cần thiết
include '../../config.php';          // Kết nối CSDL
include '../../utils/response.php';  // Hàm phản hồi JSON chuẩn
include '../../auth.php';            // Kiểm tra đăng nhập

// -------------------------------
// 🧱 Kiểm tra người dùng đã đăng nhập
// -------------------------------
if (!isset($_SESSION['user_id'])) {
    responseJSON(false, "Bạn chưa đăng nhập");
    exit;
}

$user_id = intval($_SESSION['user_id']); // ID của người dùng hiện tại

// -------------------------------
// 📥 Nhận dữ liệu JSON từ client
// -------------------------------
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    responseJSON(false, "Không nhận được dữ liệu JSON hợp lệ");
    exit;
}

// Lấy giá trị từ dữ liệu gửi lên
$id   = intval($data['id'] ?? 0);    // ID danh mục cần sửa
$name = trim($data['name'] ?? '');   // Tên danh mục mới

// -------------------------------
// ⚠️ Kiểm tra dữ liệu đầu vào
// -------------------------------
if ($id <= 0 || $name === '') {
    responseJSON(false, "Dữ liệu không hợp lệ");
    exit;
}

// -------------------------------
// 📝 Thực hiện truy vấn UPDATE
// -------------------------------
try {
    // Chuẩn bị câu lệnh UPDATE an toàn
    $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ? AND user_id = ?");
    if (!$stmt) {
        throw new Exception("Lỗi prepare: " . $conn->error);
    }

    // Gán tham số vào câu lệnh
    $stmt->bind_param("sii", $name, $id, $user_id);

    // Thực thi truy vấn
    if (!$stmt->execute()) {
        throw new Exception("Lỗi execute: " . $stmt->error);
    }

    // -------------------------------
    // ✅ Trả phản hồi JSON
    // -------------------------------
    // (Kể cả affected_rows = 0 vẫn coi là thành công, vì có thể người dùng không đổi gì)
    responseJSON(true, "Sửa danh mục thành công");

    // Đóng statement
    $stmt->close();

} catch (Exception $e) {
    // -------------------------------
    // ❌ Bắt lỗi và phản hồi cho client
    // -------------------------------
    responseJSON(false, "Lỗi server: " . $e->getMessage());
}
