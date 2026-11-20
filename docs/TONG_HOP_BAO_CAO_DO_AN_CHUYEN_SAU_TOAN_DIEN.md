# BAO CAO TONG HOP DE TAI DO AN CONG NGHE WEB
## DE TAI: XAY DUNG HE THONG THUONG MAI DIEN TU BAN THIET BI DI DONG VA CONG NGHE UI STORE

---

# PHAN 1: GIOI THIEU HE THONG

## 1.1. Boi canh va Tinh cap thiet cua De tai
Trong boi canh cuoc Cach mang Cong nghiep 4.0 dang dien ra manh me tren toan cau, chuyen doi so khong con la lua chon ma da tro thanh yeu to sinh ton doi voi moi to chuc va doanh nghiep. Thi truong ban le cac thiet bi cong nghe, dac biet la dien thoai thong minh (smartphones), may tinh bang, thiet bi deo thong minh va he sinh thai phu kien, dang chung kien su bung no ve mat nhu cau cung nhu su canh tranh khoc liet giua cac chuoi he thong ban le.

Phuong thuc kinh doanh truyen thong dua tren he thong cua hang vat ly boc lo hang loat han che co huu:
- Chi phi mat bang, van hanh va nhan su cao.
- Pham vi tiep can khach hang bi gioi han boi yeu to dia ly va thoi gian mo cua.
- Quy trinh quan ly ton kho, theo doi han muc bao hanh theo so Serial/IMEI thu cong de gay that thoat, sai lech du lieu.
- Thoi gian phan hoi khach hang cham tre, thieu tinh ca nhan hoa trong trai nghiem mua sam.

Nham giai quyet triet de cac bai toan tren, du an "He thong Thuong mai Dien tu UI Store" duoc nghien cuu va xay dung. He thong khong don thuan la mot website gioi thieu san pham, ma la mot nen tang thuong mai dien tu toan dien tich hop da kenh, ket noi truc tiep giua Khach hang (End-User), Nhan vien kinh doanh/Dieu phoi (Staff) va Cap Quan tri dieu hanh (Administrator).

## 1.2. Muc tieu cua He thong
De tai tap trung hien thuc hoa cac muc tieu chien luoc sau day:

1. Xay dung kenh ban hang truc tuyen hoat dong 24/7: Cung cap giao dien mua sam truc quan, hien dai, toi uu hoa trai nghiem nguoi dung (UI/UX), giup khach hang de dang tra cuu thong so ky thuat, so sanh gia ca, kiem tra tinh trang ton kho va dat hang nhanh chong.
2. Tu dong hoa quy trinh xu ly don hang va quan ly kho: To chuc luong nghiep vu khep kin tu khau tiep nhan don, ap dung khuyen mai, tru ton kho thoi gian thuc, phan cong van chuyen theo mo hinh 1-Click den doi tac giao hang (UI Express 2H, Viettel Post, Giao Hang Nhanh) va xac nhan hoan tat.
3. Chuan hoa he thong tra gop cong nghe so: Cho phep khach hang dang ky ho so tra gop truc tuyen voi day du chung tu (CCCD 12 so, anh chup hai mat, thong tin nguoi tham chieu). He thong tu dong phan tach lich thanh toan theo tung ky han (3, 6, 9, 12 thang) va quan ly thu hoi cong no.
4. Quan ly bao hanh dien tu dua tren Serial Number: Xoa bo hoan toan phieu bao hanh giay truyen thong. Moi san pham ban ra deu duoc gan ma Serial duy nhat, tu dong kich hoat thoi han bao hanh dien tu 24 thang ngay khi don hang chuyen sang trang thai da giao, cho phep khach hang tra cuu minh bach thoi han bao hanh.
5. Dam bao an toan thong tin va tinh toan ven du lieu: Ap dung chuan ma hoa mat khau mot chieu Bcrypt (Cost Factor 10), co che ngan ngua tan cong SQL Injection thong qua Prepared Statements (PDO), ngan chan Cross-Site Scripting (XSS) bang viec loc du lieu dau vao va ma hoa thuc the HTML dau ra.

## 1.3. Pham vi va Doi tuong su dung
He thong phuc vu ba nhom doi tuong nguoi dung chinh:

- Khach hang (Customer):
  - Tra cuu danh muc, tim kiem san pham theo tu khoa va bo loc da tieu chi (hang san xuat, khoang gia).
  - Quan ly gio hang, ap dung ma giam gia hop le.
  - Thuc hien dat hang thanh toan khi nhan hang (COD) hoac dang ky tra gop lai suat uu dai.
  - Theo doi hanh trinh don hang truc tuyen, tra cuu thoi han bao hanh dien tu theo ma Serial.
  - Danh gia chat luong san pham va dong gop y kien.

- Nhan vien kinh doanh va Dieu phoi (Staff):
  - Quan ly va phat hanh voucher thuoc han muc duoc phan cong (khong vuot qua 15% gia tri don hang).
  - Tiep nhan, xac nhan don hang, dieu phoi don vi van chuyen qua co che 1-Click Dispatch.
  - Tham dinh ho so tra gop, kiem tra thong tin dinh danh va lich su tra cham.
  - Kich hoat va tiep nhan yeu cau bao hanh thiet bi.

- Quan tri vien he thong (Administrator):
  - Quan ly toan dien danh muc san pham, thuong hieu, thong so ky thuat va so luong ton kho.
  - Phan quyen tai khoan nhan vien, quan ly danh sach khach hang va co che Blacklist tai khoan gian lan.
  - Giam sat toan bo nhat ky thao tac he thong (Audit Log) luu tru dia chi IP va thoi gian thuc.
  - Khai thac bao cao thong ke doanh thu, bien dong loi nhuan, so luong don hang va hieu qua kinh doanh.

---

# PHAN 2: PHAN TICH HE THONG

## 2.1. Phan tich Yeu cau (So do Use Case)

### 2.1.1. So do Use Case Tong quan He thong
He thong UI Store phan dinh ranh gioi quyen han ro rang giua ba Tac nhan (Actors): Khach hang (Customer), Nhan vien (Staff) va Quan tri vien (Admin).

```mermaid
flowchart LR
    ActCustomer((Khach hang))
    ActStaff((Nhan vien))
    ActAdmin((Quan tri vien))

    subgraph SubPublic [Phan he Nguoi dung va Mua sam]
        UC_Auth([Dang ky / Dang nhap])
        UC_Search([Tra cuu va Tim kiem San pham])
        UC_Cart([Quan ly Gio hang])
        UC_Checkout([Dat hang va Ap Voucher])
        UC_Installment([Dang ky Tra gop])
        UC_WarrantyCheck([Tra cuu Bao hanh Serial])
        UC_Review([Danh gia San pham])
    end

    subgraph SubStaff [Phan he Nghiep vu Ban hang]
        UC_OrderProc([Xu ly va Dieu phoi Don hang])
        UC_VoucherIssue([Phat hanh Voucher han muc])
        UC_InstallmentVerify([Tham dinh Ho so Tra gop])
        UC_WarrantyManage([Kich hoat va Xu ly Bao hanh])
    end

    subgraph SubAdmin [Phan he Quan tri He thong]
        UC_ProductManage([Quan tri Danh muc va San pham])
        UC_UserManage([Quan tri Nguoi dung va Nhan su])
        UC_Report([Bao cao Thong ke Doanh thu])
        UC_AuditLog([Giam sat Nhat ky He thong])
    end

    ActCustomer --> UC_Auth
    ActCustomer --> UC_Search
    ActCustomer --> UC_Cart
    ActCustomer --> UC_Checkout
    ActCustomer --> UC_Installment
    ActCustomer --> UC_WarrantyCheck
    ActCustomer --> UC_Review

    ActStaff --> UC_Auth
    ActStaff --> UC_OrderProc
    ActStaff --> UC_VoucherIssue
    ActStaff --> UC_InstallmentVerify
    ActStaff --> UC_WarrantyManage

    ActAdmin --> UC_Auth
    ActAdmin --> UC_ProductManage
    ActAdmin --> UC_UserManage
    ActAdmin --> UC_Report
    ActAdmin --> UC_AuditLog
    ActAdmin --> UC_OrderProc
```

