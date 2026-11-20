SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `baiviet`;
CREATE TABLE `baiviet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tieude` varchar(255) NOT NULL,
  `tomtat` text NOT NULL,
  `noidung` mediumtext NOT NULL,
  `hinhanh` varchar(255) DEFAULT NULL,
  `ngaydang` datetime NOT NULL DEFAULT current_timestamp(),
  `luotxem` int(11) NOT NULL DEFAULT 0,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `baiviet` VALUES('1', 'Hướng dẫn cấu hình hệ sinh thái mạng UniFi từ A đến Z', 'Tìm hiểu quy trình lắp đặt, khởi tạo Cloud Gateway và thiết lập VLAN bảo mật cho doanh nghiệp và gia đình.', '<p>Hệ sinh thái mạng Ubiquiti UniFi mang lại trải nghiệm quản trị tập trung mạnh mẽ và đồng bộ. Trong bài viết này, chúng tôi hướng dẫn bạn các bước cốt lõi:</p><h4>1. Khởi động UniFi Cloud Gateway</h4><p>Cắm nguồn và kết nối cổng WAN với modem nhà mạng (chế độ Bridge hoặc cấp IP động). Mở ứng dụng UniFi trên smartphone để hệ thống tự động nhận diện thiết bị qua Bluetooth.</p><h4>2. Phân chia VLAN cho mạng khách và thiết bị IoT</h4><p>Tạo các mạng con riêng biệt để cách ly các thiết bị thông minh (Smart TV, Camera, Đèn thông minh) khỏi mạng máy tính cá nhân nhằm đảm bảo an toàn tối đa.</p><h4>3. Tối ưu vùng phủ sóng WiFi</h4><p>Đặt điểm phát Access Point ở trần trung tâm khu vực làm việc, hạn chế vật cản kim loại và sử dụng công nghệ roaming 802.11k/v/r giúp chuyển vùng sóng mượt mà không bị ngắt kết nối.</p>', 'images/products/udm-se.png', '2026-02-15 08:30:00', '152', '1');
INSERT INTO `baiviet` VALUES('2', 'WiFi 7 là gì? Tại sao UniFi U7 Pro dẫn đầu kỷ nguyên kết nối mới?', 'Đột phá tốc độ với băng tần 6 GHz và độ trễ siêu thấp giải quyết bài toán mật độ cao.', '<p>Chuẩn WiFi 7 (802.11be) mang lại những nâng cấp vượt bậc so với các thế hệ trước:</p><ul><li><strong>Kênh truyền 320 MHz:</strong> Tăng gấp đôi băng thông tối đa trên dải tần 6 GHz.</li><li><strong>Công nghệ MLO (Multi-Link Operation):</strong> Cho phép thiết bị gửi và nhận dữ liệu qua nhiều băng tần cùng một thời điểm.</li><li><strong>Điều chế 4096-QAM:</strong> Truyền tải dữ liệu dày đặc hơn, nâng cao tốc độ tải lên tới 20%.</li></ul><p>UniFi U7 Pro được trang bị cổng mạng 2.5 GbE PoE+, sẵn sàng phục vụ các văn phòng làm việc với hàng trăm thiết bị cùng kết nối mượt mà.</p>', 'images/products/u7-pro.png', '2026-02-28 11:00:00', '218', '1');
INSERT INTO `baiviet` VALUES('3', 'Giải pháp an ninh UniFi Protect: Giám sát thông minh không phí thuê bao', 'Hệ thống camera chuẩn 4K tích hợp trí tuệ nhân tạo và lưu trữ hoàn toàn cục bộ an toàn tuyệt đối.', '<p>Khác biệt với nhiều hệ sinh thái camera trên thị trường đòi hỏi trả phí đám mây hàng tháng, UniFi Protect lưu trữ video trực tiếp tại ổ cứng cục bộ trong Cloud Gateway:</p><ul><li>Không lộ lọt dữ liệu ra bên ngoài máy chủ công cộng.</li><li>Phát hiện người, xe cộ, gói hàng bằng AI theo thời gian thực.</li><li>Xem lại video 4K với tốc độ tua mượt mà không có độ trễ internet.</li></ul>', 'images/products/uvc-g5-pro.png', '2026-03-05 16:45:00', '95', '1');

DROP TABLE IF EXISTS `baohanh`;
CREATE TABLE `baohanh` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `donhang_id` int(11) NOT NULL,
  `mathang_id` int(11) NOT NULL,
  `nguoidung_id` int(11) NOT NULL,
  `maserial` varchar(50) NOT NULL,
  `ngaykichhoat` datetime NOT NULL DEFAULT current_timestamp(),
  `ngayhethan` datetime NOT NULL,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `maserial` (`maserial`),
  KEY `donhang_id` (`donhang_id`),
  KEY `mathang_id` (`mathang_id`),
  KEY `nguoidung_id` (`nguoidung_id`),
  CONSTRAINT `baohanh_ibfk_1` FOREIGN KEY (`donhang_id`) REFERENCES `donhang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `baohanh_ibfk_2` FOREIGN KEY (`mathang_id`) REFERENCES `mathang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `baohanh_ibfk_3` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `baohanh` VALUES('1', '1', '1', '3', 'UI-UDMSE-883921', '2026-01-15 10:00:00', '2028-01-15 10:00:00', '1');
INSERT INTO `baohanh` VALUES('2', '1', '4', '3', 'UI-U7PRO-774910', '2026-02-20 14:30:00', '2028-02-20 14:30:00', '1');
INSERT INTO `baohanh` VALUES('3', '2', '4', '3', 'UI-UNIFID-430982', '2026-11-16 20:24:32', '2028-11-16 14:24:32', '1');
INSERT INTO `baohanh` VALUES('4', '3', '9', '5', 'UI-UNIFIU-744961', '2026-11-17 07:26:22', '2028-11-17 01:26:22', '1');
INSERT INTO `baohanh` VALUES('5', '4', '1', '6', 'UI-UNIFID-935432', '2026-11-17 08:09:01', '2028-11-17 02:09:01', '1');
INSERT INTO `baohanh` VALUES('6', '5', '1', '6', 'UI-UNIFID-450862', '2026-11-17 08:09:36', '2028-11-17 02:09:36', '1');
INSERT INTO `baohanh` VALUES('8', '1', '1', '3', 'UI-UDM-SE-89321', '2026-11-18 10:56:57', '2028-11-18 10:56:57', '1');
INSERT INTO `baohanh` VALUES('9', '1', '43', '3', 'UI-UDM-MAX-77120', '2026-11-18 10:56:57', '2028-11-18 10:56:57', '1');
INSERT INTO `baohanh` VALUES('10', '1', '7', '3', 'UI-U7-PRO-99214', '2026-11-18 10:56:57', '2028-11-18 10:56:57', '1');
INSERT INTO `baohanh` VALUES('11', '1', '8', '3', 'UI-U7-MAX-44129', '2026-11-18 10:56:57', '2028-11-18 10:56:57', '1');
INSERT INTO `baohanh` VALUES('12', '1', '13', '3', 'UI-USW-PM24-55190', '2026-11-18 10:56:57', '2028-11-18 10:56:57', '1');
INSERT INTO `baohanh` VALUES('13', '1', '14', '3', 'UI-USW-PM48-22819', '2026-11-18 10:56:57', '2028-11-18 10:56:57', '1');
INSERT INTO `baohanh` VALUES('14', '1', '50', '3', 'UI-AI-PRO-11029', '2026-11-18 10:56:57', '2028-11-18 10:56:57', '1');
INSERT INTO `baohanh` VALUES('15', '1', '52', '3', 'UI-UNVR-PRO-66219', '2026-11-18 10:56:57', '2028-11-18 10:56:57', '1');
INSERT INTO `baohanh` VALUES('16', '11', '27', '3', 'UI-CPMNGC-972158', '2026-11-18 13:34:08', '2028-11-18 07:34:08', '1');
INSERT INTO `baohanh` VALUES('17', '12', '33', '5', 'UI-CISCOI-209535', '2026-11-18 14:05:45', '2028-11-18 08:05:45', '1');
INSERT INTO `baohanh` VALUES('18', '13', '16', '3', 'UI-UNIFIS-831384', '2026-11-18 16:05:29', '2028-11-18 10:05:29', '1');
INSERT INTO `baohanh` VALUES('19', '13', '55', '3', 'UI-MIKROT-350435', '2026-11-18 16:05:29', '2028-11-18 10:05:29', '1');
INSERT INTO `baohanh` VALUES('20', '14', '51', '11', 'UI-UNIFIP-314325', '2026-11-18 19:14:03', '2028-11-18 13:14:03', '1');
INSERT INTO `baohanh` VALUES('21', '15', '55', '11', 'UI-MIKROT-442581', '2026-11-18 19:20:48', '2028-11-18 13:20:48', '1');
INSERT INTO `baohanh` VALUES('22', '16', '55', '12', 'UI-MIKROT-520666', '2026-11-18 20:02:46', '2028-11-18 14:02:46', '1');

DROP TABLE IF EXISTS `danhgia`;
CREATE TABLE `danhgia` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mathang_id` int(11) NOT NULL,
  `nguoidung_id` int(11) DEFAULT NULL,
  `hoten` varchar(100) NOT NULL,
  `sosa` tinyint(4) NOT NULL DEFAULT 5,
  `noidung` text NOT NULL,
  `ngay` datetime NOT NULL DEFAULT current_timestamp(),
  `trangthai` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `mathang_id` (`mathang_id`),
  KEY `nguoidung_id` (`nguoidung_id`),
  CONSTRAINT `danhgia_ibfk_1` FOREIGN KEY (`mathang_id`) REFERENCES `mathang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `danhgia_ibfk_2` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `danhgia` VALUES('1', '1', '3', 'Khách Hàng Thân Thiết', '5', 'UDM-SE chạy rất êm, chịu tải doanh nghiệp cực kỳ ổn định, giao diện điều khiển UniFi OS rất trực quan.', '2026-03-01 10:30:00', '1');
INSERT INTO `danhgia` VALUES('2', '4', '3', 'Khách Hàng Thân Thiết', '5', 'Chuẩn WiFi 7 băng thông 6GHz siêu nhanh, độ trễ gần như bằng 0, rất đáng tiền!', '2026-03-05 14:15:00', '1');
INSERT INTO `danhgia` VALUES('3', '2', NULL, 'Nguyễn Minh Tuấn', '4', 'UCG-Ultra gọn nhẹ, chạy mát, định tuyến 2.5G mượt mà.', '2026-03-10 09:00:00', '1');

DROP TABLE IF EXISTS `danhmuc`;
CREATE TABLE `danhmuc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tendanhmuc` varchar(50) NOT NULL,
  `thuonghieu_id` int(11) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `danhmuc` VALUES('1', 'UniFi Cloud Gateways', '1');
