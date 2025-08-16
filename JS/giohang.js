// Lấy dữ liệu giỏ hàng từ localStorage và chuyển thành mảng JavaScript
// Nếu chưa có dữ liệu giỏ hàng, khởi tạo mảng rỗng []
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Hàm lưu lại trạng thái giỏ hàng hiện tại vào localStorage
// Chuyển mảng cart thành chuỗi JSON để lưu trữ
function saveCart() {
  localStorage.setItem('cart', JSON.stringify(cart));
}

// Hàm thêm sản phẩm vào giỏ hàng
// Nếu sản phẩm đã tồn tại trong giỏ, tăng số lượng lên 1
// Nếu chưa, thêm sản phẩm mới vào đầu mảng cart với số lượng mặc định là 1
function addToCart(product) {
  // Tìm sản phẩm đã tồn tại trong giỏ theo id
  const existing = cart.find(item => item.id === product.id);

  if (existing) {
    // Nếu tìm thấy, tăng số lượng sản phẩm lên 1
    existing.quantity += 1;
  } else {
    // Nếu không tìm thấy, thêm mới sản phẩm vào đầu mảng cart
    cart.unshift({
      id: product.id,
      name: product.name,
      price: product.price,
      image: product.image,
      quantity: 1
    });
  }

  // Lưu giỏ hàng sau khi thêm/sửa đổi
  saveCart();

  // Thông báo người dùng đã thêm thành công
  alert("Đã thêm vào giỏ hàng!");

  // Chuyển trang sang trang giỏ hàng để người dùng xem chi tiết
  window.location.href = "GioHang.html";
}

// Hàm hiển thị danh sách sản phẩm trong giỏ hàng lên bảng HTML
function renderCart() {
  // Lấy phần tử tbody của bảng giỏ hàng để đổ dữ liệu
  const cartItemsContainer = document.getElementById('cart-table-body');

  // Lấy phần tử hiển thị tổng tiền
  const totalPriceElement = document.getElementById('total-price');

  // Xóa hết nội dung bảng để render lại mới
  cartItemsContainer.innerHTML = '';

  // Biến tính tổng tiền của tất cả sản phẩm
  let totalPrice = 0;

  // Lặp qua từng sản phẩm trong giỏ
  cart.forEach((item, index) => {
    // Tạo hàng (row) mới trong bảng
    const row = document.createElement('tr');

    // Tính tổng tiền cho từng dòng = giá * số lượng
    const total = item.price * item.quantity;

    // Cộng dồn tổng tiền
    totalPrice += total;

    // Tạo nội dung html cho hàng:
    // - Ảnh sản phẩm
    // - Tên sản phẩm
    // - Giá (định dạng số có dấu phẩy phân cách hàng nghìn)
    // - Input để thay đổi số lượng (gọi updateQuantity khi thay đổi)
    // - Tổng tiền theo dòng
    // - Nút xóa sản phẩm (gọi removeItem khi bấm)
    row.innerHTML = `
      <td><img src="${item.image}" width="80" /></td>
      <td>${item.name}</td>
      <td>${item.price.toLocaleString()} VNĐ</td>
      <td>
        <input type="number" value="${item.quantity}" min="1" onchange="updateQuantity(${index}, this.value)" />
      </td>
      <td>${total.toLocaleString()} VNĐ</td>
      <td><button onclick="removeItem(${index})">Xóa</button></td>
    `;

    // Thêm hàng vào bảng
    cartItemsContainer.appendChild(row);
  });

  // Hiển thị tổng tiền cuối cùng vào phần tử tương ứng
  totalPriceElement.innerHTML = `<strong>${totalPrice.toLocaleString()}đ</strong>`;
}

// Hàm cập nhật số lượng sản phẩm khi người dùng thay đổi trong input
function updateQuantity(index, value) {
  // Chuyển giá trị input thành số nguyên và gán lại cho sản phẩm tương ứng
  cart[index].quantity = parseInt(value);

  // Lưu lại giỏ hàng sau khi thay đổi
  saveCart();

  // Render lại giỏ hàng để cập nhật hiển thị tổng tiền và số lượng
  renderCart();
}

// Hàm xóa một sản phẩm khỏi giỏ hàng theo chỉ số index
function removeItem(index) {
  // Xóa phần tử tại vị trí index trong mảng cart
  cart.splice(index, 1);

  // Lưu lại giỏ hàng sau khi xóa
  saveCart();

  // Render lại giỏ hàng để cập nhật hiển thị
  renderCart();
}

// Hàm xử lý khi người dùng nhấn nút thanh toán
function checkout() {
  // Kiểm tra nếu giỏ hàng đang trống thì báo lỗi và không cho tiếp tục
  if (cart.length === 0) {
    alert("Giỏ hàng đang trống!");
    return;
  }

  // Nếu có sản phẩm, chuyển sang trang thanh toán
  window.location.href = "ThanhToan.html";
}

// Khi trang tải xong, tự động gọi hàm renderCart để hiển thị giỏ hàng
window.onload = renderCart;