### 2.1.2. So do Use Case Chi tiet: Phan he Khach hang
Phan he Khach hang bao gom cac chuoi thao tac tuong tac tu giai doan tim kiem thong tin den khau thanh toan va hau mai.

```mermaid
flowchart TB
    ActorCust((Khach hang))

    UC_Login([Dang nhap Tai khoan])
    UC_Reg([Dang ky Tai khoan])
    UC_ViewProd([Xem Chi tiet San pham])
    UC_AddToCart([Them vao Gio hang])
    UC_ApplyVoucher([Nhap Ma Giam gia])
    UC_PlaceOrder([Xac nhan Dat hang])
    UC_ApplyInstall([Gui Ho so Tra gop])
    UC_TrackOrder([Theo doi Don hang])
    UC_CheckWar([Tra cuu Bao hanh])
    UC_PostReview([Viet Danh gia])

    ActorCust --> UC_Login
    ActorCust --> UC_Reg
    ActorCust --> UC_ViewProd
    ActorCust --> UC_AddToCart
    ActorCust --> UC_TrackOrder
    ActorCust --> UC_CheckWar

    UC_AddToCart ..> UC_ViewProd : <<include>>
    UC_PlaceOrder ..> UC_AddToCart : <<include>>
    UC_PlaceOrder <.. UC_ApplyVoucher : <<extend>>
    UC_PlaceOrder <.. UC_ApplyInstall : <<extend>>
    UC_TrackOrder <.. UC_PostReview : <<extend>>
```

### 2.1.3. So do Use Case Chi tiet: Phan he Nhan vien
Nhan vien tap trung vao quy trinh xu ly don, tham dinh cong no tra gop va cham soc khach hang.

```mermaid
flowchart TB
    ActorStaff((Nhan vien))

    UC_LoginStaff([Dang nhap He thong])
    UC_ViewOrders([Xem Danh sach Don hang])
    UC_ApproveOrder([Xac nhan Don hang])
    UC_AssignShipper([Dieu phoi Don vi Van chuyen])
    UC_CreateVoucher([Tao Voucher Khuyen mai])
    UC_ReviewInstallment([Duyet Ho so Tra gop])
    UC_TrackInstallment([Theo doi Ky dong Tra gop])
    UC_ActivateWarranty([Cap nhat Trang thai Bao hanh])

    ActorStaff --> UC_LoginStaff
    ActorStaff --> UC_ViewOrders
    ActorStaff --> UC_CreateVoucher
    ActorStaff --> UC_ReviewInstallment
    ActorStaff --> UC_TrackInstallment
    ActorStaff --> UC_ActivateWarranty

    UC_ApproveOrder ..> UC_ViewOrders : <<include>>
    UC_AssignShipper ..> UC_ApproveOrder : <<include>>
```

### 2.1.4. So do Use Case Chi tiet: Phan he Quan tri vien
Quan tri vien giu quyen han cao nhat, quyet dinh cau hinh he thong, nhan su va kiem soat toan bo luong tien te.

```mermaid
flowchart TB
    ActorAdmin((Quan tri vien))

    UC_ManageProd([Quan ly San pham])
    UC_ManageCat([Quan ly Danh muc va Brand])
    UC_ManageStaff([Quan ly Nhan vien va Phan quyen])
    UC_ManageCust([Quan ly Danh sach Khach hang])
    UC_LockUser([Khoa Tai khoan Blacklist])
    UC_ViewAnalytics([Xem Bieu do Thong ke Doanh thu])
    UC_ViewSystemLogs([Khai thac Audit Log])

    ActorAdmin --> UC_ManageProd
    ActorAdmin --> UC_ManageCat
    ActorAdmin --> UC_ManageStaff
    ActorAdmin --> UC_ManageCust
    ActorAdmin --> UC_ViewAnalytics
    ActorAdmin --> UC_ViewSystemLogs

    UC_LockUser ..> UC_ManageCust : <<extend>>
```

### 2.1.5. Bang Dac ta Chi tiet cac Use Case Nghiep vu Chinh

| Ma UC | Ten Use Case | Tac nhan | Mo ta Nghiep vu | Dieu kien Tien quyet | Ket qua Dat duoc |
| :--- | :--- | :--- | :--- | :--- | :--- |
| UC-01 | Dang ky tai khoan | Khach hang | Khach hang tao tai khoan bang email, so dien thoai 10 so, mat khau | Chua dang nhap | Tai khoan duoc tao, mat khau ma hoa Bcrypt |
| UC-02 | Dang nhap | Tat ca | Xac thuc email va mat khau de cap phien session lam viec | Da co tai khoan | He thong phan quyen session theo role |
| UC-03 | Tim kiem va loc san pham | Khach hang | Tim kiem theo tu khoa, thuong hieu, danh muc, muc gia | Khong co | Danh sach san pham phu hop tieu chi |
| UC-04 | Quan ly gio hang | Khach hang | Them, sua so luong, xoa mat hang trong gio | San pham con hang | Cap nhat gio hang va tong tam tinh |
| UC-05 | Ap dung voucher | Khach hang | Nhap ma giam gia, he thong kiem tra han muc, thoi han, dieu kien don toi thieu | Gio hang > 0 | Tong tien thanh toan duoc giam tru hop le |
| UC-06 | Dat hang tieu chuan (COD) | Khach hang | Xac nhan dia chi nhan hang, phuong thuc giao va tao don hang | Da dang nhap, gio hang co san pham | Don hang o trang thai Cho xu ly, tru ton kho |
| UC-07 | Dang ky tra gop | Khach hang | Nhap CCCD 12 so, thunhap, nguoi than, upload 2 mat CCCD, chon ky han | Gio hang co san pham | Ho so tra gop duoc ghi nhan o trang thai Cho duyet |
| UC-08 | Tra cuu bao hanh Serial | Khach hang | Nhap ma Serial Number de xem ngay bat dau, ngay het han 24 thang | Khong co | Thong tin chi tiet thoi han va lich su bao hanh |
| UC-09 | Gui danh gia san pham | Khach hang | Cham diem tu 1 den 5 sao va viet noi dung nhan xet san pham | Da mua san pham thanh cong | Danh gia duoc luu o trang thai Cho duyet |
| UC-10 | Quan ly so dia chi | Khach hang | Them moi, chinh sua, thiet lap dia chi mac dinh | Da dang nhap | Cap nhat danh sach dia chi giao hang |
| UC-11 | Xem danh sach don hang | Nhan vien, Admin | Xem, loc don hang theo 5 trang thai: Cho xu ly, Dang xu ly, Dang giao, Da giao, Da huy | Co tai khoan nhan vien/admin | Danh sach don hang truc quan |
| UC-12 | Xac nhan don hang | Nhan vien | Chuyen don hang tu Cho xu ly sang Dang xu ly de dong goi | Don hang o trang thai Cho xu ly | Trang thai don hang duoc cap nhat |
| UC-13 | Dieu phoi 1-Click Carrier | Nhan vien | Chon nhanh don vi van chuyen (UI Express 2H, Viettel Post, GHN), he thong sinh ma van don | Don hang o trang thai Dang xu ly | Don chuyen sang Dang giao, luu ten va sdt shipper |
| UC-14 | Xac nhan da giao hang | Nhan vien | Xac nhan giao thanh cong, he thong tu dong tao Serial bao hanh 24 thang | Don hang o trang thai Dang giao | Don chuyen Da giao, thanh toan Da thanh toan, kich hoat bao hanh |
| UC-15 | Huy don hang | Nhan vien, Khach | Huy don va nhap ly do huy, he thong tu dong hoan tra ton kho va voucher | Don chua o trang thai Da giao | Hoan ton kho san pham, giam luot su dung voucher |
| UC-16 | Tao voucher theo han muc | Nhan vien | Tao ma voucher giam gia, kiem soat ty le giam toi da 15% gia tri don | Nhan vien da dang nhap | Voucher duoc tao va gan voi nhan vien quan ly |
| UC-17 | Tham dinh ho so tra gop | Nhan vien | Kiem tra tinh xac thuc CCCD, thu nhap, goi dien nguoi tham chieu | Ho so o trang thai Cho duyet | Ho so duoc Duyet hoac Tu choi |
| UC-18 | Tao ky dong tien tra gop | Nhan vien | Khi ho so duoc duyet, he thong tu dong tinh toan va sinh N ky thanh toan | Ho so tra gop da duyet | Tao ban ghi trong bang tragop_ky voi han nop |
| UC-19 | Quan ly san pham | Admin | Them moi, cap nhat thong tin, gia goc, gia niem yet, gia ban, so luong ton | Quyen Admin | Du lieu san pham duoc cap nhat vao kho |
| UC-20 | Quan ly danh muc va brand | Admin | Them sua xoa danh muc thiet bi va thuong hieu san pham | Quyen Admin | Du lieu danh muc va thuong hieu chuan hoa |
| UC-21 | Quan ly nhan su | Admin | Them moi nhan vien, phan cong chuc vu, theo doi ngay vao lam | Quyen Admin | Tai khoan nhan su duoc khoi tao hop le |
| UC-22 | Quan ly khach hang | Admin | Tra cuu lich su mua hang, thiet lap Blacklist doi voi khach hang bom hang | Quyen Admin | Tai khoan vi pham bi chan quyen dat hang |
| UC-23 | Bao cao thong ke doanh thu | Admin | Xem thong ke tong doanh thu, loi nhuan, ty le hoan don theo moc thoi gian | Quyen Admin | Bieu do truc quan ve hieu qua kinh doanh |
| UC-24 | Giam sat nhat ky he thong | Admin | Theo doi hanh dong cua nguoi dung, dia chi IP, thoi gian chi tiet | Quyen Admin | Danh sach audit log phuc vu bao mat |
| UC-25 | Quan ly bai viet tin tuc | Admin | Dang tai cac bai viet cong nghe, danh gia san pham, tin khuyen mai | Quyen Admin | Noi dung bai viet hien thi tren Storefront |

