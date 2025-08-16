<?php
/**
 * File: customers.php
 * Lưu thông tin khách hàng (id, mã đơn hàng, tên, email, điện thoại, địa chỉ)
 * Trả về text đơn giản (chứ không phải JSON)
 */
header('Content-Type: text/html; charset=utf-8');

// Kết nối CSDL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mocnhien_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    echo "Kết nối CSDL thất bại: " . $conn->connect_error;
    exit;
}

// Tạo bảng customers nếu chưa có
$conn->query("CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(50),
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    address VARCHAR(255)
)");

// Nhận dữ liệu từ fetch
$data = json_decode(file_get_contents("php://input"), true);

// Kiểm tra dữ liệu
if (!isset($data['orderId'], $data['name'], $data['email'], $data['phone'], $data['address'])) {
    echo "Thiếu thông tin khách hàng!";
    exit;
}

// Lưu thông tin khách hàng
$stmt = $conn->prepare("INSERT INTO customers (order_id, name, email, phone, address) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $data['orderId'], $data['name'], $data['email'], $data['phone'], $data['address']);

if ($stmt->execute()) {
    // Lấy id khách hàng vừa lưu
    $customerId = $stmt->insert_id;
    echo "Khách hàng đã được lưu thành công! Mã khách hàng: " . $customerId;
} else {
    echo "Lỗi lưu khách hàng: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
