<?php
session_start();
include '../../config.php';
include '../../utils/response.php';
include '../../auth.php';

// 🔹 Lấy user_id từ session (người dùng hiện tại)
$user_id = $_SESSION['user_id'];

// 🔹 Đọc dữ liệu JSON từ request body
$data = json_decode(file_get_contents("php://input"), true);

// 🔹 Lấy các trường dữ liệu và xử lý an toàn
$title       = trim($data['title'] ?? '');
$content     = trim($data['content'] ?? '');
$due_date    = $data['due_date'] ?? null;
$priority    = $data['priority'] ?? 'Trung bình';
$category_id = !empty($data['category_id']) ? intval($data['category_id']) : null; // ✅ lấy category_id nếu có

// 🔹 Kiểm tra dữ liệu bắt buộc
if ($title === '') {
    responseJSON(false, "Tiêu đề không được để trống");
}

// 🔹 Chuẩn bị câu lệnh SQL thêm nhắc nhở mới
$sql = "
    INSERT INTO reminders 
        (user_id, title, content, due_date, priority, category_id, status)
    VALUES 
        (?, ?, ?, ?, ?, ?, 0)
";

// 🔹 Chuẩn bị truy vấn
$stmt = $conn->prepare($sql);
if (!$stmt) {
    responseJSON(false, "Lỗi hệ thống: " . $conn->error);
}

// 🔹 Gắn dữ liệu vào truy vấn
$stmt->bind_param("issssi", $user_id, $title, $content, $due_date, $priority, $category_id);

// 🔹 Thực thi và trả về phản hồi
if ($stmt->execute()) {
    responseJSON(true, "Thêm nhắc nhở thành công");
} else {
    responseJSON(false, "Lỗi thêm nhắc nhở: " . $stmt->error);
}
