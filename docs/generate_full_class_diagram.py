import urllib.request, base64

class_code = """classDiagram
    class NguoiDung {
        -int id
        -string email
        -string sodienthoai
        -string matkhau
        -string hoten
        -int loai
        -int nhanvien_id
        -int trangthai
        -string cccd
        -int is_blacklist
        +dangNhap() bool
        +dangKy() bool
        +doiMatKhau() bool
        +khoaTaiKhoan() void
    }

    class DiaChi {
        -int id
        -int nguoidung_id
        -string diachi
        -int macdinh
        +themDiaChi() bool
        +capNhatDiaChi() bool
    }

    class ThuongHieu {
        -int id
        -string tenthuonghieu
        -string logo
        -int trangthai
        +themThuongHieu() bool
        +layDanhSach() array
    }

    class DanhMuc {
        -int id
        -string tendanhmuc
        -int thuonghieu_id
        +themDanhMuc() bool
        +layTheoThuongHieu() array
    }

    class MatHang {
        -int id
        -string tenmathang
        -text mota
        -float giagoc
        -int gianiemyet
        -float giaban
        -int soluongton
        -int danhmuc_id
        -int thuonghieu_id
        +capNhatKho() bool
        +kiemTraTonKho() bool
    }

    class Voucher {
        -int id
        -string mavoucher
        -string loai
        -float giatri
        -float dieukien
        -float giam_toida
        -int soluong
        -int dasudung
        -int nhanvien_id
        +kiemTraHopLe() bool
        +tangLuotSuDung() void
    }

    class DonHang {
        -int id
        -int nguoidung_id
        -int diachi_id
        -datetime ngay
        -float tongtien
        -float voucher_giam
        -string mavoucher
        -string phuongthuctt
        -int trangthaitt
        -int tragop_kyhan
        -string mavandon
        -string shipper_ten
        -string shipper_sdt
        +taoDonHang() bool
        +capNhatTrangThai() bool
        +dieuPhoiVanChuyen() bool
        +huyDonHang() bool
    }

    class DonHangChiTiet {
        -int id
        -int donhang_id
        -int mathang_id
        -float dongia
        -int soluong
        -float thanhtien
        +tinhThanhTien() float
    }

    class TraGop {
        -int id
        -int donhang_id
        -int khachhang_id
        -string cccd
        -string hoten
        -decimal tongtien
        -int sothang
        -decimal tiengop_hangthang
        -int trangthai
        +nopHoSo() bool
        +thamDinh() bool
        +taoKyThanhToan() void
    }

    class TraGopKy {
        -int id
        -int tragop_id
        -int ky_thu
        -decimal sotien
        -date ngay_denhan
        -int trangthai
        -decimal phiphat
        +dongTienKy() bool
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
        -int sosao
        -text noidung
        +guiDanhGia() bool
    }

    class BaiViet {
        -int id
        -string tieude
        -text tomtat
        -int luotxem
        +themBaiViet() bool
    }

    class NhatKy {
        -int id
        -int nguoidung_id
        -string hanhdong
        -string ip
        -datetime thoigian
        +ghiNhatKy() void
    }

    NguoiDung "1" -- "0..*" DiaChi : so_huu
    NguoiDung "1" -- "0..*" DonHang : dat_hang
    NguoiDung "1" -- "0..*" Voucher : tao_ma
    NguoiDung "1" -- "0..*" TraGop : dang_ky
    NguoiDung "1" -- "0..*" BaoHanh : chu_so_huu
    NguoiDung "1" -- "0..*" DanhGia : danh_gia
    NguoiDung "1" -- "0..*" NhatKy : phat_sinh

    ThuongHieu "1" -- "0..*" DanhMuc : phan_loai
    ThuongHieu "1" -- "0..*" MatHang : san_xuat
    DanhMuc "1" -- "0..*" MatHang : chua

    DonHang "1" *-- "1..*" DonHangChiTiet : gom_co
    DonHang "1" -- "0..1" TraGop : tra_gop
    DonHang "1" -- "0..*" BaoHanh : sinh_bao_hanh
    DonHang --> DiaChi : giao_den

    DonHangChiTiet --> MatHang : tham_chieu
    DanhGia --> MatHang : danh_gia_ve

    TraGop "1" *-- "1..*" TraGopKy : chia_ky
"""

b64 = base64.b64encode(class_code.encode('utf-8')).decode('ascii')
url = 'https://mermaid.ink/img/' + b64
try:
    req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
    with urllib.request.urlopen(req, timeout=15) as resp:
        data = resp.read()
        out_p = 'd:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/images/so_do_lop_class_diagram_full_14_classes.png'
        with open(out_p, 'wb') as f:
            f.write(data)
        print('SUCCESS_FETCH_FULL_CLASS_DIAGRAM, size:', len(data))
except Exception as e:
    print('ERROR:', e)