---

## 2.2. Phan tich Lop (So do Lop - Class Diagram)

### 2.2.1. Nguyen tac Xay dung So do Lop
So do lop duoc thiet ke tuan thu tuyet doi theo mo hinh du lieu thuc te trong co so du lieu cua du an UI Store:
- Toan bo ten lop tuong ung voi cac thuc the du lieu.
- 100% cac thuoc tinh duoc anh xa chinh xac tu cac cot trong co so du lieu voi day du kieu du lieu nguyen thuy.
- Toan bo thuoc tinh de pham vi truy cap Private (-).
- Cac phuong thuc de pham vi truy cap Public (+) voi tham so va kieu du lieu tra ve ro rang.
- Cac moi quan he duoc the hien chuan xac theo dac ta UML: Ket tap (Aggregation), Cau thanh (Composition), Lien ket (Association).

### 2.2.2. So do Lop Chi tiet He thong

```mermaid
classDiagram
    class NguoiDung {
        -int id
        -string email
        -string sodienthoai
        -string matkhau
        -string hoten
        -int loai
        -int nhanvien_id
        -int trangthai
        -string hinhanh
        -string cccd
        -int is_blacklist
        -date ngayvaolam
        -string chucvu
        +dangNhap(string email, string matkhau) bool
        +dangKy() bool
        +doiMatKhau(string matKhauMoi) bool
        +khoaTaiKhoan() void
    }

    class DiaChi {
        -int id
        -int nguoidung_id
        -string diachi
        -int macdinh
        +themDiaChi() bool
        +capNhatDiaChi() bool
        +thietLapMacDinh() void
    }

    class ThuongHieu {
        -int id
        -string tenthuonghieu
        -string logo
        -string mota
        -int trangthai
        +themThuongHieu() bool
        +capNhatThuongHieu() bool
        +layDanhSach() array
    }

    class DanhMuc {
        -int id
        -string tendanhmuc
        -int thuonghieu_id
        +themDanhMuc() bool
        +capNhatDanhMuc() bool
        +layTheoThuongHieu(int thuonghieu_id) array
    }

    class MatHang {
        -int id
        -string tenmathang
        -string mota
        -float giagoc
        -int gianiemyet
        -float giaban
        -int soluongton
        -string hinhanh
        -int danhmuc_id
        -int luotxem
        -int luotmua
        -int thuonghieu_id
        +themMatHang() bool
        +capNhatKho(int soLuong) bool
        +tangLuotXem() void
        +kiemTraTonKho(int soLuongMua) bool
    }

    class Voucher {
        -int id
        -string mavoucher
        -string mota
        -string loai
        -float giatri
        -float dieukien
        -float giam_toida
        -int soluong
        -int dasudung
        -date ngaybatdau
        -date ngayketthuc
        -int nhanvien_id
        -int trangthai
        +kiemTraHopLe(float tongTien) bool
        +tangLuotSuDung() void
        +hoanLuotSuDung() void
    }

    class DonHang {
        -int id
        -int nguoidung_id
        -int diachi_id
        -datetime ngay
        -float tongtien
        -float voucher_giam
        -string mavoucher
        -string ghichu
        -string phuongthuctt
        -int trangthaitt
        -int tragop_kyhan
        -string mavandon
        -string shipper_ten
        -string shipper_sdt
        -string lydohuy
        +taoDonHang() bool
        +capNhatTrangThai(int trangThai) bool
        +dieuPhoiVanChuyen(string carrier, string ten, string sdt) bool
        +huyDonHang(string lyDo) bool
    }

    class DonHangChiTiet {
        -int id
        -int donhang_id
        -int mathang_id
        -float dongia
        -int soluong
        -float thanhtien
        +tinhThanhTien() float
        +luuChiTiet() bool
    }

    class TraGop {
        -int id
        -int donhang_id
        -int khachhang_id
        -string cccd
        -string hoten
        -date ngaysinh
        -string anh_cccd_truoc
        -string anh_cccd_sau
        -string nghenghiep
        -string thunhap
        -string sodt_nguoithan
        -decimal tongtien
        -int sothang
        -decimal tiengop_hangthang
        -date ngaybatdau
        -int trangthai
        -int so_lan_nhac
        -datetime ngaytao
        +nopHoSo() bool
        +thamDinh(int ketQua) bool
        +taoKyThanhToan() void
    }

    class TraGopKy {
        -int id
        -int tragop_id
        -int ky_thu
        -decimal sotien
        -date ngay_denhan
        -datetime ngay_thanhtoan
        -int trangthai
        -decimal phiphat
        +dongTienKy(decimal soTienNop) bool
        +tinhPhiPhat() decimal
    }

    class BaoHanh {
        -int id
        -int donhang_id
        -int mathang_id
        -int nguoidung_id
        -string maserial
        -datetime ngaykichhoat
        -datetime ngayhethan
        -int trangthai
        +kichHoatBaoHanh() bool
        +kiemTraHanBaoHanh() bool
    }

    class DanhGia {
        -int id
        -int mathang_id
        -int nguoidung_id
        -string hoten
        -int sosao
        -text noidung
        -datetime ngay
        -int trangthai
        +guiDanhGia() bool
        +duyetDanhGia() void
    }

    class BaiViet {
        -int id
        -string tieude
        -text tomtat
        -mediumtext noidung
        -string hinhanh
        -datetime ngaydang
        -int luotxem
        -int trangthai
        +themBaiViet() bool
        +capNhatBaiViet() bool
        +tangLuotXem() void
    }

    class NhatKy {
        -int id
        -int nguoidung_id
        -string hanhdong
        -text chitiet
        -string ip
        -datetime thoigian
        +ghiNhatKy(int nguoidung_id, string hanhdong, string chitiet, string ip) void
    }

    NguoiDung "1" -- "0..*" DiaChi : so_huu
    NguoiDung "1" -- "0..*" DonHang : dat_hang
    NguoiDung "1" -- "0..*" Voucher : tao_ma
    NguoiDung "1" -- "0..*" TraGop : dang_ky
    NguoiDung "1" -- "0..*" BaoHanh : chu_so_huu
    NguoiDung "1" -- "0..*" DanhGia : viet_danh_gia
    NguoiDung "1" -- "0..*" NhatKy : phat_sinh

    ThuongHieu "1" -- "0..*" DanhMuc : phan_loai
    ThuongHieu "1" -- "0..*" MatHang : san_xuat
    DanhMuc "1" -- "0..*" MatHang : chua

    DonHang "1" *-- "1..*" DonHangChiTiet : gom_co
    DonHang "1" -- "0..1" TraGop : co_the_tra_gop
    DonHang "1" -- "0..*" BaoHanh : sinh_bao_hanh
    DonHang --> DiaChi : giao_den

    DonHangChiTiet --> MatHang : tham_chieu
    DanhGia --> MatHang : danh_gia_ve

    TraGop "1" *-- "1..*" TraGopKy : chia_thanh
```

