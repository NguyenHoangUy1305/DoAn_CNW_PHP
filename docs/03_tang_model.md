# MODULE 02: TẦNG DỮ LIỆU (MODEL LAYER)

## 1. Nhiệm vụ của tầng Model
- Chịu trách nhiệm trực tiếp giao tiếp với CSDL MySQL thông qua thư viện PDO.
- Đóng gói dữ liệu thành các Class hướng đối tượng (`DATABASE`, `DANHMUC`, `MATHANG`, `NGUOIDUNG`, `GIOHANG`, `DONHANG`, `DONHANGCT`).
- Toàn bộ câu truy vấn SQL sử dụng cơ chế `prepare` và `bindValue` để phòng chống triệt để tấn công SQL Injection.

## 2. Danh sách các file trong thư mục `model/`
1. `database.php`: Khởi tạo và quản lý kết nối PDO theo mô hình Singleton (`connect()`, `close()`).
2. `danhmuc.php`: Thực hiện các thao tác lấy danh sách, lấy theo ID, thêm, sửa, xóa danh mục sản phẩm.
3. `mathang.php`: Quản lý các nghiệp vụ sản phẩm (lấy tất cả, lấy theo danh mục, lấy chi tiết, tăng lượt xem, thêm/sửa/xóa sản phẩm).
4. `giohang.php`: Xử lý giỏ hàng lưu trữ trong biến `$_SESSION['giohang']` (thêm, cập nhật số lượng, xóa một mục, xóa sạch, lấy danh sách hiển thị kèm tổng tiền).
5. `nguoidung.php`: Kiểm tra đăng nhập, phân quyền người dùng (`loai` = 1, 2, 3), đổi mật khẩu, cập nhật hồ sơ cá nhân.
6. `khachhang.php`: Lưu thông tin khách mua hàng.
7. `diachi.php`: Thêm và lấy địa chỉ giao hàng của khách.
8. `donhang.php`: Tạo đơn hàng và tính tổng tiền hóa đơn.
9. `donhangct.php`: Lưu từng mục sản phẩm trong giỏ hàng vào chi tiết đơn hàng.

## 3. Quy tắc lập trình
- Tuyệt đối không để chú thích trong code, đảm bảo mã nguồn gọn gàng, bám sát form mẫu của cô giáo.
