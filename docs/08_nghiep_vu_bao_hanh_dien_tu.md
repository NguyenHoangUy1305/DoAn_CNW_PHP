# MODULE 07: NGHIỆP VỤ BẢO HÀNH ĐIỆN TỬ TỰ ĐỘNG

## 1. Giới thiệu
Đối với các thiết bị mạng cao cấp Ubiquiti UniFi, chế độ bảo hành chính hãng là tiêu chuẩn quan trọng nhất. Thay vì dùng phiếu bảo hành giấy dễ thất lạc, hệ thống xây dựng giải pháp **Bảo hành điện tử tự động**.

---

## 2. Quy trình sinh bảo hành tự động khi tạo đơn hàng
1. Khi khách hàng bấm đặt hàng (`luudonhang`), hệ thống tạo bản ghi trong bảng `donhang` và `donhangct`.
2. Với mỗi sản phẩm và số lượng đặt mua, hệ thống tự động sinh một mã Serial duy nhất:
   - Cấu trúc mã: `UI-<MÃ_DANH_MỤC/TÊN_RÚT_GỌN>-<SỐ_NGẪU_NHIÊN_6_CHỮ_SỐ>`
   - Ví dụ: `UI-UDM-SE-883921`, `UI-U7PRO-774910`.
3. Thời hạn bảo hành: **24 tháng** kể từ thời điểm tạo đơn hàng (`ngayhethan = +24 months`).
4. Dữ liệu được lưu vào bảng `baohanh`:
   - `donhang_id`: Khóa ngoại trỏ đến đơn hàng.
   - `mathang_id`: Khóa ngoại trỏ đến thiết bị.
   - `nguoidung_id`: Khóa ngoại trỏ đến khách hàng.
   - `maserial`: Mã Serial bảo hành duy nhất.
   - `ngaykichhoat`: Thời điểm đặt hàng.
   - `ngayhethan`: Ngày hết hạn sau 24 tháng.
   - `trangthai`: 1 (Đang hiệu lực), 2 (Đang tiếp nhận bảo hành), 0 (Hết hạn).

---

## 3. Các điểm tương tác với nghiệp vụ bảo hành

### A. Phía Khách hàng:
1. **Sau khi đặt hàng (`message.php`):** Hiển thị ngay bảng mã Serial bảo hành điện tử chính hãng đã kích hoạt thành công.
2. **Trang cá nhân (`info.php`):** Xem lại toàn bộ mã bảo hành theo từng đơn hàng đã mua.
3. **Trang tra cứu công khai (`baohanh.php`):** Cho phép bất kỳ ai nhập số điện thoại hoặc mã Serial để tra cứu thời hạn bảo hành.

### B. Phía Quản trị (`admin/qlbaohanh/`):
- Xem danh sách toàn bộ thiết bị đang lưu hành và trạng thái bảo hành.
- Tìm kiếm nhanh theo mã Serial hoặc số điện thoại khách hàng.
- Cập nhật trạng thái khi tiếp nhận thiết bị lỗi cần bảo hành/sửa chữa hoặc hoàn trả.
