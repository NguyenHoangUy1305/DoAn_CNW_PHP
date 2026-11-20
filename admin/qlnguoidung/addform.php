<?php 
include("../inc/top.php"); 
?>

<div class="row">
    <div class="col-12 col-md-8 mx-auto">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold mb-0 text-primary">Tạo mới tài khoản người dùng</h5>
            </div>
            <div class="card-body p-4">
                <form method="post" action="index.php">
                    <input type="hidden" name="action" value="xlthem">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email tài khoản</label>
                        <input class="form-control" type="email" name="txtemail" placeholder="name@ui.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mật khẩu ban đầu</label>
                        <input class="form-control" type="password" name="txtmatkhau" placeholder="Nhập mật khẩu" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Số điện thoại</label>
                            <input class="form-control" type="text" name="txtdienthoai" placeholder="0912345678" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Họ và tên</label>
                            <input class="form-control" type="text" name="txthoten" placeholder="Họ và tên" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Phân quyền vai trò</label>
                        <select class="form-select" name="optloaind">                
                            <option value="1">Quản trị viên (Toàn quyền)</option>
                            <option value="2" selected>Nhân viên quản lý kho</option>
                            <option value="3">Khách hàng</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <input class="btn btn-primary" type="submit" value="Tạo tài khoản">
                        <a href="index.php" class="btn btn-light border">Hủy bỏ</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
include("../inc/bottom.php"); 
?>
