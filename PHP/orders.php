<?php
/**
 * File: orders.php
 * Lưu thông tin đơn hàng (id khách hàng, mã đơn hàng, tổng tiền, phương thức thanh toán, thời gian đặt)
 */

header('Content-Type: text/plain');

// Kết nối CSDL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mocnhien_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo "Kết nối CSDL thất bại: " . $conn->connect_error;
    exit;
}

// Tạo bảng orders nếu chưa có
$conn->query("CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    order_id VARCHAR(50),
    total_amount INT,
    payment_method VARCHAR(50),
    order_date DATETIME,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
)");

// Nhận dữ liệu
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['orderId'], $data['customerId'], $data['paymentMethod'], $data['totalAmount'])) {
    echo "Thiếu thông tin đơn hàng!";
    exit;
}

$orderDate = date('Y-m-d H:i:s');

// Lưu đơn hàng
/* prepare(): Tạo câu SQL có chỗ giữ chỗ để chèn dữ liệu sau.
bind_param(): Nối dữ liệu thực vào câu SQL, đồng thời khai báo kiểu dữ liệu.
Giá trị chỗ giữ chỗ ? được thay thế tuần tự theo thứ tự biến trong bind_param */

$stmt = $conn->prepare("INSERT INTO orders (customer_id, order_id, total_amount, payment_method, order_date) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isiss", $data['customerId'], $data['orderId'], $data['totalAmount'], $data['paymentMethod'], $orderDate);

if ($stmt->execute()) {
    $orderIdNumber = $stmt->insert_id; // Lấy id số tự tăng (dùng cho khóa ngoại!)
    echo "Đơn hàng đã được lưu thành công! Mã đơn hàng: " . $orderIdNumber;
} else {
    echo "Lỗi lưu đơn hàng: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
