<?php 
include("../inc/top.php"); 
?>

<div class="row">
    <div class="col-12 col-md-6 mx-auto">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom py-3">          
                <h5 class="fw-bold mb-0 text-primary">Đổi mật khẩu</h5> 
            </div>
            <div class="card-body p-4">
                <form method="post" action="index.php">
                    <input type="hidden" name="action" value="doimatkhau">
                    <div class="mb-3">  
                        <label class="form-label small fw-semibold">Email tài khoản</label> 
                        <input class="form-control" type="text" name="txtemail" value="<?php echo $_SESSION["nguoidung"]["email"]; ?>" readonly>
                    </div>
                    <div class="mb-4">  
                        <label class="form-label small fw-semibold">Mật khẩu mới</label>      
                        <input class="form-control" type="password" name="txtmatkhaumoi" placeholder="Nhập mật khẩu mới" required>
                    </div>            
                    <div class="d-flex gap-2">
                        <input class="btn btn-primary" type="submit" value="Cập nhật mật khẩu">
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
