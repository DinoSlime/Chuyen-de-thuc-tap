<?php
// ===============================
// 📁 Xóa danh mục (categories/delete.php)
// ===============================

// Gọi các file cần thiết
include '../../config.php';          // Cấu hình kết nối CSDL
include '../../utils/response.php';  // Hàm phản hồi JSON chuẩn
include '../../auth.php';            // Middleware kiểm tra đăng nhập

// -------------------------------
// 🧱 Kiểm tra người dùng đã đăng nhập
// -------------------------------
if (!isset($_SESSION['user_id'])) {
    responseJSON(false, "Bạn chưa đăng nhập");
    exit;
}

$user_id = $_SESSION['user_id']; // Lấy ID người dùng hiện tại

// -------------------------------
// 📥 Nhận dữ liệu gửi từ client
// -------------------------------
$data = json_decode(file_get_contents("php://input"), true);
$id = intval($data['id'] ?? 0); // Ép kiểu về số nguyên

// -------------------------------
// ⚠️ Kiểm tra dữ liệu hợp lệ
// -------------------------------
if ($id <= 0) {
    responseJSON(false, "ID không hợp lệ");
    exit;
}

// -------------------------------
// 🗑️ Xử lý xóa danh mục trong CSDL
// -------------------------------
try {
    // Chuẩn bị truy vấn DELETE an toàn
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ? AND user_id = ?");
    if (!$stmt) {
        throw new Exception("Lỗi prepare: " . $conn->error);
    }

    // Gán giá trị cho tham số truy vấn (id, user_id)
    $stmt->bind_param("ii", $id, $user_id);

    // Thực thi câu lệnh
    if (!$stmt->execute()) {
        throw new Exception("Lỗi execute: " . $stmt->error);
    }

    // -------------------------------
    // 🧩 Kiểm tra kết quả xóa
    // -------------------------------
    if ($stmt->affected_rows === 0) {
        // Không có dòng nào bị xóa → có thể ID sai hoặc không thuộc user
        responseJSON(false, "Không tìm thấy danh mục hoặc bạn không có quyền xóa");
    } else {
        responseJSON(true, "Xóa danh mục thành công");
    }

    // Đóng statement
    $stmt->close();

} catch (Exception $e) {
    // -------------------------------
    // ❌ Bắt lỗi và trả phản hồi JSON
    // -------------------------------
    responseJSON(false, "Lỗi server: " . $e->getMessage());
}
