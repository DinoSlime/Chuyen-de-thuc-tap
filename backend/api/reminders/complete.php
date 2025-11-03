<?php
include '../../config.php';
include '../../utils/response.php';
include '../../auth.php';

// 🔹 Nhận dữ liệu JSON từ client
$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? 0;
$user_id = $_SESSION['user_id'] ?? null;

// 🔹 Kiểm tra dữ liệu đầu vào và trạng thái đăng nhập
if (!$id || !$user_id) {
    responseJSON(false, "Thiếu ID hoặc chưa đăng nhập");
}

// 🔹 Kiểm tra reminder có thuộc về user hiện tại hay không,
// đồng thời lấy trạng thái hiện tại của reminder
$check = $conn->prepare("SELECT status FROM reminders WHERE id=? AND user_id=? LIMIT 1");
if (!$check) {
    responseJSON(false, "Lỗi prepare: " . $conn->error);
}

$check->bind_param("ii", $id, $user_id);
$check->execute();
$result = $check->get_result();

// 🔹 Nếu không tìm thấy bản ghi hoặc không có quyền
if ($result->num_rows == 0) {
    responseJSON(false, "Không tìm thấy hoặc không có quyền cập nhật");
}

// 🔹 Lấy trạng thái hiện tại (pending / completed)
$row = $result->fetch_assoc();
$currentStatus = $row['status'];
$check->close();

// 🔹 Đảo trạng thái: nếu completed → pending, ngược lại thì completed
$newStatus = ($currentStatus === 'completed') ? 'pending' : 'completed';

// 🔹 Cập nhật lại trạng thái mới vào cơ sở dữ liệu
$stmt = $conn->prepare("UPDATE reminders SET status=? WHERE id=? AND user_id=?");
if (!$stmt) {
    responseJSON(false, "Lỗi prepare: " . $conn->error);
}

$stmt->bind_param("sii", $newStatus, $id, $user_id);

// 🔹 Thực thi và phản hồi kết quả
if ($stmt->execute()) {
    responseJSON(true, "Cập nhật trạng thái thành công", ["status" => $newStatus]);
} else {
    responseJSON(false, "Cập nhật thất bại: " . $stmt->error);
}

// 🔹 Dọn dẹp tài nguyên
$stmt->close();
$conn->close();
?>
