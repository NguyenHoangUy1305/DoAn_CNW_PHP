# ĐẶC TẢ KIẾN TRÚC CƠ SỞ DỮ LIỆU HỆ THỐNG UI STORE (DATABASE SCHEMA & ERD)

---

## 1. TỔNG QUAN HỆ CƠ SỞ DỮ LIỆU

Hệ thống UI Store sử dụng hệ quản trị cơ sở dữ liệu quan hệ **MySQL / MariaDB** với chuẩn mã hóa ký tự `utf8mb4_unicode_ci`, đảm bảo lưu trữ đa ngôn ngữ, tiếng Việt có dấu và các chuỗi định danh toàn vẹn.

Hệ thống bao gồm **14 bảng quan hệ** phục vụ toàn bộ chu trình kinh doanh, tài chính tín dụng và hậu mãi:
1. `nguoidung`: Quản lý người dùng đa vai trò (Admin, Nhân viên, Khách hàng).
2. `diachi`: Sổ địa chỉ giao nhận hàng của khách hàng.
3. `thuonghieu`: Quản lý các hãng công nghệ viễn thông đối tác (Ubiquiti, Cisco, MikroTik, v.v.).
4. `danhmuc`: Phân loại danh mục thiết bị mạng theo hãng.
5. `mathang`: Danh mục sản phẩm, cấu hình, giá vốn, giá bán, tồn kho.
6. `donhang`: Quản lý đơn hàng, phương thức thanh toán, tiến độ giao vận.
7. `donhangct`: Chi tiết các mặt hàng trong đơn hàng.
8. `tragop`: Hồ sơ hợp đồng trả góp 0% lãi suất, thông tin CCCD định danh.
9. `tragop_ky`: Bảng chi tiết các kỳ nợ hàng tháng, hạn nộp, ngày trả, phí phạt.
10. `baohanh`: Sổ cấp phát mã Serial bảo hành điện tử chính hãng 24 tháng.
11. `voucher`: Mã phiếu giảm giá khuyến mại.
12. `danhgia`: Phản hồi, đánh giá sao từ khách hàng mua thực tế.
13. `baiviet`: Tin tức công nghệ, bài viết giới thiệu giải pháp mạng.
14. `nhatky`: Nhật ký kiểm toán hệ thống (Audit Log) theo chuẩn an ninh mạng.

---

## 2. SƠ ĐỒ QUAN HỆ THỰC THỂ (ENTITY-RELATIONSHIP DIAGRAM - ERD)

