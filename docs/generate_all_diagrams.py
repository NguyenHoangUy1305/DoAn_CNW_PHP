import urllib.request, base64

diagrams = {
    'uc_khachhang': """flowchart TB
    ActorCust((Khach hang))

    UC_Login([Dang nhap Tai khoan])
    UC_Reg([Dang ky Tai khoan])
    UC_ViewProd([Xem Chi tiet Thiet bi])
    UC_AddToCart([Them vao Gio hang])
    UC_ApplyVoucher([Nhap Ma Voucher])
    UC_PlaceOrder([Xac nhan Dat hang COD])
    UC_ApplyInstall([Gui Ho so Tra gop])
    UC_TrackOrder([Theo doi Lo trinh Don hang])
    UC_CheckWar([Tra cuu Bao hanh Serial])
    UC_PostReview([Gui Danh gia San pham])

    ActorCust --> UC_Login
    ActorCust --> UC_Reg
    ActorCust --> UC_ViewProd
    ActorCust --> UC_AddToCart
    ActorCust --> UC_TrackOrder
    ActorCust --> UC_CheckWar

    UC_AddToCart -.->|include| UC_ViewProd
    UC_PlaceOrder -.->|include| UC_AddToCart
    UC_ApplyVoucher -.->|extend| UC_PlaceOrder
    UC_ApplyInstall -.->|extend| UC_PlaceOrder
    UC_PostReview -.->|extend| UC_TrackOrder
""",
    'uc_nhanvien': """flowchart TB
    ActorStaff((Nhan vien))

    UC_LoginStaff([Dang nhap Quan tri])
    UC_ViewOrders([Xem Don hang Cho xu ly])
    UC_ApproveOrder([Xac nhan Tiep nhan Don])
    UC_AssignShipper([Dieu phoi 1-Click Carrier])
    UC_CompleteOrder([Xac nhan Da giao & Kich hoat Bao hanh])
    UC_CancelOrder([Huy Don & Hoan kho])
    UC_CreateVoucher([Tao Voucher <= 15%])
    UC_ReviewInstallment([Tham dinh Ho so Tra gop])
    UC_TrackInstallment([Theo doi Ky dong tien])

    ActorStaff --> UC_LoginStaff
    ActorStaff --> UC_ViewOrders
    ActorStaff --> UC_CreateVoucher
    ActorStaff --> UC_ReviewInstallment
    ActorStaff --> UC_TrackInstallment

    UC_ApproveOrder -.->|include| UC_ViewOrders
    UC_AssignShipper -.->|include| UC_ApproveOrder
    UC_CompleteOrder -.->|include| UC_AssignShipper
    UC_CancelOrder -.->|extend| UC_ViewOrders
""",
    'uc_quantrivien': """flowchart TB
    ActorAdmin((Quan tri vien))

    UC_ManageProd([Quan ly Thiet bi Mang & Camera])
    UC_ManageCat([Quan ly Danh muc & Brand])
    UC_ManageStaff([Quan ly Nhan su & Phan quyen])
    UC_ManageCust([Quan ly Khach hang])
    UC_LockUser([Khoa Tai khoan Blacklist])
    UC_ViewAnalytics([Xem Bieu do Doanh thu])
    UC_ViewAuditLogs([Khai thac Audit Log])

    ActorAdmin --> UC_ManageProd
    ActorAdmin --> UC_ManageCat
    ActorAdmin --> UC_ManageStaff
    ActorAdmin --> UC_ManageCust
    ActorAdmin --> UC_ViewAnalytics
    ActorAdmin --> UC_ViewAuditLogs

    UC_LockUser -.->|extend| UC_ManageCust
""",
    'class_diagram': """classDiagram
    class NguoiDung {
        -int id
        -string email
        -string sodienthoai
        -string matkhau
        -string hoten
        -int loai
        -int is_blacklist
        +dangNhap() bool
        +dangKy() bool
    }

    class DonHang {
        -int id
        -int nguoidung_id
        -datetime ngay
        -float tongtien
        -string mavandon
        +taoDonHang() bool
        +dieuPhoi() bool
    }

    class DonHangChiTiet {
        -int id
        -int donhang_id
        -int mathang_id
        -float dongia
        -int soluong
    }

    class MatHang {
        -int id
        -string tenmathang
        -float giaban
        -int soluongton
        +capNhatKho() bool
    }

    class TraGop {
        -int id
        -int donhang_id
        -string cccd
        -decimal tongtien
        -int sothang
        +thamDinh() bool
    }

    class TraGopKy {
        -int id
        -int tragop_id
        -int ky_thu
        -decimal sotien
    }

    class BaoHanh {
        -int id
        -string maserial
        -datetime ngaykichhoat
        -datetime ngayhethan
        +kichHoat() bool
    }

    NguoiDung "1" -- "0..*" DonHang : dat_hang
    DonHang "1" *-- "1..*" DonHangChiTiet : gom_co
    DonHangChiTiet --> MatHang : tham_chieu
    DonHang "1" -- "0..1" TraGop : tra_gop
    TraGop "1" *-- "1..*" TraGopKy : chia_ky
    DonHang "1" -- "0..*" BaoHanh : sinh_bao_hanh
"""
}

for name, code in diagrams.items():
    b64 = base64.b64encode(code.encode('utf-8')).decode('ascii')
    url = 'https://mermaid.ink/img/' + b64
    out_img = f'd:/Ky1_Nam4_NguyenHoangUy/PHP/DoAnCongNgheWeb/docs/images/{name}.png'
    try:
        req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
        with urllib.request.urlopen(req, timeout=15) as resp:
            data = resp.read()
            with open(out_img, 'wb') as out_f:
                out_f.write(data)
            print(f'SAVED {name}.png, size: {len(data)}')
    except Exception as e:
        print(f'ERROR {name}: {e}')