INSERT INTO `danhmuc` VALUES('2', 'UniFi WiFi Access Points', '1');
INSERT INTO `danhmuc` VALUES('3', 'UniFi Switching', '1');
INSERT INTO `danhmuc` VALUES('4', 'UniFi Camera & Protect', '1');
INSERT INTO `danhmuc` VALUES('5', 'UniFi Accessories & Cabling', '1');
INSERT INTO `danhmuc` VALUES('6', 'UniFi Power & Rack Infrastructure', '1');
INSERT INTO `danhmuc` VALUES('7', 'Cisco Catalyst Enterprise Switches', '2');
INSERT INTO `danhmuc` VALUES('8', 'Cisco ISR Security Routers', '2');
INSERT INTO `danhmuc` VALUES('9', 'Cisco Meraki Cloud WiFi', '2');
INSERT INTO `danhmuc` VALUES('10', 'MikroTik RouterBOARD & CCR', '3');
INSERT INTO `danhmuc` VALUES('11', 'MikroTik CRS Switch Series', '3');
INSERT INTO `danhmuc` VALUES('12', 'Aruba Instant On APs', '4');
INSERT INTO `danhmuc` VALUES('13', 'Aruba CX Enterprise Switches', '4');
INSERT INTO `danhmuc` VALUES('14', 'Reyee Cloud Managed Switches', '5');
INSERT INTO `danhmuc` VALUES('15', 'Reyee Mesh Enterprise WiFi', '5');

DROP TABLE IF EXISTS `diachi`;
CREATE TABLE `diachi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nguoidung_id` int(11) NOT NULL,
  `diachi` varchar(255) NOT NULL,
  `macdinh` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `nguoidung_id` (`nguoidung_id`),
  CONSTRAINT `diachi_ibfk_1` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `diachi` VALUES('1', '3', '123 Nguyen Hue Q1 TPHCM', '1');
INSERT INTO `diachi` VALUES('2', '4', '123 Vo Van Ngan, Thu Duc, TP.HCM', '1');
INSERT INTO `diachi` VALUES('3', '5', '11/17  mỹ thới an giang', '1');
INSERT INTO `diachi` VALUES('4', '6', 'Showroom UI HCM', '1');
INSERT INTO `diachi` VALUES('6', '11', 'Hẻm 506/15 Đường 3 Tháng 2, Khu phố 4, Phường Diên Hồng, Thành phố Hồ Chí Minh, 72521, Việt Nam', '1');
INSERT INTO `diachi` VALUES('7', '12', '19 phường thới sơn', '1');

DROP TABLE IF EXISTS `donhang`;
CREATE TABLE `donhang` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nguoidung_id` int(11) NOT NULL,
  `diachi_id` int(11) DEFAULT NULL,
  `ngay` datetime NOT NULL DEFAULT current_timestamp(),
  `tongtien` float NOT NULL DEFAULT 0,
  `voucher_giam` float NOT NULL DEFAULT 0,
  `mavoucher` varchar(50) DEFAULT NULL,
  `ghichu` varchar(255) DEFAULT NULL,
  `phuongthuctt` varchar(50) NOT NULL DEFAULT 'COD',
  `trangthaitt` tinyint(4) NOT NULL DEFAULT 0,
  `tragop_kyhan` int(11) NOT NULL DEFAULT 0,
  `mavandon` varchar(50) DEFAULT NULL,
  `shipper_ten` varchar(100) DEFAULT NULL,
  `shipper_sdt` varchar(20) DEFAULT NULL,
  `lydohuy` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nguoidung_id` (`nguoidung_id`),
  KEY `diachi_id` (`diachi_id`),
  CONSTRAINT `donhang_ibfk_1` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `donhang_ibfk_2` FOREIGN KEY (`diachi_id`) REFERENCES `diachi` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `donhang` VALUES('1', '3', '1', '2026-03-01 10:00:00', '20350000', '0', NULL, 'Giao hàng giờ hành chính', 'COD', '1', '0', NULL, NULL, NULL, NULL);
INSERT INTO `donhang` VALUES('2', '3', '1', '2026-11-16 20:24:32', '24750000', '2750000', NULL, NULL, 'VNPAY', '1', '0', NULL, NULL, NULL, NULL);
INSERT INTO `donhang` VALUES('3', '5', '3', '2026-11-17 07:26:22', '5450000', '500000', NULL, NULL, 'TRAGOP', '0', '3', NULL, NULL, NULL, NULL);
INSERT INTO `donhang` VALUES('4', '6', '4', '2026-11-17 08:09:01', '14900000', '0', NULL, NULL, 'TRAGOP', '0', '6', NULL, NULL, NULL, NULL);
INSERT INTO `donhang` VALUES('5', '6', '4', '2026-11-17 08:09:35', '14900000', '0', NULL, NULL, 'TRAGOP', '0', '6', NULL, NULL, NULL, NULL);
INSERT INTO `donhang` VALUES('7', '3', '1', '2026-11-13 14:15:00', '52000000', '0', NULL, NULL, 'VNPAY', '1', '0', 'UI-EXP-350855', NULL, NULL, NULL);
INSERT INTO `donhang` VALUES('8', '3', '1', '2026-11-14 09:30:00', '26500000', '0', NULL, NULL, 'MOMO', '1', '0', 'UI-EXP-992441', NULL, NULL, NULL);
INSERT INTO `donhang` VALUES('9', '6', '1', '2026-11-15 11:45:00', '8600000', '0', NULL, NULL, 'COD', '1', '0', 'UI-EXP-477515', NULL, NULL, NULL);
INSERT INTO `donhang` VALUES('10', '6', '1', '2026-11-18 08:20:00', '12450000', '0', NULL, NULL, 'VNPAY', '1', '0', 'UI-EXP-934372', NULL, NULL, NULL);
INSERT INTO `donhang` VALUES('11', '3', '1', '2026-11-18 13:34:08', '140000', '0', NULL, NULL, 'VNPAY', '1', '0', 'UI-EXP-786708', 'Nguyễn Văn Giao (UI Express)', '0988112233', NULL);
INSERT INTO `donhang` VALUES('12', '5', '3', '2026-11-18 14:05:45', '39500000', '0', NULL, NULL, 'TRAGOP', '0', '3', 'UI-EXP-608587', NULL, NULL, NULL);
INSERT INTO `donhang` VALUES('13', '3', '1', '2026-11-18 16:05:29', '29950000', '0', NULL, NULL, 'TRAGOP', '0', '18', 'UI-EXP-335081', NULL, NULL, NULL);
INSERT INTO `donhang` VALUES('14', '11', '6', '2026-11-18 19:14:03', '11200000', '0', NULL, NULL, 'COD', '3', '0', 'UI-EXP-105322', 'Nguyễn Văn Giao (UI Express)', '0988112233', NULL);
INSERT INTO `donhang` VALUES('15', '11', '6', '2026-11-18 19:20:48', '26500000', '0', NULL, NULL, 'TRAGOP', '1', '3', 'UI-EXP-622881', 'Nguyễn Văn Giao (UI Express)', '0988112233', NULL);
INSERT INTO `donhang` VALUES('16', '12', '7', '2026-11-18 20:02:46', '26500000', '0', NULL, NULL, 'TRAGOP', '0', '3', 'UI-EXP-195826', NULL, NULL, NULL);

DROP TABLE IF EXISTS `donhangct`;
CREATE TABLE `donhangct` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `donhang_id` int(11) NOT NULL,
  `mathang_id` int(11) NOT NULL,
  `dongia` float NOT NULL DEFAULT 0,
  `soluong` int(11) NOT NULL DEFAULT 1,
  `thanhtien` float NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `donhang_id` (`donhang_id`),
  KEY `mathang_id` (`mathang_id`),
  CONSTRAINT `donhangct_ibfk_1` FOREIGN KEY (`donhang_id`) REFERENCES `donhang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `donhangct_ibfk_2` FOREIGN KEY (`mathang_id`) REFERENCES `mathang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `donhangct` VALUES('1', '1', '1', '14900000', '1', '14900000');
INSERT INTO `donhangct` VALUES('2', '1', '7', '5450000', '1', '5450000');
INSERT INTO `donhangct` VALUES('3', '2', '4', '27500000', '1', '27500000');
INSERT INTO `donhangct` VALUES('4', '3', '9', '5950000', '1', '5950000');
INSERT INTO `donhangct` VALUES('5', '4', '1', '14900000', '1', '14900000');
INSERT INTO `donhangct` VALUES('6', '5', '1', '14900000', '1', '14900000');
INSERT INTO `donhangct` VALUES('8', '7', '54', '52000000', '1', '52000000');
INSERT INTO `donhangct` VALUES('9', '8', '55', '26500000', '1', '26500000');
INSERT INTO `donhangct` VALUES('10', '9', '56', '8600000', '1', '8600000');
INSERT INTO `donhangct` VALUES('11', '10', '41', '6225000', '2', '12450000');
INSERT INTO `donhangct` VALUES('12', '11', '27', '140000', '1', '140000');
INSERT INTO `donhangct` VALUES('13', '12', '33', '39500000', '1', '39500000');
INSERT INTO `donhangct` VALUES('14', '13', '16', '3450000', '1', '3450000');
INSERT INTO `donhangct` VALUES('15', '13', '55', '26500000', '1', '26500000');
INSERT INTO `donhangct` VALUES('16', '14', '51', '11200000', '1', '11200000');
INSERT INTO `donhangct` VALUES('17', '15', '55', '26500000', '1', '26500000');
INSERT INTO `donhangct` VALUES('18', '16', '55', '26500000', '1', '26500000');

