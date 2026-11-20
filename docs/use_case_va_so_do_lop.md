# PHÂN TÍCH YÊU CẦU, SƠ ĐỒ USE CASE VÀ SƠ ĐỒ LỚP HỆ THỐNG UI STORE

---

## 1. PHÂN TÍCH YÊU CẦU HỆ THỐNG

### 1.1. Yêu cầu Chức năng (Functional Requirements)
- **F-01 (Định danh & Tài khoản):** Khách hàng có thể đăng ký tài khoản, đăng nhập bằng mật khẩu (có Captcha toán học chống bot) hoặc đăng nhập 1 chạm bằng Google OAuth 2.0. Quên mật khẩu qua email SMTP.
- **F-02 (Tìm kiếm & Khám phá thiết bị):** Lọc sản phẩm đa chiều theo Hãng viễn thông, Danh mục giải pháp, tầm giá; tìm kiếm trực tiếp và xem chi tiết thông số kỹ thuật.
- **F-03 (Giỏ hàng & Khuyến mại):** Thêm vào giỏ, cập nhật số lượng, xóa sản phẩm, áp dụng mã voucher chiết khấu.
- **F-04 (Thanh toán đa kênh):** Đặt hàng COD, quét mã VietQR tự động điền tiền và nội dung, thanh toán trực tuyến qua cổng VNPAY Sandbox (NCB Test, SHA-512).
- **F-05 (Trả góp 0% chuẩn Doanh nghiệp):** Đăng ký thẩm định CCCD 2 mặt, tính nợ theo tháng, thanh toán theo nguyên tắc FIFO (không được nhảy cóc kỳ), ân hạn 3 ngày, phạt quá hạn sau 3 ngày, hỗ trợ gộp thanh toán nhiều kỳ (Bulk Pay) và khóa nhắc nợ khi tất toán.
- **F-06 (Bảo hành điện tử chính hãng 24 tháng):** Tự động sinh mã Serial khi đơn hàng thành công, khách hàng tra cứu thời hạn bảo hành trực tuyến không cần hóa đơn giấy.
- **F-07 (Bản đồ giao vận thời gian thực):** Tích hợp Leaflet.js và OpenStreetMap mô phỏng hướng di chuyển của shipper từ kho đến địa chỉ nhận.
- **F-08 (Phân quyền Quản trị & Row-Level Security):**
  - Quản trị viên (Admin): Toàn quyền thêm/sửa/xóa sản phẩm, báo cáo doanh thu, giám sát khách hàng và nhân viên, sao lưu dữ liệu, cấu hình Blacklist.
  - Nhân viên (Staff): Chỉ đọc (Read-only) hàng hóa để tư vấn, chỉ được xem và duyệt hồ sơ trả góp của khách hàng do chính mình phụ trách.
- **F-09 (Kiểm toán bảo mật - Audit Log):** Tự động ghi lại mọi hành vi nhạy cảm của người dùng và nhân sự vào nhật ký hệ thống.

### 1.2. Yêu cầu Phi chức năng (Non-Functional Requirements)
- **NF-01 (Hiệu năng):** Tốc độ phản hồi trang trung bình dưới 1.2 giây; tối ưu chỉ mục khóa ngoại để tải nhanh danh sách lớn.
- **NF-02 (Bảo mật):** Mật khẩu mã hóa Bcrypt/Argon2, chống SQL Injection bằng PDO Prepared Statements, chống CSRF và Brute-force qua Captcha, mã hóa chữ ký SHA-512 cho giao dịch tài chính.
- **NF-03 (Tính toàn vẹn):** Áp dụng Database Transaction cho các chuỗi giao dịch liên bảng (tạo đơn, sinh hồ sơ trả góp, trừ kho, tạo serial).
- **NF-04 (Giao diện & Trải nghiệm):** Chuẩn Enterprise UI tối giản, không lạm dụng emoji, tương thích mọi thiết bị di động, tablet và desktop.

---

## 2. DANH SÁCH CÁC TÁC NHÂN (ACTORS)

