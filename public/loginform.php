<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Đăng nhập hệ thống - UI Store</title>
    <style>
        :root {
            --ui-blue: #006fff;
            --ui-blue-hover: #0056cc;
            --ui-dark: #0f172a;
            --ui-gray-bg: #f8fafc;
            --ui-border: #e2e8f0;
            --ui-font: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        body {
            font-family: var(--ui-font);
            background-color: var(--ui-gray-bg);
            color: var(--ui-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            letter-spacing: -0.012em;
            -webkit-font-smoothing: antialiased;
        }
        .auth-topbar {
            padding: 1.25rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .auth-card {
            background: #ffffff;
            border: 1px solid var(--ui-border);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            padding: 2.5rem;
            width: 100%;
            max-width: 480px;
        }
        .brand-badge {
            background: var(--ui-dark);
            color: #ffffff;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: -0.04em;
        }
        .btn-ui-black {
            background: var(--ui-dark);
            color: #ffffff;
            border-radius: 8px;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-ui-black:hover {
            background: #1e293b;
            color: #ffffff;
        }
        .form-control {
            border-color: var(--ui-border);
            border-radius: 8px;
            padding: 0.65rem 0.9rem;
            font-size: 0.95rem;
        }
        .form-control:focus {
            border-color: var(--ui-blue);
            box-shadow: 0 0 0 3px rgba(0, 111, 255, 0.12);
        }
    </style>
</head>
<body>
    <header class="auth-topbar">
        <a href="index.php" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2 border-0 bg-white shadow-sm px-3 py-2 fw-medium text-dark text-decoration-none rounded-pill">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Quay lại cửa hàng
        </a>
        <div class="d-flex align-items-center gap-2 text-secondary small">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <span>Bảo mật chuẩn TLS 1.3</span>
        </div>
    </header>

    <main class="flex-grow-1 d-flex align-items-center justify-content-center p-3">
        <div class="auth-card">
            <div class="text-center mb-4">
                <div class="brand-badge mx-auto mb-3">UI</div>
                <h4 class="fw-bold mb-1">Đăng Nhập Hệ Thống</h4>
                <p class="text-secondary small mb-0">Cổng xác thực thống nhất cho Khách hàng & Cán bộ quản trị</p>
            </div>

            <?php if(isset($_SESSION["login_notice"])){ ?>
                <div class="alert alert-info py-2 small mb-3 border-0 bg-primary-subtle text-primary fw-medium">
                    <?php echo $_SESSION["login_notice"]; unset($_SESSION["login_notice"]); ?>
                </div>
            <?php } ?>

            <?php if(isset($tb)){ ?>
                <div class="alert alert-danger py-2 small mb-3"><?php echo $tb; ?></div>
            <?php } ?>

            <?php 
            $email_prefill = $_GET['email'] ?? $_POST['txttaikhoan'] ?? 'khachhang@ui.com';
            $has_registered_email = !empty($_GET['email']);
            ?>
            <form method="post" action="index.php">
                <input type="hidden" name="action" value="xldangnhap_taikhoan">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email hoặc Số điện thoại *</label>
                    <input class="form-control" type="text" name="txttaikhoan" placeholder="name@domain.com hoặc 09xxxxxxxx" value="<?php echo htmlspecialchars($email_prefill); ?>" required autocomplete="username">
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Mật khẩu *</label>
                    <input class="form-control" type="password" name="txtmatkhau" placeholder="Nhập mật khẩu" value="<?php echo $has_registered_email ? '' : '123456'; ?>" required autocomplete="current-password" <?php echo $has_registered_email ? 'autofocus' : ''; ?>>
                </div>

                <button class="btn btn-ui-black w-100 py-2 fw-semibold mb-3" type="submit">
                    Đăng nhập hệ thống
                </button>
            </form>

            <div class="p-3 bg-light rounded-3 border small text-muted mb-4">
                <div class="fw-bold text-dark mb-1">Tài khoản trải nghiệm theo vai trò:</div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span>Quản trị viên:</span>
                    <code class="text-dark">admin@ui.com</code>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span>Nhân viên tín dụng / kho:</span>
                    <code class="text-dark">nhanvien@ui.com</code>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span>Khách hàng bán lẻ:</span>
                    <code class="text-dark">khachhang@ui.com</code>
                </div>
                <div class="text-end text-secondary mt-1" style="font-size: 11px;">Mật khẩu chung: <code>123456</code></div>
            </div>

            <div class="position-relative text-center my-4">
                <hr>
                <span class="position-absolute top-50 start-50 translate-middle bg-white px-2 small text-muted">HOẶC TIẾP TỤC VỚI</span>
            </div>

            <a href="index.php?action=dangnhap_google" class="btn btn-white w-100 py-2 d-flex align-items-center justify-content-center gap-2 fw-medium mb-3 shadow-sm text-dark border" style="background: #ffffff; border-color: #dadce0; font-size: 0.95rem;">
                <svg width="18" height="18" viewBox="0 0 18 18">
                    <path fill="#4285F4" d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.616z"/>
                    <path fill="#34A853" d="M9 18c2.43 0 4.467-.806 5.956-2.184l-2.908-2.258c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z"/>
                    <path fill="#FBBC05" d="M3.964 10.707c-.18-.54-.282-1.117-.282-1.707s.102-1.167.282-1.707V4.961H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.039l3.007-2.332z"/>
                    <path fill="#EA4335" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.961L3.964 7.293C4.672 5.166 6.656 3.58 9 3.58z"/>
                </svg>
                <span>Tiếp tục với Google</span>
            </a>

            <div class="text-center mt-4 pt-3 border-top small text-secondary">
                Chưa có tài khoản UI Store? <a href="index.php?action=dangky" class="text-primary fw-semibold text-decoration-none">Đăng ký tài khoản ngay</a>
            </div>
        </div>
    </main>

    <footer class="py-3 text-center text-secondary small">
        <p class="m-0">&copy; 2026 UI Store - Enterprise Networking & Security Solutions</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>