### 2.2.3. Bang Mo ta Trach nhiem cac Lop Chinh

- Lop NguoiDung: Dai dien cho tat ca ca the tuong tac voi he thong (Khach hang, Nhan vien kinh doanh, Quan tri vien). Chua thong tin dinh danh (CCCD 12 so, dien thoai 10 so, email), co che quan ly quyen han qua truong `loai` va kiem soat khoa tai khoan `is_blacklist`.
- Lop DonHang va DonHangChiTiet: Thuc hien quan he Composition (Cau thanh), trong do DonHangChiTiet khong the ton tai doc lap ngoai DonHang. DonHang quan ly vong doi don qua 5 trang thai, luu tru thong tin giam tru voucher, hinh thuc thanh toan va thong tin van van chuyen 1-Click.
- Lop TraGop va TraGopKy: Thuc hien quan he Composition. Khi ho so TraGop duoc nhan vien phe duyet, he thong tu dong sinh ra danh sach cac ky thanh toan (TraGopKy) tuong ung voi so thang dang ky (3, 6, 9, 12 thang) de quan ly dong tien.
- Lop BaoHanh: Quan ly bao hanh dien tu, lien ket giua nguoi dung, don hang va mat hang cu the. Ma Serial Number duoc tao ngau nhien va duy nhat, thoi han bao hanh duoc mac dinh tinh toan la 24 thang ke tu ngay don hang chuyen sang trang thai Da giao.

---

# PHAN 3: THIET KE HE THONG

## 3.1. Thiet ke Du lieu (So do Relationships va Mo ta Co so Du lieu)

### 3.1.1. So do Thuc the Lien ket (ERD - Relationships)
So do sau day mo phong chinh xac 100% kien truc co so du lieu gom 14 bang duoc xuat tu phpMyAdmin Designer cua he thong UI Store:

```mermaid
erDiagram
    nguoidung ||--o{ diachi : "1:N"
    nguoidung ||--o{ donhang : "1:N"
    nguoidung ||--o{ voucher : "1:N"
    nguoidung ||--o{ tragop : "1:N"
    nguoidung ||--o{ baohanh : "1:N"
    nguoidung ||--o{ danhgia : "1:N"
    nguoidung ||--o{ nhatky : "1:N"
    nguoidung |o--o{ nguoidung : "quan_ly_nhanvien"

    thuonghieu ||--o{ danhmuc : "1:N"
    thuonghieu ||--o{ mathang : "1:N"
    danhmuc ||--o{ mathang : "1:N"

    donhang ||--|{ donhangct : "1:N"
    donhang ||--o| tragop : "1:1"
    donhang ||--o{ baohanh : "1:N"
    diachi ||--o{ donhang : "1:N"

    mathang ||--o{ donhangct : "1:N"
    mathang ||--o{ danhgia : "1:N"
    mathang ||--o{ baohanh : "1:N"

    tragop ||--|{ tragop_ky : "1:N"

    nguoidung {
        int id PK
        string email
        string sodienthoai
        string matkhau
        string hoten
        int loai
        int nhanvien_id FK
        int trangthai
        string hinhanh
        string cccd
        int is_blacklist
        date ngayvaolam
        string chucvu
    }

    diachi {
        int id PK
        int nguoidung_id FK
        string diachi
        int macdinh
    }

    thuonghieu {
        int id PK
        string tenthuonghieu
        string logo
        string mota
        int trangthai
    }

    danhmuc {
        int id PK
        string tendanhmuc
        int thuonghieu_id FK
    }

    mathang {
        int id PK
        string tenmathang
        string mota
        float giagoc
        int gianiemyet
        float giaban
        int soluongton
        string hinhanh
        int danhmuc_id FK
        int luotxem
        int luotmua
        int thuonghieu_id FK
    }

    voucher {
        int id PK
        string mavoucher
        string mota
        string loai
        float giatri
        float dieukien
        float giam_toida
        int soluong
        int dasudung
        date ngaybatdau
        date ngayketthuc
        int nhanvien_id FK
        int trangthai
    }

    donhang {
        int id PK
        int nguoidung_id FK
        int diachi_id FK
        datetime ngay
        float tongtien
        float voucher_giam
        string mavoucher
        string ghichu
        string phuongthuctt
        int trangthaitt
        int tragop_kyhan
        string mavandon
        string shipper_ten
        string shipper_sdt
        string lydohuy
    }

    donhangct {
        int id PK
        int donhang_id FK
        int mathang_id FK
        float dongia
        int soluong
        float thanhtien
    }

    tragop {
        int id PK
        int donhang_id FK
        int khachhang_id FK
        string cccd
        string hoten
        date ngaysinh
        string anh_cccd_truoc
        string anh_cccd_sau
        string nghenghiep
        string thunhap
        string sodt_nguoithan
        decimal tongtien
        int sothang
        decimal tiengop_hangthang
        date ngaybatdau
        int trangthai
        int so_lan_nhac
        datetime ngaytao
    }

    tragop_ky {
        int id PK
        int tragop_id FK
        int ky_thu
        decimal sotien
        date ngay_denhan
        datetime ngay_thanhtoan
        int trangthai
        decimal phiphat
    }

    baohanh {
        int id PK
        int donhang_id FK
        int mathang_id FK
        int nguoidung_id FK
        string maserial
        datetime ngaykichhoat
        datetime ngayhethan
        int trangthai
    }

    danhgia {
        int id PK
        int mathang_id FK
        int nguoidung_id FK
        string hoten
        int sosao
        string noidung
        datetime ngay
        int trangthai
    }

    baiviet {
        int id PK
        string tieude
        string tomtat
        string noidung
        string hinhanh
        datetime ngaydang
        int luotxem
        int trangthai
    }

    nhatky {
        int id PK
        int nguoidung_id FK
        string hanhdong
        string chitiet
        string ip
        datetime thoigian
    }
```