| Tác nhân | Vai trò trong hệ thống |
| :--- | :--- |
| **Khách vãng lai (Guest)** | Người dùng chưa đăng nhập: Xem sản phẩm, tìm kiếm, tra cứu bảo hành Serial, đăng ký tài khoản. |
| **Khách hàng (Customer)** | Người dùng đã đăng nhập: Quản lý giỏ hàng, đặt hàng, thanh toán VietQR/VNPAY, làm hồ sơ trả góp, đóng tiền các kỳ. |
| **Nhân viên kinh doanh (Staff)** | Nhân viên phụ trách: Tra cứu thông số sản phẩm, chăm sóc khách hàng được giao, thẩm định duyệt hồ sơ trả góp thuộc danh mục phụ trách. |
| **Quản trị viên (Admin)** | Người điều hành tối cao: Toàn quyền quản lý kho hàng, báo cáo doanh thu, phân bổ nhân sự, giám sát hồ sơ khách hàng 360 độ, kiểm toán nhật ký, backup hệ thống. |
| **Cổng thanh toán VNPAY** | Hệ thống đối tác bên ngoài xử lý giao dịch thẻ ATM/Visa/QR và trả kết quả có ký điện tử SHA-512. |
| **Hạ tầng VietQR (Napas247)** | Dịch vụ sinh ảnh mã QR thanh toán liên ngân hàng theo chuẩn Napas247. |
| **Hệ thống Google OAuth 2.0** | Dịch vụ xác thực danh tính người dùng Google phục vụ đăng nhập nhanh. |
| **Dịch vụ SMTP (PHPMailer)** | Máy chủ gửi thư điện tử thông báo đơn hàng và thư chào mừng. |

---

## 3. SƠ ĐỒ USE CASE TỔNG THỂ (USE CASE DIAGRAMS)

### 3.1. Sơ đồ Use Case Phân hệ Khách hàng (Customer Use Cases)

```mermaid
flowchart LR
    Customer["Khách hàng (Customer)"]

    subgraph Authentication["Xác thực & Bảo mật"]
        UC_Auth1["Đăng ký / Đăng nhập thường"]
        UC_Auth2["Đăng nhập Google OAuth"]
        UC_Auth3["Quên / Đổi mật khẩu"]
    end

    subgraph Shopping["Mua sắm & Thanh toán"]
        UC_Shop1["Tìm kiếm & Lọc thiết bị"]
        UC_Shop2["Quản lý Giỏ hàng & Voucher"]
        UC_Shop3["Đặt hàng COD"]
        UC_Shop4["Quét mã VietQR Napas247"]
        UC_Shop5["Thanh toán VNPAY Sandbox"]
        UC_Shop6["Đăng ký Trả góp CCCD 0%"]
    end

    subgraph PostSale["Hậu mãi & Theo dõi"]
        UC_Post1["Thanh toán kỳ trả góp FIFO"]
        UC_Post2["Thanh toán gộp nhiều kỳ"]
        UC_Post3["Tra cứu bảo hành Serial"]
        UC_Post4["Theo dõi đơn hàng & Bản đồ GPS"]
        UC_Post5["Đánh giá chất lượng sản phẩm"]
    end

    Customer --> UC_Auth1
    Customer --> UC_Auth2
    Customer --> UC_Auth3

    Customer --> UC_Shop1
    Customer --> UC_Shop2
    Customer --> UC_Shop3
    Customer --> UC_Shop4
    Customer --> UC_Shop5
    Customer --> UC_Shop6

    Customer --> UC_Post1
    Customer --> UC_Post2
    Customer --> UC_Post3
    Customer --> UC_Post4
    Customer --> UC_Post5
```

---

### 3.2. Sơ đồ Use Case Phân hệ Quản trị & Nhân viên (Staff & Admin Use Cases)

```mermaid
flowchart LR
    Staff["Nhân viên kinh doanh (Staff)"]
    Admin["Quản trị viên (Admin)"]

    subgraph InventoryMgmt["Quản lý Kho & Hàng hóa"]
        UC_ProdView["Xem danh mục & Tồn kho"]
        UC_ProdEdit["Thêm, Sửa, Xóa mặt hàng"]
    end

    subgraph InstallmentMgmt["Quản lý Thẩm định Trả góp"]
        UC_TG_ReviewStaff["Thẩm định hồ sơ khách phụ trách"]
        UC_TG_CollectCash["Xác nhận đóng tiền mặt tại quầy"]
        UC_TG_SuperviseAdmin["Giám sát toàn bộ hồ sơ trả góp"]
    end

    subgraph CustomerMgmt["Quản lý Khách hàng 360 độ"]
        UC_CustStaff["Chăm sóc khách hàng được phân công"]
        UC_CustAdmin["Giám sát khách hàng toàn hệ thống"]
        UC_Blacklist["Bật / Tắt Blacklist nợ xấu"]
    end

    subgraph SystemAdmin["Hệ thống & Kiểm toán"]
        UC_RevenueReport["Báo cáo Doanh thu & Thống kê"]
        UC_AuditLog["Xem Nhật ký kiểm toán"]
        UC_Backup["Sao lưu CSDL tự động"]
    end

    Staff --> UC_ProdView
    Staff --> UC_TG_ReviewStaff
    Staff --> UC_TG_CollectCash
    Staff --> UC_CustStaff

    Admin --> UC_ProdView
    Admin --> UC_ProdEdit
    Admin --> UC_TG_SuperviseAdmin
    Admin --> UC_CustAdmin
    Admin --> UC_Blacklist
    Admin --> UC_RevenueReport
    Admin --> UC_AuditLog
    Admin --> UC_Backup
```

