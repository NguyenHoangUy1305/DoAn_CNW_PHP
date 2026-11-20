# MODULE 06: NGHIỆP VỤ THANH TOÁN & TRẢ GÓP

## 1. Mục tiêu
Cung cấp giải pháp thanh toán toàn diện phù hợp cho các sản phẩm công nghệ phần cứng cao cấp của UniFi tại trang `public/checkout.php`:
1. **COD & Mã VietQR tự động**
2. **Cổng thanh toán điện tử VNPAY**
3. **Trả góp 0% lãi suất qua thẻ tín dụng**

---

## 2. Chi tiết từng phương thức

### Phương thức 1: Thanh toán khi nhận hàng (COD & Quét VietQR)
- **Nghiệp vụ:** Khách hàng có thể thanh toán tiền mặt trực tiếp cho nhân viên giao hàng hoặc quét mã QR chuyển khoản 24/7.
- **Tích hợp VietQR (Napas 247):**
  - Hệ thống tự sinh mã QR động không cần thủ tục cấu hình phức tạp:
    `https://img.vietqr.io/image/<BANK_ID>-<ACCOUNT_NO>-compact2.png?amount=<TONG_TIEN>&addInfo=<MA_DON_HANG>&accountName=<TEN_TAI_KHOAN>`
  - Ngân hàng thụ hưởng: **MBBank**
  - Số tài khoản mẫu: `0912345678` - Tên thụ hưởng: `UI STORE VIETNAM`
  - Nội dung chuyển khoản tự gán: `DH00000x` (Mã đơn hàng tương ứng).
  - Khách quét mã bằng bất kỳ App ngân hàng nào (Vietcombank, MB, Techcombank, VPBank...) số tiền và nội dung đều được điền tự động chính xác 100%.

### Phương thức 2: Cổng thanh toán VNPAY (ATM / Thẻ quốc tế / VNPAY-QR)
- **Nghiệp vụ:** Thanh toán trực tuyến tức thì.
- Khi khách chọn VNPAY, đơn hàng được đánh dấu trạng thái thanh toán và chuyển hướng xác nhận an toàn qua cổng VNPAY.

### Phương thức 3: Trả góp 0% Lãi suất
- **Nghiệp vụ:** Áp dụng cho các sản phẩm mạng doanh nghiệp và camera có giá trị cao.
- **Kỳ hạn:** 3 tháng, 6 tháng, 12 tháng.
- **Công thức tính toán tự động:**
  $$\text{Số tiền mỗi tháng} = \frac{\text{Tổng tiền đơn hàng}}{\text{Kỳ hạn (tháng)}}$$
- **Lãi suất:** 0%.
- Thông tin kỳ hạn trả góp được lưu vào cột `tragop_kyhan` của bảng `donhang`.