### 3.1.2. Mo ta Chi tiet 14 Bang Du lieu

#### Bang 1: nguoidung (Quan ly Tai khoan Nguoi dung, Nhan vien va Admin)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | email | VARCHAR(50) | NO | | Email dang nhap duy nhat cua nguoi dung |
| 3 | sodienthoai | VARCHAR(10) | NO | | So dien thoai di dong chuan 10 chu so (03/05/07/08/09) |
| 4 | matkhau | VARCHAR(255) | NO | | Mat khau ma hoa chuan Bcrypt |
| 5 | hoten | VARCHAR(255) | NO | | Ho va ten day du cua nguoi dung |
| 6 | loai | TINYINT(4) | NO | | Phan quyen he thong: 1: Admin, 2: Nhan vien, 3: Khach hang |
| 7 | nhanvien_id | INT(11) | YES | FK | Ma dinh danh nguoi quan ly truc tiep neu la nhan vien |
| 8 | trangthai | TINYINT(4) | NO | | Trang thai hoat dong: 1: Hoat dong, 0: Khoa |
| 9 | hinhanh | VARCHAR(255) | YES | | Duong dan tap tin hinh anh dai dien avatar |
| 10 | cccd | VARCHAR(12) | YES | | Can cuoc cong dan dinh danh ca nhan 12 chu so |
| 11 | is_blacklist | TINYINT(4) | NO | | Danh dau tai khoan nam trong danh sach den: 0: Binh thuong, 1: Blacklist |
| 12 | ngayvaolam | DATE | YES | | Ngay bat dau cong tac doi voi nhan su |
| 13 | chucvu | VARCHAR(100) | YES | | Chuc danh chuyen mon trong doanh nghiep |

#### Bang 2: diachi (So dia chi Giao hang cua Khach hang)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | nguoidung_id | INT(11) | NO | FK | Ma khach hang so huu dia chi, tham chieu nguoidung(id) |
| 3 | diachi | VARCHAR(255) | NO | | Chuoi dia chi chi tiet (so nha, ten duong, phuong xa, tinh thanh) |
| 4 | macdinh | TINYINT(4) | NO | | Co danh dau dia chi mac dinh khi checkout: 1: Mac dinh, 0: Phu |

#### Bang 3: thuonghieu (Thuong hieu San pham Cong nghe)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | tenthuonghieu | VARCHAR(100) | NO | | Ten nhan hang san pham (Apple, Samsung, Xiaomi, ...) |
| 3 | logo | VARCHAR(255) | YES | | Duong dan anh logo dai dien thuong hieu |
| 4 | mota | TEXT | YES | | Thong tin tong quan ve thuong hieu |
| 5 | trangthai | TINYINT(4) | NO | | Tinh trang hien thi tren he thong: 1: Hien thi, 0: An |

#### Bang 4: danhmuc (Nhom Danh muc Phan loai San pham)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | tendanhmuc | VARCHAR(50) | NO | | Ten danh muc san pham (Smartphone, Tablet, Smartwatch, Phu kien) |
| 3 | thuonghieu_id | INT(11) | YES | FK | Thuong hieu truc thuoc neu co, tham chieu thuonghieu(id) |

#### Bang 5: mathang (Thong tin San pham va Ton kho)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | tenmathang | VARCHAR(255) | NO | | Ten goi thuong mai day du cua san pham |
| 3 | mota | TEXT | YES | | Bai viet mo ta thong so ky thuat va tinh nang san pham |
| 4 | giagoc | FLOAT | NO | | Gia von nhap kho cua san pham |
| 5 | gianiemyet | INT(11) | NO | | Gia cong bo truoc khi ap dung khuyen mai |
| 6 | giaban | FLOAT | NO | | Gia ban le ap dung thuc te cho khach hang |
| 7 | soluongton | INT(11) | NO | | So luong hien con trong kho vat ly |
| 8 | hinhanh | VARCHAR(255) | YES | | Anh bia dai dien cua thiet bi |
| 9 | danhmuc_id | INT(11) | NO | FK | Danh muc san pham truc thuoc, tham chieu danhmuc(id) |
| 10 | luotxem | INT(11) | NO | | Tong luot truy cap xem san pham |
| 11 | luotmua | INT(11) | NO | | Tong so luot san pham da duoc ban ra |
| 12 | thuonghieu_id | INT(11) | NO | FK | Thuong hieu che tao san pham, tham chieu thuonghieu(id) |

#### Bang 6: voucher (Ma Khuyen mai va Han muc Chiet khau)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | mavoucher | VARCHAR(50) | NO | | Ky hieu ma code khuyen mai duy nhat |
| 3 | mota | VARCHAR(255) | YES | | Noi dung chi tiet chuong trinh uu dai |
| 4 | loai | VARCHAR(20) | NO | | Loai hinh giam: phantram (%) hoac sotien (VND) |
| 5 | giatri | FLOAT | NO | | Gia tri chiet khau (% hoac so tien) |
| 6 | dieukien | FLOAT | NO | | Gia tri don hang toi thieu de duoc phep ap dung voucher |
| 7 | giam_toida | FLOAT | NO | | Muc giam tran toi da doi voi voucher phan tram |
| 8 | soluong | INT(11) | NO | | Tong so luot phat hanh toi da |
| 9 | dasudung | INT(11) | NO | | So luot nguoi dung da su dung voucher |
| 10 | ngaybatdau | DATE | NO | | Thoi diem voucher bat dau co hieu luc |
| 11 | ngayketthuc | DATE | NO | | Thoi diem het han ap dung |
| 12 | nhanvien_id | INT(11) | NO | FK | Nhan vien so huu va quan ly han muc, tham chieu nguoidung(id) |
| 13 | trangthai | TINYINT(4) | NO | | Trang thai: 1: Kich hoat cho phep su dung, 0: Vo hieu hoa |

#### Bang 7: donhang (Don dat hang cua Khach hang)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | nguoidung_id | INT(11) | NO | FK | Khach hang thuc hien dat hang, tham chieu nguoidung(id) |
| 3 | diachi_id | INT(11) | NO | FK | Dia chi nhan hang duoc chon, tham chieu diachi(id) |
| 4 | ngay | DATETIME | NO | | Thoi diem he thong ghi nhan don hang |
| 5 | tongtien | FLOAT | NO | | Tong gia tri thanh toan cuoi cung sau giam tru |
| 6 | voucher_giam | FLOAT | NO | | So tien duoc khau tru tu voucher |
| 7 | mavoucher | VARCHAR(50) | YES | | Ma voucher da su dung cho don hang |
| 8 | ghichu | VARCHAR(255) | YES | | Ghi chu luu y giao hang cua khach hang |
| 9 | phuongthuctt | VARCHAR(50) | NO | | Hinh thuc: COD (Tien mat) hoac TRAGOP (Tra gop) |
| 10 | trangthaitt | TINYINT(4) | NO | | Trang thai thanh toan: 0: Chua thanh toan, 1: Da thanh toan |
| 11 | tragop_kyhan | INT(11) | NO | | Ky han tra gop: 0: Mua dut, 3/6/9/12: So thang tra gop |
| 12 | mavandon | VARCHAR(50) | YES | | Ma van don tra cuu buu chinh (Carrier tracking code) |
| 13 | shipper_ten | VARCHAR(100) | YES | | Ho ten nhan vien giao hang hoac don vi van chuyen |
| 14 | shipper_sdt | VARCHAR(10) | YES | | So dien thoai shipper giao hang |
| 15 | lydohuy | VARCHAR(255) | YES | | Ly do ghi nhan khi don hang bi huy bo |

