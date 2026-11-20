# MODULE 08: VNPAY SANDBOX, 2FA GMAIL, BẢN ĐỒ LEAFLET & HỆ THỐNG EMAIL

## 1. Tích hợp Cổng thanh toán VNPAY (Môi trường Sandbox)
- **Tập tin cấu hình & xử lý:** `model/vnpay.php`
- **Môi trường kiểm thử (Sandbox):**
  * `vnp_Url`: `https://sandbox.vnpayment.vn/paymentv2/vpcpay.html`
  * `vnp_TmnCode`: `CGXZLS0Z`
  * `vnp_HashSecret`: `XNBCJFAKAZQSGTARRLGCHVZWCIOIGSHN`
  * `vnp_Returnurl`: `http://localhost/DoAnCongNgheWeb/public/index.php?action=vnpay_return`
- **Quy trình hoạt động:**
  1. Khi người dùng chọn thanh toán VNPAY, hàm `VNPAY::taourlthanhtoan(...)` ký chuỗi bảo mật SHA512 và chuyển hướng khách hàng sang cổng VNPAY.
  2. Khách thực hiện quét mã VNPAY-QR hoặc nhập thẻ test (NCB: `9704198526191432198`, tên `NGUYEN VAN A`, ngày `07/15`, OTP `123456`).
  3. Cổng VNPAY trả kết quả về `action=vnpay_return`. Hàm `VNPAY::kiemtrachuky(...)` kiểm tra chữ ký, cập nhật trạng thái `trangthaitt = 1` và hiển thị hóa đơn thanh toán kèm bảng kích hoạt bảo hành điện tử.

---

## 2. Xác thực 2 bước (2FA) qua Gmail OTP
- **Tập tin xử lý:** `public/otp.php`, `model/mail.php`
- **Quy trình bảo mật:**
  1. Người dùng nhập đúng email và mật khẩu tại `loginform.php`.
  2. Hệ thống sinh mã OTP 6 chữ số ngẫu nhiên, lưu vào session tạm thời.
  3. Gửi mã OTP tới Gmail người dùng qua `MAILSERVICE::guiemailotp(...)`.
  4. Hiển thị màn hình nhập mã OTP cấp 2. Nếu đúng mới chính thức đăng nhập vào tài khoản.
  5. Có cơ chế hiển thị mã test trực tiếp trên màn hình phục vụ việc chấm bài / bảo vệ đồ án trên môi trường Localhost.

---

## 3. Tích hợp Bản đồ OpenStreetMap & Leaflet JS
- **Tập tin giao diện:** `public/checkout.php`
- **Thư viện:** Leaflet 1.9.4 (Mã nguồn mở, không cần khóa API thương mại).
- **Tính năng:**
  * Hiển thị bản đồ tương tác trực quan ngay tại bước nhập địa chỉ.
  * Khách hàng nhấp chuột hoặc kéo thả ghim định vị trên bản đồ đến vị trí nhà/văn phòng.
  * Tự động gọi API đảo địa chỉ (Reverse Geocoding) của OpenStreetMap để điền địa chỉ đầy đủ vào ô nhập `txtdiachi`.

---

## 4. Tự động gửi Email thông báo (Đăng ký & Đặt hàng)
- **Tập tin xử lý:** `model/mail.php`
- **Các loại email:**
  1. `guiemaildangky()`: Gửi thư chào mừng khi tài khoản khách hàng mới được tạo.
  2. `guiemaildonhang()`: Gửi thư xác nhận đơn hàng, tổng tiền, phương thức thanh toán và bảng Serial bảo hành điện tử 24 tháng.
  3. `guiemailotp()`: Gửi mã xác thực đăng nhập 2FA.
- **Cơ chế lưu trữ kiểm thử:** Để đảm bảo hoạt động mượt mà trên XAMPP chưa cài mail server, toàn bộ nội dung email HTML đều được đồng thời lưu bản sao tại thư mục `data/emails/` để có thể mở xem trực tiếp trên trình duyệt bất cứ lúc nào.

---

## 5. Ràng buộc & Cảnh báo Trả góp 0%
- Áp dụng cho các đơn hàng từ 3.000.000 đ trở lên.
- Hiển thị hộp cảnh báo trách nhiệm tín dụng CIC, quy định độ tuổi và cam kết thanh toán.
- Checkbox bắt buộc đồng ý điều khoản trước khi được phép gửi đơn hàng.
