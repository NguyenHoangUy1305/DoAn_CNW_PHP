<?php 
include("inc/top.php"); 

if(!isset($_SESSION["khachhang"])){
    header("Location: index.php?action=dangnhap");
    exit();
}

$user = $_SESSION["khachhang"];
$kh_avatar = $user["hinhanh"] ?? "";
$avatar_url = "";
if(!empty($kh_avatar)){
    $avatar_url = (strpos($kh_avatar, "http") === 0) ? $kh_avatar : "../images/users/" . $kh_avatar;
}
$is_google_account = (!empty($kh_avatar) && (strpos($kh_avatar, "google") !== false)) || (isset($user["email"]) && strpos($user["email"], "@gmail.com") !== false);
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Cửa hàng</a></li>
            <li class="breadcrumb-item"><a href="index.php?action=thongtin" class="text-decoration-none">Tài khoản</a></li>
            <li class="breadcrumb-item active" aria-current="page">Hồ sơ của tôi</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Hồ sơ & Tài khoản của tôi</h2>
            <p class="text-secondary small mb-0">Quản lý thông tin định danh cá nhân, ảnh đại diện và bảo mật tài khoản</p>
        </div>
        <a href="index.php?action=thongtin" class="btn btn-ui-outline btn-sm d-inline-flex align-items-center gap-2">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            Xem đơn hàng của tôi
        </a>
    </div>
</div>

<?php if(isset($_GET["msg"])){ ?>
    <?php if($_GET["msg"] == "capnhat_thanhcong"){ ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <div class="d-flex align-items-center gap-2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Cập nhật thông tin hồ sơ cá nhân thành công!</span>
            </div>
        </div>
    <?php } elseif($_GET["msg"] == "avatar_thanhcong"){ ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <div class="d-flex align-items-center gap-2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Ảnh đại diện đã được cập nhật thành công!</span>
            </div>
        </div>
    <?php } elseif($_GET["msg"] == "doimatkhau_thanhcong"){ ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <div class="d-flex align-items-center gap-2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Đổi mật khẩu thành công! Mật khẩu mới đã có hiệu lực ngay lập tức.</span>
            </div>
        </div>
    <?php } elseif($_GET["msg"] == "doiemail_thanhcong"){ ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <div class="d-flex align-items-center gap-2">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Đổi địa chỉ email thành công! Email mới đã được cập nhật vào hồ sơ định danh và gửi thông báo xác nhận.</span>
            </div>
        </div>
    <?php } ?>
<?php } ?>