#### Bang 8: donhangct (Chi tiet San pham trong Don hang)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | donhang_id | INT(11) | NO | FK | Ma don hang so huu chi tiet, tham chieu donhang(id) |
| 3 | mathang_id | INT(11) | NO | FK | San pham duoc mua, tham chieu mathang(id) |
| 4 | dongia | FLOAT | NO | | Don gia san pham tai thoi diem khach chot don |
| 5 | soluong | INT(11) | NO | | So luong san pham khach dat mua |
| 6 | thanhtien | FLOAT | NO | | Tong tien mat hang (dongia * soluong) |

#### Bang 9: tragop (Ho so Vay mua Thiet bi Tra gop)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | donhang_id | INT(11) | NO | FK | Don hang tuong ung voi khoan vay, tham chieu donhang(id) |
| 3 | khachhang_id | INT(11) | NO | FK | Nguoi dung dung ten vay tra gop, tham chieu nguoidung(id) |
| 4 | cccd | VARCHAR(12) | NO | | So can cuoc cong dan 12 chu so cua nguoi vay |
| 5 | hoten | VARCHAR(255) | NO | | Ho ten tren can cuoc cong dan |
| 6 | ngaysinh | DATE | NO | | Ngay thang nam sinh |
| 7 | anh_cccd_truoc | VARCHAR(255) | NO | | Tap tin anh chup mat truoc the can cuoc |
| 8 | anh_cccd_sau | VARCHAR(255) | NO | | Tap tin anh chup mat sau the can cuoc |
| 9 | nghenghiep | VARCHAR(255) | NO | | Nghe nghiep hien tai cua khach hang |
| 10 | thunhap | VARCHAR(100) | NO | | Muc thu nhap trung binh hang thang |
| 11 | sodt_nguoithan | VARCHAR(10) | NO | | So dien thoai nguoi than bao lanh/tham chieu |
| 12 | tongtien | DECIMAL(12,2)| NO | | Tong so tien vay tra gop |
| 13 | sothang | INT(11) | NO | | So ky han tra gop (3, 6, 9, 12 thang) |
| 14 | tiengop_hangthang | DECIMAL(12,2)| NO | | So tien phai dong co dinh moi ky |
| 15 | ngaybatdau | DATE | NO | | Ngay bat dau tinh ky han tra gop dau tien |
| 16 | trangthai | TINYINT(4) | NO | | Trang thai: 0: Cho duyet, 1: Da duyet, 2: Tu choi, 3: Hoan tat |
| 17 | so_lan_nhac | INT(11) | NO | | So lan he thong gui canh bao nhac no tra cham |
| 18 | ngaytao | DATETIME | NO | | Thoi diem tao ho so tra gop |

#### Bang 10: tragop_ky (Lich Dong tien cac Ky Tra gop)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | tragop_id | INT(11) | NO | FK | Ho so tra gop me, tham chieu tragop(id) |
| 3 | ky_thu | INT(11) | NO | | So thu tu ky han dong tien (1, 2, ..., N) |
| 4 | sotien | DECIMAL(12,2)| NO | | So tien phai dong trong ky |
| 5 | ngay_denhan | DATE | NO | | Ngay den han nop tien cua ky |
| 6 | ngay_thanhtoan | DATETIME | YES | | Thoi diem thuc te khach dong tien thanh cong |
| 7 | trangthai | TINYINT(4) | NO | | Trang thai ky: 0: Chua dong, 1: Da dong, 2: Qua han |
| 8 | phiphat | DECIMAL(10,2)| NO | | Tien phat phat sinh do tra cham |

#### Bang 11: baohanh (So Serial va Thoi han Bao hanh Dien tu)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | donhang_id | INT(11) | NO | FK | Don hang phat sinh thiet bi, tham chieu donhang(id) |
| 3 | mathang_id | INT(11) | NO | FK | Mat hang duoc bao hanh, tham chieu mathang(id) |
| 4 | nguoidung_id | INT(11) | NO | FK | Khach hang so huu san pham, tham chieu nguoidung(id) |
| 5 | maserial | VARCHAR(50) | NO | | Ma so Serial Number duy nhat cua may |
| 6 | ngaykichhoat | DATETIME | NO | | Thoi diem bat dau kich hoat bao hanh (khi da giao hang) |
| 7 | ngayhethan | DATETIME | NO | | Thoi diem het han bao hanh (chuan 24 thang sau kich hoat) |
| 8 | trangthai | TINYINT(4) | NO | | Trang thai: 1: Con han, 0: Het han, 2: Dang sua chua tai TTBH |

#### Bang 12: danhgia (Nhan xet va Danh gia Sao San pham)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | mathang_id | INT(11) | NO | FK | San pham duoc danh gia, tham chieu mathang(id) |
| 3 | nguoidung_id | INT(11) | NO | FK | Khach hang viet danh gia, tham chieu nguoidung(id) |
| 4 | hoten | VARCHAR(100) | NO | | Ten hien thi cua nguoi danh gia |
| 5 | sosao | TINYINT(4) | NO | | So diem danh gia (tu 1 den 5 sao) |
| 6 | noidung | TEXT | NO | | Binh luan chi tiet ve chat luong trai nghiem |
| 7 | ngay | DATETIME | NO | | Thoi diem gui danh gia |
| 8 | trangthai | TINYINT(4) | NO | | Trang thai kiem duyet: 1: Da duyet hien thi, 0: An |

#### Bang 13: baiviet (Tin tuc Cong nghe va Huong dan)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | tieude | VARCHAR(255) | NO | | Tieu de bai viet |
| 3 | tomtat | TEXT | YES | | Doan trich dan ngan gon noi dung |
| 4 | noidung | MEDIUMTEXT | NO | | Noi dung chi tiet bai viet dinh dang HTML |
| 5 | hinhanh | VARCHAR(255) | YES | | Hinh anh thumbnail dai dien bai viet |
| 6 | ngaydang | DATETIME | NO | | Thoi diem xuat ban bai viet |
| 7 | luotxem | INT(11) | NO | | Tong luot nguoi doc truy cap bai viet |
| 8 | trangthai | TINYINT(4) | NO | | Trang thai: 1: Xuat ban, 0: Ban nhao |

#### Bang 14: nhatky (Audit Log - Nhat ky Bao mat He thong)
| STT | Ten cot | Kieu du lieu | NULL | Khoa | Y nghia nghiep vu |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | id | INT(11) | NO | PK | Khoa chinh tu tang |
| 2 | nguoidung_id | INT(11) | NO | FK | Tai khoan thuc hien thao tac, tham chieu nguoidung(id) |
| 3 | hanhdong | VARCHAR(255) | NO | | Ten thao tac (Dang nhap, Them san pham, Doi trang thai, ...) |
| 4 | chitiet | TEXT | YES | | Du lieu thay doi chi tiet truoc va sau thao tac |
| 5 | ip | VARCHAR(50) | NO | | Dia chi IP may tram cua nguoi thuc hien thao tac |
| 6 | thoigian | DATETIME | NO | | Thoi diem chinh xac phat sinh su kien |

---

## 3.2. Thiet ke Giao dien (UI/UX Architecture)

He thong UI Store duoc thiet ke theo ngon ngu hien dai, phu hop tren ca may tinh ban (Desktop) va thiet bi di dong (Mobile Responsive) voi hai phan he chinh:

### 3.2.1. Phan he Khach hang (Storefront)
- Trang chu (index.php): Header tich hop thanh tim kiem thong minh, banner quang cao dong, danh sach thuong hieu noi bat (Apple, Samsung, Xiaomi), luoi san pham ban chay va san pham moi nhat kem muc gia giam soc.
- Trang Chi tiet San pham (chitietsanpham.php): Slide anh chup thuc te thiet bi, bang thong so ky thuat chuyen sau, lua chon phien ban bo nho, nut "Them vao gio" va "Mua tra gop 0%", khu vuc danh gia sao va y kien khach hang.
- Trang Gio hang & Thanh toan (giohang.php, thanhtoan.php): Danh sach san pham da chon, o nhap ma voucher giam gia voi tinh nang tinh toan khau tru truc tiep bang AJAX, chon dia chi nhan hang co dinh hoac them dia chi moi, lua chon phuong thuc thanh toan (COD / Tra gop).
- Trang Tra cuu Bao hanh (baohanh_check.php): O nhap ma Serial Number, hien thi the ket qua bao hanh dien tu sang trong voi thoi han 24 thang, ngay kich hoat va tinh trang ho tro ky thuat.
- Trang Quan ly Don hang Ca nhan (donhang_cuatoi.php): Danh sach don hang theo 5 tab trang thai, xem chi tiet hanh trinh van chuyen, ma van don tra cuu va thong tin shipper giao hang.

### 3.2.2. Phan he Quan tri va Nghiep vu (Admin & Staff Console)
- Bang dieu khien Dashboard (admin/index.php): He thong the chi so KPI tong quan (Doanh thu ngay, Don hang can xu ly, Ho so tra gop cho duyet, San pham sap het hang trong kho), bieu do doanh thu truc quan.
- Trang Quan ly Don hang (admin/donhang.php): Bang du lieu don hang voi bo loc nang cao, thao tac 1-Click dieu phoi van chuyen tich hop 4 don vi (UI Express 2H, Viettel Post, Giao Hang Nhanh, Nhan tai Showroom), cap nhat trang thai va in hoa don ban le.
- Trang Tham dinh Tra gop (admin/tragop.php): Xem chi tiet ho so nguoi vay, phong to kiem tra hai mat the CCCD 12 so, kiem tra thu nhap va nut phe duyet hoan tat de tu dong chia nho ky han dong tien.
- Trang Quan ly Voucher (admin/voucher.php): Giao dien phat hanh ma uu dai, rang buoc ty le giam toi da <= 15% doi voi tai khoan nhan vien, theo doi so luot da su dung thoi gian thuc.
- Trang Quan ly San pham & Kho (admin/mathang.php): Them moi san pham, tai len hinh anh, cap nhat don gia von, gia niem yet, gia ban le va kiem soat so luong ton kho.

---

## 3.3. Thiet ke Xu ly (Nghiep vu Chinh va So do Tuan tu)

### 3.3.1. Mo ta Nghiep vu Xu ly Don hang Khep kin
Quy trinh xu ly don hang trong he thong duoc kien truc theo mo hinh may trang thai huu han (Finite State Machine) gom 5 trang thai:
1. Trang thai 0 (Cho xu ly): Don hang moi duoc khach tao. He thong lap tuc tru so luong ton kho (`soluongton = soluongton - soluong`) va tang so luot su dung voucher (`dasudung = dasudung + 1`).
2. Trang thai 1 (Dang xu ly): Nhan vien tiep nhan va tien hanh dong goi hang hoa.
3. Trang thai 2 (Dang giao): Nhan vien su dung tinh nang 1-Click Dispatch, lua chon don vi van chuyen (UI Express 2H / Viettel Post / GHN), he thong tu dong phat sinh ma van don tracking code, ten va so dien thoai shipper.
4. Trang thai 3 (Da giao): Shipper giao hang thanh cong. He thong tu dong:
   - Cap nhat trang thai thanh toan `trangthaitt = 1` (Da thanh toan).
   - Tang luot mua cua san pham `luotmua = luotmua + soluong`.
   - Tu dong sinh ban ghi Bao hanh Dien tu (bang `baohanh`) voi ma Serial Number duy nhat va thoi han bao hanh tron 24 thang.
5. Trang thai 4 (Da huy): Ap dung khi khach yeu cau huy hoac khong the giao. He thong tu dong hoan tra ton kho (`soluongton = soluongton + soluong`) va phuc hoi luot su dung voucher (`dasudung = dasudung - 1`).

### 3.3.2. So do Tuan tu: Dat hang va Xu ly Vong doi Don hang
So do tuan tu the hien toan bo luong thong tin tuong tac giua Khach hang, Nhan vien, Giao dien (Boundary), Bo dieu khien (Controller) va Co so du lieu (Database):

```mermaid
sequenceDiagram
    autonumber
    actor Khach as Khach hang
    actor NhanVien as Nhan vien Ban hang
    participant UI as Giao dien Storefront
    participant Ctrl as OrderController
    participant DB as Co so Du lieu MySQL

    Note over Khach, DB: Giai doan 1: Dat hang va Tru ton kho
    Khach ->> UI: Chon san pham, ap ma Voucher va bam Dat hang
    UI ->> Ctrl: Gui thong tin don hang (giohang, diachi_id, mavoucher)
    Ctrl ->> DB: Kiem tra ton kho (mathang.soluongton >= soluong)
    alt Khong du ton kho
        DB -->> Ctrl: So luong ton khong du
        Ctrl -->> UI: Thong bao loi het hang
        UI -->> Khach: Hien thi canh bao ton kho
    else Du ton kho
        Ctrl ->> DB: Kiem tra voucher (dieukien, soluong > dasudung, hsd)
        DB -->> Ctrl: Voucher hop le (Giam tru dung quy dinh)
        Ctrl ->> DB: INSERT donhang (trangthai = 0, trangthaitt = 0)
        Ctrl ->> DB: INSERT donhangct (luu danh sach san pham)
        Ctrl ->> DB: UPDATE mathang (soluongton = soluongton - soluong)
        Ctrl ->> DB: UPDATE voucher (dasudung = dasudung + 1)
        DB -->> Ctrl: Ghi nhan don hang thanh cong
        Ctrl -->> UI: Tra ve ket qua Dat hang thanh cong
        UI -->> Khach: Hien thi Ma don hang va trang thai Cho xu ly
    end

    Note over NhanVien, DB: Giai doan 2: Xu ly va Dieu phoi Van chuyen 1-Click
    NhanVien ->> UI: Xem danh sach don hang Cho xu ly
    UI ->> Ctrl: Lay chi tiet don hang
    Ctrl ->> DB: SELECT donhang WHERE trangthai = 0
    DB -->> Ctrl: Danh sach don hang
    Ctrl -->> UI: Hien thi tren Bang quan tri
    NhanVien ->> UI: Chon 1-Click Dispatch (Chon UI Express 2H)
    UI ->> Ctrl: dispatchOrder(donhang_id, carrier, shipper_ten, shipper_sdt)
    Ctrl ->> DB: UPDATE donhang SET trangthai = 2, mavandon = 'UIEXP...', shipper_ten = '...', shipper_sdt = '...'
    DB -->> Ctrl: Cap nhat thanh cong
    Ctrl -->> UI: Don hang chuyen sang Dang giao

    Note over NhanVien, DB: Giai doan 3: Xac nhan Giao hang va Kich hoat Bao hanh 24 Thang
    NhanVien ->> UI: Bam Xac nhan Da giao hang thanh cong
    UI ->> Ctrl: completeOrder(donhang_id)
    Ctrl ->> DB: UPDATE donhang SET trangthai = 3, trangthaitt = 1
    Ctrl ->> DB: UPDATE mathang SET luotmua = luotmua + soluong
    Ctrl ->> DB: INSERT INTO baohanh (donhang_id, mathang_id, nguoidung_id, maserial, ngaykichhoat, ngayhethan, trangthai)
    Note right of DB: ngaykichhoat = NOW(), ngayhethan = NOW() + 24 THANG
    DB -->> Ctrl: Kich hoat bao hanh thanh cong
    Ctrl -->> UI: Hoan tat quy trinh don hang
    UI -->> NhanVien: Thong bao thanh cong

    Note over Khach, DB: Giai doan 4: Tra cuu Bao hanh Dien tu
    Khach ->> UI: Vao trang Tra cuu, nhap Serial Number
    UI ->> Ctrl: checkWarranty(maserial)
    Ctrl ->> DB: SELECT baohanh JOIN mathang WHERE maserial = '...'
    DB -->> Ctrl: Thong tin may va han bao hanh
    Ctrl -->> UI: Hien thi the bao hanh dien tu 24 thang
    UI -->> Khach: Xem chi tiet ngay kich hoat va han bao hanh
```