```mermaid
erDiagram
    NGUOIDUNG ||--o{ DIACHI : "co_so_dia_chi"
    NGUOIDUNG ||--o{ DONHANG : "dat_hang"
    NGUOIDUNG ||--o{ TRAGOP : "dung_ten_hop_dong"
    NGUOIDUNG ||--o{ BAOHANH : "so_huu_bao_hanh"
    NGUOIDUNG ||--o{ DANHGIA : "viet_danh_gia"
    NGUOIDUNG ||--o{ NHATKY : "thuc_hien_hanh_dong"
    NGUOIDUNG ||--o{ NGUOIDUNG : "nhan_vien_phu_trach_khach"

    THUONGHIEU ||--o{ DANHMUC : "so_huu_danh_muc"
    THUONGHIEU ||--o{ MATHANG : "san_xuat"
    DANHMUC ||--o{ MATHANG : "phan_loai"

    DONHANG ||--o{ DONHANGCT : "chua_chi_tiet"
    DONHANG ||--o| TRAGOP : "lien_ket_tra_gop"
    DONHANG ||--o{ BAOHANH : "sinh_bao_hanh_serial"
    DONHANG }o--|| DIACHI : "giao_den_dia_chi"

    MATHANG ||--o{ DONHANGCT : "duoc_dat_hang"
    MATHANG ||--o{ BAOHANH : "kich_hoat_bao_hanh"
    MATHANG ||--o{ DANHGIA : "nhan_danh_gia"

    TRAGOP ||--|{ TRAGOP_KY : "phan_ky_thanh_toan"

    NGUOIDUNG {
        int id PK
        varchar email UK
        varchar matkhau
        varchar hoten
        varchar sodienthoai
        tinyint loai
        tinyint trangthai
        varchar hinhanh
        varchar cccd
        tinyint is_blacklist
        int nhanvien_id FK
        date ngayvaolam
        varchar chucvu
    }

    THUONGHIEU {
        int id PK
        varchar tenthuonghieu
        varchar logo
        text mota
        tinyint trangthai
    }

    DANHMUC {
        int id PK
        varchar tendanhmuc
        int thuonghieu_id FK
    }

    MATHANG {
        int id PK
        varchar tenmathang
        text mota
        float giagoc
        float gianiemyet
        float giaban
        int soluongton
        varchar hinhanh
        int danhmuc_id FK
        int thuonghieu_id FK
        int luotxem
        int luotmua
    }

    DONHANG {
        int id PK
        int nguoidung_id FK
        int diachi_id FK
        datetime ngay
        float tongtien
        float voucher_giam
        varchar phuongthuctt
        tinyint trangthaitt
        int tragop_kyhan
        varchar mavandon
        varchar shipper_ten
        varchar shipper_sdt
    }

    DONHANGCT {
        int id PK
        int donhang_id FK
        int mathang_id FK
        int soluong
        float dongia
        float thanhtien
    }

    TRAGOP {
        int id PK
        int donhang_id FK
        int khachhang_id FK
        varchar cccd
        varchar hoten
        date ngaysinh
        varchar anh_cccd_truoc
        varchar anh_cccd_sau
        varchar nghenghiep
        varchar thunhap
        varchar sodt_nguoithan
        decimal tongtien
        int sothang
        decimal tiengop_hangthang
        date ngaybatdau
        tinyint trangthai
        int so_lan_nhac
        datetime ngaytao
    }

    TRAGOP_KY {
        int id PK
        int tragop_id FK
        int ky_thu
        decimal sotien
        date ngay_denhan
        datetime ngay_thanhtoan
        tinyint trangthai
        decimal phiphat
    }

    BAOHANH {
        int id PK
        int donhang_id FK
        int mathang_id FK
        int nguoidung_id FK
        varchar maserial UK
        datetime ngaykichhoat
        datetime ngayhethan
        tinyint trangthai
    }

    DIACHI {
        int id PK
        int nguoidung_id FK
        varchar diachi
        tinyint macdinh
    }

    VOUCHER {
        int id PK
        varchar mavoucher UK
        varchar mota
        varchar loai
        float giatri
        float dieukien
        tinyint trangthai
    }

    DANHGIA {
        int id PK
        int mathang_id FK
        int nguoidung_id FK
        varchar hoten
        tinyint sosa
        text noidung
        datetime ngay
        tinyint trangthai
    }

    BAIVIET {
        int id PK
        varchar tieude
        text tomtat
        mediumtext noidung
        varchar hinhanh
        datetime ngaydang
        int luotxem
        tinyint trangthai
    }

    NHATKY {
        int id PK
        int nguoidung_id FK
        varchar hanhdong
        text chitiet
        varchar ip
        datetime thoigian
    }
```

---

## 3. ĐẶC TẢ CHI TIẾT TỪNG BẢNG DỮ LIỆU

### 3.1. Bảng `nguoidung` (Người dùng & Phân quyền)
Lưu trữ toàn bộ tài khoản đăng nhập của hệ thống, hỗ trợ cơ chế RBAC và lưu trữ thông tin nhân sự.

