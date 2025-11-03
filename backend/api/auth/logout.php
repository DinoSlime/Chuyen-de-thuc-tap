<?php
// =======================
// 🚪 XỬ LÝ ĐĂNG XUẤT NGƯỜI DÙNG
// =======================

// Bắt đầu session (để có thể hủy)
session_start();

// Gọi hàm phản hồi JSON dùng chung
include '../../utils/response.php';

// Hủy toàn bộ session (xóa dữ liệu đăng nhập)
session_destroy();

// Trả phản hồi JSON về cho frontend
responseJSON(true, "Đăng xuất thành công");