DROP TABLE IF EXISTS `mathang`;
CREATE TABLE `mathang` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenmathang` varchar(255) NOT NULL,
  `mota` text DEFAULT NULL,
  `giagoc` float NOT NULL DEFAULT 0,
  `gianiemyet` int(11) DEFAULT NULL,
  `giaban` float NOT NULL DEFAULT 0,
  `soluongton` int(11) NOT NULL DEFAULT 0,
  `hinhanh` varchar(255) DEFAULT NULL,
  `danhmuc_id` int(11) NOT NULL,
  `luotxem` int(11) NOT NULL DEFAULT 0,
  `luotmua` int(11) NOT NULL DEFAULT 0,
  `thuonghieu_id` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `danhmuc_id` (`danhmuc_id`),
  CONSTRAINT `mathang_ibfk_1` FOREIGN KEY (`danhmuc_id`) REFERENCES `danhmuc` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `mathang` VALUES('1', 'UniFi Dream Machine Special Edition (UDM-SE)', 'Bộ điều khiển đám mây & Router bảo mật 10G tích hợp Switch PoE 8 cổng (2 cổng PoE+, 6 cổng PoE). Cổng WAN 2.5 GbE RJ45 và 10G SFP+. Tích hợp khay ổ cứng HDD 3.5 inch 128GB SSD lưu trữ nội bộ cho UniFi Protect. Màn hình LCM cảm ứng 1.3 inch.', '12500000', '17500000', '14900000', '18', 'images/products/udm-se.png', '1', '156', '18', '1');
INSERT INTO `mathang` VALUES('2', 'UniFi Cloud Gateway Ultra (UCG-Ultra)', 'Router định tuyến trung tâm thế hệ mới siêu nhỏ gọn. Hiệu năng 1 Gbps Routing với đầy đủ tính năng IDS/IPS. Quản lý tới 30+ thiết bị UniFi và 300+ Client kết nối. Cổng WAN 2.5 GbE và 4 cổng LAN GbE.', '2800000', '4300000', '3650000', '25', 'images/products/ucg-ultra.png', '1', '245', '32', '1');
INSERT INTO `mathang` VALUES('3', 'UniFi Gateway Max (UXG-Max)', 'Gateway độc lập hiệu năng cao trang bị toàn bộ 5 cổng 2.5 GbE (1 WAN, 4 LAN). Định tuyến thông lượng 1.5 Gbps với IPS/IDS. Thiết kế vỏ nhôm tản nhiệt thụ động không quạt, kích thước nhỏ gọn để bàn.', '4500000', '5800000', '5800000', '15', 'images/products/uxg-max.png', '1', '101', '14', '1');
INSERT INTO `mathang` VALUES('4', 'UniFi Dream Wall (UDW)', 'Hệ thống hạ tầng mạng treo tường All-in-One. Tích hợp WiFi 6 AP, Gateway 10G SFP+, Switch 17 cổng PoE (PoE, PoE+, PoE++ công suất tổng 420W). Tích hợp 2 bộ nguồn dự phòng Hot-swap và khe cắm thẻ SD lưu trữ video an ninh.', '22000000', '27500000', '27500000', '6', 'images/products/udw.png', '1', '182', '5', '1');
INSERT INTO `mathang` VALUES('5', 'UniFi Express (UX)', 'Thiết bị định tuyến kiêm Access Point WiFi 6 siêu nhỏ gọn vừa lòng bàn tay. Tích hợp UniFi Network Controller nội bộ, phủ sóng 140 m2 cho 60+ thiết bị kết nối. Màn hình hiển thị trạng thái LCM 0.96 inch.', '3100000', '3990000', '3990000', '22', 'images/products/ux.png', '1', '311', '45', '1');
INSERT INTO `mathang` VALUES('6', 'UniFi Cloud Gateway Max (UCG-Max-512GB)', 'Cloud Gateway 2.5 GbE đa cổng trang bị sẵn ổ cứng NVMe SSD 512GB lưu trữ camera UniFi Protect. Chạy đầy đủ bộ ứng dụng UniFi OS: Network, Protect, Access, Talk. Hiệu năng Routing 1.5 Gbps với IDS/IPS.', '5500000', '6900000', '6900000', '14', 'images/products/ucg-max.png', '1', '115', '12', '1');
INSERT INTO `mathang` VALUES('7', 'UniFi U7 Pro (WiFi 7 Access Point)', 'Điểm phát sóng WiFi 7 băng thông 320 MHz trên 6 GHz, 160 MHz trên 5 GHz. Băng thông tổng 9.3 Gbps, hỗ trợ 300+ thiết bị đồng thời. Cổng kết nối Uplink 2.5 GbE PoE+. Tản nhiệt thụ động thông minh.', '4300000', '6800000', '5450000', '30', 'images/products/u7-pro.png', '2', '420', '68', '1');
INSERT INTO `mathang` VALUES('8', 'UniFi U7 Pro Max (WiFi 7 High Density)', 'Access Point WiFi 7 mật độ siêu cao cho hội trường, khách sạn và văn phòng lớn. Trang bị 8 luồng không gian (Spatial Streams), băng thông tổng 15.3 Gbps. Cổng Uplink 2.5 GbE PoE+, phân tích phổ vô tuyến chuyên dụng.', '6500000', '8200000', '8200000', '16', 'images/products/u7-pro-max.png', '2', '290', '24', '1');
INSERT INTO `mathang` VALUES('9', 'UniFi U7 Pro Wall (WiFi 7 In-Wall)', 'Điểm truy cập WiFi 7 thiết kế gắn tường chuyên dụng cho khách sạn cao cấp và phòng họp. Tích hợp Switch 4 cổng Gigabit bên dưới (1 cổng hỗ trợ PoE passthrough cấp nguồn cho điện thoại VoIP).', '4700000', '5950000', '5950000', '20', 'images/products/u7-pro-wall.png', '2', '142', '19', '1');
INSERT INTO `mathang` VALUES('10', 'UniFi U6 Mesh (WiFi 6 Outdoor/Indoor)', 'Thiết bị phát sóng WiFi 6 chuẩn công nghiệp chịu mưa nắng chuẩn IPX5. Thiết kế vỏ nhôm hình trụ sang trọng, công nghệ 4x4 MU-MIMO băng thông 5.3 Gbps, thích hợp sân vườn, biệt thự, resort hồ bơi.', '3900000', '4990000', '4990000', '24', 'images/products/u6-mesh.png', '2', '195', '30', '1');
INSERT INTO `mathang` VALUES('11', 'UniFi Swiss Army Knife Ultra (UK-Ultra)', 'Access Point WiFi 5/6 siêu đa năng kích thước nhỏ gọn. Hỗ trợ gắn thêm anten định hướng Panel hoặc anten Omnidirectional ngoài trời, tầm phủ sóng lên tới hơn 300 mét ngoài trời.', '1900000', '2450000', '2450000', '35', 'images/products/uk-ultra.png', '2', '110', '22', '1');
INSERT INTO `mathang` VALUES('12', 'UniFi U6+ (WiFi 6 Entry Level)', 'Access Point WiFi 6 nhỏ gọn hiệu quả kinh tế cao nhất của Ubiquiti. Băng thông 3.0 Gbps (2x2 MIMO trên cả 2.4 và 5GHz), cấp nguồn PoE 802.3af, phục vụ mượt mà 300+ thiết bị văn phòng vừa và nhỏ.', '2300000', '3650000', '2990000', '40', 'images/products/u6-plus.png', '2', '230', '48', '1');
INSERT INTO `mathang` VALUES('13', 'UniFi Switch Pro Max 24 PoE', 'Switch Layer 3 24 cổng thế hệ mới với công nghệ chiếu sáng cổng Etherlighting™. Trang bị 8 cổng 2.5 GbE PoE++, 16 cổng GbE PoE+, 2 cổng 10G SFP+. Công suất cấp nguồn PoE tổng 400W, màn hình cảm ứng 1.3 inch.', '16500000', '24800000', '19900000', '12', 'images/products/usw-pro-max-24-poe.png', '3', '310', '15', '1');
INSERT INTO `mathang` VALUES('14', 'UniFi Switch Pro Max 48 PoE', 'Switch hạ tầng cao cấp 48 cổng Etherlighting™. Gồm 16 cổng 2.5 GbE PoE++, 32 cổng GbE PoE+, 4 cổng 10G SFP+ Uplink. Công suất cấp nguồn cực đại 720W, định tuyến Layer 3 nâng cao (Inter-VLAN routing, OSPF).', '28000000', '34500000', '34500000', '8', 'images/products/usw-pro-max-48-poe.png', '3', '165', '7', '1');
INSERT INTO `mathang` VALUES('15', 'UniFi Switch Enterprise 8 PoE', 'Switch 8 cổng toàn bộ 2.5 GbE chuẩn PoE+ (120W) và 2 cổng quang 10G SFP+. Băng thông chuyển mạch 80 Gbps không nghẽn mạng, thiết kế gắn tường hoặc để bàn tản nhiệt không quạt cực êm.', '11000000', '13800000', '13800000', '15', 'images/products/usw-enterprise-8-poe.png', '3', '140', '11', '1');
INSERT INTO `mathang` VALUES('16', 'UniFi Switch Ultra 60W', 'Switch 8 cổng Gigabit PoE siêu nhỏ gọn kèm adapter nguồn 60W (hỗ trợ cấp nguồn tối đa 42W PoE cho AP và Camera). Có thể cấp nguồn linh hoạt bằng PoE++ Passthrough không cần cắm ổ điện.', '2600000', '3450000', '3450000', '27', 'images/products/usw-ultra-60w.png', '3', '186', '29', '1');
INSERT INTO `mathang` VALUES('17', 'UniFi Switch Flex 2.5G', 'Switch 5 cổng 2.5 GbE siêu đa năng chuẩn chống nước IP55 ngoài trời. 1 cổng nhận nguồn PoE++ 60W và 4 cổng cấp nguồn PoE+ 2.5 Gbps cho Access Point WiFi 7 ngoài trời.', '2400000', '3150000', '3150000', '20', 'images/products/usw-flex-25g.png', '3', '160', '26', '1');
INSERT INTO `mathang` VALUES('18', 'UniFi Switch Mission Critical (USW-Mission-Critical)', 'Switch bảo đảm duy trì nguồn liên tục UPS nội bộ. Trang bị bình ắc quy Lithium 368Wh tích hợp sẵn, cấp điện cho Router và Camera khi mất điện lưới tòa nhà. 4 cổng GbE PoE++, 4 cổng GbE PoE+.', '18000000', '23900000', '23900000', '5', 'images/products/usw-mission-critical.png', '3', '85', '3', '1');
INSERT INTO `mathang` VALUES('19', 'UniFi Protect Camera G5 Pro', 'Camera an ninh ngoài trời độ phân giải 4K Ultra HD (3840x2160) cảm biến lớn 1/1.8 inch. Ống kính zoom quang học 3x, hồng ngoại ban đêm 25 mét, phát hiện người và xe cộ thông minh bằng AI.', '8500000', '10800000', '10800000', '15', 'images/products/uvc-g5-pro.png', '4', '380', '42', '1');
INSERT INTO `mathang` VALUES('20', 'UniFi Protect AI Theta 360', 'Camera thiết kế giấu kín cao cấp chuyên dụng cho biệt thự và showroom sang trọng. Ống kính 360 độ 4K tách rời khỏi bộ xử lý trung tâm, hỗ trợ micro mảng hai chiều đàm thoại khử ồn.', '7500000', '9500000', '9500000', '10', 'images/products/ai-theta.png', '4', '210', '18', '1');
INSERT INTO `mathang` VALUES('21', 'UniFi Protect G4 Doorbell Pro', 'Chuông cửa thông minh tích hợp 2 camera (1 camera chính 5MP và 1 camera quay sàn phát hiện bưu kiện). Màn hình hiển thị tin nhắn chào khách, tích hợp đèn rọi ban đêm và vân tay/NFC.', '6900000', '10800000', '8800000', '14', 'images/products/g4-doorbell-pro.png', '4', '291', '35', '1');
INSERT INTO `mathang` VALUES('22', 'UniFi Protect Camera G5 Dome', 'Camera bán cầu vòm 2K HD chống va đập chuẩn IK08 và chống nước IPX4. Góc nhìn siêu rộng 102.4 độ, microphone tích hợp ghi âm chân thực, thích hợp lắp trần văn phòng, hành lang.', '3800000', '4850000', '4850000', '25', 'images/products/uvc-g5-dome.png', '4', '175', '23', '1');
INSERT INTO `mathang` VALUES('23', 'UniFi Protect Camera G5 Bullet', 'Camera thân trụ 2K (2688x1512) thế hệ thứ 5 bán chạy nhất của UniFi. Đèn LED hồng ngoại công suất cao, phát hiện chuyển động thông minh, khớp cầu xoay 3 trục linh hoạt lắp đặt mọi góc.', '2900000', '3750000', '3750000', '32', 'images/products/uvc-g5-bullet.png', '4', '260', '39', '1');
INSERT INTO `mathang` VALUES('24', 'UniFi Network Video Recorder (UNVR)', 'Đầu ghi hình mạng chuyên dụng 1U trang bị 4 khay ổ cứng HDD 3.5/2.5 inch hỗ trợ RAID 1/RAID 5 bảo vệ an toàn dữ liệu. Hỗ trợ lưu trữ lên tới 50 camera HD hoặc 15 camera 4K liên tục 30 ngày.', '7800000', '9990000', '9990000', '12', 'images/products/unvr.png', '4', '130', '9', '1');
INSERT INTO `mathang` VALUES('25', 'Module Quang 10G SFP+ Multi-Mode 10Gbps', 'Module quang chính hãng Ubiquiti UACC-OM-MM-10G-D. Tốc độ 10 Gbps chuẩn đầu cắm LC Duplex, bước sóng 850nm, truyền tải tối đa 300 mét qua sợi quang đa mốt OM3/OM4.', '550000', '850000', '850000', '60', 'images/products/sfp-10g.png', '5', '150', '75', '1');
INSERT INTO `mathang` VALUES('26', 'Nguồn PoE+ Injector 30W Gigabit', 'Bộ cấp nguồn PoE+ 802.3at chính hãng Ubiquiti U-POE-at. Điện áp ra 48V DC - 0.65A công suất 30W, bảo vệ chống sét lan truyền và tĩnh điện ESD cho Access Point WiFi 6/7.', '320000', '490000', '490000', '50', 'images/products/poe-injector.png', '5', '220', '88', '1');
INSERT INTO `mathang` VALUES('27', 'Cáp Mạng Đúc Sẵn UniFi Patch Cable Slim RJ45 Cat6 (3m)', 'Cáp mạng đúc siêu mỏng đường kính chỉ 3mm chính hãng Ubiquiti. Vỏ bọc dẻo chống gập gãy, đầu bấm bọc kim loại chống nhiễu đạt chứng chỉ Fluke Test Gigabit.', '80000', '190000', '140000', '99', 'images/products/patch-cable.png', '5', '503', '210', '1');
INSERT INTO `mathang` VALUES('28', 'Cáp Đồng Trực Tiếp DAC 10G SFP+ (1m)', 'Cáp đồng Direct Attach Copper 10Gbps SFP+ Passive dài 1m kết nối liên kết tốc độ cao trực tiếp giữa Switch và Router UDM-SE không có độ trễ.', '390000', '580000', '580000', '45', 'images/products/dac-10g.png', '5', '180', '56', '1');
INSERT INTO `mathang` VALUES('29', 'Bộ Giá Đỡ Tủ Mạng UniFi Rackmount Kit cho UCG/UXG', 'Khay gá tủ Rack 19 inch 1U hoàn thiện nhôm xước nguyên khối màu bạc, chuyển đổi các thiết bị nhỏ như UCG-Ultra, UXG-Max, USW-Flex thành chuẩn gắn tủ rack chuyên nghiệp.', '950000', '1350000', '1350000', '25', 'images/products/rackmount-kit.png', '6', '95', '24', '1');
INSERT INTO `mathang` VALUES('30', 'Bộ Nguồn Dự Phòng SmartPower RPS', 'Hệ thống cấp nguồn dự phòng tập trung USP-RPS 1U Rackmount. Trang bị 6 cổng ra DC độc lập, tự động chuyển đổi nguồn trong mili-giây bảo vệ Switch và Router khi hỏng nguồn chính.', '9500000', '12500000', '12500000', '8', 'images/products/smartpower-rps.png', '6', '60', '8', '1');
INSERT INTO `mathang` VALUES('31', 'Cisco Catalyst 9200L 24-Port PoE+ Switch (C9200L-24P-4G-E)', 'Switch Layer 3 doanh nghiệp Cisco Catalyst 9200L. 24 cổng Gigabit PoE+ công suất 370W, 4 cổng Uplink 1G SFP cố định, hệ điều hành Cisco IOS XE hỗ trợ bảo mật Trustworthy Solutions.', '29000000', '42000000', '36500000', '6', 'images/products/cisco-c9200l.png', '7', '120', '15', '2');
INSERT INTO `mathang` VALUES('32', 'Cisco Catalyst 1000 48-Port Gigabit Switch (C1000-48T-4G-L)', 'Switch doanh nghiệp cỡ vừa và nhỏ 48 cổng Gigabit Ethernet Data, 4 cổng Uplink 1G SFP. Vận hành êm ái, cấu hình quản trị qua giao diện web trực quan hoặc dòng lệnh CLI chuẩn Cisco.', '19500000', '23900000', '23900000', '9', 'images/products/cisco-c1000.png', '7', '120', '15', '2');
INSERT INTO `mathang` VALUES('33', 'Cisco ISR 4331 Integrated Services Router (ISR4331/K9)', 'Bộ định tuyến dịch vụ tích hợp cho chi nhánh doanh nghiệp. Thông lượng 100 Mbps có thể nâng cấp 300 Mbps, 3 cổng GE/SFP, tích hợp tường lửa bảo mật VPN mã hóa phần cứng.', '32000000', '39500000', '39500000', '52', 'images/products/cisco-isr4331.png', '8', '121', '15', '2');
INSERT INTO `mathang` VALUES('34', 'Cisco Meraki MR46 Cloud Managed WiFi 6 AP', 'Access Point quản lý hoàn toàn qua Cloud Dashboard Meraki. Chuẩn 4x4:4 WiFi 6 tốc độ 3.5 Gbps, cổng Uplink đa gigabit 2.5 GbE PoE+, tích hợp cảm biến bảo mật WIDS/WIPS và Bluetooth Beacon.', '16000000', '19800000', '19800000', '11', 'images/products/cisco-meraki-mr46.png', '9', '120', '15', '2');
INSERT INTO `mathang` VALUES('35', 'MikroTik CCR2004-16G-2S+ Cloud Core Router', 'Router cân bằng tải chuyên dụng trang bị chip xử lý Annapurna Labs Alpine 4 nhân 64-bit 1.7GHz. 16 cổng Gigabit Ethernet và 2 cổng 10G SFP+. Hệ điều hành RouterOS v7 đầy đủ tính năng BGP, OSPF.', '8900000', '10900000', '10900000', '14', 'images/products/mikrotik-ccr2004.png', '10', '120', '15', '3');
INSERT INTO `mathang` VALUES('36', 'MikroTik RB5009UG+S+IN Heavy-Duty Router', 'Bộ định tuyến tải nặng 7 cổng Gigabit, 1 cổng 2.5 GbE và 1 cổng 10G SFP+. CPU 4 nhân 1.4GHz, RAM 1GB DDR4. Hỗ trợ cấp nguồn kép (PoE-in và Jack DC), chịu tải hàng ngàn kết nối cùng lúc.', '4500000', '6900000', '5600000', '22', 'images/products/mikrotik-rb5009.png', '10', '120', '15', '3');
INSERT INTO `mathang` VALUES('37', 'MikroTik CRS328-24P-4S+RM 24-Port PoE+ Switch', 'Switch 24 cổng cấp nguồn kép linh hoạt Auto-PoE (802.3af/at hoặc 24V Passive PoE) tổng công suất 500W. 4 cổng 10G SFP+, tính năng Dual Boot lựa chọn SwOS hoặc RouterOS.', '9200000', '11800000', '11800000', '10', 'images/products/mikrotik-crs328.png', '11', '120', '15', '3');
INSERT INTO `mathang` VALUES('38', 'Aruba Instant On AP22 WiFi 6 Access Point', 'Thiết bị phát sóng WiFi 6 cao cấp chứng chỉ Wi-Fi Certified 6™. Công nghệ OFDMA và MU-MIMO cho trải nghiệm mượt mà, quản lý trực tiếp qua ứng dụng di động Aruba Instant On không tính phí license.', '3200000', '4800000', '3950000', '18', 'images/products/aruba-ap22.png', '12', '120', '15', '4');
INSERT INTO `mathang` VALUES('39', 'Aruba Instant On 1930 24G 4SFP/SFP+ 195W PoE Switch', 'Switch Gigabit 24 cổng cấp nguồn PoE Class 4 (195W) kèm 4 cổng 10G SFP+ tốc độ cao. Tính năng quản lý đám mây Cloud thông minh, bảo mật nâng cao chống tấn công mạng ARP và DHCP snooping.', '7500000', '9400000', '9400000', '12', 'images/products/aruba-1930-switch.png', '13', '123', '15', '4');
INSERT INTO `mathang` VALUES('40', 'Ruijie Reyee RG-RAP2260(E) WiFi 6 AX3200 AP', 'Điểm truy cập không dây WiFi 6 băng thông cực đại 3.2 Gbps với 2 cổng mạng (1 cổng 2.5 GbE và 1 cổng GbE). Công nghệ tự động tối ưu kênh sóng AI Reyee Mesh, chịu tải 512 thiết bị.', '2900000', '4500000', '3650000', '26', 'images/products/ruijie-rap2260e.png', '15', '120', '15', '5');
INSERT INTO `mathang` VALUES('41', 'Ruijie Reyee RG-NBS3100-24GT4SFP 24-Port Cloud Switch', 'Switch Layer 2 quản lý đám mây 24 cổng 10/100/1000Base-T và 4 cổng 1000Base-X SFP. Tự động nhận diện thiết bị camera giám sát và Access Point, quản lý từ xa trọn đời miễn phí qua Ruijie Cloud.', '3800000', '4800000', '4800000', '16', 'images/products/ruijie-nbs3100.png', '14', '121', '15', '5');
INSERT INTO `mathang` VALUES('42', 'Ruijie Reyee RG-EW3200GX PRO WiFi 6 Mesh Router', 'Router phát sóng WiFi 6 chuẩn AX3200 trang bị 8 anten ngoài độ lợi cao 6 dBi. Tích hợp công nghệ khuếch đại tín hiệu FEM độc lập cho khả năng xuyên tường vượt trội, phủ sóng 150m2.', '1600000', '2190000', '2190000', '30', 'images/products/ruijie-ew3200gx.png', '15', '120', '15', '5');
INSERT INTO `mathang` VALUES('43', 'UniFi Dream Machine Pro Max (UDM-Pro-Max)', 'Siêu Gateway Cloud thế hệ cao nhất của Ubiquiti. Thông lượng định tuyến 5 Gbps với đầy đủ tính năng bảo mật IPS/IDS. Tích hợp 2 khay ổ cứng HDD 3.5 inch và 1 khe cắm SSD M.2 NVMe. 2 cổng 10G SFP+, 8 cổng GbE LAN, 1 cổng WAN 2.5 GbE. Màn hình cảm ứng LCM 1.3 inch.', '16500000', '19900000', '19900000', '10', 'images/products/udm-pro-max.png', '1', '120', '15', '1');
INSERT INTO `mathang` VALUES('44', 'UniFi NeXt-Gen Gateway Enterprise (UXG-Enterprise)', 'Gateway cấp doanh nghiệp cỡ lớn xử lý lưu lượng 12.5 Gbps với IPS/IDS. Trang bị 2 cổng quang 25G SFP28 và 2 cổng 10G SFP+. Tích hợp nguồn dự phòng kép Hot-swap Redundant Power Supplies, màn hình LCM cảm ứng.', '45000000', '56000000', '56000000', '7', 'images/products/uxg-enterprise.png', '1', '120', '15', '1');
INSERT INTO `mathang` VALUES('45', 'UniFi U7 Outdoor (WiFi 7 High-Power Outdoor AP)', 'Access Point WiFi 7 ngoài trời công suất cao đạt chuẩn chống nước bụi IPX6. Trang bị anten đa hướng Omnidirectional gắn ngoài và tích hợp anten định hướng Panel. Cổng Uplink 2.5 GbE PoE+, phủ sóng diện tích lên tới 460 m2.', '6900000', '8800000', '8800000', '15', 'images/products/u7-outdoor.png', '2', '120', '15', '1');
INSERT INTO `mathang` VALUES('46', 'UniFi U6 Enterprise (WiFi 6E 10.2 Gbps)', 'Điểm truy cập không dây WiFi 6E ba băng tần (2.4, 5 và 6 GHz). Băng thông kết hợp 10.2 Gbps với 10 luồng không gian, cổng Uplink 2.5 GbE PoE+. Tối ưu cho môi trường mật độ thiết bị kết nối trên 600+ Client.', '6200000', '7850000', '7850000', '18', 'images/products/u6-enterprise.png', '2', '120', '15', '1');
INSERT INTO `mathang` VALUES('47', 'UniFi U6 Pro (High-Performance WiFi 6 AP)', 'Access Point WiFi 6 4x4 MIMO hiệu năng cao bán chạy nhất thế giới của Ubiquiti. Tốc độ tổng 5.3 Gbps, hỗ trợ 350+ client, tích hợp bộ lọc Bluetooth và khả năng chống nước IP54.', '3800000', '5800000', '4690000', '30', 'images/products/u6-pro.png', '2', '121', '15', '1');
INSERT INTO `mathang` VALUES('48', 'UniFi Switch Enterprise 24 PoE', 'Switch Layer 3 chuyên dụng 24 cổng toàn bộ 2.5 GbE cấp nguồn PoE+ (tổng 400W) và 2 cổng Uplink 10G SFP+. Băng thông chuyển mạch 160 Gbps, màn hình cảm ứng LCM 1.3 inch.', '19500000', '24500000', '24500000', '8', 'images/products/usw-enterprise-24-poe.png', '3', '120', '15', '1');
INSERT INTO `mathang` VALUES('49', 'UniFi Switch Flex Mini (5-Port Desktop Switch)', 'Switch mini 5 cổng Gigabit Ethernet siêu nhỏ gọn trong lòng bàn tay. Cấp nguồn linh hoạt qua cổng Type-C 5V hoặc nhận nguồn PoE 802.3af từ switch tổng, tiêu thụ điện cực thấp dưới 2.5W.', '690000', '1190000', '950000', '50', 'images/products/usw-flex-mini.png', '3', '120', '15', '1');
INSERT INTO `mathang` VALUES('50', 'UniFi Protect AI Pro 4K HDR Camera', 'Camera an ninh AI đỉnh cao độ phân giải 4K Ultra HD (3840x2160) cảm biến 1/1.8 inch. Ống kính zoom quang học 3x, công nghệ AI nhận diện biển số xe và phân loại khuôn mặt, đàm thoại 2 chiều.', '12500000', '15500000', '15500000', '10', 'images/products/uvc-ai-pro.png', '4', '120', '15', '1');
INSERT INTO `mathang` VALUES('51', 'UniFi Protect AI 360 Panoramic Camera', 'Camera toàn cảnh 360 độ góc nhìn Fisheye độ phân giải 5MP HDR. Tích hợp AI phát hiện người và phương tiện, khả năng dewarping toàn cảnh mượt mà trên ứng dụng UniFi Protect.', '8900000', '11200000', '11200000', '11', 'images/products/uvc-ai-360.png', '4', '121', '15', '1');
INSERT INTO `mathang` VALUES('52', 'UniFi Network Video Recorder Pro (UNVR-Pro)', 'Đầu ghi hình mạng 2U cấp doanh nghiệp trang bị 7 khay ổ cứng HDD 3.5 inch hỗ trợ RAID 1/RAID 5/RAID 10. Quản lý tới 60 camera 4K hoặc 180 camera Full HD. Cổng mạng 10G SFP+ và GbE RJ45.', '14000000', '17900000', '17900000', '6', 'images/products/unvr-pro.png', '4', '120', '15', '1');
INSERT INTO `mathang` VALUES('53', 'SmartPower PDU Pro (USP-PDU-Pro 19\" Rack)', 'Thanh phân phối nguồn thông minh gắn rack 19 inch 2U. Trang bị 16 cổng nguồn AC có thể điều khiển bật/tắt từ xa và đo đếm công suất tiêu thụ điện từng cổng, màn hình hiển thị LCD 1.3 inch.', '9900000', '12800000', '12800000', '8', 'images/products/usp-pdu-pro.png', '6', '120', '15', '1');
INSERT INTO `mathang` VALUES('54', 'Cisco Catalyst 9300 48-Port PoE+ Switch (C9300-48P-A)', 'Switch chuyển mạch cốt lõi Layer 3 cấp doanh nghiệp lớn. 48 cổng Gigabit PoE+ (437W), hỗ trợ StackWise-480 băng thông xếp chồng 480 Gbps, hệ điều hành Cisco DNA phân tích mạng thông minh.', '42000000', '52000000', '52000000', '5', 'images/products/cisco-c9300.png', '7', '122', '15', '2');
INSERT INTO `mathang` VALUES('55', 'MikroTik CCR2116-12G-4S+ 16-Core Cloud Core Router', 'Router hạ tầng viễn thông 16 nhân Amazon Annapurna Labs Alpine AL73400 2.0GHz. 13 cổng Gigabit Ethernet, 4 cổng 10G SFP+, RAM 16GB DDR4, khe cắm PCIe M.2 lưu trữ. Băng thông BGP vượt trội.', '21000000', '26500000', '26500000', '5', 'images/products/mikrotik-ccr2116.png', '10', '127', '15', '3');
INSERT INTO `mathang` VALUES('56', 'Aruba AP-505 Campus Access Point (R2H28A)', 'Access Point chuẩn doanh nghiệp WiFi 6 (802.11ax) dual-radio 2x2:2 MIMO. Băng thông tối đa 1.77 Gbps, tính năng ClientMatch độc quyền chuyển vùng mượt mà, tích hợp IoT radio BLE & Zigbee.', '6800000', '8600000', '8600000', '12', 'images/products/aruba-ap505.png', '12', '120', '15', '4');

DROP TABLE IF EXISTS `nguoidung`;
CREATE TABLE `nguoidung` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(50) DEFAULT NULL,
  `sodienthoai` varchar(20) DEFAULT NULL,
  `matkhau` varchar(255) NOT NULL,
  `hoten` varchar(255) NOT NULL,
  `loai` tinyint(4) NOT NULL DEFAULT 3,
  `nhanvien_id` int(11) DEFAULT NULL,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1,
  `hinhanh` varchar(255) DEFAULT NULL,
  `cccd` varchar(20) DEFAULT NULL,
  `is_blacklist` tinyint(4) DEFAULT 0,
  `ngayvaolam` date DEFAULT curdate(),
  `chucvu` varchar(100) DEFAULT 'Nhân viên kinh doanh',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `nguoidung` VALUES('1', 'admin@ui.com', '0912345678', '$2y$10$EDhrdmi7AWRLqwRK2TWaxuw91BrVnwTLQtQEXWBU8GkGz.OVHskjq', 'Quản Trị Viên', '1', NULL, '1', 'admin.png', NULL, '0', '2023-01-15', 'Giám đốc Điều hành');
INSERT INTO `nguoidung` VALUES('2', 'nhanvien@ui.com', '0987654321', '$2y$10$H6/3YIOfhREdx0MeMHK8K.aXrIRUB/UPUD3XApBzZs2jInzfnhDy2', 'Nguyễn Văn Nhân Viên', '2', NULL, '1', 'staff.png', NULL, '0', '2023-08-01', 'Chuyên viên Tín dụng cấp cao');
INSERT INTO `nguoidung` VALUES('3', 'khachhang@ui.com', '0909090909', '$2y$10$JQMweQlTOEF..SZXp1X3xelNRKpFNMnHsMN6uKi/p7lgrBzsK691O', 'Khách Hàng Thân Thiết', '3', '2', '1', 'user.png', '079201009988', '0', '2026-11-17', 'Nhân viên kinh doanh');
INSERT INTO `nguoidung` VALUES('4', 'user_test_5685@example.com', '0987655685', '$2y$10$sY.k/GVjvDCjAPpKSmz/Tei54s/BUXxv.zT.kDoEeoQ5DqP93pY0y', 'Nguyen Van Test 5685', '3', '7', '1', NULL, NULL, '0', '2026-11-17', 'Nhân viên kinh doanh');
INSERT INTO `nguoidung` VALUES('5', 'hoanguyzz13052005@gmail.com', '0949353863', '$2y$10$NFvjbZvb99HZfyXbgkbnTecq8Az5AozGtnrfSe2w/PyOEGSv180Ny', 'Hoang Uy', '3', '2', '1', 'google_avatar_5.jpg', NULL, '0', '2026-11-17', 'Nhân viên kinh doanh');
INSERT INTO `nguoidung` VALUES('6', 'test_tragop@gmail.com', '0912345678', '$2y$10$j6PNdz3p84Au0BJ15V4wCuOibeKh0QUiz1rmi7OgHF380bXS3VS.y', 'Nguyen Van A', '3', '7', '1', NULL, NULL, '0', '2026-11-17', 'Nhân viên kinh doanh');
INSERT INTO `nguoidung` VALUES('7', 'nvmoi@ui.com', '0901999888', '$2y$10$Zv4jSWQGc243vXaQQ9vdNudEkf3/gSshCvyZWQY9M30Vc73QVd4Q2', 'Tr?n Th? Thu Trang', '2', NULL, '1', NULL, NULL, '0', '2026-08-01', 'NhÔn viÛn kinh doanh m?i');
INSERT INTO `nguoidung` VALUES('10', 'toanngu@gmail.com', '0901234567', '$2y$10$an.oc/WNM3.IcT1kdFGGfOEKuChkTu/WhJbL5U1536TfCeGhow2BG', 'Trần QUang Toàn', '2', NULL, '1', NULL, NULL, '0', '2023-11-18', 'Nhân viên kinh doanh');
INSERT INTO `nguoidung` VALUES('11', 'hoanguy27072005@gmail.com', '0900000000', '77684bcf46d6e3232a9615bacfd19516', 'Ver Nguyen', '3', '10', '1', 'google_avatar_11.jpg', NULL, '0', '2026-11-18', 'Nhân viên kinh doanh');
INSERT INTO `nguoidung` VALUES('12', 'quanhieuquan@gmail.com', '09123456511', '$2y$10$xkKlL6R1kO/gBnFf.DC8B.ljP4oCAmuX4LFeyvWdlIl9TNBOxZt/m', 'quan hiếu quân', '3', '10', '1', NULL, NULL, '0', '2026-11-18', 'Nhân viên kinh doanh');

DROP TABLE IF EXISTS `nhatky`;
CREATE TABLE `nhatky` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nguoidung_id` int(11) DEFAULT NULL,
  `hanhdong` varchar(255) NOT NULL,
  `chitiet` text DEFAULT NULL,
  `ip` varchar(50) DEFAULT NULL,
  `thoigian` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `nguoidung_id` (`nguoidung_id`),
  CONSTRAINT `nhatky_ibfk_1` FOREIGN KEY (`nguoidung_id`) REFERENCES `nguoidung` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=140 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `nhatky` VALUES('1', '1', 'Hệ thống khởi tạo', 'Khởi tạo cơ sở dữ liệu và cấu hình mặc định', '127.0.0.1', '2026-01-01 00:00:00');