---

## 4. ĐẶC TẢ CHI TIẾT CÁC USE CASE TRỌNG TÂM

### 4.1. Use Case UC-TG-01: Đăng ký Hồ sơ Trả góp 0%
- **Tác nhân:** Khách hàng.
- **Tiền điều kiện:** Khách hàng đã đăng nhập và giỏ hàng có thiết bị mạng.
- **Luồng chính:**
  1. Khách hàng tại trang thanh toán chọn phương thức `Trả góp 0% lãi suất`.
  2. Khách chọn kỳ hạn vay (3, 6, 9 hoặc 12 tháng). Hệ thống hiển thị số tiền góp mỗi tháng dự kiến.
  3. Khách nhập họ tên, ngày sinh, số CCCD, nghề nghiệp, mức thu nhập, số điện thoại người thân.
  4. Khách tải lên 2 ảnh chụp mặt trước và mặt sau của CCCD.
  5. Hệ thống gọi phương thức `kiemtrablacklist()` trong `model/tragop.php` để đối chiếu số CCCD và ID khách hàng.
  6. Nếu không có nợ xấu: Hệ thống mở Transaction, lưu đơn hàng, lưu hồ sơ `tragop`, tự động sinh $N$ bản ghi kỳ trả góp tương ứng vào `tragop_ky`, trừ tồn kho và ghi nhật ký hệ thống.
  7. Hiển thị thông báo tạo hồ sơ thành công và chuyển hướng khách sang trang hợp đồng trả góp.
- **Luồng phụ:**
  - Nếu số CCCD hoặc tài khoản nằm trong danh sách Blacklist: Hệ thống từ chối tạo đơn, xuất cảnh báo đỏ và dừng giao dịch.

### 4.2. Use Case UC-TG-02: Thanh toán Kỳ trả góp theo nguyên tắc FIFO
- **Tác nhân:** Khách hàng.
- **Tiền điều kiện:** Hợp đồng trả góp đã được duyệt (`trangthai = 1`) và có các kỳ chưa thanh toán.
- **Luồng chính:**
  1. Khách hàng truy cập trang `Hợp đồng & Lịch trả góp 0%`.
  2. Hệ thống kiểm tra thứ tự các kỳ: Khóa nút của tất cả các kỳ sau nếu kỳ cũ hơn chưa thanh toán (nguyên tắc FIFO).
  3. Hệ thống tính toán ngày trễ hạn (`diff_days = current_date - ngay_denhan`):
     - Nếu `diff_days <= 3`: Giữ nguyên tiền gốc, gắn nhãn `Trong ân hạn`.
     - Nếu `diff_days > 3` và `<= 10`: Cộng thêm 50.000 đ phí phạt, gắn nhãn `Quá hạn X ngày`.
     - Nếu `diff_days > 10`: Cộng thêm 100.000 đ phí phạt.
  4. Khách hàng bấm nút `Thanh toán kỳ này` (đối với kỳ đến hạn sớm nhất).
  5. Khách chọn 1 trong 3 phương thức: Quét VietQR, Cổng VNPAY Sandbox hoặc Nộp tiền mặt tại quầy.
  6. Sau khi giao dịch thành công: Hệ thống cập nhật kỳ đó thành `trangthai = 1` (`ngay_thanhtoan = NOW()`).
  7. Nếu đây là kỳ cuối cùng: Hệ thống tự động chuyển hợp đồng sang `Đã tất toán`, đưa dư nợ về 0 đ và khóa vĩnh viễn chức năng nhắc nợ.

---

## 5. SƠ ĐỒ LỚP HỆ THỐNG (CLASS DIAGRAM)

Toàn bộ hệ thống được xây dựng theo kiến trúc hướng đối tượng MVC (Model-View-Controller) với các Lớp Model độc lập xử lý nghiệp vụ tại tầng dữ liệu:

