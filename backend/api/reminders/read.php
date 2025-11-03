<?php
session_start();
include '../../config.php'; // Cung cấp $conn (mysqli)
include '../../utils/response.php'; // Cung cấp responseJSON()
include '../../auth.php'; // Kiểm tra xác thực

// 1. Kiểm tra đăng nhập (giống file của bạn)
if (!isset($_SESSION['user_id'])) {
    responseJSON(false, "Bạn chưa đăng nhập");
    exit;
}
$user_id = $_SESSION['user_id'];

// 2. Lấy tham số tìm kiếm gộp 'q' (query)
$query = $_GET['q'] ?? '';

// 3. Xây dựng câu lệnh SQL và tham số động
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
";

// Mảng chứa các tham số sẽ được bind
$params = [];
$types = "i"; // 'i' cho user_id
$params[] = $user_id;

// 4. Thêm điều kiện tìm kiếm gộp NẾU $query không rỗng
if (!empty($query)) {
    $sql .= " AND (r.title LIKE ? OR c.name LIKE ? OR r.priority LIKE ?)";
    
    $types .= "sss"; // Thêm 3 kiểu 'string'
    
    $likeQuery = "%" . $query . "%";
    $params[] = $likeQuery;
    $params[] = $likeQuery;
    $params[] = $likeQuery;
}

// 5. Thêm ORDER BY ở cuối
$sql .= " ORDER BY r.due_date ASC";

// 6. Chuẩn bị câu lệnh (dùng $conn từ config.php)
$stmt = $conn->prepare($sql);
if (!$stmt) {
    responseJSON(false, "Lỗi hệ thống (prepare): " . $conn->error);
}

// 7. Bind các tham số một cách động
// (Sử dụng toán tử '...' để gán mảng $params vào bind_param)
if (count($params) > 0) {
    $stmt->bind_param($types, ...$params);
}

// 8. Thực thi và lấy kết quả
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    responseJSON(false, "Lỗi hệ thống (execute): " . $stmt->error);
}

// 9. Duyệt kết quả (giống file của bạn)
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

// 10. Trả kết quả (thay đổi message để biết là đang tìm kiếm)
$message = !empty($query) ? "Kết quả tìm kiếm" : "Danh sách nhắc nhở";
responseJSON(true, $message, $reminders);
?>