# MODULE 03: PHÂN HỆ KHÁCH HÀNG (PUBLIC STOREFRONT)

## 1. Mục tiêu
- Xây dựng giao diện mua sắm lấy cảm hứng từ phong cách tối giản, hiện đại và công nghệ của https://store.ui.com/us/en.
- Đảm bảo cấu trúc Front Controller nhận diện `$_REQUEST["action"]` và include các view tương ứng (`main.php`, `group.php`, `detail.php`).

## 2. Danh sách các file trong thư mục `public/`
1. `inc/top.php`: Thanh điều hướng Navbar dính trên cùng (sticky-top), logo UniFi UI Store, menu danh mục dropdown động load từ CSDL, nút tài khoản và giỏ hàng có số lượng badge.
2. `inc/bottom.php`: Chân trang với thông tin công ty, chính sách bảo hành thiết bị mạng, bản quyền.
3. `index.php`: Tiếp nhận tham số `$action` (`null`, `group`, `detail`, `chovaogio`, `giohang`, `capnhatgio`, `xoagiohang`, `thanhtoan`, `luudonhang`).
4. `main.php`: Trang chủ hiển thị banner giới thiệu hệ sinh thái UniFi, các thiết bị theo từng danh mục (Cloud Gateways, WiFi, Switching, Camera, Accessories) và nút chọn mua.
5. `group.php`: Xem danh sách thiết bị thuộc một danh mục cụ thể kèm phân trang.
6. `detail.php`: Trang chi tiết thiết bị, hình ảnh, thông số kỹ thuật, ô nhập số lượng, nút thêm vào giỏ và danh sách sản phẩm liên quan cùng danh mục.

## 3. Nghiệp vụ giỏ hàng & đặt hàng (Sẽ kết nối ở Module tiếp theo)
- `cart.php`: Bảng giỏ hàng, cập nhật số lượng, xóa sản phẩm, tính tổng tiền.
- `checkout.php`: Nhập địa chỉ giao hàng và xác nhận thanh toán đơn hàng.
