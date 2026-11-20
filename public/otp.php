<?php
include("inc/top.php");
?>

<div class="row justify-content-center py-5">
    <div class="col-md-6 col-lg-5">
        <div class="p-4 p-md-5 bg-white border rounded-4 shadow-sm text-center">
            <div class="mb-3">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#006fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><circle cx="12" cy="11" r="1.5"/><path d="M12 12.5V15"/></svg>
            </div>
            <h4 class="fw-bold">Xác Thực Cấp 2 (2FA)</h4>
            <p class="text-secondary small mb-4">
                Hệ thống bảo mật Google đã gửi mã xác thực OTP 6 số đến địa chỉ Gmail: <strong><?php echo htmlspecialchars($_SESSION["temp_user"]["email"] ?? ""); ?></strong>
            </p>

            <?php if(isset($tb_otp)){ ?>
                <div class="alert alert-danger py-2 small mb-3"><?php echo $tb_otp; ?></div>
            <?php } ?>

            <?php if(isset($_SESSION["temp_otp"])){ ?>
                <div class="alert alert-info py-2 small mb-4">
                    Mã kiểm thử tự động (Sandbox/Localhost): <strong class="fs-5 text-danger font-monospace"><?php echo $_SESSION["temp_otp"]; ?></strong>
                </div>
            <?php } ?>

            <form method="post" action="index.php">
                <input type="hidden" name="action" value="xlotp">
                <div class="mb-4">
                    <label class="form-label small fw-semibold d-block text-start">Nhập mã OTP 6 chữ số:</label>
                    <input class="form-control form-control-lg text-center font-monospace fs-3 fw-bold letter-spacing-2" type="text" name="txtotp" maxlength="6" placeholder="000000" autofocus required>
                </div>
                <button class="btn btn-ui-black w-100 py-3 fw-semibold" type="submit">
                    Xác nhận đăng nhập
                </button>
            </form>

            <div class="mt-4 pt-3 border-top small text-secondary">
                Không nhận được mã? <a href="index.php?action=dangnhap" class="text-primary text-decoration-none">Thử đăng nhập lại</a>
            </div>
        </div>
    </div>
</div>

<?php
include("inc/bottom.php");
?>