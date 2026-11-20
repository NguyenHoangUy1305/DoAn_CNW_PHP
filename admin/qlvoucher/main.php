<?php include("../inc/top.php"); ?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-dark fw-bold">
                <?php echo $is_admin ? "Quản trị Voucher Toàn sàn (Admin Console)" : ("Quản lý Voucher cá nhân (" . htmlspecialchars($current_user["hoten"]) . ")"); ?>
            </h1>
            <p class="text-muted small mb-0">
                <?php echo $is_admin ? "Giám sát toàn bộ ngân sách và chiến dịch khuyến mãi toàn hệ thống" : "Danh mục mã ưu đãi chăm sóc khách hàng do bạn trực tiếp quản lý và phát hành"; ?>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php?action=them" class="btn btn-primary rounded-3 px-3 d-flex align-items-center gap-2 shadow-sm">
                <i data-feather="plus-circle" style="width: 16px; height: 16px;"></i>
                <span>Tạo voucher mới</span>
            </a>
        </div>
    </div>

    <?php if(isset($_SESSION["tb_thanhcong"])){ ?>
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i data-feather="check-circle" style="width: 18px; height: 18px;"></i>
                <div><?php echo $_SESSION["tb_thanhcong"]; unset($_SESSION["tb_thanhcong"]); ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <?php if(isset($_SESSION["tb_loi"])){ ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i data-feather="alert-triangle" style="width: 18px; height: 18px;"></i>
                <div><?php echo $_SESSION["tb_loi"]; unset($_SESSION["tb_loi"]); ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-primary-subtle text-primary p-3 rounded-4 me-3">
                            <i data-feather="tag" style="width: 22px; height: 22px;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <span class="text-muted small fw-semibold text-uppercase">Tổng chiến dịch</span>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo number_format($thongke["tong_so"]); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-success-subtle text-success p-3 rounded-4 me-3">
                            <i data-feather="activity" style="width: 22px; height: 22px;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <span class="text-muted small fw-semibold text-uppercase">Đang kích hoạt</span>
                            <h3 class="fw-bold mb-0 text-success"><?php echo number_format($thongke["dang_chay"]); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-info-subtle text-info p-3 rounded-4 me-3">
                            <i data-feather="check-square" style="width: 22px; height: 22px;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <span class="text-muted small fw-semibold text-uppercase">Lượt sử dụng</span>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo number_format($thongke["tong_dasudung"]); ?> <span class="text-muted small fw-normal">/ <?php echo number_format($thongke["tong_soluong"]); ?></span></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0 bg-warning-subtle text-warning p-3 rounded-4 me-3">
                            <i data-feather="dollar-sign" style="width: 22px; height: 22px;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <span class="text-muted small fw-semibold text-uppercase">Ngân sách đã trợ giá</span>
                            <h3 class="fw-bold mb-0 text-dark"><?php echo number_format($thongke["tong_ngansach_giam"]); ?> <span class="text-muted small fw-normal">đ</span></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
        <div class="card-header bg-white border-bottom p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <ul class="nav nav-pills gap-1">
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1.5 <?php echo ($loc == 'tatca') ? 'active bg-dark text-white' : 'text-secondary'; ?>" href="index.php?loc=tatca">
                            Tất cả
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1.5 <?php echo ($loc == 'dangchay') ? 'active bg-success text-white' : 'text-secondary'; ?>" href="index.php?loc=dangchay">
                            Đang chạy
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1.5 <?php echo ($loc == 'hethan') ? 'active bg-danger text-white' : 'text-secondary'; ?>" href="index.php?loc=hethan">
                            Hết hạn / Hết lượt
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1.5 <?php echo ($loc == 'tamdung') ? 'active bg-secondary text-white' : 'text-secondary'; ?>" href="index.php?loc=tamdung">
                            Đã tạm dừng
                        </a>
                    </li>
                </ul>

                <span class="text-muted small">Hiển thị <?php echo count($ds_voucher); ?> mã ưu đãi</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3 py-3" style="width: 50px;">#</th>
                        <th>Mã Voucher</th>
                        <th>Mô tả / Chiến dịch</th>
                        <th>Hình thức giảm</th>
                        <th>Đơn tối thiểu</th>
                        <th>Tiến độ sử dụng</th>
                        <th>Thời hạn</th>
                        <th>Phạm vi tạo</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-3">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($ds_voucher)): ?>
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i data-feather="inbox" style="width: 36px; height: 36px;" class="mb-2 text-secondary"></i>
                                <div>Không có voucher nào phù hợp với bộ lọc.</div>
                            </td>
                        </tr>
                    <?php else: 
                        $today = date("Y-m-d");
                        foreach($ds_voucher as $index => $v): 
                            $is_expired = (!empty($v["ngayketthuc"]) && $today > $v["ngayketthuc"]);
                            $is_out_of_quota = ($v["soluong"] > 0 && $v["dasudung"] >= $v["soluong"]);
                            $percent_used = ($v["soluong"] > 0) ? min(100, round(($v["dasudung"] / $v["soluong"]) * 100)) : 0;
                    ?>
                        <tr>
                            <td class="ps-3 text-muted"><?php echo $index + 1; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-1.5">
                                    <span class="badge bg-dark-subtle text-dark border font-monospace px-2.5 py-1.5 fs-6 fw-bold">
                                        <?php echo htmlspecialchars($v["mavoucher"]); ?>
                                    </span>
                                    <button type="button" class="btn btn-sm btn-light border p-1 rounded-2" onclick="navigator.clipboard.writeText('<?php echo $v['mavoucher']; ?>'); alert('Đã sao chép mã: <?php echo $v['mavoucher']; ?>');" title="Sao chép mã">
                                        <i data-feather="copy" style="width: 12px; height: 12px;"></i>
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark" style="max-width: 220px; white-space: normal;">
                                    <?php echo htmlspecialchars($v["mota"]); ?>
                                </div>
                            </td>
                            <td>
                                <?php if($v["loai"] == "phantram"): ?>
                                    <div class="fw-bold text-primary">Giảm <?php echo $v["giatri"]; ?>%</div>
                                    <?php if(!empty($v["giam_toida"]) && $v["giam_toida"] > 0): ?>
                                        <span class="small text-muted">Tối đa: <?php echo number_format($v["giam_toida"]); ?> đ</span>
                                    <?php else: ?>
                                        <span class="small text-muted">Không giới hạn trần</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="fw-bold text-success">-<?php echo number_format($v["giatri"]); ?> đ</div>
                                    <span class="small text-muted">Giảm tiền mặt</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark"><?php echo number_format($v["dieukien"]); ?> đ</span>
                            </td>
                            <td>
                                <div style="min-width: 130px;">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span><?php echo $v["dasudung"]; ?> / <?php echo ($v["soluong"] > 0) ? $v["soluong"] : '∞'; ?></span>
                                        <span><?php echo $percent_used; ?>%</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar <?php echo ($percent_used >= 90) ? 'bg-danger' : (($percent_used >= 60) ? 'bg-warning' : 'bg-primary'); ?>" role="progressbar" style="width: <?php echo $percent_used; ?>%"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <div>Từ: <?php echo !empty($v["ngaybatdau"]) ? date("d/m/Y", strtotime($v["ngaybatdau"])) : 'Không giới hạn'; ?></div>
                                    <div>Đến: <?php echo !empty($v["ngayketthuc"]) ? date("d/m/Y", strtotime($v["ngayketthuc"])) : 'Không giới hạn'; ?></div>
                                    <?php if($is_expired): ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle mt-1">Đã hết hạn</span>
                                    <?php elseif($is_out_of_quota): ?>
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle mt-1">Hết lượt</span>
                                    <?php else: ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle mt-1">Còn hiệu lực</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if(empty($v["nhanvien_id"])): ?>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Toàn sàn (Admin)</span>
                                <?php else: ?>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle">
                                        NV: <?php echo htmlspecialchars($v["ten_nhanvien"] ?? 'Nhân viên'); ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?action=doitrangthai&id=<?php echo $v["id"]; ?>" class="text-decoration-none">
                                    <?php if($v["trangthai"] == 1): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Kích hoạt</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">Tạm dừng</span>
                                    <?php endif; ?>
                                </a>
                            </td>
                            <td class="text-end pe-3">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-info rounded-start" title="Gửi Email tặng khách" onclick="moModalGuiEmail(<?php echo $v['id']; ?>, '<?php echo $v['mavoucher']; ?>', '<?php echo htmlspecialchars(addslashes($v['mota'])); ?>')">
                                        <i data-feather="mail" style="width: 14px; height: 14px;"></i>
                                    </button>
                                    <a href="index.php?action=sua&id=<?php echo $v["id"]; ?>" class="btn btn-outline-secondary" title="Chỉnh sửa">
                                        <i data-feather="edit-2" style="width: 14px; height: 14px;"></i>
                                    </a>
                                    <?php if($is_admin): ?>
                                        <button type="button" class="btn btn-outline-danger rounded-end" title="Xóa voucher" onclick="xacNhanXoa(<?php echo $v['id']; ?>, 'Mã Voucher: <?php echo $v['mavoucher']; ?>', 'index.php')">
                                            <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalGuiEmail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-dark">
                    <i data-feather="send" class="text-primary me-1" style="width: 18px; height: 18px;"></i>
                    Gửi tặng Voucher qua Email
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php" method="post">
                <input type="hidden" name="action" value="guiemail">
                <input type="hidden" name="txtvoucher_id" id="guiEmail_voucherId">
                <div class="modal-body p-4">
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <div class="small text-muted">Voucher được chọn:</div>
                        <div class="fw-bold font-monospace text-primary fs-5" id="guiEmail_voucherCode"></div>
                        <div class="small text-secondary" id="guiEmail_voucherDesc"></div>
                    </div>

                    <?php if(!empty($ds_khachhang)): ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Chọn khách hàng phụ trách:</label>
                            <select class="form-select" onchange="chonKhachHangNhan(this)">
                                <option value="">-- Chọn khách hàng sẵn có --</option>
                                <?php foreach($ds_khachhang as $kh_item): ?>
                                    <option value="<?php echo htmlspecialchars($kh_item['email']); ?>" data-hoten="<?php echo htmlspecialchars($kh_item['hoten']); ?>">
                                        <?php echo htmlspecialchars($kh_item['hoten']); ?> (<?php echo htmlspecialchars($kh_item['email']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Họ tên người nhận *</label>
                        <input type="text" name="txtten_khach" id="guiEmail_tenKhach" class="form-control" placeholder="Nhập tên khách hàng..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Email nhận voucher *</label>
                        <input type="email" name="txtemail_khach" id="guiEmail_emailKhach" class="form-control" placeholder="client@example.com" required>
                    </div>

                    <div class="small text-muted">
                        Hệ thống sẽ gửi email có nhận diện thương hiệu UI Store Enterprise chứa mã voucher, giá trị ưu đãi và đường dẫn áp dụng 1-click.
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Xác nhận gửi Email</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function moModalGuiEmail(id, code, desc){
    document.getElementById('guiEmail_voucherId').value = id;
    document.getElementById('guiEmail_voucherCode').innerText = code;
    document.getElementById('guiEmail_voucherDesc').innerText = desc;
    var modal = new bootstrap.Modal(document.getElementById('modalGuiEmail'));
    modal.show();
}

function chonKhachHangNhan(select){
    var opt = select.options[select.selectedIndex];
    if(opt.value){
        document.getElementById('guiEmail_emailKhach').value = opt.value;
        document.getElementById('guiEmail_tenKhach').value = opt.getAttribute('data-hoten') || '';
    }
}
</script>

<?php include("../inc/bottom.php"); ?>
