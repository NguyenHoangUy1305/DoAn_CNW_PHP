# UI STORE - HE THONG THUONG MAI DIEN TU VA GIAI PHAP MANG DOANH NGHIEP

Do an mon hoc: Cong Nghe Web (PHP & MySQL)
Sinh vien thuc hien: Nguyen Hoang Uy
Ma so sinh vien: DTH235812

---

## 1. Gioi thieu tong quan

UI Store la he thong website thuong mai dien tu chuyen cung cap cac thiet bi vien thong va giai phap ha tang mang doanh nghiep cao cap (Ubiquiti UniFi, MikroTik, Aruba, Cisco). He thong duoc xay dung theo kien truc Model-View-Controller (MVC) huong doi tuong (OOP) voi ngon ngu PHP va co so du lieu MySQL, dap ung day du quy trinh van hanh thuc te cua doanh nghiep tu khau ban hang den hau mai.

---

## 2. Cong nghe su dung

- Backend: PHP thuan OOP, mo hinh MVC, ket noi co so du lieu an toan qua PDO Prepared Statements.
- Co so du lieu: MySQL / MariaDB voi cau truc relational, khoa ngoai rang buoc toan ven va chi muc toi uu hoa truy van.
- Frontend: HTML5, CSS3, JavaScript ES6, Bootstrap 5, AdminKit Dashboard UI, Feather Icons.
- Tich hop cong nghe mo rong:
  - Thanh toan truc tuyen: VNPAY Sandbox Payment Gateway (HMAC SHA512).
  - Xac thuc dang nhap: Google OAuth 2.0 Client API va bao mat OTP hai lop (2FA).
  - Ban do tuong tac: Leaflet JS tich hop OpenStreetMap tra cuu trung tam bao hanh.
  - Gui email tu dong: SMTP Server (Gmail API) va he thong Mock Mailer luu tru noi bo.
  - Ma hoa mat khau: Thuat toan Bcrypt an toan cao qua ham password_hash().

---

## 3. Cau truc thu muc du an

- `admin/`: Phan he danh cho Quan tri vien (Admin) va Nhan vien (Staff) gom 12 phan he chuc nang quan tri.
- `public/`: Phan he khach hang (Storefront) voi day du tinh nang mua sam, tra gop, so sanh va tra cuu.
- `model/`: Tang xu ly nghiep vu huong doi tuong (OOP) voi hon 20 lop thuc the.
- `data/`: Tap tin khoi tao co so du lieu uistore.sql va thu muc luu tru backup.
- `docs/`: Ho so bao cao do an toan dien, kach ban kiem thu va he thong so do phan tich kien truc.
- `images/`: Thu muc tai nguyen hinh anh thiet bi, danh muc va thuong hieu.

---

## 4. Huong dan cai dat va van hanh

### Yeu cau he thong
- He dieu hanh: Windows / macOS / Linux.
- Web Server: Apache (khuyen nghi su dung phan mem XAMPP).
- PHP Version: 7.4 tro len hoac PHP 8.x (ho tro day du extension pdo_mysql, curl, openssl).
- Database: MySQL 5.7+ hoac MariaDB 10.4+.

### Cac buoc thuc hien
1. Dat toan bo thu muc ma nguon vao thu muc chay cua web server:
   - Vi du: `C:/xampp/htdocs/DoAnCongNgheWeb`
2. Khoi dong Apache va MySQL thong qua bang dieu khien XAMPP Control Panel.
3. Mo trinh duyet truy cap `http://localhost/phpmyadmin/`:
   - Tao moi mot co so du lieu voi ten: `uistore`
   - Chon co so du lieu `uistore`, chuyen den the `Import` (Nhap).
   - Chon tap tin `data/uistore.sql` trong thu muc du an va bam `Import` de tao cau truc bang va du lieu mau.
4. Mo trinh duyet va truy cap cac dia chi sau de van hanh:
   - Giao dien khach hang (Storefront): `http://localhost/DoAnCongNgheWeb/public/index.php`
   - Giao dien quan tri (Admin Console): `http://localhost/DoAnCongNgheWeb/admin/ktnguoidung/index.php`

---

## 5. Tai khoan trai nghiem mac dinh

- Quan tri vien he thong (Admin):
  - Email: `admin@uistore.vn` (hoac dang nhap qua form he thong)
  - Mat khau: `123456`
- Nhan vien kinh doanh (Staff):
  - Email: `nhanvien@uistore.vn`
  - Mat khau: `123456`
- Khach hang mau (Customer):
  - Email: `khachhang@uistore.vn`
  - Mat khau: `123456`
