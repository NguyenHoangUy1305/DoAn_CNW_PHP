# MODULE 04: PHÂN HỆ QUẢN TRỊ (ADMIN DASHBOARD)

## 1. Mục tiêu
- Xây dựng hệ thống bảng điều khiển dành cho Quản trị viên (`loai = 1`) và Nhân viên (`loai = 2`).
- Phân chia các gói quản lý độc lập theo đúng form của cô giáo:
  * `admin/ktnguoidung/`: Kiểm tra đăng nhập, xem hồ sơ (`profile.php`), cập nhật thông tin và đổi mật khẩu (`changepass.php`).
  * `admin/qldanhmuc/`: Quản lý 5 danh mục sản phẩm của hệ sinh thái UniFi (Xem danh sách, thêm mới, sửa inline, xóa danh mục).
  * `admin/qlmathang/`: Quản lý các thiết bị mạng (Xem danh sách, xem chi tiết, thêm thiết bị mới kèm upload ảnh, cập nhật thông tin, xóa).
  * `admin/qlnguoidung/`: Chỉ Quản trị viên cấp 1 mới có quyền quản lý danh sách tài khoản, khóa/mở khóa trạng thái và cấp quyền.

## 2. Luồng bảo mật & phân quyền
- Mọi module trong `admin/` đều kiểm tra biến session:
  ```php
  if(!isset($_SESSION["nguoidung"])){
      header("location:../index.php");
  }
  ```
- Kiểm tra quyền quản trị viên tối cao:
  ```php
  if($_SESSION["nguoidung"]["loai"] == 1){ ... }
  ```

## 3. Quy tắc viết code
- Tuyệt đối không để chú thích trong code PHP/HTML.
- Giữ nguyên cấu trúc giao diện Dashboard chuyên nghiệp với thanh sidebar điều hướng và top navbar hiển thị người dùng đang đăng nhập.
