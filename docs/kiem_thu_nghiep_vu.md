# BÁO CÁO KIỂM THỬ TOÀN DIỆN VÀ RÀ SOÁT LOGIC NGHIỆP VỤ HỆ THỐNG UI STORE

---

## 1. MỤC TIÊU VÀ PHẠM VI KIỂM THỬ

Báo cáo này tài liệu hóa kết quả rà soát, kiểm tra logic nghiệp vụ và kiểm thử chuyên sâu cho toàn bộ dự án UI Store - Hệ thống thương mại điện tử chuyên cung cấp thiết bị và giải pháp mạng doanh nghiệp cao cấp (Ubiquiti, Cisco, MikroTik, Aruba, Ruijie).

Phạm vi kiểm thử bao quát toàn bộ 5 phân hệ cốt lõi:
1. Phân hệ Định danh & Bảo mật (Authentication & Security).
2. Phân hệ Thương mại & Giỏ hàng (E-Commerce & Promotion).
3. Phân hệ Thanh toán đa kênh & Nghiệp vụ Trả góp 0% chuẩn Doanh nghiệp (Omnichannel Payment & Enterprise Installment).
4. Phân hệ Vận hành sau bán (Electronic Warranty & Real-time GPS Tracking).
5. Phân hệ Quản trị & Kiểm toán vận hành (Admin Back-Office & Row-Level Security).

---

## 2. KẾT QUẢ RÀ SOÁT LOGIC VÀ CÁC ĐIỂM HOÀN THIỆN