INSERT INTO `nhatky` VALUES('2', '1', 'Đăng nhập', 'Quản trị viên đăng nhập thành công', '127.0.0.1', '2026-03-10 08:00:00');
INSERT INTO `nhatky` VALUES('3', '3', 'Đặt hàng', 'Khách hàng tạo đơn hàng #1 thành công', '127.0.0.1', '2026-03-10 08:30:00');
INSERT INTO `nhatky` VALUES('4', '3', 'Đăng nhập OTP', 'Khách hàng xác thực 2FA thành công', '::1', '2026-11-16 20:19:20');
INSERT INTO `nhatky` VALUES('5', '3', 'Đặt hàng', 'Đơn hàng #2 thành công (VNPAY) - Tổng tiền: 24,750,000 đ', '::1', '2026-11-16 20:24:34');
INSERT INTO `nhatky` VALUES('6', '3', 'Đăng nhập OTP', 'Khách hàng xác thực 2FA thành công', '::1', '2026-11-16 21:34:05');
INSERT INTO `nhatky` VALUES('7', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-16 21:35:04');
INSERT INTO `nhatky` VALUES('8', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-16 21:35:30');
INSERT INTO `nhatky` VALUES('9', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-16 21:35:37');
INSERT INTO `nhatky` VALUES('10', '2', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Nguyễn Văn Nhân Viên', '::1', '2026-11-16 21:36:24');
INSERT INTO `nhatky` VALUES('11', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-16 21:36:44');
INSERT INTO `nhatky` VALUES('12', '3', 'Đăng nhập OTP', 'Khách hàng xác thực 2FA thành công', '::1', '2026-11-16 21:54:34');
INSERT INTO `nhatky` VALUES('13', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập bằng mật khẩu', '::1', '2026-11-17 06:44:55');
INSERT INTO `nhatky` VALUES('14', '4', 'Đăng ký tài khoản', 'Khách hàng Nguyen Van Test 5685 (user_test_5685@example.com) đăng ký thành công', '::1', '2026-11-17 06:45:05');
INSERT INTO `nhatky` VALUES('15', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 06:45:18');
INSERT INTO `nhatky` VALUES('16', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 06:48:12');
INSERT INTO `nhatky` VALUES('17', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 06:52:49');
INSERT INTO `nhatky` VALUES('18', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 06:53:48');
INSERT INTO `nhatky` VALUES('19', '1', 'Cập nhật hồ sơ', 'Cán bộ cập nhật thông tin và ảnh thẻ cá nhân', '::1', '2026-11-17 06:53:48');
INSERT INTO `nhatky` VALUES('20', '1', 'Duyệt đánh giá', 'Phê duyệt hiển thị đánh giá ID: 3', '::1', '2026-11-17 06:55:11');
INSERT INTO `nhatky` VALUES('21', '1', 'Ẩn đánh giá', 'Hủy hiển thị đánh giá ID: 3', '::1', '2026-11-17 06:55:14');
INSERT INTO `nhatky` VALUES('22', '1', 'Duyệt đánh giá', 'Phê duyệt hiển thị đánh giá ID: 3', '::1', '2026-11-17 06:55:15');
INSERT INTO `nhatky` VALUES('23', '5', 'Đăng ký tài khoản', 'Khách hàng Nguyễn Uy (hoanguyzz13052005@gmail.com) đăng ký thành công', '::1', '2026-11-17 07:24:32');
INSERT INTO `nhatky` VALUES('24', '5', 'Đặt hàng', 'Đơn hàng #3 thành công (TRAGOP) - Tổng tiền: 5,450,000 đ', '::1', '2026-11-17 07:26:28');
INSERT INTO `nhatky` VALUES('25', '6', 'Hồ sơ trả góp', 'Tạo hồ sơ trả góp #1 cho đơn hàng DH4 (6 tháng)', '::1', '2026-11-17 08:09:01');
INSERT INTO `nhatky` VALUES('26', '6', 'Đặt hàng', 'Đơn hàng #4 thành công (TRAGOP) - Tổng tiền: 14,900,000 đ', '::1', '2026-11-17 08:09:07');
INSERT INTO `nhatky` VALUES('27', '6', 'Hồ sơ trả góp', 'Tạo hồ sơ trả góp #2 cho đơn hàng DH5 (6 tháng)', '::1', '2026-11-17 08:09:36');
INSERT INTO `nhatky` VALUES('28', '6', 'Đặt hàng', 'Đơn hàng #5 thành công (TRAGOP) - Tổng tiền: 14,900,000 đ', '::1', '2026-11-17 08:09:41');
INSERT INTO `nhatky` VALUES('29', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 08:10:01');
INSERT INTO `nhatky` VALUES('30', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập bằng mật khẩu', '::1', '2026-11-17 10:29:50');
INSERT INTO `nhatky` VALUES('31', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 10:30:35');
INSERT INTO `nhatky` VALUES('32', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 12:10:19');
INSERT INTO `nhatky` VALUES('33', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 12:32:34');
INSERT INTO `nhatky` VALUES('34', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 12:38:55');
INSERT INTO `nhatky` VALUES('35', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 12:52:23');
INSERT INTO `nhatky` VALUES('36', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 12:57:40');
INSERT INTO `nhatky` VALUES('37', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 12:57:40');
INSERT INTO `nhatky` VALUES('38', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 12:57:40');
INSERT INTO `nhatky` VALUES('39', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 12:57:40');
INSERT INTO `nhatky` VALUES('40', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 12:57:41');
INSERT INTO `nhatky` VALUES('41', '2', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Nguyễn Văn Nhân Viên', '::1', '2026-11-17 12:57:41');
INSERT INTO `nhatky` VALUES('42', '2', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Nguyễn Văn Nhân Viên', '::1', '2026-11-17 12:57:41');
INSERT INTO `nhatky` VALUES('43', '2', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Nguyễn Văn Nhân Viên', '::1', '2026-11-17 12:57:41');
INSERT INTO `nhatky` VALUES('44', '2', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Nguyễn Văn Nhân Viên', '::1', '2026-11-17 12:57:41');
INSERT INTO `nhatky` VALUES('45', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 12:59:50');
INSERT INTO `nhatky` VALUES('46', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 13:00:02');
INSERT INTO `nhatky` VALUES('47', '2', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Nguyễn Văn Nhân Viên', '::1', '2026-11-17 13:00:13');
INSERT INTO `nhatky` VALUES('48', '7', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Tr?n Th? Thu Trang', '::1', '2026-11-17 13:03:32');
INSERT INTO `nhatky` VALUES('49', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 13:37:50');
INSERT INTO `nhatky` VALUES('50', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 14:39:42');
INSERT INTO `nhatky` VALUES('51', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-17 15:23:19');
INSERT INTO `nhatky` VALUES('52', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-18 07:39:00');
INSERT INTO `nhatky` VALUES('53', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-18 07:53:04');
INSERT INTO `nhatky` VALUES('54', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-18 10:33:46');
INSERT INTO `nhatky` VALUES('55', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-18 10:57:32');
INSERT INTO `nhatky` VALUES('56', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-18 10:58:52');
INSERT INTO `nhatky` VALUES('57', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-18 11:22:01');
INSERT INTO `nhatky` VALUES('58', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-18 11:22:39');
INSERT INTO `nhatky` VALUES('59', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-18 11:41:56');
INSERT INTO `nhatky` VALUES('60', '2', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Nguyễn Văn Nhân Viên', '::1', '2026-11-18 11:53:54');
INSERT INTO `nhatky` VALUES('61', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-18 11:53:54');
INSERT INTO `nhatky` VALUES('62', '2', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Nguyễn Văn Nhân Viên', '::1', '2026-11-18 11:54:42');
INSERT INTO `nhatky` VALUES('63', '1', 'Đăng nhập Admin', 'Cán bộ quản lý đăng nhập hệ thống: Quản Trị Viên', '::1', '2026-11-18 11:54:42');
INSERT INTO `nhatky` VALUES('64', '1', 'Đăng nhập hệ thống', 'Quản trị viên Quản Trị Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 12:08:10');
INSERT INTO `nhatky` VALUES('65', '2', 'Đăng nhập hệ thống', 'Nhân viên Nguyễn Văn Nhân Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 12:08:10');
INSERT INTO `nhatky` VALUES('66', '7', 'Đăng nhập hệ thống', 'Nhân viên Tr?n Th? Thu Trang đăng nhập qua cổng thống nhất', '::1', '2026-11-18 12:08:10');
INSERT INTO `nhatky` VALUES('67', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 12:08:10');
INSERT INTO `nhatky` VALUES('68', NULL, 'Đăng ký tài khoản', 'Khách hàng TestUserNew (testuser99@ui.com) đăng ký thành công', '::1', '2026-11-18 12:17:51');
INSERT INTO `nhatky` VALUES('69', '1', 'Đăng nhập hệ thống', 'Quản trị viên Quản Trị Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 12:23:48');
INSERT INTO `nhatky` VALUES('70', '2', 'Đăng nhập hệ thống', 'Nhân viên Nguyễn Văn Nhân Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 12:24:08');
INSERT INTO `nhatky` VALUES('71', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 12:24:38');
INSERT INTO `nhatky` VALUES('72', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 12:28:21');
INSERT INTO `nhatky` VALUES('73', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 12:35:10');
INSERT INTO `nhatky` VALUES('74', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 12:39:15');
INSERT INTO `nhatky` VALUES('75', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 12:42:46');
INSERT INTO `nhatky` VALUES('76', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 12:43:40');
INSERT INTO `nhatky` VALUES('77', '3', 'Cập nhật hồ sơ', 'Khách hàng Khách Hàng Thân Thiết cập nhật thông tin cá nhân', '::1', '2026-11-18 12:44:16');
INSERT INTO `nhatky` VALUES('78', '5', 'Đăng nhập Google API', 'Khách hàng Hoang Uy (hoanguyzz13052005@gmail.com) đăng nhập qua Google OAuth 2.0', '::1', '2026-11-18 12:46:15');
INSERT INTO `nhatky` VALUES('79', '1', 'Đăng nhập hệ thống', 'Quản trị viên Quản Trị Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 12:51:26');
INSERT INTO `nhatky` VALUES('80', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 12:56:43');
INSERT INTO `nhatky` VALUES('81', '2', 'Đăng nhập hệ thống', 'Nhân viên Nguyễn Văn Nhân Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 12:56:59');
INSERT INTO `nhatky` VALUES('82', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 13:01:22');
INSERT INTO `nhatky` VALUES('83', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 13:04:13');
INSERT INTO `nhatky` VALUES('84', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 13:19:22');
INSERT INTO `nhatky` VALUES('85', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 13:23:49');
INSERT INTO `nhatky` VALUES('86', '5', 'Đăng nhập Google API', 'Khách hàng Hoang Uy (hoanguyzz13052005@gmail.com) đăng nhập qua Google OAuth 2.0', '::1', '2026-11-18 13:32:49');
INSERT INTO `nhatky` VALUES('87', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 13:33:56');
INSERT INTO `nhatky` VALUES('88', '3', 'Đặt hàng', 'Đơn hàng #11 thành công (VNPAY) - Tổng tiền: 140,000 đ', '::1', '2026-11-18 13:34:14');
INSERT INTO `nhatky` VALUES('89', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 13:56:22');
INSERT INTO `nhatky` VALUES('90', '5', 'Đăng nhập Google API', 'Khách hàng Hoang Uy (hoanguyzz13052005@gmail.com) đăng nhập qua Google OAuth 2.0', '::1', '2026-11-18 13:58:08');
INSERT INTO `nhatky` VALUES('91', '5', 'Đăng nhập Google API', 'Khách hàng Hoang Uy (hoanguyzz13052005@gmail.com) đăng nhập qua Google OAuth 2.0', '::1', '2026-11-18 14:04:05');
INSERT INTO `nhatky` VALUES('92', '5', 'Hồ sơ trả góp', 'Tạo hồ sơ trả góp #3 cho đơn hàng DH12 (3 tháng)', '::1', '2026-11-18 14:05:45');
INSERT INTO `nhatky` VALUES('93', '5', 'Đặt hàng', 'Đơn hàng #12 thành công (TRAGOP) - Tổng tiền: 39,500,000 đ', '::1', '2026-11-18 14:05:50');
INSERT INTO `nhatky` VALUES('94', '5', 'Thanh toán trả góp VNPAY Sandbox', 'Thanh toán thành công kỳ trả góp #13 qua cổng VNPAY Sandbox', '::1', '2026-11-18 14:17:28');
INSERT INTO `nhatky` VALUES('95', '1', 'Đăng nhập hệ thống', 'Quản trị viên Quản Trị Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 14:17:50');
INSERT INTO `nhatky` VALUES('96', '2', 'Đăng nhập hệ thống', 'Nhân viên Nguyễn Văn Nhân Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 14:18:43');
INSERT INTO `nhatky` VALUES('97', '5', 'Đăng nhập Google API', 'Khách hàng Hoang Uy (hoanguyzz13052005@gmail.com) đăng nhập qua Google OAuth 2.0', '::1', '2026-11-18 14:38:12');
INSERT INTO `nhatky` VALUES('98', '5', 'Thanh toán trả góp VNPAY Sandbox', 'Thanh toán thành công kỳ trả góp #14 qua cổng VNPAY Sandbox', '::1', '2026-11-18 14:53:02');
INSERT INTO `nhatky` VALUES('99', '5', 'Đăng nhập Google API', 'Khách hàng Hoang Uy (hoanguyzz13052005@gmail.com) đăng nhập qua Google OAuth 2.0', '::1', '2026-11-18 14:53:55');
INSERT INTO `nhatky` VALUES('100', '1', 'Đăng nhập hệ thống', 'Quản trị viên Quản Trị Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 14:56:10');
INSERT INTO `nhatky` VALUES('101', '1', 'Thêm nhân sự', 'Admin thêm nhân viên mới: Trần QUang Toàn (toanngu@gmail.com)', '::1', '2026-11-18 14:57:50');
INSERT INTO `nhatky` VALUES('102', '10', 'Đăng nhập hệ thống', 'Nhân viên Trần QUang Toàn đăng nhập qua cổng thống nhất', '::1', '2026-11-18 14:58:21');
INSERT INTO `nhatky` VALUES('103', '10', 'Đóng tiền trả góp', 'Xác nhận khách đã đóng tiền kỳ #15 hồ sơ #3', '::1', '2026-11-18 14:59:43');
INSERT INTO `nhatky` VALUES('104', '10', 'Nhắc nợ trả góp', 'Gửi cảnh báo nhắc nợ lần 1 cho khách hàng Hoang Uy', '::1', '2026-11-18 15:00:10');
INSERT INTO `nhatky` VALUES('105', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 15:33:07');
INSERT INTO `nhatky` VALUES('106', '3', 'Đăng nhập tài khoản', 'Khách hàng Khách Hàng Thân Thiết đăng nhập', '::1', '2026-11-18 15:57:47');
INSERT INTO `nhatky` VALUES('107', '3', 'Hồ sơ trả góp', 'Tạo hồ sơ trả góp #4 cho đơn hàng DH13 (18 tháng)', '::1', '2026-11-18 16:05:29');
INSERT INTO `nhatky` VALUES('108', '3', 'Đặt hàng', 'Đơn hàng #13 thành công (TRAGOP) - Tổng tiền: 29,950,000 đ', '::1', '2026-11-18 16:05:35');
INSERT INTO `nhatky` VALUES('109', '1', 'Kiểm thử tự động', 'Ghi log kiểm thử hệ thống định kỳ', '127.0.0.1', '2026-11-18 16:19:37');
INSERT INTO `nhatky` VALUES('110', '1', 'Kiểm thử tự động', 'Ghi log kiểm thử hệ thống định kỳ', '127.0.0.1', '2026-11-18 16:20:35');
INSERT INTO `nhatky` VALUES('111', '1', 'Kiểm thử tự động', 'Ghi log kiểm thử hệ thống định kỳ', '127.0.0.1', '2026-11-18 16:22:42');
INSERT INTO `nhatky` VALUES('112', '1', 'Kiểm thử tự động', 'Ghi log kiểm thử hệ thống định kỳ', '127.0.0.1', '2026-11-18 16:24:32');
INSERT INTO `nhatky` VALUES('113', '1', 'Kiểm thử tự động', 'Ghi log kiểm thử hệ thống định kỳ', '127.0.0.1', '2026-11-18 16:26:51');
INSERT INTO `nhatky` VALUES('114', '11', 'Đăng nhập Google API', 'Khách hàng Ver Nguyen (hoanguy27072005@gmail.com) đăng nhập qua Google OAuth 2.0', '::1', '2026-11-18 19:13:45');
INSERT INTO `nhatky` VALUES('115', '11', 'Đặt hàng', 'Đơn hàng #14 thành công (COD) - Tổng tiền: 11,200,000 đ', '::1', '2026-11-18 19:14:09');
INSERT INTO `nhatky` VALUES('116', '11', 'Khách nhận hàng', 'Khách hàng xác nhận đã nhận kiện hàng nguyên vẹn đơn hàng #DH14', '::1', '2026-11-18 19:15:02');
INSERT INTO `nhatky` VALUES('117', '11', 'Hồ sơ trả góp', 'Tạo hồ sơ trả góp #5 cho đơn hàng DH15 (3 tháng)', '::1', '2026-11-18 19:20:48');
INSERT INTO `nhatky` VALUES('118', '11', 'Đặt hàng', 'Đơn hàng #15 thành công (TRAGOP) - Tổng tiền: 26,500,000 đ', '::1', '2026-11-18 19:20:54');
INSERT INTO `nhatky` VALUES('119', '11', 'Khách thanh toán trả góp VietQR', 'Khách hàng xác nhận thanh toán VietQR kỳ #34', '::1', '2026-11-18 19:38:25');
INSERT INTO `nhatky` VALUES('120', '1', 'Đăng nhập hệ thống', 'Quản trị viên Quản Trị Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 19:39:02');
INSERT INTO `nhatky` VALUES('121', '10', 'Đăng nhập hệ thống', 'Nhân viên Trần QUang Toàn đăng nhập qua cổng thống nhất', '::1', '2026-11-18 19:40:14');
INSERT INTO `nhatky` VALUES('122', '10', 'Nhắc nợ trả góp', 'Gửi cảnh báo nhắc nợ lần 1 cho khách hàng Ver Nguyen', '::1', '2026-11-18 19:41:08');
INSERT INTO `nhatky` VALUES('123', '10', 'Cập nhật đơn hàng', 'Cập nhật trạng thái đơn hàng DH15 thành mã 0', '::1', '2026-11-18 19:45:57');
INSERT INTO `nhatky` VALUES('124', '10', 'Cập nhật đơn hàng', 'Cập nhật trạng thái đơn hàng DH15 thành mã 0', '::1', '2026-11-18 19:46:01');
INSERT INTO `nhatky` VALUES('125', '10', 'Duyệt trả góp', 'Phê duyệt hồ sơ trả góp #5 cho khách hàng Ver Nguyen', '::1', '2026-11-18 19:50:02');
INSERT INTO `nhatky` VALUES('126', '10', 'Đăng nhập hệ thống', 'Nhân viên Trần QUang Toàn đăng nhập qua cổng thống nhất', '::1', '2026-11-18 19:56:22');
INSERT INTO `nhatky` VALUES('127', '10', 'Cập nhật đơn hàng', 'Cập nhật trạng thái đơn hàng DH15 thành mã 1', '::1', '2026-11-18 19:56:59');
INSERT INTO `nhatky` VALUES('128', '12', 'Đăng ký tài khoản', 'Khách hàng quan hiếu quân (quanhieuquan@gmail.com) đăng ký thành công', '::1', '2026-11-18 19:59:48');
INSERT INTO `nhatky` VALUES('129', '12', 'Hồ sơ trả góp', 'Tạo hồ sơ trả góp #6 cho đơn hàng DH16 (3 tháng)', '::1', '2026-11-18 20:02:46');
INSERT INTO `nhatky` VALUES('130', '12', 'Đặt hàng', 'Đơn hàng #16 thành công (TRAGOP) - Tổng tiền: 26,500,000 đ', '::1', '2026-11-18 20:02:52');
INSERT INTO `nhatky` VALUES('131', '10', 'Đăng nhập hệ thống', 'Nhân viên Trần QUang Toàn đăng nhập qua cổng thống nhất', '::1', '2026-11-18 20:03:13');
INSERT INTO `nhatky` VALUES('132', '2', 'Đăng nhập hệ thống', 'Nhân viên Nguyễn Văn Nhân Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 20:03:55');
INSERT INTO `nhatky` VALUES('133', '1', 'Đăng nhập hệ thống', 'Quản trị viên Quản Trị Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 20:44:47');
INSERT INTO `nhatky` VALUES('134', '1', 'Cập nhật thiết bị', 'Cập nhật sản phẩm: Cisco ISR 4331 Integrated Services Router (ISR4331/K9)', '::1', '2026-11-18 20:45:29');
INSERT INTO `nhatky` VALUES('135', '1', 'Cập nhật thiết bị', 'Cập nhật sản phẩm: UniFi NeXt-Gen Gateway Enterprise (UXG-Enterprise)', '::1', '2026-11-18 20:46:21');
INSERT INTO `nhatky` VALUES('136', '1', 'Cập nhật thiết bị', 'Cập nhật sản phẩm: MikroTik CCR2116-12G-4S+ 16-Core Cloud Core Router', '::1', '2026-11-18 20:48:38');
INSERT INTO `nhatky` VALUES('137', '1', 'Đăng nhập hệ thống', 'Quản trị viên Quản Trị Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 20:57:05');
INSERT INTO `nhatky` VALUES('139', '1', 'Đăng nhập hệ thống', 'Quản trị viên Quản Trị Viên đăng nhập qua cổng thống nhất', '::1', '2026-11-18 21:43:57');

DROP TABLE IF EXISTS `thuonghieu`;
CREATE TABLE `thuonghieu` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tenthuonghieu` varchar(100) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `mota` text DEFAULT NULL,
  `trangthai` tinyint(4) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `thuonghieu` VALUES('1', 'Ubiquiti Networks', 'ubiquiti.png', 'Thương hiệu thiết bị mạng UniFi cao cấp hàng đầu thế giới từ Hoa Kỳ', '1');
INSERT INTO `thuonghieu` VALUES('2', 'Cisco Systems', 'cisco.png', 'Tập đoàn hạ tầng mạng, chuyển mạch và bảo mật doanh nghiệp hàng đầu thế giới', '1');
INSERT INTO `thuonghieu` VALUES('3', 'MikroTik', 'mikrotik.png', 'Nhà sản xuất router, switch và giải pháp mạng hiệu năng cao từ Latvia', '1');
INSERT INTO `thuonghieu` VALUES('4', 'Aruba Networks (HPE)', 'aruba.png', 'Giải pháp WiFi doanh nghiệp và chuyển mạch bảo mật của Hewlett Packard Enterprise', '1');
INSERT INTO `thuonghieu` VALUES('5', 'Ruijie Networks', 'ruijie.png', 'Giải pháp mạng đám mây thông minh và cấp nguồn Reyee', '1');

DROP TABLE IF EXISTS `tragop`;
CREATE TABLE `tragop` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `donhang_id` int(11) NOT NULL,
  `khachhang_id` int(11) NOT NULL,
  `cccd` varchar(20) NOT NULL,
  `hoten` varchar(255) NOT NULL,
  `ngaysinh` date DEFAULT NULL,
  `anh_cccd_truoc` varchar(255) DEFAULT NULL,
  `anh_cccd_sau` varchar(255) DEFAULT NULL,
  `nghenghiep` varchar(255) DEFAULT NULL,
  `thunhap` varchar(100) DEFAULT NULL,
  `sodt_nguoithan` varchar(20) DEFAULT NULL,
  `tongtien` decimal(12,2) NOT NULL,
  `sothang` int(11) NOT NULL,
  `tiengop_hangthang` decimal(12,2) NOT NULL,
  `ngaybatdau` date NOT NULL,
  `trangthai` tinyint(4) DEFAULT 0,
  `so_lan_nhac` int(11) DEFAULT 0,
  `ngaytao` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tragop` VALUES('1', '4', '6', '079201001234', 'NGUYEN VAN A', '2000-01-15', 'default_cccd.png', 'default_cccd.png', 'Ky su vien thong', '10 - 20 trieu', '0987654321', '14900000.00', '6', '2483334.00', '2026-11-17', '0', '0', '2026-11-17 08:09:01');
INSERT INTO `tragop` VALUES('2', '5', '6', '079201001234', 'NGUYEN VAN A', '2000-01-15', 'default_cccd.png', 'default_cccd.png', 'Ky su vien thong', '10 - 20 trieu', '0987654321', '14900000.00', '6', '2483334.00', '2026-11-17', '0', '0', '2026-11-17 08:09:35');
INSERT INTO `tragop` VALUES('3', '12', '5', '080182912112', 'Hoang Uy', '2005-05-13', 'cccd_front_12_1794985545.jpg', 'cccd_back_12_1794985545.jpg', 'sinh viên', 'Dưới 10 triệu', '0949353863', '39500000.00', '3', '13166667.00', '2026-11-18', '2', '1', '2026-11-18 14:05:45');
INSERT INTO `tragop` VALUES('4', '13', '3', '080182912113', 'Khách Hàng Thân Thiết', '2000-05-01', 'cccd_front_13_1794992729.jpg', 'cccd_back_13_1794992729.jpg', 'kyw su', 'Dưới 10 triệu', '0909090909', '29950000.00', '18', '1663889.00', '2026-11-18', '0', '0', '2026-11-18 16:05:29');
INSERT INTO `tragop` VALUES('5', '15', '11', '787867575656', 'Ver Nguyen', '2001-06-10', 'cccd_front_15_1795004448.jpg', 'cccd_back_15_1795004448.jpg', 'sinh viêb', 'Dưới 10 triệu', '0909090910', '26500000.00', '3', '8833334.00', '2026-11-18', '1', '1', '2026-11-18 19:20:48');
INSERT INTO `tragop` VALUES('6', '16', '12', '787867575652', 'quan hiếu quân', '1975-06-10', 'cccd_front_16_1795006966.jpg', 'cccd_back_16_1795006966.jpg', 'diễn viên', '10 - 20 triệu', '0909090911', '26500000.00', '3', '8833334.00', '2026-11-18', '0', '0', '2026-11-18 20:02:46');

DROP TABLE IF EXISTS `tragop_ky`;
CREATE TABLE `tragop_ky` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tragop_id` int(11) NOT NULL,
  `ky_thu` int(11) NOT NULL,
  `sotien` decimal(12,2) NOT NULL,
  `ngay_denhan` date NOT NULL,
  `ngay_thanhtoan` datetime DEFAULT NULL,
  `trangthai` tinyint(4) DEFAULT 0,
  `phiphat` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tragop_ky` VALUES('1', '1', '1', '2483334.00', '2026-12-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('2', '1', '2', '2483334.00', '2027-01-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('3', '1', '3', '2483334.00', '2027-02-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('4', '1', '4', '2483334.00', '2027-03-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('5', '1', '5', '2483334.00', '2027-04-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('6', '1', '6', '2483334.00', '2027-05-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('7', '2', '1', '2483334.00', '2026-12-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('8', '2', '2', '2483334.00', '2027-01-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('9', '2', '3', '2483334.00', '2027-02-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('10', '2', '4', '2483334.00', '2027-03-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('11', '2', '5', '2483334.00', '2027-04-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('12', '2', '6', '2483334.00', '2027-05-17', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('13', '3', '1', '13166667.00', '2026-12-18', '2026-11-18 14:17:28', '1', '0.00');
INSERT INTO `tragop_ky` VALUES('14', '3', '2', '13166667.00', '2027-01-18', '2026-11-18 14:53:02', '1', '0.00');
INSERT INTO `tragop_ky` VALUES('15', '3', '3', '13166667.00', '2027-02-18', '2026-11-18 14:59:43', '1', '0.00');
INSERT INTO `tragop_ky` VALUES('16', '4', '1', '1663889.00', '2026-12-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('17', '4', '2', '1663889.00', '2027-01-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('18', '4', '3', '1663889.00', '2027-02-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('19', '4', '4', '1663889.00', '2027-03-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('20', '4', '5', '1663889.00', '2027-04-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('21', '4', '6', '1663889.00', '2027-05-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('22', '4', '7', '1663889.00', '2027-06-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('23', '4', '8', '1663889.00', '2027-07-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('24', '4', '9', '1663889.00', '2027-08-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('25', '4', '10', '1663889.00', '2027-09-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('26', '4', '11', '1663889.00', '2027-10-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('27', '4', '12', '1663889.00', '2027-11-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('28', '4', '13', '1663889.00', '2027-12-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('29', '4', '14', '1663889.00', '2028-01-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('30', '4', '15', '1663889.00', '2028-02-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('31', '4', '16', '1663889.00', '2028-03-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('32', '4', '17', '1663889.00', '2028-04-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('33', '4', '18', '1663889.00', '2028-05-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('34', '5', '1', '8833334.00', '2026-12-18', '2026-11-18 19:38:19', '1', '0.00');
INSERT INTO `tragop_ky` VALUES('35', '5', '2', '8833334.00', '2027-01-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('36', '5', '3', '8833334.00', '2027-02-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('37', '6', '1', '8833334.00', '2026-12-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('38', '6', '2', '8833334.00', '2027-01-18', NULL, '0', '0.00');
INSERT INTO `tragop_ky` VALUES('39', '6', '3', '8833334.00', '2027-02-18', NULL, '0', '0.00');

DROP TABLE IF EXISTS `voucher`;
CREATE TABLE `voucher` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mavoucher` varchar(50) NOT NULL,
  `mota` varchar(255) NOT NULL,
  `loai` varchar(20) NOT NULL DEFAULT 'phantram',
  `giatri` float NOT NULL DEFAULT 0,
  `dieukien` float NOT NULL DEFAULT 0,
  `giam_toida` float NOT NULL DEFAULT 0,
  `soluong` int(11) NOT NULL DEFAULT 100,
  `dasudung` int(11) NOT NULL DEFAULT 0,
  `ngaybatdau` date DEFAULT NULL,
  `ngayketthuc` date DEFAULT NULL,
  `nhanvien_id` int(11) DEFAULT NULL,
  `trangthai` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mavoucher` (`mavoucher`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `voucher` VALUES('1', 'UNIFI10', 'Giảm 10% tổng đơn hàng', 'phantram', '10', '0', '2000000', '200', '0', '2026-11-18', '2027-11-18', NULL, '1');
INSERT INTO `voucher` VALUES('2', 'GIAM500K', 'Giảm trực tiếp 500.000 đ cho đơn từ 5.000.000 đ', 'tien', '500000', '5000000', '0', '200', '0', '2026-11-18', '2027-11-18', NULL, '1');
INSERT INTO `voucher` VALUES('3', 'VIP1TR', 'Giảm trực tiếp 1.000.000 đ cho đơn từ 10.000.000 đ', 'tien', '1000000', '10000000', '0', '200', '0', '2026-11-18', '2027-11-18', NULL, '1');

SET FOREIGN_KEY_CHECKS=1;
