<?php
// backend/api/auth/profile.php
include '../../config.php';
include '../../utils/response.php';
include '../../auth.php';

requireLogin(); // đảm bảo user đã đăng nhập

$user_id = $_SESSION['user_id'];

// Lấy thông tin user
$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($user) {
    responseJSON(true, "Thông tin user", $user);
} else {
    responseJSON(false, "Không tìm thấy user");
}
