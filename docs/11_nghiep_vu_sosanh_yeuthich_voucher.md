# Nghiệp vụ So sánh, Yêu thích & Mã giảm giá (Voucher)

## 1. Yêu thích (Wishlist)
- **Lưu trữ:** Lưu danh sách `id` sản phẩm trong session `$_SESSION['yeuthich'] = array()`.
- **Hành động (Action):**
  - `themyeuthich`: Thêm sản phẩm vào danh sách yêu thích nếu chưa có.
  - `xoayeuthich`: Xóa sản phẩm khỏi danh sách.
  - `yeuthich`: Chuyển đến trang `wishlist.php` hiển thị danh sách sản phẩm yêu thích.
- **Tính năng giao diện:**
  - Nút biểu tượng trái tim trên từng thẻ sản phẩm và trang chi tiết sản phẩm.
  - Huy hiệu (badge) đếm số lượng trên thanh menu điều hướng (`top.php`).

---

## 2. So sánh sản phẩm (Product Compare)
- **Lưu trữ:** Lưu danh sách `id` sản phẩm trong session `$_SESSION['sosanh'] = array()` (giới hạn tối đa 4 thiết bị cùng lúc).
- **Hành động (Action):**
  - `themsosanh`: Thêm sản phẩm vào danh sách so sánh (kiểm tra tối đa 4 sản phẩm).
  - `xoasosanh`: Xóa 1 sản phẩm khỏi bảng so sánh.
  - `xoatatsosanh`: Xóa toàn bộ sản phẩm so sánh.
  - `sosanh`: Chuyển đến trang `compare.php`.
- **Bảng ma trận so sánh:**
  - Hình ảnh, tên thiết bị, giá tiền, tình trạng tồn kho, thời hạn bảo hành tiêu chuẩn (24 tháng).
  - Thông số kỹ thuật chi tiết của từng thiết bị được đặt cạnh nhau để so sánh trực quan.

---

## 3. Mã giảm giá (Voucher)
- **Cơ sở dữ liệu:** Bảng `voucher` trong MySQL:
  - `ma_voucher`: Mã giảm (ví dụ: `UNIFI10`, `GIAM500K`, `VIP1TR`).
  - `loai_giam`: `phantram` (% chiết khấu) hoặc `tienmat` (số tiền cố định).
  - `gia_tri`: Tỷ lệ phần trăm hoặc số tiền giảm.
  - `don_hang_toi_thieu`: Giá trị đơn hàng tối thiểu để được áp dụng.
  - `trang_thai`: `1` (kích hoạt), `0` (vô hiệu hóa).
- **Hành động (Action):**
  - `apdungvoucher`: Kiểm tra tính hợp lệ của mã qua hàm `kiemtravoucher($ma, $tongtien)` trong `model/voucher.php`. Nếu hợp lệ, lưu vào `$_SESSION['voucher']`.
  - `xoavoucher`: Hủy mã giảm giá khỏi phiên giỏ hàng.
- **Tích hợp thanh toán:**
  - Giảm trừ trực tiếp vào tổng tiền thanh toán hiển thị tại giỏ hàng (`cart.php`) và trang đặt hàng (`checkout.php`).
  - Số tiền giảm được ghi nhận vào cột `voucher_giam` trong bảng `donhang`.
