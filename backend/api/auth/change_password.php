<?php
// backend/api/auth/change_password.php
include '../../config.php';
include '../../utils/response.php';
include '../../auth.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);

$old = $data['old_password'] ?? '';
$new = $data['new_password'] ?? '';
$confirm = $data['confirm_password'] ?? '';

if (!$old || !$new || !$confirm) responseJSON(false, "Các trường mật khẩu không được để trống");
if ($new !== $confirm) responseJSON(false, "Mật khẩu mới không khớp");

// Lấy hash hiện tại
$stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$hash = $stmt->get_result()->fetch_assoc()['password'];
$stmt->close();

if (!password_verify($old, $hash)) responseJSON(false, "Mật khẩu cũ không đúng");

// Cập nhật mật khẩu mới
$newHash = password_hash($new, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
$stmt->bind_param("si", $newHash, $user_id);
$ok = $stmt->execute();
$stmt->close();

if ($ok) responseJSON(true, "Đổi mật khẩu thành công");
else responseJSON(false, "Đổi mật khẩu thất bại: " . $conn->error);
