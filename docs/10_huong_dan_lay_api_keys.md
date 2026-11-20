# MODULE 09: HƯỚNG DẪN LẤY CÁC API KEYS PHỔ BIẾN CHO WEBSITE

## 1. Hướng dẫn lấy Mật khẩu ứng dụng Gmail (Gmail App Password)
> Dùng để cấu hình gửi Email thật 100% (xác nhận đơn hàng, OTP 2FA, thông báo) trực tiếp từ hòm thư Gmail của bạn về hòm thư người nhận mà không bị Google chặn bảo mật.

### Các bước thực hiện:
1. Đăng nhập vào tài khoản Google của bạn tại: [https://myaccount.google.com/](https://myaccount.google.com/)
2. Chọn mục **Bảo mật (Security)** ở menu bên trái.
3. Tại phần "Cách bạn đăng nhập vào Google", bật tính năng **Xác minh 2 bước (2-Step Verification)** (nếu chưa bật).
4. Sau khi đã bật xác minh 2 bước, gõ tìm kiếm chữ **"Mật khẩu ứng dụng"** (hoặc **App Passwords**) trên thanh tìm kiếm của trang tài khoản Google.
   - Hoặc truy cập trực tiếp link: [https://myaccount.google.com/apppasswords](https://myaccount.google.com/apppasswords)
5. Nhập tên ứng dụng: ví dụ đặt tên là `UI Store PHP` rồi nhấn **Tạo (Create)**.
6. Google sẽ hiện một chuỗi mật khẩu 16 ký tự màu vàng (ví dụ: `abcd efgh ijkl mnop`).
   - Hãy lưu lại chuỗi này (bỏ dấu cách, thành `abcdefghijklmnop`).
   - Đây chính là mật khẩu SMTP dùng để gửi email thật từ code PHP!

---

## 2. Hướng dẫn lấy Google Client ID & Client Secret (Google Login OAuth 2.0)
> Dùng để làm chức năng "Đăng nhập một chạm bằng tài khoản Google" (Sign in with Google).

### Các bước thực hiện:
1. Truy cập **Google Cloud Console**: [https://console.cloud.google.com/](https://console.cloud.google.com/)
2. Đăng nhập bằng Gmail của bạn và nhấn **Select a project** -> **New Project** (Tạo dự án mới, ví dụ đặt tên: `UI-Store-Website`) -> Nhấn **Create**.
3. Vào menu bên trái chọn **APIs & Services** -> **OAuth consent screen (Màn hình đồng ý OAuth)**:
   - Chọn loại: **External (Bên ngoài)** -> Nhấn **Create**.
   - Điền thông tin:
     * App name: `UI Store`
     * User support email: Email của bạn
     * Developer contact information: Email của bạn
   - Nhấn **Save and Continue** qua các bước tiếp theo đến khi hoàn thành.
4. Vào lại mục **Credentials (Thông tin xác thực)** ở menu bên trái:
   - Nhấn **Create Credentials (Tạo thông tin xác thực)** -> Chọn **OAuth client ID**.
   - Application type (Loại ứng dụng): Chọn **Web application**.
   - Name: `UI Store Web Client`.
   - Tại mục **Authorized JavaScript origins (Nguồn gốc JavaScript được ủy quyền)**, thêm:
     `http://localhost`
   - Tại mục **Authorized redirect URIs (URI chuyển hướng được ủy quyền)**, thêm:
     `http://localhost/DoAnCongNgheWeb/public/index.php?action=google_callback`
   - Nhấn **Create**.
5. Màn hình sẽ xuất hiện 2 thông số:
   - **Your Client ID** (Ví dụ: `xxxx-yyyy.apps.googleusercontent.com`)
   - **Your Client Secret** (Ví dụ: `GOCSPX-zzzzzzzz`)
   - Copy 2 mã này để đưa vào code!

---

## 3. Hướng dẫn lấy tài khoản VNPAY Sandbox riêng mang tên bạn
> Hiện dự án đã có sẵn tài khoản test của VNPAY. Nếu bạn muốn đăng ký một tài khoản riêng mang tên cửa hàng của bạn:

### Các bước thực hiện:
1. Truy cập cổng đăng ký đối tác test của VNPAY: [https://sandbox.vnpayment.vn/devreg/](https://sandbox.vnpayment.vn/devreg/)
2. Điền thông tin đăng ký:
   - Họ tên, Số điện thoại, Email.
   - Tên website: `http://localhost/DoAnCongNgheWeb/`
3. Nhấn **Đăng ký**.
4. VNPAY sẽ gửi một email kích hoạt kèm thông tin tài khoản Portal:
   - **Mã Website (vnp_TmnCode)**
   - **Chuỗi bí mật tạo checksum (vnp_HashSecret)**
5. Lấy 2 thông số này thay vào file `model/vnpay.php`.
