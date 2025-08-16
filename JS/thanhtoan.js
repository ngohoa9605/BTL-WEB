// Lấy dữ liệu giỏ hàng từ localStorage, nếu không có thì mặc định là mảng rỗng
const cart = JSON.parse(localStorage.getItem('cart')) || [];

// Hàm tạo mã đơn hàng duy nhất dựa trên thời gian hiện tại
function generateOrderId() {
  const now = new Date();
  return 'MDH' +                            // Prefix cố định "MDH"
    now.getFullYear() +                    // Năm (4 chữ số)
    (now.getMonth() + 1).toString().padStart(2, '0') +  // Tháng (2 chữ số, thêm 0 nếu cần)
    now.getDate().toString().padStart(2, '0') +         // Ngày (2 chữ số)
    now.getHours().toString().padStart(2, '0') +        // Giờ (2 chữ số)
    now.getMinutes().toString().padStart(2, '0') +      // Phút (2 chữ số)
    now.getSeconds().toString().padStart(2, '0');       // Giây (2 chữ số)
}

// Hàm tính tổng tiền của giỏ hàng
function calculateTotal() {
  let total = 0;
  // Duyệt từng món trong giỏ hàng, cộng dồn: giá * số lượng
  cart.forEach(item => {
    total += item.price * item.quantity;
  });
  // Hiển thị tổng tiền với định dạng số có dấu phân cách hàng nghìn và đuôi "VND"
  document.getElementById('totalAmount').textContent = total.toLocaleString() + " VND";
}

// Khi trang load xong
window.onload = function () {
  calculateTotal(); // Tính và hiển thị tổng tiền
  const orderId = generateOrderId(); // Tạo mã đơn hàng mới
  // Gán mã đơn hàng này vào 2 input ẩn trong form (dùng để gửi đi server)
  document.getElementById('orderId').value = orderId;
  document.getElementById('orderIdHidden').value = orderId;
};

// Bắt sự kiện gửi form đặt hàng
document.getElementById('checkoutForm').addEventListener('submit', async function (e) {
  e.preventDefault(); // Ngăn form gửi mặc định để xử lý bằng JS

  // Kiểm tra giỏ hàng có rỗng không
  if (cart.length === 0) {
    alert("Giỏ hàng trống. Vui lòng thêm sản phẩm!");
    window.location.href = "GioHang.html"; // Chuyển về trang giỏ hàng
    return; // Dừng hàm
  }

  // Tính tổng tiền đơn hàng từ giỏ hàng
  const totalAmount = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);

  // Thu thập thông tin khách hàng từ form
  const customerData = {
    orderId: document.getElementById('orderIdHidden').value, // mã đơn hàng
    name: document.getElementById('name').value,
    email: document.getElementById('email').value,
    phone: document.getElementById('phone').value,
    address: document.getElementById('address').value
  };
  let customerId;

  try {
    // Gửi dữ liệu khách hàng lên server (customers.php) bằng POST với định dạng JSON
    const res = await fetch('/WEB/PHP/customers.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(customerData)
    });
    const text = await res.text(); // Đọc phản hồi dạng text
    console.log("Phản hồi customers.php:", text);

    // Dò tìm trong phản hồi chuỗi chứa "Mã khách hàng: số" để lấy id khách hàng
    const match = text.match(/Mã khách hàng: (\d+)/);
    if (!match) {
      alert("Lỗi khi lưu khách hàng: " + text);
      return; // Nếu không lấy được id thì dừng
    }
    customerId = match[1]; // Lấy số id khách hàng
  } catch (error) {
    console.error('Lỗi khách hàng:', error);
    alert("Lỗi gửi thông tin khách hàng!");
    return;
  }

  // Dữ liệu đơn hàng chuẩn bị gửi lên server
  const orderData = {
    orderId: document.getElementById('orderIdHidden').value, // mã đơn hàng
    customerId: customerId, // id khách hàng vừa lấy được
    paymentMethod: document.getElementById('paymentMethod').value,
    totalAmount: totalAmount
  };

  let orderIdNumber; // Biến lưu số tự tăng của đơn hàng do server cấp

  try {
    // Gửi dữ liệu đơn hàng lên server (orders.php)
    const res = await fetch('/WEB/PHP/orders.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(orderData)
    });
    const text = await res.text();
    console.log("Phản hồi orders.php:", text);

    // Dò tìm "Mã đơn hàng: số" trong phản hồi để lấy id đơn hàng thực tế
    const matchOrderId = text.match(/Mã đơn hàng: (\d+)/);
    if (!matchOrderId) {
      alert("Lỗi khi lấy mã đơn hàng: " + text);
      return;
    }
    orderIdNumber = matchOrderId[1];
  } catch (error) {
    console.error('Lỗi đơn hàng:', error);
    alert("Lỗi gửi thông tin đơn hàng!");
    return;
  }

  // Chuẩn bị mảng chi tiết các sản phẩm trong đơn hàng để gửi lên server
  const items = cart.map(item => ({
    product_id: item.id,
    quantity: item.quantity,
    price: item.price
  }));

  console.log("orderId gửi đi:", orderIdNumber);
  console.log("items gửi đi:", items);

  try {
    // Gửi chi tiết các mặt hàng trong đơn lên server (save_order_items.php)
    const res3 = await fetch('/WEB/PHP/save_order_items.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        orderId: orderIdNumber, // Dùng id đơn hàng số tự tăng server cấp
        items: items
      })
    });
    const text = await res3.text();
    console.log("Phản hồi save_order_items.php:", text);
  } catch (error) {
    console.error('Lỗi chi tiết sản phẩm:', error);
    alert("Lỗi gửi chi tiết sản phẩm!");
    return;
  }

  // Xóa giỏ hàng trong localStorage sau khi đặt hàng thành công
  localStorage.removeItem('cart');
  alert('Đặt hàng thành công!');
  window.location.href = "TrangChu.html"; // Chuyển về trang chủ
});
