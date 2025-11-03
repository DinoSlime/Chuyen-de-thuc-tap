<?php
// =======================
// 🔒 QUẢN LÝ PHIÊN LÀM VIỆC (SESSION)
// =======================

// Chỉ khởi tạo session nếu chưa có (tránh lỗi "session already started")
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =======================
// 🔐 HÀM KIỂM TRA ĐĂNG NHẬP
// =======================

/**
 * Kiểm tra xem người dùng đã đăng nhập hay chưa.
 * Nếu chưa, trả về mã lỗi 401 và dừng chương trình.
 */
function requireLogin() {   
    

    if (!isset($_SESSION['user_id'])) {
        // Trả về mã HTTP 401 (Unauthorized)
        http_response_code(401);

        // Trả về dữ liệu JSON để frontend xử lý dễ hơn
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            "success" => false,
            "message" => "Bạn chưa đăng nhập"
        ]);

        // Dừng thực thi tiếp mã PHP phía dưới
        exit;
    }
}
