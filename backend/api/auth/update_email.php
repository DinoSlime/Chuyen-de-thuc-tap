<?php
// backend/api/auth/update_email.php
include '../../config.php';
include '../../utils/response.php';
include '../../auth.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);
$email = trim($data['email'] ?? '');

if (!$email) responseJSON(false, "Email không được để trống");

// Kiểm tra tồn tại
$stmt_check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$stmt_check->bind_param("si", $email, $user_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();
if ($result_check->num_rows > 0) responseJSON(false, "Email đã được sử dụng");
$stmt_check->close();

// Cập nhật
$stmt = $conn->prepare("UPDATE users SET email = ? WHERE id = ?");
$stmt->bind_param("si", $email, $user_id);
$ok = $stmt->execute();
$stmt->close();

if ($ok) responseJSON(true, "Cập nhật email thành công");
else responseJSON(false, "Cập nhật email thất bại: " . $conn->error);