<?php if(isset($_GET["err"])){ ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 border-0 shadow-sm">
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        <div class="d-flex align-items-center gap-2">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span>
                <?php 
                switch($_GET["err"]){
                    case "matkhaucu_sai":
                        echo "Mật khẩu hiện tại không chính xác. Vui lòng kiểm tra lại!";
                        break;
                    case "matkhau_xacthuc_sai":
                        echo "Mật khẩu xác thực tài khoản không chính xác! Không thể thay đổi email.";
                        break;
                    case "email_khonghople":
                        echo "Địa chỉ email mới không hợp lệ. Vui lòng nhập đúng định dạng email!";
                        break;
                    case "email_trung_cu":
                        echo "Địa chỉ email mới trùng với email hiện tại của tài khoản!";
                        break;
                    case "email_datontai":
                        echo "Địa chỉ email này đã được sử dụng bởi một tài khoản khác trong hệ thống!";
                        break;
                    case "matkhaumoi_khongkhop":
                        echo "Mật khẩu mới và xác nhận mật khẩu không trùng khớp!";
                        break;
                    case "matkhau_ngan":
                        echo "Mật khẩu mới phải có độ dài tối thiểu 6 ký tự!";
                        break;
                    case "file_khonghople":
                        echo "Định dạng file không được hỗ trợ! Vui lòng chọn ảnh JPG, PNG hoặc WEBP dung lượng dưới 3MB.";
                        break;
                    default:
                        echo "Đã xảy ra lỗi trong quá trình xử lý. Vui lòng thử lại!";
                        break;
                }
                ?>
            </span>
        </div>
    </div>
<?php } ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border rounded-4 bg-white shadow-sm p-4 text-center mb-4">
            <div class="position-relative d-inline-block mx-auto mb-3">
                <?php if(!empty($avatar_url)): ?>
                    <img id="avatarPreview" src="<?php echo htmlspecialchars($avatar_url); ?>" referrerpolicy="no-referrer" class="rounded-circle border shadow-sm" style="width: 120px; height: 120px; object-fit: cover;" onerror="this.onerror=null; this.src='../images/users/user.png';" alt="Avatar">
                <?php else: ?>
                    <div id="avatarPreviewFallback" class="brand-badge rounded-circle mx-auto" style="width: 120px; height: 120px; font-size: 2.75rem;">UI</div>
                <?php endif; ?>

                <label for="avatarFileInput" class="position-absolute bottom-0 end-0 bg-dark text-white rounded-circle p-2 shadow border border-2 border-white cursor-pointer" style="cursor: pointer;" title="Đổi ảnh đại diện">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                </label>
            </div>

            <h5 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($user["hoten"]); ?></h5>
            <p class="text-secondary small mb-2"><?php echo htmlspecialchars($user["email"]); ?></p>

            <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill">Khách hàng thành viên</span>
                <?php if($is_google_account): ?>
                    <span class="badge bg-light text-secondary border px-2 py-1 rounded-pill d-inline-flex align-items-center gap-1" title="Đăng nhập đồng bộ tài khoản Google">
                        <svg width="12" height="12" viewBox="0 0 18 18"><path fill="#4285F4" d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.616z"/><path fill="#34A853" d="M9 18c2.43 0 4.467-.806 5.956-2.184l-2.908-2.258c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z"/><path fill="#FBBC05" d="M3.964 10.707c-.18-.54-.282-1.117-.282-1.707s.102-1.167.282-1.707V4.961H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.039l3.007-2.332z"/><path fill="#EA4335" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.961L3.964 7.293C4.672 5.166 6.656 3.58 9 3.58z"/></svg>
                        Google Sync
                    </span>
                <?php endif; ?>
            </div>

            <form method="post" action="index.php" enctype="multipart/form-data" id="avatarForm">
                <input type="hidden" name="action" value="xlcapnhathinhdaidien">
                <input type="file" name="fhinhanh" id="avatarFileInput" class="d-none" accept="image/png, image/jpeg, image/webp" onchange="submitAvatarForm(this);">
                <button type="button" class="btn btn-outline-dark btn-sm rounded-pill px-3 py-1" onclick="document.getElementById('avatarFileInput').click();">
                    Tải ảnh từ máy tính
                </button>
            </form>
            <div class="text-secondary mt-2" style="font-size: 11px;">Hỗ trợ JPG, PNG, WEBP (Tối đa 3MB)</div>
        </div>

        <div class="card border rounded-4 bg-white shadow-sm p-4">
            <h6 class="fw-bold text-dark mb-3">Tóm tắt tài khoản</h6>
            <div class="d-flex justify-content-between py-2 border-bottom small">
                <span class="text-secondary">Mã khách hàng:</span>
                <span class="fw-bold text-dark font-monospace">KH<?php echo str_pad($user["id"], 6, "0", STR_PAD_LEFT); ?></span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom small">
                <span class="text-secondary">Trạng thái định danh:</span>
                <span class="text-success fw-semibold">Đã kích hoạt</span>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom small">
                <span class="text-secondary">Tổng đơn đặt hàng:</span>
                <span class="fw-bold text-dark"><?php echo $tong_donhang ?? 0; ?> đơn</span>
            </div>
            <div class="d-flex justify-content-between py-2 small">
                <span class="text-secondary">Quyền lợi:</span>
                <span class="text-primary fw-medium">Bảo hành 24 tháng & Trả góp 0%</span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border rounded-4 bg-white shadow-sm p-4 p-md-5 mb-4">
            <div class="d-flex align-items-center gap-2 mb-4 pb-2 border-bottom">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-primary"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <h5 class="fw-bold mb-0 text-dark">Thông tin cá nhân & Giao nhận</h5>
            </div>

            <form method="post" action="index.php">
                <input type="hidden" name="action" value="xlcapnhathoso">

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Họ và tên *</label>
                        <input type="text" class="form-control" name="txthoten" value="<?php echo htmlspecialchars($user["hoten"]); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-semibold text-dark mb-0">Địa chỉ Email</label>
                            <?php if(!$is_google_account): ?>
                                <a href="#" class="small text-primary text-decoration-none fw-semibold" data-bs-toggle="modal" data-bs-target="#modalDoiEmail">
                                    Đổi Email &rarr;
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="input-group">
                            <input type="email" class="form-control bg-light" name="txtemail" value="<?php echo htmlspecialchars($user["email"]); ?>" readonly>
                            <span class="input-group-text bg-light text-muted" title="Email định danh bảo mật. Bấm 'Đổi Email' nếu cần thay đổi">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Số điện thoại liên hệ *</label>
                        <input type="tel" class="form-control font-monospace" name="txtsodienthoai" value="<?php echo htmlspecialchars($user["sodienthoai"] ?? ''); ?>" placeholder="09xxxxxxxx" maxlength="10" pattern="0[0-9]{9}" title="Số điện thoại gồm đúng 10 chữ số" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Số Căn cước công dân (CCCD)</label>
                        <input type="text" class="form-control font-monospace" name="txtcccd" value="<?php echo htmlspecialchars($user["cccd"] ?? ''); ?>" placeholder="12 chữ số định danh" maxlength="12" pattern="[0-9]{12}" title="CCCD gồm đúng 12 chữ số">
                        <div class="form-text text-secondary" style="font-size: 11px;">Hỗ trợ thẩm định nhanh khi đăng ký mua thiết bị trả góp 0%</div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-dark">Địa chỉ giao hàng mặc định</label>
                    <textarea class="form-control" name="txtdiachi" rows="2" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố"><?php echo htmlspecialchars($diachi_macdinh["diachi"] ?? ''); ?></textarea>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-ui-black px-4 py-2 fw-semibold">
                        Lưu thay đổi hồ sơ
                    </button>
                </div>
            </form>
        </div>

        <div class="card border rounded-4 bg-white shadow-sm p-4 p-md-5">
            <div class="d-flex align-items-center gap-2 mb-4 pb-2 border-bottom">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-primary"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <h5 class="fw-bold mb-0 text-dark">Đổi mật khẩu tài khoản</h5>
            </div>

            <form method="post" action="index.php">
                <input type="hidden" name="action" value="xldoimatkhau">

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Mật khẩu hiện tại *</label>
                    <input type="password" class="form-control" name="txtmatkhaucu" placeholder="Nhập mật khẩu đang dùng" required autocomplete="current-password">
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Mật khẩu mới *</label>
                        <input type="password" class="form-control" name="txtmatkhaumoi" placeholder="Tối thiểu 6 ký tự" required autocomplete="new-password">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Xác nhận mật khẩu mới *</label>
                        <input type="password" class="form-control" name="txtnhaplaimatkhau" placeholder="Nhập lại mật khẩu mới" required autocomplete="new-password">
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-outline-dark px-4 py-2 fw-semibold">
                        Cập nhật mật khẩu mới
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function submitAvatarForm(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        if (file.size > 3 * 1024 * 1024) {
            alert("Kích thước file ảnh vượt quá 3MB!");
            return;
        }
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById("avatarPreview");
            if(preview) {
                preview.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
        document.getElementById("avatarForm").submit();
    }
}
</script>

<div class="modal fade" id="modalDoiEmail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post" action="index.php">
                <input type="hidden" name="action" value="xldoiemail">
                
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-primary"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Thay đổi Email tài khoản
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body py-3">
                    <div class="alert alert-info border-0 rounded-3 small mb-3">
                        Theo tiêu chuẩn an ninh tài khoản doanh nghiệp, để thay đổi email đăng nhập và nhận biên lai/bảo hành, bạn cần nhập chính xác <strong>Mật khẩu hiện tại</strong> của tài khoản.
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Email hiện tại:</label>
                        <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Địa chỉ Email mới *</label>
                        <input type="email" class="form-control" name="txtemail_moi" placeholder="name@domain.com" required autocomplete="email">
                        <div class="form-text" style="font-size: 11px;">Hệ thống sẽ gửi email cảnh báo an ninh về cả email cũ và email mới để xác nhận.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-danger">Xác thực Mật khẩu hiện tại *</label>
                        <input type="password" class="form-control" name="txtmatkhau_xacthuc" placeholder="Nhập mật khẩu đang dùng" required autocomplete="current-password">
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-ui-black rounded-pill px-4">Xác nhận đổi Email</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
include("inc/bottom.php"); 
?>