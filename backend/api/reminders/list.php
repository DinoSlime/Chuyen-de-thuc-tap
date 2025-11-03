<?php
session_start();
include '../../config.php';
include '../../utils/response.php';
include '../../auth.php';


if (!isset($_SESSION['user_id'])) {
    responseJSON(false, "Bạn chưa đăng nhập");
    exit;
}

$user_id = $_SESSION['user_id']; // Lấy ID người dùng đang đăng nhập
// 🔹 Câu truy vấn lấy danh sách nhắc nhở của người dùng
$sql = "
    SELECT 
        r.id, 
        r.title, 
        r.content, 
        r.due_date, 
        r.priority, 
        r.status,
        r.category_id, 
        c.name AS category_name
    FROM reminders r
    LEFT JOIN categories c ON r.category_id = c.id
    WHERE r.user_id = ?
    ORDER BY r.due_date ASC
";

// 🔹 Chuẩn bị câu lệnh truy vấn
$stmt = $conn->prepare($sql);
if (!$stmt) {
    responseJSON(false, "Lỗi hệ thống: " . $conn->error);
}

// 🔹 Gán giá trị user_id vào truy vấn
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// 🔹 Duyệt kết quả và đưa vào mảng JSON trả về
$reminders = [];
while ($row = $result->fetch_assoc()) {
    $reminders[] = [
        "id"            => $row["id"],
        "title"         => $row["title"],
        "content"       => $row["content"],
        "due_date"      => $row["due_date"],
        "priority"      => $row["priority"],
        "status"        => $row["status"],
        "category_id"   => $row["category_id"],
        "category_name" => $row["category_name"] ?? null
    ];
}

// 🔹 Trả kết quả dạng JSON cho client
responseJSON(true, "Danh sách nhắc nhở", $reminders);
?>