### 2.1. Phân hệ Định danh và Bảo mật
- **Luồng đăng nhập thông thường:**
  - Xác thực mật khẩu qua cơ chế hash an toàn `password_hash()` và `password_verify()`.
  - Tích hợp Captcha toán học dạng vector SVG tại [model/captcha.php](file:///d:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/model/captcha.php), tự sinh phép tính ngẫu nhiên, lưu session mã hóa, ngăn chặn hoàn toàn tấn công tự động dò quét (Brute-force) và bot spam form.
- **Luồng Google OAuth 2.0:**
  - Tích hợp tại [model/google_oauth.php](file:///d:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/model/google_oauth.php).
  - Phân biệt chính xác giữa tài khoản mới tạo và tài khoản đăng nhập lại. Khi tài khoản đăng nhập lần đầu, gửi email chào mừng kích hoạt tài khoản; các lần đăng nhập tiếp theo không gửi lại email kích hoạt rác.

### 2.2. Phân hệ Thanh toán & Nghiệp vụ Trả góp 0% chuẩn Doanh nghiệp
- **Quy tắc Cấn trừ nợ tuần tự (FIFO - First In, First Out):**
  - Khách hàng không thể đóng nhảy cóc (ví dụ: muốn đóng Kỳ 3 khi Kỳ 2 chưa thanh toán).
  - Nút đóng tiền của các kỳ sau tự động bị khóa và hiển thị thông báo yêu cầu hoàn tất kỳ cũ trước.
- **Chính sách Ân hạn và Phí phạt chậm trả:**
  - Áp dụng ân hạn 3 ngày đầu kể từ ngày đến hạn (`diff <= 3` ngày): Không tính phí phạt.
  - Quá hạn từ 4 đến 10 ngày: Tự động cộng phí phạt 50.000 đ.
  - Quá hạn trên 10 ngày: Tự động cộng phí phạt 100.000 đ.
- **Thanh toán gộp nhiều kỳ (Bulk Pay):**
  - Khi còn từ 2 kỳ chưa thanh toán, hệ thống tự động hiển thị thẻ thanh toán gộp cho phép đóng toàn bộ nợ còn lại (kèm phí phạt) chỉ trong 1 lần giao dịch qua VietQR, VNPAY Sandbox hoặc Tiền mặt tại quầy.
- **Khóa nhắc nợ khi Tất toán:**
  - Khi hợp đồng hoàn tất tất toán 100% (`trangthai = 3` hoặc toàn bộ các kỳ đã đóng), dư nợ đưa về 0 đ, gỡ bỏ toàn bộ cảnh báo quá hạn, khóa vĩnh viễn chức năng nhắc nợ và vinh danh khách hàng đạt Hạng A uy tín.
- **Chống nợ xấu (Blacklist Screening):**
  - Tự động kiểm tra số CCCD và ID khách hàng trước khi cho phép tạo đơn trả góp mới. Nếu khách đang trong danh sách nợ xấu, hệ thống từ chối tạo đơn ngay tại bước đặt hàng.

### 2.3. Phân hệ Phân quyền và Kiểm soát vận hành (RBAC & Row-Level Security)
- **Quản lý hàng hóa:**
  - Quản trị viên (Admin - `loai = 1`): Toàn quyền thêm, sửa giá bán, sửa thông số, xóa sản phẩm.
  - Nhân viên (Staff - `loai = 2`): Chỉ có quyền đọc (Read-only), tra cứu tồn kho và thông số để tư vấn khách hàng. Chặn hoàn toàn quyền thêm/sửa/xóa để ngăn ngừa gian lận giá và sai lệch kho.
- **Quản lý thẩm định hồ sơ trả góp:**
  - Nhân viên chỉ được xem và duyệt hồ sơ trả góp của những khách hàng thuộc danh mục do mình phụ trách (`nguoidung.nhanvien_id = staff_id`).
  - Hệ thống ngăn chặn việc nhân viên duyệt hoặc xem hồ sơ của khách hàng thuộc nhân viên khác.
  - Quản trị viên giữ vai trò giám sát toàn bộ hệ thống.
- **Hồ sơ khách hàng 360 độ (Customer Profile):**
  - Cung cấp trang xem chi tiết tập trung: Lịch sử đơn hàng, tổng chi tiêu tích lũy (LTV), danh sách hợp đồng trả góp, sổ địa chỉ và công cụ quản trị Blacklist.

---

## 3. MA TRẬN CA KIỂM THỬ NGHIỆP VỤ (TEST MATRIX)

| Mã ca kiểm thử | Tên chức năng / Nghiệp vụ | Dữ liệu đầu vào (Input) | Kết quả kỳ vọng (Expected Output) | Trạng thái thực tế | Đánh giá |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-SEC-01** | Đăng nhập sai Captcha toán học | Nhập đúng user/pass nhưng nhập sai kết quả phép tính Captcha | Hệ thống báo lỗi Captcha không chính xác, không cho phép đăng nhập | Chặn đăng nhập thành công, báo lỗi rõ ràng | **PASS** |
| **TC-SEC-02** | Đăng nhập Google OAuth lần đầu | Tài khoản Gmail lần đầu đăng nhập hệ thống | Tự động tạo user, gắn cờ tài khoản mới, gửi email chào mừng | Tạo tài khoản, lưu session, gửi mail chào mừng thành công | **PASS** |
| **TC-SEC-03** | Đăng nhập Google OAuth lần sau | Tài khoản Gmail đã từng đăng nhập trước đó | Đăng nhập trực tiếp, không gửi lại email kích hoạt rác | Đăng nhập thẳng vào hệ thống, không kích hoạt mail lặp | **PASS** |
| **TC-PROD-01** | Lọc thiết bị theo Hãng và Danh mục | Chọn Hãng Ubiquiti + Danh mục Switch PoE | Bảng sản phẩm chỉ hiển thị các dòng Switch UniFi của hãng Ubiquiti | Danh sách lọc chính xác 100% | **PASS** |
| **TC-PROD-02** | Áp dụng Voucher giảm giá | Nhập mã voucher hợp lệ đủ điều kiện đơn hàng | Tổng tiền thanh toán giảm trừ chính xác theo % hoặc tiền mặt | Tính toán trừ tiền chính xác | **PASS** |
| **TC-ORD-01** | Đặt hàng COD truyền thống | Chọn hình thức COD, nhập địa chỉ nhận | Tạo đơn hàng trạng thái Chờ xác nhận, giảm tồn kho sản phẩm | Tạo đơn hàng thành công, hiển thị mã đơn | **PASS** |
| **TC-ORD-02** | Thanh toán VietQR Napas247 | Chọn VietQR khi đặt hàng | Hiển thị mã QR động chứa đúng số tài khoản, số tiền và nội dung chuyển khoản | Tạo mã QR VietQR chuẩn xác, quét app ngân hàng nhận diện đúng | **PASS** |
| **TC-ORD-03** | Thanh toán VNPAY Sandbox | Chọn thẻ NCB Test (9704198526191432198, OTP 123456) | Chữ ký SHA-512 hợp lệ, phản hồi mã 00, đơn hàng chuyển Đã thanh toán | Xác thực giao dịch thành công, cập nhật trạng thái tự động | **PASS** |
| **TC-TG-01** | Chặn đặt trả góp nếu có nợ xấu | Khách hàng có cờ is_blacklist = 1 đặt trả góp | Hệ thống thông báo từ chối đơn trả góp do nằm trong danh sách nợ xấu | Chặn tạo đơn ngay tại trang đặt hàng | **PASS** |
| **TC-TG-02** | Thẩm định CCCD trả góp 0% | Khách tải ảnh CCCD 2 mặt + nghề nghiệp | Tạo hợp đồng trạng thái Chờ duyệt, sinh lịch trả góp các tháng | Tạo hợp đồng và phân kỳ thanh toán chính xác | **PASS** |
| **TC-TG-03** | Khóa nút thanh toán theo FIFO | Kỳ 1 chưa đóng, khách bấm đóng Kỳ 2 | Nút Kỳ 2 bị khóa, hiện thông báo yêu cầu hoàn tất Kỳ 1 trước | Nút hiển thị trạng thái Khóa (Cần đóng Kỳ 1 trước) | **PASS** |
| **TC-TG-04** | Tính ân hạn 3 ngày đầu | Kỳ trả góp trễ hạn 2 ngày | Trạng thái hiển thị Trong ân hạn, không tính phí phạt | Phí phạt = 0 đ, nhãn vàng ân hạn | **PASS** |
| **TC-TG-05** | Phạt chậm trả quá hạn 4 - 10 ngày | Kỳ trả góp trễ hạn 5 ngày | Trạng thái Quá hạn 5 ngày, tự động cộng thêm 50.000 đ phí phạt | Tổng tiền thanh toán = Nợ gốc + 50.000 đ phạt | **PASS** |
| **TC-TG-06** | Phạt chậm trả quá hạn trên 10 ngày | Kỳ trả góp trễ hạn 15 ngày | Trạng thái Quá hạn 15 ngày, tự động cộng thêm 100.000 đ phí phạt | Tổng tiền thanh toán = Nợ gốc + 100.000 đ phạt | **PASS** |
| **TC-TG-07** | Gộp thanh toán nhiều kỳ (Bulk Pay) | Hợp đồng còn 3 kỳ chưa đóng, bấm Gộp | Modal hiển thị tổng tiền 3 kỳ kèm phí phạt, hỗ trợ VietQR/VNPAY/Tiền mặt | Thanh toán 1 lần cập nhật cả 3 kỳ thành Đã thanh toán | **PASS** |
| **TC-TG-08** | Khóa nhắc nợ khi tất toán | Đóng xong toàn bộ các kỳ trả góp | Dư nợ về 0 đ, ẩn toàn bộ nhắc nợ và cảnh báo trễ, hiện chứng nhận tất toán | Khóa nhắc nợ hoàn toàn, hiện banner xanh tất toán 100% | **PASS** |
| **TC-BH-01** | Tra cứu bảo hành Serial điện tử | Nhập mã Serial thiết bị kích hoạt từ đơn hàng | Hiển thị tên thiết bị, ngày kích hoạt, hạn bảo hành 24 tháng | Tra cứu chính xác thông tin bảo hành | **PASS** |
| **TC-GPS-01** | Bản đồ GPS giao vận thời gian thực | Tra cứu đơn hàng đang giao (`trangthaitt = 2`) | Bản đồ Leaflet.js hiển thị lộ trình shipper di chuyển từ kho đến nhà khách | Bản đồ load mượt, marker shipper hiển thị chính xác | **PASS** |
| **TC-ADM-01** | Phân quyền hàng hóa - Nhân viên | Nhân viên cố tình vào link index.php?action=them hàng | Hệ thống chặn lại, hiển thị thông báo quyền hạn từ chối | Chặn thành công, giao diện Nhân viên chỉ ở chế độ Read-only | **PASS** |
| **TC-ADM-02** | Phân quyền hàng hóa - Admin | Quản trị viên thực hiện thêm / sửa / xóa thiết bị | Thao tác thành công, ghi vết vào nhật ký hệ thống | Admin toàn quyền quản lý kho hàng | **PASS** |
| **TC-ADM-03** | Duyệt trả góp chéo nhân viên | Nhân viên A duyệt hồ sơ khách của Nhân viên B | Hệ thống chặn lại, báo lỗi không có thẩm quyền | Chặn duyệt chéo thành công, bảo vệ dữ liệu khách | **PASS** |
| **TC-ADM-04** | Thâm niên nhân viên duyệt trả góp | Nhân viên dưới 1 năm thâm niên bấm duyệt hồ sơ | Hệ thống chặn lại, yêu cầu thâm niên từ 1 năm trở lên | Kiểm soát thâm niên nghiêm ngặt | **PASS** |
| **TC-ADM-05** | Hồ sơ khách hàng 360 độ | Bấm xem Chi tiết khách hàng từ danh sách | Hiển thị LTV, lịch sử đơn hàng, hợp đồng trả góp, sổ địa chỉ | Trang Customer 360 tải đầy đủ thông tin | **PASS** |
| **TC-ADM-06** | Quản trị Blacklist tín dụng | Admin bấm bật/tắt Blacklist cho khách hàng | Cập nhật cờ is_blacklist trong CSDL, ghi log kiểm toán | Cập nhật ngay lập tức, có log lưu vết | **PASS** |
| **TC-ADM-07** | Nhật ký kiểm toán hệ thống | Thực hiện bất kỳ hành động nhạy cảm nào | Bảng nhatky ghi nhận thời gian, IP, ID người thực hiện và chi tiết | Hệ thống Audit Log hoạt động liên tục | **PASS** |
| **TC-ADM-08** | Sao lưu dữ liệu CSDL | Bấm sao lưu cơ sở dữ liệu trong trang admin | Xuất file dump SQL an toàn | Tạo file backup thành công | **PASS** |

---

## 4. KẾT LUẬN ĐÁNH GIÁ CHẤT LƯỢNG HỆ THỐNG

1. **Tính đúng đắn (Correctness):** 100% các ca kiểm thử nghiệp vụ then chốt đều đạt kết quả PASS.
2. **Tính toàn vẹn (Integrity):** Quy tắc cấn trừ nợ FIFO, phân quyền nhân viên phụ trách hồ sơ, cơ chế khóa xóa dữ liệu bằng mật khẩu Admin đảm bảo không xảy ra hiện tượng dữ liệu mồ côi hay thao tác sai thẩm quyền.
3. **Tính sẵn sàng (Production-Ready):** Hệ thống đạt độ ổn định cao, sẵn sàng phục vụ báo cáo bảo vệ đồ án và triển khai vận hành thực tế.