```mermaid
classDiagram
    class DATABASE {
        -string dns
        -string username
        -string password
        -PDO db
        +connect() PDO
        +close() void
    }

    class NGUOIDUNG {
        +int id
        +string email
        +string matkhau
        +string hoten
        +string sodienthoai
        +int loai
        +int trangthai
        +string cccd
        +int is_blacklist
        +int nhanvien_id
        +date ngayvaolam
        +kiemtranguoidunghople(email, pass)
        +laydanhsachkhachhang(staff_id)
        +laynguoidungtheoid(id)
        +themkhachhang(hoten, email, sdt, matkhau, staff_id, cccd)
        +tinhtrangthamnien(ngayvaolam)
        +luuNguoidungGoogle(email, name, picture)
    }

    class MATHANG {
        +int id
        +string tenmathang
        +float giagoc
        +float gianiemyet
        +float giaban
        +int soluongton
        +int danhmuc_id
        +int thuonghieu_id
        +laymathang()
        +laymathangtheoid(id)
        +themmathang(mathang)
        +suamathang(mathang)
        +xoamathang(mathang)
    }

    class DANHMUC {
        +int id
        +string tendanhmuc
        +int thuonghieu_id
        +laydanhmuc()
        +themdanhmuc(ten, thuonghieu_id)
    }

    class THUONGHIEU {
        +int id
        +string tenthuonghieu
        +string logo
        +laytatcathuonghieu()
        +laythuonghieutheoid(id)
    }

    class DONHANG {
        +int id
        +int nguoidung_id
        +int diachi_id
        +float tongtien
        +string phuongthuctt
        +int trangthaitt
        +themdonhang(kh_id, dc_id, tong, pt, tt, kyhan, voucher)
        +laytatcadonhang(staff_id)
        +laydonhangtheoid(id)
        +thongkedoanhthu(staff_id)
    }

    class DONHANGCT {
        +int id
        +int donhang_id
        +int mathang_id
        +int soluong
        +float dongia
        +themchitietdonhang(dh_id, mh_id, sl, dg)
        +laychitietdonhang(dh_id)
    }

    class TRAGOP {
        +int id
        +int donhang_id
        +int khachhang_id
        +string cccd
        +decimal tongtien
        +int sothang
        +decimal tiengop_hangthang
        +int trangthai
        +taohosotragop(...)
        +laytatcahoso(trangthai, staff_id)
        +laychitiet(id)
        +duyethoso(id)
        +tuchoihoso(id)
        +xacnhandongky(ky_id)
        +xacnhandongnhieuky(ky_ids, phi_phat)
        +kiemtrablacklist(kh_id, cccd)
    }

    class BAOHANH {
        +int id
        +int donhang_id
        +int mathang_id
        +int nguoidung_id
        +string maserial
        +datetime ngayhethan
        +taobaohanh(dh_id, mh_id, nd_id, serial)
        +tracuubaohanh(keyword)
    }

    class VNPAY {
        +taoUrlThanhToan(madon, sotien, noidung)
        +kiemtrachuky(params)
        +taourlreturn(vnp_ref, sotien, bank, code, action)
    }

    class NHATKY {
        +int id
        +int nguoidung_id
        +string hanhdong
        +string chitiet
        +string ip
        +ghi(hanhdong, chitiet, nd_id)
        +laynhatky(limit)
    }

    class DIACHI {
        +int id
        +int nguoidung_id
        +string diachi
        +laydiachikhachhang(nd_id)
        +themdiachi(nd_id, diachi)
    }

    class VOUCHER {
        +int id
        +string mavoucher
        +float giatri
        +float dieukien
        +kiemtravoucher(code, tongtien)
    }

    DATABASE <.. NGUOIDUNG : "dung PDO"
    DATABASE <.. MATHANG : "dung PDO"
    DATABASE <.. DONHANG : "dung PDO"
    DATABASE <.. TRAGOP : "dung PDO"
    DATABASE <.. BAOHANH : "dung PDO"

    DONHANG "1" *-- "many" DONHANGCT : "chua"
    DONHANG "1" -- "0..1" TRAGOP : "lien ket tra gop"
    DONHANG "1" -- "many" BAOHANH : "sinh serial"

    NGUOIDUNG "1" -- "many" DONHANG : "dat"
    NGUOIDUNG "1" -- "many" TRAGOP : "dung ten"
    NGUOIDUNG "1" -- "many" DIACHI : "so huu"

    MATHANG "many" -- "1" DANHMUC : "thuoc"
    MATHANG "many" -- "1" THUONGHIEU : "san xuat"
    DANHMUC "many" -- "1" THUONGHIEU : "thuoc hang"

    DONHANGCT "many" -- "1" MATHANG : "tham chieu"
    TRAGOP "1" *-- "many" TRAGOP_KY : "phan ky"

    class TRAGOP_KY {
        +int id
        +int tragop_id
        +int ky_thu
        +decimal sotien
        +date ngay_denhan
        +datetime ngay_thanhtoan
        +int trangthai
        +decimal phiphat
    }
```

---

## 6. KẾT LUẬN

Tài liệu phân tích Use Case và Sơ đồ Lớp này phản ánh cấu trúc chuẩn mực của một hệ thống thương mại điện tử cấp độ doanh nghiệp:
- **Hướng đối tượng (OOP):** Tách bạch rõ ràng giữa các thực thể và phương thức xử lý dữ liệu.
- **Khả năng mở rộng (Scalability):** Dễ dàng cắm thêm các cổng thanh toán mới (Momo, ZaloPay) hoặc mở rộng nghiệp vụ thẩm định tín dụng tự động qua API CIC.
- **Tính khả thi thực tế:** Khớp nối 100% với mã nguồn hiện hành và cơ sở dữ liệu `uistore`.