---

# PHAN 4: TONG KET VA HUONG PHAT TRIEN

## 4.1. Ket qua Dat duoc
Trai qua qua trinh nghien cuu ly thuyet va tien hanh trien khai thuc nghiem, de tai "Xay dung He thong Thuong mai Dien tu Ban Thiet bi Di dong va Cong nghe UI Store" da hoan thanh xuat sac toan bo cac muc tieu de ra ban dau. Cac ket qua cu the bao gom:

1. Hoan thien kien truc phan mem hien dai va vung chac:
   - Xay dung he thong tren nen tang PHP/MySQL theo mo hinh huong doi tuong (OOP), tach biet ro rang giua tang truyen nhan du lieu (Data Layer), logic nghiep vu (Business Logic Layer) va tang hien thi (Presentation Layer).
   - Ap dung co che ket noi co so du lieu an toan qua thu vien PDO voi 100% truy van su dung Prepared Statements, loai bo hoan toan nguy co lo hong bao mat SQL Injection.
   - Nang cap toan bo co che xac thuc nguoi dung sang chuan ma hoa mat khau mot chieu Bcrypt (Cost Factor 10), dam bao an toan tuyet doi thong tin ca nhan ngay ca khi co so du lieu bi xam nhap.

2. Chuan hoa toan dien co so du lieu nghiep vu:
   - Thiet ke va chuan hoa 14 bang du lieu quan he tuong thich 100% voi thiet ke tren phpMyAdmin Designer.
   - Thiet lap day du rang buoc toan ven du lieu (Foreign Keys, Cascading Rules) ngan ngua triet de tinh trang du lieu mo coi.
   - Chuan hoa thong tin nguoi dung theo chuan quoc gia: So dien thoai di dong 10 chu so hop le cua cac nha mang Viet Nam, the Can cuoc cong dan dinh danh 12 chu so.

3. Tu dong hoa quy trinh van hanh thuong mai dien tu khep kin:
   - Phat trien co che giam tru va hoan ton kho thoi gian thuc tu dong theo vong doi 5 trang thai cua don hang, loai bo sai lech giua so sach va thuc te kho.
   - Tich hop tinh nang dieu phoi van chuyen nhanh 1-Click (1-Click Carrier Dispatch) ho tro 4 phuong thuc linh hoat: UI Express 2H (Giao hoa toc noi thanh 2 gio), Viettel Post (Chuyen phat tieu chuan toan quoc), Giao Hang Nhanh (GHN), va Nhan truc tiep tai Showroom.
   - Xay dung tinh nang Bao hanh Dien tu tu dong hoa: Ngay khi don hang chuyen sang trang thai Da giao, he thong tu dong khoi tao ma Serial Number duy nhat va thiet lap thoi han bao hanh 24 thang, giup khach hang tra cuu minh bach truc tuyen.
   - Xay dung module Tra gop truc tuyen toan dien: Tu khau tiep nhan ho so dinh danh, xet duyet thu nhap den viec tu dong phan chia dong tien theo tung ky han (3, 6, 9, 12 thang) va quan ly thu hoi no.
   - Co che kiem soat phat hanh voucher: Phan quyen nhan vien kinh doanh phat hanh voucher voi han muc giam khong vuot qua 15%, dam bao bien do loi nhuan an toan cho doanh nghiep.

4. Toi uu hoa trai nghiem nguoi dung (UI/UX):
   - Giao dien nguoi dung Storefront duoc thiet ke dep mat, tinh te, ho tro hien thi muot ma tren moi kich thuoc man hinh (Responsive Web Design).
   - Trang quan tri Admin Console truc quan, hien dai, cung cap he thong bieu do thong ke doanh thu va theo doi nhat ky he thong (Audit Log) theo thoi gian thuc.

## 4.2. Han che cua He thong
Ben canh nhung thanh qua vuot bac da dat duoc, he thong van con ton tai mot so diem han che do gioi han ve mat thoi gian va pham vi nghien cuu:
- He thong thanh toan hien moi dung lai o phuong thuc COD va Tra gop noi bo, chua tich hop cong thanh toan truc tuyen thoi gian thuc (VNPay, MoMo, ZaloPay, Stripe) thong qua Webhook.
- Co che phan cong giao hang hien tai la mo phong du lieu van van don noi bo (Internal Carrier Dispatching), chua goi API dong bo truc tiep hai chieu voi may chu cua Viettel Post hoac Giao Hang Nhanh.
- He thong chua tich hop co che Machine Learning de goi y san pham ca nhan hoa (Personalized Recommendation Engine) dua tren lich su duyet web cua nguoi dung.

## 4.3. Huong Phat trien trong Tuong lai
Nham nang tam UI Store tro thanh mot he thong thuong mai dien tu cap doanh nghiep (Enterprise E-Commerce Platform) co kha nang mo rong cao va van hanh quy mo lon, dinh huong nghien cuu va phat trien tiep theo tap trung vao cac giai phap cong nghe sau:

1. Tich hop he sinh thai cong thanh toan truc tuyen quoc te va noi dia:
   - Tich hop API cong thanh toan VNPay QR, ZaloPay va Vi MoMo nham da dang hoa hinh thuc thanh toan khong dung tien mat.
   - Xay dung he thong xu ly giao dich an toan voi co che IPN (Instant Payment Notification) va chu ky dien tu HMAC-SHA512 dam bao chong gia mao ket qua giao dich.

2. Dong bo hoa API voi cac hang van chuyen chuyen nghiep:
   - Ket noi truc tiep voi Open API cua Viettel Post va GHN de lay bang gia cuoc phi thoi gian thuc theo toa do vi tri, tao van don tu dong va truyen nhan trang thai giao hang theo thoi gian thuc qua co che Webhook.

3. Phat trien Ung dung Di dong da nen tang (Mobile App):
   - Xay dung ung dung UI Store tren nen tang Flutter hoac React Native cho ca hai he dieu hanh iOS va Android, giup tang cuong kha nang tuong tac voi khach hang thong qua thong bao day (Push Notifications) ve cac chuong trinh khuyen mai va nhac lich tra gop.

4. Ung dung Tri tue Nhan tao (AI) va Du lieu Lon (Big Data):
   - Trien khai thuat toan loc cong tac (Collaborative Filtering) hoac mo hinh hoc may de phan tich hanh vi nguoi dung, tu do dua ra cac goi y san pham thong minh, giup tang ty le chuyen doi don hang (Conversion Rate).
   - Tich hop tro ly ao AI (AI Chatbot) ho tro tu van ky thuat va giai dap thac mac cho khach hang 24/7 thong qua cac mo hinh ngon ngu lon (LLM).

5. Nang cap kien truc he thong sang Microservices va Cloud Native:
   - Tach phan he quan ly don hang, quan ly kho va quan ly nguoi dung thanh cac Microservices doc lap su dung Docker va Kubernetes.
   - Trien khai giai phap Redis Caching de tang toc do phan hoi trang chu va danh muc san pham, dap ung luong truy cap dong thoi len den hang chuc nghin nguoi dung cung luc.
