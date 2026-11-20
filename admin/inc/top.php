<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Quản trị hệ thống - UI Store</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<link href="../inc/css/app.css?v=<?php echo time(); ?>" rel="stylesheet">
	<link href="../inc/css/unifi-admin.css?v=<?php echo time(); ?>" rel="stylesheet">
	<script src="../inc/js/app.js?v=<?php echo time(); ?>"></script>
</head>
<body>
	<div class="wrapper">
		<nav id="sidebar" class="sidebar js-sidebar">
			<div class="sidebar-content js-simplebar">
				<a class="sidebar-brand d-flex align-items-center gap-2" href="../ktnguoidung/index.php">
					<span class="brand-badge">UI</span>
					<div class="d-flex flex-column text-start">
						<span class="text-white fw-bold fs-5 lh-1" style="letter-spacing:-0.03em;">UI STORE</span>
						<span class="text-secondary small" style="font-size:0.68rem; letter-spacing:0.04em; text-transform:uppercase;">Console</span>
					</div>
					<span class="badge bg-primary-subtle text-primary ms-auto d-none d-xl-inline-block" style="font-size: 0.65rem;">
						<?php echo (isset($_SESSION["nguoidung"]) && $_SESSION["nguoidung"]["loai"] == 1) ? 'ADMIN' : 'STAFF'; ?>
					</span>
				</a>
				<ul class="sidebar-nav">
					<li class="sidebar-header">
						BẢNG ĐIỀU KHIỂN & NHÂN SỰ
					</li>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"ktnguoidung") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../ktnguoidung/index.php">
							<i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Tổng quan & Cá nhân</span>
						</a>
					</li>
					<?php if(isset($_SESSION["nguoidung"]) && $_SESSION["nguoidung"]["loai"] == 1){ ?>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qlnhanvien") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlnhanvien/index.php">
							<i class="align-middle" data-feather="users"></i> <span class="align-middle">Quản lý nhân viên</span>
						</a>
					</li>
					<?php } ?>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qlkhachhang") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlkhachhang/index.php">
							<i class="align-middle" data-feather="user-check"></i> <span class="align-middle">Quản lý khách hàng</span>
						</a>
					</li>
					<li class="sidebar-header">
						BÁN HÀNG & ĐƠN HÀNG
					</li>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qldonhang") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qldonhang/index.php">
							<i class="align-middle" data-feather="shopping-bag"></i> <span class="align-middle">Quản lý đơn hàng</span>
						</a>
					</li>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qltragop") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qltragop/index.php">
							<i class="align-middle" data-feather="credit-card"></i> <span class="align-middle">Quản lý trả góp</span>
						</a>
					</li>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qlvoucher") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlvoucher/index.php">
							<i class="align-middle" data-feather="tag"></i> <span class="align-middle"><?php echo (isset($_SESSION["nguoidung"]) && $_SESSION["nguoidung"]["loai"] == 1) ? "Quản lý voucher toàn sàn" : "Voucher cá nhân phụ trách"; ?></span>
						</a>
					</li>
					<li class="sidebar-header">
						KHO HÀNG & THIẾT BỊ
					</li>
					<?php if(isset($_SESSION["nguoidung"]) && $_SESSION["nguoidung"]["loai"] == 1){ ?>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qlthuonghieu") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlthuonghieu/index.php">
							<i class="align-middle" data-feather="award"></i> <span class="align-middle">Quản lý thương hiệu</span>
						</a>
					</li>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qldanhmuc") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qldanhmuc/index.php">
							<i class="align-middle" data-feather="grid"></i> <span class="align-middle">Quản lý danh mục</span>
						</a>
					</li>
					<?php } ?>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qlmathang") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlmathang/index.php">
							<i class="align-middle" data-feather="package"></i> <span class="align-middle">Quản lý hàng hóa</span>
						</a>
					</li>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qlbaohanh") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlbaohanh/index.php">
							<i class="align-middle" data-feather="shield"></i> <span class="align-middle">Quản lý bảo hành</span>
						</a>
					</li>
					<li class="sidebar-header">
						NỘI DUNG & TƯƠNG TÁC
					</li>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qldanhgia") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qldanhgia/index.php">
							<i class="align-middle" data-feather="message-square"></i> <span class="align-middle">Kiểm duyệt đánh giá</span>
						</a>
					</li>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qlbaiviet") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlbaiviet/index.php">
							<i class="align-middle" data-feather="file-text"></i> <span class="align-middle">Quản lý bài viết</span>
						</a>
					</li>
					<?php if(isset($_SESSION["nguoidung"]) && $_SESSION["nguoidung"]["loai"] == 1){ ?>
					<li class="sidebar-header">
						HỆ THỐNG & DỮ LIỆU
					</li>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qlnhatky") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlnhatky/index.php">
							<i class="align-middle" data-feather="activity"></i> <span class="align-middle">Nhật ký hệ thống</span>
						</a>
					</li>
					<li class="sidebar-item <?php if(strpos($_SERVER['REQUEST_URI'],"qlbackup") != false) echo "active"; ?>">
						<a class="sidebar-link" href="../qlbackup/index.php">
							<i class="align-middle" data-feather="database"></i> <span class="align-middle">Sao lưu & Phục hồi</span>
						</a>
					</li>
					<?php } ?>
					<li class="sidebar-header">
						LIÊN KẾT
					</li>
					<li class="sidebar-item">
						<a class="sidebar-link" href="../../public/index.php" target="_blank">
							<i class="align-middle" data-feather="external-link"></i> <span class="align-middle">Xem trang bán hàng</span>
						</a>
					</li>
				</ul>
			</div>
		</nav>
		<div class="main">
			<nav class="navbar navbar-expand navbar-light navbar-bg">
				<a class="sidebar-toggle js-sidebar-toggle">
					<i class="hamburger align-self-center"></i>
				</a>
				<div class="navbar-collapse collapse">
					<div class="ms-auto d-flex align-items-center">
						<a href="../../public/index.php" target="_blank" class="btn btn-sm btn-light border rounded-pill px-3 d-none d-md-inline-flex align-items-center gap-2 text-secondary me-3">
							<i data-feather="external-link" style="width: 14px; height: 14px;"></i>
							<span>Xem Storefront</span>
						</a>
						<ul class="navbar-nav navbar-align">
							<li class="nav-item dropdown">
								<a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
									<?php 
									$anh_hientai = (!empty($_SESSION["nguoidung"]["hinhanh"]) && file_exists("../../images/users/" . $_SESSION["nguoidung"]["hinhanh"])) 
										? "../../images/users/" . $_SESSION["nguoidung"]["hinhanh"] 
										: "../../images/users/admin.png";
									?>
									<img src="<?php echo $anh_hientai; ?>" class="rounded-circle border shadow-sm" alt="Avatar" style="width: 34px; height: 34px; object-fit: cover;">
									<div class="d-flex flex-column text-start d-none d-sm-inline-block me-1">
										<span class="text-dark fw-bold lh-sm" style="font-size: 0.88rem;"><?php echo $_SESSION["nguoidung"]["hoten"] ?? "Quản trị viên"; ?></span>
										<span class="text-secondary small lh-1" style="font-size: 0.72rem;">
											<?php echo ($_SESSION["nguoidung"]["loai"] == 1) ? 'Administrator' : ($_SESSION["nguoidung"]["chucvu"] ?? 'Nhân viên'); ?>
										</span>
									</div>
								</a>
								<div class="dropdown-menu dropdown-menu-end">
									<a class="dropdown-item" href="../ktnguoidung/index.php?action=hoso">
										<i class="align-middle me-2" data-feather="user"></i> Hồ sơ cá nhân
									</a>								
									<a class="dropdown-item" href="../ktnguoidung/index.php?action=matkhau">
										<i class="align-middle me-2" data-feather="key"></i> Đổi mật khẩu
									</a>
									<div class="dropdown-divider"></div>
									<a class="dropdown-item text-danger" href="../ktnguoidung/index.php?action=dangxuat">
										<i class="align-middle me-2" data-feather="log-out"></i> Đăng xuất
									</a>
								</div>
							</li>
						</ul>
					</div>
				</div>
			</nav>
			<main class="content">
				<div class="container-fluid p-0">
<?php if(isset($_SESSION["tb_thanhcong"])){ ?>
					<div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
						<div class="d-flex align-items-center">
							<i class="align-middle me-2" data-feather="check-circle"></i>
							<div><?php echo $_SESSION["tb_thanhcong"]; ?></div>
						</div>
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
<?php unset($_SESSION["tb_thanhcong"]); } ?>
<?php if(isset($_SESSION["tb_loi"])){ ?>
					<div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
						<div class="d-flex align-items-center">
							<i class="align-middle me-2" data-feather="alert-octagon"></i>
							<div><?php echo $_SESSION["tb_loi"]; ?></div>
						</div>
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
<?php unset($_SESSION["tb_loi"]); } ?>