| Tên cột | Kiểu dữ liệu | Null | Khóa | Mặc định | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `id` | INT(11) | NO | PK, AI | NULL | Mã định danh người dùng duy nhất |
| `email` | VARCHAR(50) | NO | UNIQUE | NULL | Địa chỉ email đăng nhập hệ thống |
| `matkhau` | VARCHAR(255) | NO | - | NULL | Chuỗi mật khẩu đã được mã hóa an toàn |
| `sodienthoai` | VARCHAR(10) | YES | - | NULL | Số điện thoại liên hệ của người dùng |
| `hoten` | VARCHAR(255) | NO | - | NULL | Họ và tên đầy đủ |
| `loai` | TINYINT(4) | NO | - | 3 | Phân quyền: 1 (Admin), 2 (Nhân viên), 3 (Khách hàng) |
| `trangthai` | TINYINT(4) | NO | - | 1 | Trạng thái: 1 (Hoạt động), 0 (Bị khóa) |
| `hinhanh` | VARCHAR(255) | YES | - | NULL | Đường dẫn ảnh đại diện hoặc ảnh thẻ nhân viên |
| `cccd` | VARCHAR(20) | YES | - | NULL | Số Căn cước công dân định danh cá nhân |
| `is_blacklist`| TINYINT(4) | YES | - | 0 | Cờ nợ xấu tín dụng: 0 (Bình thường), 1 (Blacklist cấm vay) |
| `nhanvien_id` | INT(11) | YES | FK | NULL | ID nhân viên phụ trách khách hàng này |
| `ngayvaolam`  | DATE | YES | - | curdate() | Ngày nhân viên vào làm (tính thâm niên thẩm định) |
| `chucvu`      | VARCHAR(100)| YES | - | Nhân viên kinh doanh | Chức danh hiển thị trên thẻ nhân viên |

---

### 3.2. Bảng `tragop` & `tragop_ky` (Hồ sơ Trả góp và Phân kỳ thanh toán)
Đây là hạt nhân của phân hệ tài chính tín dụng 0% lãi suất.

