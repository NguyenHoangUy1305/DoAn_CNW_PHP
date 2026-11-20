# MODULE 05: HƯỚNG DẪN CÀI ĐẶT & KIỂM THỬ HỆ THỐNG

## 1. Yêu cầu môi trường
- Máy chủ web cục bộ: XAMPP / WampServer / Laragon (Apache, MySQL 5.7+ hoặc MariaDB, PHP 7.4 - 8.2+).
- Cổng kết nối MySQL mặc định: `3306`.
- Tài khoản root MySQL: username: `root`, password: `""` (chuỗi rỗng).

---

## 2. Các bước cài đặt CSDL
1. Mở trình duyệt truy cập `http://localhost/phpmyadmin/`.
2. Tạo mới CSDL hoặc ấn tab **Nhập (Import)**.
3. Chọn tệp tin `data/uistore.sql` từ thư mục dự án và nhấn **Thực hiện (Go)**.
   *(Tên file và database đã được đổi thành `uistore` để tránh trùng lặp với CSDL `shop` của các bài tập khác)*.
4. Kiểm tra CSDL `uistore` đã có đầy đủ 7 bảng:
   - `danhmuc` (5 nhóm sản phẩm chính hãng UniFi)
   - `mathang` (15 thiết bị mạng & an ninh mẫu)
   - `nguoidung` (3 tài khoản mẫu)
   - `diachi`
   - `donhang` (bổ sung phương thức thanh toán, trạng thái thanh toán, trả góp)
   - `donhangct`
   - `baohanh` (bảo hành điện tử tự động 24 tháng)

---

## 3. Danh sách tài khoản thử nghiệm
- **Quản trị viên (Admin):**
  - Email: `admin@ui.com`
  - Mật khẩu: `123456`
  - Quyền hạn: Toàn quyền truy cập tất cả các phân hệ quản lý
- **Nhân viên (Staff):**
  - Email: `nhanvien@ui.com`
  - Mật khẩu: `123456`
  - Quyền hạn: Quản lý danh mục, mặt hàng, tra cứu & cập nhật bảo hành
- **Khách hàng (Customer):**
  - Email: `khachhang@ui.com`
  - Mật khẩu: `123456`

---

## 4. Kịch bản kiểm thử các chức năng chính

### A. Phân hệ khách hàng (`/public/`)
1. Truy cập đường dẫn: `http://localhost/DoAnCongNgheWeb/` (tự chuyển hướng vào `/public/index.php`).
2. Xem danh sách thiết bị phân chia theo 5 nhóm hệ sinh thái UniFi.
3. Thêm sản phẩm vào giỏ hàng (`chovaogio`) và tiến hành thanh toán (`checkout.php`).
4. **Kiểm thử 3 phương thức thanh toán:**
   - **Phương thức 1 (COD & VietQR):** Chọn COD, bấm hoàn tất. Trang `message.php` lập tức hiển thị mã VietQR chuyển khoản tự động kèm thông tin ngân hàng thụ hưởng.
   - **Phương thức 2 (Cổng VNPAY):** Chọn VNPAY, hệ thống kết nối giao dịch điện tử an toàn.
   - **Phương thức 3 (Trả góp 0%):** Chọn kỳ hạn 3, 6, hoặc 12 tháng, giao diện tự động tính số tiền phải trả mỗi tháng tương ứng.
5. **Kiểm thử bảo hành tự động:**
   - Sau khi tạo đơn, hệ thống tự động sinh mã Serial bảo hành 24 tháng cho từng thiết bị và hiển thị trên bảng.
   - Nhấp vào mục **"Tra cứu bảo hành"** trên menu hoặc nhập mã Serial / Số điện thoại để tra cứu hạn bảo hành công khai (`baohanh.php`).

### B. Phân hệ quản trị (`/admin/`)
1. Truy cập đường dẫn: `http://localhost/DoAnCongNgheWeb/admin/`.
2. Đăng nhập với tài khoản `admin@ui.com` / `123456`.
3. Kiểm tra các module quản lý:
   - `qldanhmuc/`: Quản lý 5 danh mục thiết bị.
   - `qlmathang/`: Quản lý sản phẩm mạng (thêm có upload ảnh, sửa, xóa).
   - `qlbaohanh/`: Quản lý toàn bộ danh sách Serial bảo hành điện tử, tìm kiếm và cập nhật trạng thái (Hiệu lực / Tiếp nhận sửa chữa / Đã hết hạn).
   - `qlnguoidung/`: Quản lý tài khoản, phân quyền quản trị, khóa/mở khóa tài khoản.
