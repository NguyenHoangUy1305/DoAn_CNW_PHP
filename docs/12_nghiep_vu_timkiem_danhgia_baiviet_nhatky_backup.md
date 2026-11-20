# Nghiệp vụ Tìm kiếm nâng cao, Đánh giá - Bình luận, Bài viết công nghệ, Nhật ký & Sao lưu hệ thống

## 1. Tìm kiếm nhanh (Live Search) & Bộ lọc tìm kiếm
- **Tìm kiếm nhanh theo thời gian thực (Live Search):**
  - Tích hợp tại thanh header (`top.php`).
  - Khi người dùng gõ từ khóa (kể từ 1 ký tự), hệ thống tự động gửi yêu cầu Ajax tới action `timkiem_ajax`.
  - Kết quả trả về danh sách gợi ý dưới dạng dropdown kèm ảnh thu nhỏ, tên thiết bị và giá bán cập nhật.
- **Bộ lọc tìm kiếm nâng cao (`public/search.php`):**
  - Lọc theo từ khóa (`tukhoa`).
  - Lọc theo danh mục hệ sinh thái (`danhmuc_id`).
  - Lọc theo khoảng giá (`mucgia`: dưới 5 triệu, 5-10 triệu, trên 10 triệu).
  - Sắp xếp kết quả (`sapxep`: giá tăng dần, giá giảm dần, xem nhiều nhất, bán chạy nhất).

---

## 2. Đánh giá sao (1 - 5 sao) & Bình luận có kiểm duyệt
- **Cơ sở dữ liệu:** Bảng `danhgia` gồm các trường `mathang_id`, `nguoidung_id`, `hoten`, `sosa`, `noidung`, `ngay`, `trangthai` (0: chờ duyệt, 1: đã duyệt).
- **Phía người dùng (`detail.php`):**
  - Hiển thị điểm sao trung bình và số lượt đánh giá thực tế của sản phẩm.
  - Danh sách các nhận xét đã được ban quản trị phê duyệt.
  - Form gửi đánh giá và nhận xét (chọn 1-5 sao, họ tên, nội dung).
- **Phân hệ quản trị (`admin/qldanhgia/`):**
  - Xem danh sách toàn bộ đánh giá trong hệ thống.
  - Thao tác: **Duyệt** (cho phép hiển thị ra website), **Ẩn** (thu hồi hiển thị), **Xóa** vĩnh viễn.

---

## 3. Quản lý Tin tức & Bài viết công nghệ (Blog / Articles)
- **Cơ sở dữ liệu:** Bảng `baiviet` gồm các trường `tieude`, `tomtat`, `noidung`, `hinhanh`, `ngaydang`, `luotxem`, `trangthai`.
- **Giao diện người dùng:**
  - `public/baiviet.php`: Trang danh sách bài viết, tin tức công nghệ mới nhất kèm mục bài viết xem nhiều.
  - `public/baiviet_chitiet.php`: Trang đọc nội dung chi tiết bài viết, tự động tăng số lượt xem và hiển thị các bài viết liên quan.
- **Phân hệ quản trị (`admin/qlbaiviet/`):**
  - Quản lý danh sách bài viết.
  - Thêm mới bài viết (tải lên hình ảnh, tiêu đề, tóm tắt và nội dung HTML).
  - Chỉnh sửa bài viết và thay đổi trạng thái Công khai / Nháp.
  - Xóa bài viết.

---

## 4. Nhật ký hoạt động hệ thống (System Audit Logs)
- **Cơ sở dữ liệu:** Bảng `nhatky` ghi nhận `nguoidung_id`, `hanhdong`, `chitiet`, `ip`, `thoigian`.
- **Cơ chế tự động:** Hệ thống tự động ghi nhật ký khi phát sinh các sự kiện:
  - Đăng nhập quản trị viên / nhân viên / khách hàng (kèm xác thực 2FA OTP).
  - Khách hàng đặt đơn hàng mới.
  - Thêm, sửa, xóa sản phẩm hoặc bài viết.
  - Phê duyệt / ẩn đánh giá bình luận.
  - Tạo hoặc khôi phục bản sao lưu dữ liệu.
- **Phân hệ quản trị (`admin/qlnhatky/`):**
  - Xem bảng nhật ký chi tiết với phân loại vai trò (Quản trị, Nhân viên, Khách hàng) và phân loại màu huy hiệu theo hành động.
  - Quyền xóa dọn dẹp nhật ký dành cho Quản trị viên cấp 1.

---

## 5. Sao lưu & Khôi phục cơ sở dữ liệu (Database Backup & Restore)
- **Cơ chế hoạt động (`model/backup.php`):**
  - **Tạo bản sao lưu (`taobackup`):** Tự động đọc cấu trúc toàn bộ các bảng trong database và xuất toàn bộ dữ liệu ra file `.sql` chuẩn đặt tại thư mục `data/backups/`.
  - **Tải về (`taive`):** Hỗ trợ quản trị viên tải trực tiếp file `.sql` về máy tính cá nhân.
  - **Khôi phục (`khoiphuc`):** Cho phép phục hồi toàn bộ cơ sở dữ liệu từ file `.sql` đã lưu chỉ với 1 cú click chuột.
  - **Xóa bản sao lưu (`xoa`):** Dọn dẹp các bản sao lưu cũ không còn nhu cầu sử dụng.
- **Giao diện quản lý (`admin/qlbackup/`):**
  - Thống kê danh sách file sao lưu, kích thước tệp và thời gian tạo.
  - Nút bấm tạo bản sao lưu tức thời kèm cảnh báo an toàn khi khôi phục dữ liệu.
