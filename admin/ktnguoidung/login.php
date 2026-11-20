<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Đăng nhập quản trị - UI Store</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<link href="../inc/css/app.css" rel="stylesheet">
	<link href="../inc/css/unifi-admin.css" rel="stylesheet">
	<script src="../inc/js/app.js"></script>
</head>
<body style="background-color: #f8fafc;">
	<main class="d-flex w-100 min-vh-100 align-items-center py-5">
		<div class="container d-flex flex-column">
			<div class="row">
				<div class="col-sm-10 col-md-8 col-lg-5 col-xl-4 mx-auto">
					<div class="text-center mb-4">
						<div class="d-inline-flex align-items-center gap-2 mb-2">
							<span class="brand-badge" style="width: 44px; height: 44px; font-size: 1.15rem; border-radius: 10px;">UI</span>
							<span class="fs-2 fw-bold text-dark tracking-tight" style="letter-spacing: -0.03em;">STORE</span>
						</div>
						<div class="text-secondary small fw-medium">Hệ thống điều hành & Quản trị thương mại điện tử</div>
					</div>

					<div class="card border-0 shadow-sm rounded-4 bg-white">
						<div class="card-body p-4 p-md-4">
							<div class="mb-4 text-center">
								<h5 class="fw-bold text-dark mb-1">Xác thực quyền quản trị</h5>
								<p class="text-secondary small mb-0">Nhập thông tin nhân sự để truy cập hệ thống</p>
							</div>

							<?php if(isset($tb)){ ?>
								<div class="alert alert-danger py-2 small mb-3 rounded-3"><?php echo $tb; ?></div>
							<?php } ?>

							<form action="index.php" method="post">
								<div class="mb-3">
									<label class="form-label small fw-semibold text-secondary">Email công việc</label>
									<input class="form-control" type="email" name="txtemail" placeholder="admin@ui.com" required value="admin@ui.com" />
								</div>
								<div class="mb-4">
									<div class="d-flex justify-content-between align-items-center mb-1">
										<label class="form-label small fw-semibold text-secondary mb-0">Mật khẩu</label>
									</div>
									<input class="form-control" type="password" name="txtmatkhau" placeholder="Nhập mật khẩu" required value="123456" />
								</div>
								<div class="d-grid gap-2 mb-3">
									<input type="hidden" name="action" value="xldangnhap">
									<button type="submit" class="btn btn-primary py-2 rounded-pill fw-semibold shadow-sm">
										Đăng nhập hệ thống
									</button>
								</div>
							</form>

							<div class="p-3 bg-light rounded-3 border small text-muted">
								<div class="fw-bold text-dark mb-1">Tài khoản mẫu:</div>
								<div>&bull; Quản trị viên: <code>admin@ui.com</code> | <code>123456</code></div>
								<div>&bull; Nhân viên (Thâm niên): <code>nhanvien@ui.com</code> | <code>123456</code></div>
							</div>
						</div>
					</div>

					<div class="text-center mt-4 small text-muted">
						<a href="../../public/index.php" class="text-decoration-none text-secondary">
							&larr; Quay về trang bán hàng Storefront
						</a>
					</div>
				</div>
			</div>
		</div>
	</main>
</body>
</html>