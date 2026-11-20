# MODULE 01: THIẾT KẾ CƠ SỞ DỮ LIỆU (DATABASE)

## 1. Tên CSDL: `uistore`
- Tệp tin SQL: `data/uistore.sql` (được đặt tên riêng để tránh trùng với cơ sở dữ liệu `shop` mẫu của lớp).
- Bảng mã: `utf8_unicode_ci` / `utf8mb4_unicode_ci`

---

## 2. Đặc tả các bảng trong hệ thống

### Bảng 1: `danhmuc` (Danh mục mặt hàng)
- `id` (INT, Khóa chính, Tự tăng)
- `tendanhmuc` (VARCHAR(50)): Tên danh mục (Cloud Gateways, WiFi Access Points, Switching, Camera Protect, Accessories)

### Bảng 2: `mathang` (Mặt hàng / Thiết bị công nghệ)
- `id` (INT, Khóa chính, Tự tăng)
- `tenmathang` (VARCHAR(255)): Tên thiết bị
- `mota` (TEXT): Thông số kỹ thuật & mô tả chi tiết
- `giagoc` (FLOAT): Giá nhập gốc
- `giaban` (FLOAT): Giá bán niêm yết
- `soluongton` (INT): Số lượng hàng còn trong kho
- `hinhanh` (VARCHAR(255)): Đường dẫn file ảnh
- `danhmuc_id` (INT, Khóa ngoại tham chiếu `danhmuc.id`)
- `luotxem` (INT): Số lượt xem sản phẩm
- `luotmua` (INT): Số lượt mua thành công

### Bảng 3: `nguoidung` (Tài khoản hệ thống)
- `id` (INT, Khóa chính, Tự tăng)
- `email` (VARCHAR(50)): Email đăng nhập
- `sodienthoai` (VARCHAR(10)): Số điện thoại
- `matkhau` (VARCHAR(255)): Mật khẩu mã hóa MD5
- `hoten` (VARCHAR(255)): Họ và tên
- `loai` (TINYINT): Phân quyền (1: Quản trị viên, 2: Nhân viên, 3: Khách hàng)
- `trangthai` (TINYINT): Trạng thái hoạt động (1: Hoạt động, 0: Khóa)
- `hinhanh` (VARCHAR(255)): Ảnh đại diện

### Bảng 4: `diachi` (Sổ địa chỉ người dùng)
- `id` (INT, Khóa chính, Tự tăng)
- `nguoidung_id` (INT, Khóa ngoại tham chiếu `nguoidung.id`)
- `diachi` (VARCHAR(255)): Địa chỉ giao hàng
- `macdinh` (TINYINT): Địa chỉ mặc định (1: Mặc định, 0: Phụ)

### Bảng 5: `donhang` (Đơn đặt hàng)
- `id` (INT, Khóa chính, Tự tăng)
- `nguoidung_id` (INT, Khóa ngoại tham chiếu `nguoidung.id`)
- `diachi_id` (INT, Khóa ngoại tham chiếu `diachi.id`)
- `ngay` (DATETIME): Thời điểm đặt hàng
- `tongtien` (FLOAT): Tổng giá trị đơn hàng
- `ghichu` (VARCHAR(255)): Ghi chú giao hàng
- `phuongthuctt` (VARCHAR(50)): COD, VNPAY, TRAGOP
- `trangthaitt` (TINYINT): 0 (Chưa thanh toán), 1 (Đã thanh toán)
- `tragop_kyhan` (INT): 0, 3, 6, 12 tháng

### Bảng 6: `donhangct` (Chi tiết đơn đặt hàng)
- `id` (INT, Khóa chính, Tự tăng)
- `donhang_id` (INT, Khóa ngoại tham chiếu `donhang.id`)
- `mathang_id` (INT, Khóa ngoại tham chiếu `mathang.id`)
- `dongia` (FLOAT): Giá tại thời điểm đặt
- `soluong` (INT): Số lượng đặt mua
- `thanhtien` (FLOAT): Thành tiền (dongia * soluong)

### Bảng 7: `baohanh` (Bảo hành điện tử tự động)
- `id` (INT, Khóa chính, Tự tăng)
- `donhang_id` (INT, Khóa ngoại tham chiếu `donhang.id`)
- `mathang_id` (INT, Khóa ngoại tham chiếu `mathang.id`)
- `nguoidung_id` (INT, Khóa ngoại tham chiếu `nguoidung.id`)
- `maserial` (VARCHAR(50), UNIQUE): Mã Serial bảo hành duy nhất
- `ngaykichhoat` (DATETIME): Ngày tạo đơn
- `ngayhethan` (DATETIME): Ngày hết hạn (sau 24 tháng)
- `trangthai` (TINYINT): 1 (Đang hiệu lực), 2 (Đang xử lý kỹ thuật), 0 (Hết hạn)
