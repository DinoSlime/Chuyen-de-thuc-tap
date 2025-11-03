<?php
session_start();
include '../../config.php';
include '../../utils/response.php';
include '../../auth.php';

// 🔹 Lấy ID người dùng hiện tại từ session
$user_id = $_SESSION['user_id'];

// 🔹 Nhận dữ liệu JSON từ client
$data = json_decode(file_get_contents("php://input"), true);

$id          = intval($data['id'] ?? 0);
$title       = trim($data['title'] ?? '');
$content     = trim($data['content'] ?? '');
$due_date    = $data['due_date'] ?? null;
$priority    = $data['priority'] ?? 'Trung bình';
$category_id = !empty($data['category_id']) ? intval($data['category_id']) : null;

// 🔹 Kiểm tra dữ liệu đầu vào
if ($id <= 0 || $title === '') {
    responseJSON(false, "Thiếu dữ liệu hoặc tiêu đề rỗng");
}

// 🔹 Câu lệnh SQL cập nhật reminder (chỉ cho phép của đúng user)
$sql = "UPDATE reminders 
        SET title = ?, content = ?, due_date = ?, priority = ?, category_id = ?
        WHERE id = ? AND user_id = ?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    responseJSON(false, "Lỗi hệ thống: " . $conn->error);
}

// 🔹 Gán giá trị cho các tham số trong câu lệnh SQL
$stmt->bind_param("sssssii", $title, $content, $due_date, $priority, $category_id, $id, $user_id);

// 🔹 Thực thi truy vấn và phản hồi kết quả
if ($stmt->execute()) {
    responseJSON(true, "Cập nhật nhắc nhở thành công");
} else {
    responseJSON(false, "Lỗi cập nhật: " . $stmt->error);
}

// 🔹 Dọn dẹp tài nguyên
$stmt->close();
$conn->close();
?>
