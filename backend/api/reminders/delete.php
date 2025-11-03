<?php
include '../../config.php';
include '../../utils/response.php';
include '../../auth.php';

// 🔹 Nhận dữ liệu JSON từ client
$data = json_decode(file_get_contents("php://input"), true);
$id = (int)($data['id'] ?? 0);
$user_id = $_SESSION['user_id'] ?? null;

// 🔹 Kiểm tra dữ liệu đầu vào và đăng nhập
if (!$id || !$user_id) {
    responseJSON(false, "Thiếu ID hoặc chưa đăng nhập");
}

// 🔹 Kiểm tra reminder có thuộc về user hiện tại không
$check = $conn->prepare("SELECT id FROM reminders WHERE id=? AND user_id=? LIMIT 1");
if (!$check) {
    responseJSON(false, "Lỗi prepare: " . $conn->error);
}

$check->bind_param("ii", $id, $user_id);
$check->execute();
$result = $check->get_result();

// 🔹 Nếu không tìm thấy reminder hoặc không có quyền xóa
if ($result->num_rows == 0) {
    $check->close();
    responseJSON(false, "Không tìm thấy hoặc không có quyền xóa");
}

$check->close();

// 🔹 Thực hiện xóa reminder
$stmt = $conn->prepare("DELETE FROM reminders WHERE id=? AND user_id=?");
if (!$stmt) {
    responseJSON(false, "Lỗi prepare: " . $conn->error);
}

$stmt->bind_param("ii", $id, $user_id);

// 🔹 Thực thi xóa và phản hồi kết quả
if ($stmt->execute()) {
    responseJSON(true, "Xóa thành công");
} else {
    responseJSON(false, "Xóa thất bại: " . $stmt->error);
}

// 🔹 Dọn dẹp tài nguyên
$stmt->close();
$conn->close();
?>
