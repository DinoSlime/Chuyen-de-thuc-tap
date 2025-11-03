<?php
// ===============================
// 📁 Lấy danh sách danh mục (categories/list.php)
// ===============================

// Gọi các file cần thiết
include '../../config.php';          // Cấu hình kết nối CSDL
include '../../utils/response.php';  // Hàm phản hồi JSON chuẩn
include '../../auth.php';            // Kiểm tra đăng nhập

// -------------------------------
// 🧱 Kiểm tra đăng nhập
// -------------------------------
if (!isset($_SESSION['user_id'])) {
    responseJSON(false, "Bạn chưa đăng nhập");
    exit;
}

$user_id = $_SESSION['user_id']; // Lấy ID người dùng đang đăng nhập

// -------------------------------
// 📄 Câu truy vấn: lấy danh mục theo user hiện tại
// -------------------------------
$sql = "
    SELECT id, name 
    FROM categories 
    WHERE user_id = ? 
    ORDER BY name ASC
";

try {
    // Chuẩn bị truy vấn an toàn (prepared statement)
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Lỗi prepare: " . $conn->error);
    }

    // Gắn giá trị user_id vào câu truy vấn
    $stmt->bind_param("i", $user_id);

    // Thực thi truy vấn
    if (!$stmt->execute()) {
        throw new Exception("Lỗi execute: " . $stmt->error);
    }

    // Lấy kết quả trả về
    $result = $stmt->get_result();
    $categories = [];

    // Lặp qua từng hàng kết quả để tạo mảng danh mục
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }

    // Đóng statement
    $stmt->close();

    // -------------------------------
    // ✅ Phản hồi JSON về client
    // -------------------------------
    responseJSON(true, "Danh sách danh mục", $categories);

} catch (Exception $e) {
    // -------------------------------
    // ❌ Bắt lỗi và phản hồi JSON
    // -------------------------------
    responseJSON(false, "Lỗi server: " . $e->getMessage());
}
