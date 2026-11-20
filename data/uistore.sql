SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

DROP DATABASE IF EXISTS `uistore`;
CREATE DATABASE IF NOT EXISTS `uistore` DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci;
USE `uistore`;

CREATE TABLE `danhmuc` (
  `id` int(11) NOT NULL,
  `tendanhmuc` varchar(50) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `danhmuc` (`id`, `tendanhmuc`) VALUES
(1, 'UniFi Cloud Gateways'),
(2, 'UniFi WiFi Access Points'),
(3, 'UniFi Switching'),
(4, 'UniFi Camera & Protect'),
(5, 'UniFi Accessories & Cabling');

CREATE TABLE `diachi` (
  `id` int(11) NOT NULL,
  `nguoidung_id` int(11) NOT NULL,
  `diachi` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `macdinh` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `diachi` (`id`, `nguoidung_id`, `diachi`, `macdinh`) VALUES
(1, 3, '123 Đường Nguyễn Trãi, Quận 1, TP. Hồ Chí Minh', 1);

CREATE TABLE `donhang` (
  `id` int(11) NOT NULL,
  `nguoidung_id` int(11) NOT NULL,
  `diachi_id` int(11) DEFAULT NULL,
  `ngay` datetime NOT NULL DEFAULT current_timestamp(),
  `tongtien` float NOT NULL DEFAULT 0,
  `voucher_giam` float NOT NULL DEFAULT 0,
  `ghichu` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `phuongthuctt` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'COD',
  `trangthaitt` tinyint(4) NOT NULL DEFAULT 0,
  `tragop_kyhan` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `donhang` (`id`, `nguoidung_id`, `diachi_id`, `ngay`, `tongtien`, `voucher_giam`, `ghichu`, `phuongthuctt`, `trangthaitt`, `tragop_kyhan`) VALUES
(1, 3, 1, '2026-03-01 10:00:00', 20350000, 0, 'Giao hàng giờ hành chính', 'COD', 1, 0);

CREATE TABLE `donhangct` (
  `id` int(11) NOT NULL,
  `donhang_id` int(11) NOT NULL,
  `mathang_id` int(11) NOT NULL,
  `dongia` float NOT NULL DEFAULT 0,
  `soluong` int(11) NOT NULL DEFAULT 1,
  `thanhtien` float NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `donhangct` (`id`, `donhang_id`, `mathang_id`, `dongia`, `soluong`, `thanhtien`) VALUES
(1, 1, 1, 14900000, 1, 14900000),
(2, 1, 7, 5450000, 1, 5450000);

CREATE TABLE `mathang` (
  `id` int(11) NOT NULL,
  `tenmathang` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `mota` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `giagoc` float NOT NULL DEFAULT 0,
  `giaban` float NOT NULL DEFAULT 0,
  `soluongton` int(11) NOT NULL DEFAULT 0,
  `hinhanh` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `danhmuc_id` int(11) NOT NULL,
  `luotxem` int(11) NOT NULL DEFAULT 0,
  `luotmua` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `mathang` (`id`, `tenmathang`, `mota`, `giagoc`, `giaban`, `soluongton`, `hinhanh`, `danhmuc_id`, `luotxem`, `luotmua`) VALUES
(1, 'UniFi Dream Machine Special Edition (UDM-SE)', '<p>Thiết bị định tuyến trung tâm doanh nghiệp tích hợp Gateway, switch PoE 8 cổng (2 PoE+, 6 PoE), 2 cổng 10G SFP+, ổ cứng lưu trữ NVR hỗ trợ camera an ninh, thông lượng định tuyến IDS/IPS 3.5 Gbps.</p>', 13500000, 14900000, 15, 'images/products/udm-se.png', 1, 152, 18),
(2, 'UniFi Cloud Gateway Ultra (UCG-Ultra)', '<p>Cổng định tuyến nhỏ gọn nhưng mạnh mẽ với cổng WAN 2.5 Gbps, 4 cổng LAN 1 Gbps, hỗ trợ quản lý toàn bộ hệ sinh thái UniFi Network và định tuyến đa WAN.</p>', 3200000, 3650000, 30, 'images/products/ucg-ultra.png', 1, 245, 32),
(3, 'UniFi Gateway Max (UXG-Max)', '<p>Gateway mạng 2.5G toàn diện với kích thước bỏ túi, trang bị 1 cổng WAN 2.5 GbE và 4 cổng LAN 2.5 GbE, bảo mật IDS/IPS thông lượng cao 1.5 Gbps.</p>', 5100000, 5800000, 20, 'images/products/uxg-max.png', 1, 98, 14),
(4, 'UniFi Dream Wall (UDW)', '<p>Hệ thống mạng treo tường tất cả trong một: Gateway bảo mật cao cấp, tích hợp Access Point WiFi 6, switch PoE 17 cổng và màn hình cảm ứng 4.7 inch theo dõi trạng thái thời gian thực.</p>', 25000000, 27500000, 8, 'images/products/udw.png', 1, 180, 5),
(5, 'UniFi Express (UX)', '<p>Thiết bị định tuyến kiêm Access Point WiFi 6 siêu nhỏ gọn dành cho căn hộ hoặc văn phòng làm việc cá nhân, quản lý mượt mà lên tới 50 thiết bị kết nối.</p>', 3500000, 3990000, 40, 'images/products/ux.png', 1, 310, 45),
(6, 'UniFi Cloud Gateway Max (UCG-Max-512GB)', '<p>Cổng định tuyến đa cổng 2.5 GbE trang bị sẵn ổ cứng SSD NVMe 512GB lưu trữ video camera Protect chất lượng cao, thông lượng định tuyến bảo mật 1.5 Gbps IDS/IPS.</p>', 6200000, 6900000, 18, 'images/products/ucg-max.png', 1, 115, 12),

(7, 'UniFi U7 Pro (WiFi 7 Access Point)', '<p>Điểm truy cập phát sóng chuẩn WiFi 7 thế hệ mới, hỗ trợ 3 băng tần 6 GHz, 5 GHz và 2.4 GHz, tốc độ truyền dẫn đột phá lên tới 9.3 Gbps, cổng kết nối 2.5 GbE PoE+.</p>', 4800000, 5450000, 40, 'images/products/u7-pro.png', 2, 420, 68),
(8, 'UniFi U7 Pro Max (WiFi 7 High Density)', '<p>Điểm phát WiFi 7 cao cấp nhất cho hội trường và sân vận động với công nghệ phát hiện phổ vô tuyến chuyên dụng, thông lượng cực đại 14.9 Gbps, phục vụ hơn 500 thiết bị đồng thời.</p>', 7500000, 8200000, 25, 'images/products/u7-pro-max.png', 2, 290, 24),
(9, 'UniFi U7 Pro Wall (WiFi 7 In-Wall)', '<p>Thiết kế lắp âm tường thẩm mỹ cao tích hợp WiFi 7 ba băng tần, trang bị switch chia 4 cổng GbE ở cạnh dưới hỗ trợ cấp nguồn PoE tiện dụng cho bàn làm việc.</p>', 5200000, 5950000, 35, 'images/products/u7-pro-wall.png', 2, 140, 19),
(10, 'UniFi U6 Mesh (WiFi 6 Outdoor/Indoor)', '<p>Bộ phát WiFi 6 hiệu năng cao với thiết kế chống nước IPX5 thanh lịch, thích hợp triển khai trong nhà hoặc ngoài trời, băng thông 5.3 Gbps, anten công nghệ 4x4 MU-MIMO.</p>', 4500000, 4990000, 25, 'images/products/u6-mesh.png', 2, 195, 30),
(11, 'UniFi Swiss Army Knife Ultra (UK-Ultra)', '<p>Điểm truy cập WiFi đa năng nhỏ gọn chống nước chuẩn công nghiệp, thiết kế hỗ trợ gắn anten ngoài tùy biến theo tầm phủ sóng rộng lớn.</p>', 2100000, 2450000, 50, 'images/products/uk-ultra.png', 2, 110, 22),
(12, 'UniFi U6+ (WiFi 6 Entry Level)', '<p>Bộ phát WiFi 6 nhỏ gọn hiệu quả kinh tế cao cho gia đình và quán cafe nhỏ, băng thông 3.0 Gbps 2x2 MIMO, cấp nguồn qua chuẩn 802.3af PoE tiện lợi.</p>', 2600000, 2950000, 60, 'images/products/u6-plus.png', 2, 230, 48),

(13, 'UniFi Switch Pro Max 24 PoE', '<p>Bộ chuyển mạch L3 chuyên nghiệp 24 cổng với công nghệ Etherlighting báo trạng thái cổng bằng đèn LED màu sắc, 8 cổng 2.5 GbE PoE++, 16 cổng 1 GbE PoE+, 2 cổng quang 10G SFP+.</p>', 19500000, 21900000, 10, 'images/products/usw-pro-max-24-poe.png', 3, 310, 15),
(14, 'UniFi Switch Pro Max 48 PoE', '<p>Switch quản lý mạng L3 48 cổng mật độ cao, 16 cổng 2.5 GbE PoE++, 32 cổng 1 GbE PoE+, 4 cổng quang 10G SFP+ công suất cấp nguồn tổng 720W.</p>', 32000000, 35500000, 8, 'images/products/usw-pro-max-48-poe.png', 3, 165, 7),
(15, 'UniFi Switch Enterprise 8 PoE', '<p>Switch quản lý mạng L3 hiệu năng cực cao dành cho doanh nghiệp, 8 cổng 2.5 GbE cấp nguồn PoE+ tổng công suất 120W và 2 cổng quang 10G SFP+.</p>', 12000000, 13500000, 12, 'images/products/usw-enterprise-8-poe.png', 3, 140, 11),
(16, 'UniFi Switch Ultra 60W', '<p>Switch chia mạng 8 cổng GbE nhỏ gọn cấp nguồn 60W PoE, hỗ trợ quản trị đám mây tập trung, kích thước để bàn hoặc gắn tường linh hoạt.</p>', 3100000, 3500000, 45, 'images/products/usw-ultra-60w.png', 3, 185, 29),
(17, 'UniFi Switch Flex 2.5G', '<p>Switch chia mạng mini 5 cổng 2.5 GbE tốc độ cao, hỗ trợ cấp nguồn qua cổng PoE linh hoạt cho bàn làm việc hoặc tủ rack nhỏ.</p>', 2500000, 2900000, 35, 'images/products/usw-flex-25g.png', 3, 160, 26),
(18, 'UniFi Switch Mission Critical (USW-Mission-Critical)', '<p>Bộ chuyển mạch tích hợp nguồn lưu điện UPS dự phòng chuyên dụng cho hệ thống an ninh và camera quan trọng, 4 cổng PoE+ và 4 cổng PoE++.</p>', 22000000, 24500000, 6, 'images/products/usw-mission-critical.png', 3, 85, 3),

(19, 'UniFi Protect Camera G5 Pro', '<p>Camera giám sát an ninh chuẩn 4K Ultra HD (3840x2160), zoom quang học 3x, tích hợp LED hồng ngoại ban đêm xa 25m và phát hiện sự kiện thông minh AI.</p>', 8900000, 9900000, 15, 'images/products/uvc-g5-pro.png', 4, 380, 42),
(20, 'UniFi Protect AI Theta 360', '<p>Hệ thống camera thiết kế ẩn tường độc đáo với ống kính 360 độ góc rộng toàn cảnh, cảm biến AI nhận diện khuôn mặt và biển số xe thời gian thực.</p>', 7500000, 8500000, 10, 'images/products/ai-theta.png', 4, 210, 18),
(21, 'UniFi Protect G4 Doorbell Pro', '<p>Chuông cửa thông minh màn hình phụ hiển thị lời chào, tích hợp camera kép nhận diện người và gói bưu kiện, cảm biến vân tay và hỗ trợ đàm thoại 2 chiều.</p>', 7100000, 7990000, 18, 'images/products/g4-doorbell-pro.png', 4, 290, 35),
(22, 'UniFi Protect Camera G5 Dome', '<p>Camera vòm chống va đập chuẩn IK08, kháng nước IPX4, góc nhìn siêu rộng 102 độ, ghi hình độ phân giải 2K sắc nét trong mọi điều kiện ánh sáng.</p>', 4200000, 4750000, 30, 'images/products/uvc-g5-dome.png', 4, 175, 23),
(23, 'UniFi Protect Camera G5 Bullet', '<p>Camera thân trụ nhỏ gọn chống chọi thời tiết chuẩn IPX4, cảm biến 5MP quay video 2K tốc độ 30 FPS, tích hợp micro thu âm độ nhạy cao.</p>', 3400000, 3850000, 40, 'images/products/uvc-g5-bullet.png', 4, 260, 39),
(24, 'UniFi Network Video Recorder (UNVR)', '<p>Đầu ghi camera mạng 4 khay ổ cứng chuẩn RAID 1/RAID 5, hỗ trợ lưu trữ video 4K liên tục đến 30 ngày cho tối đa 50 camera UniFi Protect đồng thời.</p>', 9500000, 10800000, 12, 'images/products/unvr.png', 4, 130, 9),

(25, 'Module Quang 10G SFP+ Multi-Mode 10Gbps', '<p>Bộ thu phát quang 10 Gbps SFP+ khoảng cách lên đến 300 mét trên sợi cáp quang đa mốt, tương thích toàn bộ hệ thống switch và gateway UniFi.</p>', 850000, 1050000, 100, 'images/products/sfp-10g.png', 5, 150, 75),
(26, 'Nguồn PoE+ Injector 30W Gigabit', '<p>Bộ cấp nguồn qua cáp mạng RJ45 chuẩn 802.3at PoE+ công suất tối đa 30W, bảo vệ chống sét lan truyền cho camera và access point.</p>', 450000, 550000, 80, 'images/products/poe-injector.png', 5, 220, 88),
(27, 'Cáp Mạng Đúc Sẵn UniFi Patch Cable Slim RJ45 Cat6 (3m)', '<p>Dây mạng đúc siêu mảnh đường kính chỉ 3mm chống gãy gập, băng thông Cat6 gigabit lý tưởng cho tủ rack mật độ cao.</p>', 90000, 120000, 200, 'images/products/patch-cable.png', 5, 500, 210),
(28, 'Cáp Đồng Trực Tiếp DAC 10G SFP+ (1m)', '<p>Cáp đồng gắn trực tiếp Direct Attach Copper 10Gbps độ trễ thấp, kết nối liên kết Uplink tốc độ cao giữa Cloud Gateway và Switch UniFi.</p>', 420000, 490000, 90, 'images/products/dac-10g.png', 5, 180, 56),
(29, 'Bộ Giá Đỡ Tủ Mạng UniFi Rackmount Kit cho UCG/UXG', '<p>Khay chuyển đổi chuẩn 1U rack 19 inch chuyên nghiệp bằng hợp kim nhôm sang trọng dành riêng cho các thiết bị định tuyến để bàn UniFi.</p>', 1200000, 1450000, 50, 'images/products/rackmount-kit.png', 5, 95, 24),
(30, 'Bộ Nguồn Dự Phòng SmartPower RPS', '<p>Hệ thống nguồn dự phòng chuyển mạch tự động liên tục bảo vệ 6 thiết bị UniFi tránh mất điện đột ngột trong các trung tâm dữ liệu.</p>', 9800000, 11200000, 15, 'images/products/smartpower-rps.png', 5, 60, 8);

CREATE TABLE `nguoidung` (
  `id` int(11) NOT NULL,
  `email` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `sodienthoai` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `matkhau` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `hoten` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `loai` tinyint(4) NOT NULL DEFAULT 3,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1,
  `hinhanh` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `nguoidung` (`id`, `email`, `sodienthoai`, `matkhau`, `hoten`, `loai`, `trangthai`, `hinhanh`) VALUES
(1, 'admin@ui.com', '0912345678', 'e10adc3949ba59abbe56e057f20f883e', 'Quản Trị Viên', 1, 1, 'admin.png'),
(2, 'nhanvien@ui.com', '0987654321', 'e10adc3949ba59abbe56e057f20f883e', 'Nguyễn Văn Nhân Viên', 2, 1, 'staff.png'),
(3, 'khachhang@ui.com', '0909090909', 'e10adc3949ba59abbe56e057f20f883e', 'Khách Hàng Thân Thiết', 3, 1, 'user.png');

CREATE TABLE `baohanh` (
  `id` int(11) NOT NULL,
  `donhang_id` int(11) NOT NULL,
  `mathang_id` int(11) NOT NULL,
  `nguoidung_id` int(11) NOT NULL,
  `maserial` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `ngaykichhoat` datetime NOT NULL DEFAULT current_timestamp(),
  `ngayhethan` datetime NOT NULL,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `baohanh` (`id`, `donhang_id`, `mathang_id`, `nguoidung_id`, `maserial`, `ngaykichhoat`, `ngayhethan`, `trangthai`) VALUES
(1, 1, 1, 3, 'UI-UDMSE-883921', '2026-01-15 10:00:00', '2028-01-15 10:00:00', 1),
(2, 1, 4, 3, 'UI-U7PRO-774910', '2026-02-20 14:30:00', '2028-02-20 14:30:00', 1);

CREATE TABLE `voucher` (
  `id` int(11) NOT NULL,
  `mavoucher` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `mota` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `loai` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'phantram',
  `giatri` float NOT NULL DEFAULT 0,
  `dieukien` float NOT NULL DEFAULT 0,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `voucher` (`id`, `mavoucher`, `mota`, `loai`, `giatri`, `dieukien`, `trangthai`) VALUES
(1, 'UNIFI10', 'Giảm 10% tổng đơn hàng', 'phantram', 10, 0, 1),
(2, 'GIAM500K', 'Giảm trực tiếp 500.000 đ cho đơn từ 5.000.000 đ', 'tien', 500000, 5000000, 1),
(3, 'VIP1TR', 'Giảm trực tiếp 1.000.000 đ cho đơn từ 10.000.000 đ', 'tien', 1000000, 10000000, 1);

CREATE TABLE `danhgia` (
  `id` int(11) NOT NULL,
  `mathang_id` int(11) NOT NULL,
  `nguoidung_id` int(11) DEFAULT NULL,
  `hoten` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `sosa` tinyint(4) NOT NULL DEFAULT 5,
  `noidung` text COLLATE utf8_unicode_ci NOT NULL,
  `ngay` datetime NOT NULL DEFAULT current_timestamp(),
  `trangthai` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `danhgia` (`id`, `mathang_id`, `nguoidung_id`, `hoten`, `sosa`, `noidung`, `ngay`, `trangthai`) VALUES
(1, 1, 3, 'Khách Hàng Thân Thiết', 5, 'UDM-SE chạy rất êm, chịu tải doanh nghiệp cực kỳ ổn định, giao diện điều khiển UniFi OS rất trực quan.', '2026-03-01 10:30:00', 1),
(2, 4, 3, 'Khách Hàng Thân Thiết', 5, 'Chuẩn WiFi 7 băng thông 6GHz siêu nhanh, độ trễ gần như bằng 0, rất đáng tiền!', '2026-03-05 14:15:00', 1),
(3, 2, NULL, 'Nguyễn Minh Tuấn', 4, 'UCG-Ultra gọn nhẹ, chạy mát, định tuyến 2.5G mượt mà.', '2026-03-10 09:00:00', 0);

CREATE TABLE `baiviet` (
  `id` int(11) NOT NULL,
  `tieude` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tomtat` text COLLATE utf8_unicode_ci NOT NULL,
  `noidung` mediumtext COLLATE utf8_unicode_ci NOT NULL,
  `hinhanh` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ngaydang` datetime NOT NULL DEFAULT current_timestamp(),
  `luotxem` int(11) NOT NULL DEFAULT 0,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `baiviet` (`id`, `tieude`, `tomtat`, `noidung`, `hinhanh`, `ngaydang`, `luotxem`, `trangthai`) VALUES
(1, 'Hướng dẫn cấu hình hệ sinh thái mạng UniFi từ A đến Z', 'Tìm hiểu quy trình lắp đặt, khởi tạo Cloud Gateway và thiết lập VLAN bảo mật cho doanh nghiệp và gia đình.', '<p>Hệ sinh thái mạng Ubiquiti UniFi mang lại trải nghiệm quản trị tập trung mạnh mẽ và đồng bộ. Trong bài viết này, chúng tôi hướng dẫn bạn các bước cốt lõi:</p><h4>1. Khởi động UniFi Cloud Gateway</h4><p>Cắm nguồn và kết nối cổng WAN với modem nhà mạng (chế độ Bridge hoặc cấp IP động). Mở ứng dụng UniFi trên smartphone để hệ thống tự động nhận diện thiết bị qua Bluetooth.</p><h4>2. Phân chia VLAN cho mạng khách và thiết bị IoT</h4><p>Tạo các mạng con riêng biệt để cách ly các thiết bị thông minh (Smart TV, Camera, Đèn thông minh) khỏi mạng máy tính cá nhân nhằm đảm bảo an toàn tối đa.</p><h4>3. Tối ưu vùng phủ sóng WiFi</h4><p>Đặt điểm phát Access Point ở trần trung tâm khu vực làm việc, hạn chế vật cản kim loại và sử dụng công nghệ roaming 802.11k/v/r giúp chuyển vùng sóng mượt mà không bị ngắt kết nối.</p>', 'images/products/udm-se.png', '2026-02-15 08:30:00', 152, 1),
(2, 'WiFi 7 là gì? Tại sao UniFi U7 Pro dẫn đầu kỷ nguyên kết nối mới?', 'Đột phá tốc độ với băng tần 6 GHz và độ trễ siêu thấp giải quyết bài toán mật độ cao.', '<p>Chuẩn WiFi 7 (802.11be) mang lại những nâng cấp vượt bậc so với các thế hệ trước:</p><ul><li><strong>Kênh truyền 320 MHz:</strong> Tăng gấp đôi băng thông tối đa trên dải tần 6 GHz.</li><li><strong>Công nghệ MLO (Multi-Link Operation):</strong> Cho phép thiết bị gửi và nhận dữ liệu qua nhiều băng tần cùng một thời điểm.</li><li><strong>Điều chế 4096-QAM:</strong> Truyền tải dữ liệu dày đặc hơn, nâng cao tốc độ tải lên tới 20%.</li></ul><p>UniFi U7 Pro được trang bị cổng mạng 2.5 GbE PoE+, sẵn sàng phục vụ các văn phòng làm việc với hàng trăm thiết bị cùng kết nối mượt mà.</p>', 'images/products/u7-pro.png', '2026-02-28 11:00:00', 218, 1),
(3, 'Giải pháp an ninh UniFi Protect: Giám sát thông minh không phí thuê bao', 'Hệ thống camera chuẩn 4K tích hợp trí tuệ nhân tạo và lưu trữ hoàn toàn cục bộ an toàn tuyệt đối.', '<p>Khác biệt với nhiều hệ sinh thái camera trên thị trường đòi hỏi trả phí đám mây hàng tháng, UniFi Protect lưu trữ video trực tiếp tại ổ cứng cục bộ trong Cloud Gateway:</p><ul><li>Không lộ lọt dữ liệu ra bên ngoài máy chủ công cộng.</li><li>Phát hiện người, xe cộ, gói hàng bằng AI theo thời gian thực.</li><li>Xem lại video 4K với tốc độ tua mượt mà không có độ trễ internet.</li></ul>', 'images/products/uvc-g5-pro.png', '2026-03-05 16:45:00', 95, 1);

CREATE TABLE `nhatky` (
  `id` int(11) NOT NULL,
  `nguoidung_id` int(11) DEFAULT NULL,
  `hanhdong` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `chitiet` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `ip` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `thoigian` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `nhatky` (`id`, `nguoidung_id`, `hanhdong`, `chitiet`, `ip`, `thoigian`) VALUES
(1, 1, 'Hệ thống khởi tạo', 'Khởi tạo cơ sở dữ liệu và cấu hình mặc định', '127.0.0.1', '2026-01-01 00:00:00'),
(2, 1, 'Đăng nhập', 'Quản trị viên đăng nhập thành công', '127.0.0.1', '2026-03-10 08:00:00'),
(3, 3, 'Đặt hàng', 'Khách hàng tạo đơn hàng #1 thành công', '127.0.0.1', '2026-03-10 08:30:00');

ALTER TABLE `danhmuc`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `diachi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoidung_id` (`nguoidung_id`);

ALTER TABLE `donhang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoidung_id` (`nguoidung_id`),
  ADD KEY `diachi_id` (`diachi_id`);

ALTER TABLE `donhangct`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donhang_id` (`donhang_id`),
  ADD KEY `mathang_id` (`mathang_id`);

ALTER TABLE `mathang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `danhmuc_id` (`danhmuc_id`);

ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `baohanh`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `maserial` (`maserial`),
  ADD KEY `donhang_id` (`donhang_id`),
  ADD KEY `mathang_id` (`mathang_id`),
  ADD KEY `nguoidung_id` (`nguoidung_id`);

ALTER TABLE `voucher`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mavoucher` (`mavoucher`);

ALTER TABLE `danhgia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mathang_id` (`mathang_id`),
  ADD KEY `nguoidung_id` (`nguoidung_id`);

ALTER TABLE `baiviet`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `nhatky`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nguoidung_id` (`nguoidung_id`);

ALTER TABLE `danhmuc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `diachi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `donhang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `donhangct`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `mathang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

ALTER TABLE `nguoidung`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `baohanh`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `voucher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `danhgia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `baiviet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `nhatky`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `diachi`
  ADD CONSTRAINT `diachi_ibfk_1` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `donhang`
  ADD CONSTRAINT `donhang_ibfk_1` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `donhang_ibfk_2` FOREIGN KEY (`diachi_id`) REFERENCES `diachi` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `donhangct`
  ADD CONSTRAINT `donhangct_ibfk_1` FOREIGN KEY (`donhang_id`) REFERENCES `donhang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `donhangct_ibfk_2` FOREIGN KEY (`mathang_id`) REFERENCES `mathang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `mathang`
  ADD CONSTRAINT `mathang_ibfk_1` FOREIGN KEY (`danhmuc_id`) REFERENCES `danhmuc` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `baohanh`
  ADD CONSTRAINT `baohanh_ibfk_1` FOREIGN KEY (`donhang_id`) REFERENCES `donhang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `baohanh_ibfk_2` FOREIGN KEY (`mathang_id`) REFERENCES `mathang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `baohanh_ibfk_3` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `danhgia`
  ADD CONSTRAINT `danhgia_ibfk_1` FOREIGN KEY (`mathang_id`) REFERENCES `mathang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `danhgia_ibfk_2` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `nhatky`
  ADD CONSTRAINT `nhatky_ibfk_1` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;