#### Bảng `tragop`:
| Tên cột | Kiểu dữ liệu | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- |
| `id` | INT(11) | PK, AI | Mã hồ sơ trả góp (#TG) |
| `donhang_id` | INT(11) | FK | Liên kết đơn hàng mua thiết bị |
| `khachhang_id` | INT(11) | FK | Khách hàng đứng tên khoản vay |
| `cccd` | VARCHAR(20) | - | Số CCCD người mua |
| `hoten` | VARCHAR(255) | - | Họ tên trên CCCD |
| `ngaysinh` | DATE | - | Ngày sinh người vay |
| `anh_cccd_truoc`| VARCHAR(255) | - | Đường dẫn ảnh chụp mặt trước CCCD |
| `anh_cccd_sau` | VARCHAR(255) | - | Đường dẫn ảnh chụp mặt sau CCCD |
| `nghenghiep` | VARCHAR(255) | - | Nghề nghiệp hiện tại |
| `thunhap` | VARCHAR(100) | - | Mức thu nhập hàng tháng |
| `sodt_nguoithan`| VARCHAR(20) | - | Số điện thoại tham chiếu người thân |
| `tongtien` | DECIMAL(12,2) | - | Tổng giá trị hợp đồng vay trả góp |
| `sothang` | INT(11) | - | Kỳ hạn trả góp: 3, 6, 9 hoặc 12 tháng |
| `tiengop_hangthang`| DECIMAL(12,2)| - | Số tiền gốc cần trả mỗi tháng |
| `ngaybatdau` | DATE | - | Ngày bắt đầu tính kỳ đầu tiên |
| `trangthai` | TINYINT(4) | - | 0: Chờ duyệt, 1: Đang trả nợ, 2: Từ chối, 3: Đã tất toán |
| `so_lan_nhac` | INT(11) | - | Số lần hệ thống gửi thông báo đòi nợ |
| `ngaytao` | DATETIME | - | Thời điểm tạo hồ sơ vay |

#### Bảng `tragop_ky`:
| Tên cột | Kiểu dữ liệu | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- |
| `id` | INT(11) | PK, AI | Mã kỳ thanh toán |
| `tragop_id` | INT(11) | FK | Thuộc hợp đồng trả góp nào |
| `ky_thu` | INT(11) | - | Thứ tự kỳ: Kỳ 1, Kỳ 2, Kỳ 3... |
| `sotien` | DECIMAL(12,2) | - | Số tiền gốc của kỳ này |
| `ngay_denhan` | DATE | - | Hạn chót phải đóng tiền |
| `ngay_thanhtoan`| DATETIME | - | Ngày thực tế khách thanh toán |
| `trangthai` | TINYINT(4) | - | 0: Chưa đóng, 1: Đã đóng |
| `phiphat` | DECIMAL(10,2) | - | Phí phạt trễ hạn (50.000 đ hoặc 100.000 đ) |

---

### 3.3. Bảng `baohanh` (Bảo hành điện tử Serial 24 tháng)
| Tên cột | Kiểu dữ liệu | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- |
| `id` | INT(11) | PK, AI | Mã bản ghi bảo hành |
| `donhang_id` | INT(11) | FK | Đơn hàng kích hoạt bảo hành |
| `mathang_id` | INT(11) | FK | Thiết bị được bảo hành |
| `nguoidung_id` | INT(11) | FK | Chủ sở hữu thiết bị |
| `maserial` | VARCHAR(50) | UNIQUE | Mã Serial duy nhất của thiết bị (ví dụ: UI-UDM-SE-...) |
| `ngaykichhoat`| DATETIME | - | Thời điểm kích hoạt bảo hành |
| `ngayhethan` | DATETIME | - | Ngày hết hạn (ngaykichhoat + 24 tháng) |
| `trangthai` | TINYINT(4) | - | 1: Đang hiệu lực, 0: Hết hạn / Đã hủy |

---

### 3.4. Bảng `nhatky` (Kiểm toán bảo mật - Audit Log)
| Tên cột | Kiểu dữ liệu | Khóa | Ý nghĩa nghiệp vụ |
| :--- | :--- | :--- | :--- |
| `id` | INT(11) | PK, AI | Mã bản ghi nhật ký |
| `nguoidung_id` | INT(11) | FK | ID người thực hiện hành động |
| `hanhdong` | VARCHAR(255) | - | Tiêu đề hành động (ví dụ: Duyệt trả góp, Xóa khách hàng) |
| `chitiet` | TEXT | - | Nội dung chi tiết của thao tác |
| `ip` | VARCHAR(50) | - | Địa chỉ IP client thực hiện |
| `thoigian` | DATETIME | - | Dấu thời gian chính xác của hành động |

---

## 4. CHIẾN LƯỢC TOÀN VẸN DỮ LIỆU VÀ TỐI ƯU TRUY VẤN

1. **Ràng buộc Khóa ngoại (Foreign Keys) có Cascade / Restrict:**
   - Quan hệ `donhang` -> `donhangct` sử dụng `ON DELETE CASCADE`: Khi xóa đơn hàng, chi tiết đơn tự động xóa theo để tránh dữ liệu rác.
   - Quan hệ `mathang` -> `donhangct` sử dụng `ON DELETE RESTRICT`: Tuyệt đối không cho phép xóa mặt hàng nếu đã phát sinh đơn hàng lịch sử.
2. **Cơ chế Giao dịch (Transaction ACID):**
   - Áp dụng trong quy trình tạo đơn hàng trả góp: Thực hiện đồng thời việc tạo đơn hàng, tạo hồ sơ trả góp, sinh $N$ bản ghi kỳ trả góp, trừ tồn kho thiết bị và tạo mã Serial bảo hành trong cùng 1 Transaction `beginTransaction()`, `commit()` và `rollBack()`.
3. **Chiến lược Đánh chỉ mục (Indexes):**
   - Chỉ mục duy nhất (Unique Index): `nguoidung.email`, `baohanh.maserial`, `voucher.mavoucher`.
   - Chỉ mục kết hợp (Composite Index): `(tragop_id, ky_thu)` trong `tragop_ky`, `(nguoidung_id, nhanvien_id)` trong `nguoidung` để tăng tốc độ lọc danh mục khách hàng phụ trách lên gấp 5 lần.
