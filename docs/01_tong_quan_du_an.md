# ĐỒ ÁN CÔNG NGHỆ WEB - UI STORE (UBIQUITI UNIFI CONCEPT)

## 1. Giới thiệu dự án
- Website thương mại điện tử chuyên kinh doanh thiết bị mạng, WiFi thế hệ mới, camera an ninh và phụ kiện hạ tầng viễn thông Ubiquiti UniFi (lấy cảm hứng từ https://store.ui.com/us/en).
- Mô hình kiến trúc: Phân tầng theo chuẩn hướng dẫn BTTH08 (Model - Front Controller - Views).

## 2. Cấu trúc thư mục đồ án
- `data/`: Chứa kịch bản tạo cơ sở dữ liệu `shop.sql`
- `model/`: Chứa các lớp xử lý dữ liệu với PDO (Database, Danh mục, Mặt hàng, Giỏ hàng, Người dùng, Đơn hàng)
- `public/`: Phân hệ dành cho khách hàng (Xem sản phẩm, lọc danh mục, chi tiết, giỏ hàng, thanh toán, tài khoản)
  - `inc/`: Giao diện dùng chung (`top.php`, `bottom.php`)
- `admin/`: Phân hệ quản trị dành cho Admin & Nhân viên
  - `inc/`: Giao diện dùng chung (`top.php`, `bottom.php`)
  - `qldanhmuc/`: Quản lý danh mục sản phẩm
  - `qlmathang/`: Quản lý danh sách sản phẩm và kho hàng
  - `qlnguoidung/`: Quản lý người dùng và phân quyền
  - `ktnguoidung/`: Đăng nhập, thông tin cá nhân và đổi mật khẩu quản trị
- `images/`: Lưu trữ tài nguyên ảnh (carousel, products, users)
- `docs/`: Tài liệu tiến độ, ghi chép nghiệp vụ từng bước thực hiện

## 3. Quy chuẩn code
- Không dùng chú thích thừa trong code.
- Sử dụng chuẩn PDO kết nối CSDL MySQL.
- Tên lớp, phương thức, biến viết rõ nghĩa, bám sát form mẫu BTTH08.
