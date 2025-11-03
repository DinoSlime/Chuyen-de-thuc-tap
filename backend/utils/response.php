<?php
// =======================
// 📦 HÀM TRẢ VỀ PHẢN HỒI JSON CHUẨN
// =======================

/**
 * Gửi phản hồi JSON về cho frontend và dừng thực thi chương trình.
 *
 * @param bool $success   Trạng thái thành công (true/false)
 * @param string $message Thông báo trả về (dạng chuỗi)
 * @param mixed $data     Dữ liệu kèm theo (mảng hoặc đối tượng, tùy chọn)
 */
function responseJSON($success, $message, $data = null) {
    // Thiết lập header JSON (để trình duyệt biết kiểu dữ liệu)
    header('Content-Type: application/json; charset=utf-8');

    // Xuất phản hồi JSON
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);

    // Dừng thực thi tiếp mã PHP
    exit;
}
