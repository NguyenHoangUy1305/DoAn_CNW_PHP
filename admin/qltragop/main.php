<?php 
include("../inc/top.php"); 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Quản lý hồ sơ trả góp 0%</h3>
        <p class="text-secondary small mb-0">
            <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                Quản trị viên giám sát toàn bộ hồ sơ trả góp trong toàn hệ thống doanh nghiệp
            <?php else: ?>
                Danh mục hồ sơ trả góp của khách hàng do bạn (<strong><?php echo htmlspecialchars($_SESSION["nguoidung"]["hoten"]); ?></strong>) trực tiếp phụ trách & thẩm định
            <?php endif; ?>
        </p>
    </div>
    <div>
        <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
            <span class="badge bg-secondary-subtle text-secondary border px-3 py-2 rounded-pill small">
                <i class="align-middle me-1" data-feather="shield"></i> Chế độ giám sát toàn hệ thống
            </span>
        <?php elseif($is_senior): ?>
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill small">
                <i class="align-middle me-1" data-feather="award"></i> Thâm niên: <?php echo $seniority["chuoithamnien"]; ?> &bull; Đủ quyền thẩm định tín dụng
            </span>
        <?php else: ?>
            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 rounded-pill small">
                <i class="align-middle me-1" data-feather="lock"></i> Thâm niên: <?php echo $seniority["chuoithamnien"]; ?> &bull; Chưa đủ điều kiện (&lt; 1 năm)
            </span>
        <?php endif; ?>
    </div>
</div>

<?php if($_SESSION["nguoidung"]["loai"] == 2 && !$is_senior): ?>
    <div class="alert alert-warning border-warning shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center">
        <div class="me-3"><i data-feather="shield-off" class="text-warning" style="width: 32px; height: 32px;"></i></div>
        <div>
            <h6 class="fw-bold mb-1 text-warning-emphasis">Quyền hạn Thẩm định Tín dụng Trả góp bị giới hạn</h6>
            <p class="mb-0 small text-dark">
                Theo quy chuẩn kiểm soát rủi ro tín dụng doanh nghiệp, chức năng duyệt CCCD, thu tiền và gửi chế tài công nợ chỉ dành cho nhân sự có thâm niên từ <strong>1 năm (12 tháng)</strong> trở lên.
                Thời gian công tác hiện tại của bạn là <strong><?php echo $seniority["chuoithamnien"]; ?></strong> (Nhân viên mới). Bạn hiện ở chế độ <strong>Chỉ xem (Read-only)</strong> để học việc!
            </p>
        </div>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="small fw-bold text-muted me-2">Bộ lọc trạng thái:</span>
            <a href="index.php?trangthai=-1" class="btn btn-sm rounded-pill <?php echo ($loc_trangthai == -1) ? 'btn-dark' : 'btn-light border'; ?>">Tất cả</a>
            <a href="index.php?trangthai=0" class="btn btn-sm rounded-pill <?php echo ($loc_trangthai === 0) ? 'btn-warning text-dark' : 'btn-light border'; ?>">Chờ duyệt CCCD</a>
            <a href="index.php?trangthai=1" class="btn btn-sm rounded-pill <?php echo ($loc_trangthai === 1) ? 'btn-primary' : 'btn-light border'; ?>">Đang trả góp</a>
            <a href="index.php?trangthai=2" class="btn btn-sm rounded-pill <?php echo ($loc_trangthai === 2) ? 'btn-success' : 'btn-light border'; ?>">Đã tất toán</a>
            <a href="index.php?trangthai=4" class="btn btn-sm rounded-pill <?php echo ($loc_trangthai === 4) ? 'btn-danger' : 'btn-light border'; ?>">Nợ xấu (Blacklist)</a>
            <a href="index.php?trangthai=3" class="btn btn-sm rounded-pill <?php echo ($loc_trangthai === 3) ? 'btn-secondary' : 'btn-light border'; ?>">Từ chối</a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col" class="ps-4">Mã HS / Đơn</th>
                    <th scope="col">Khách hàng & Liên hệ</th>
                    <th scope="col">Số CCCD</th>
                    <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                        <th scope="col">Nhân viên phụ trách</th>
                    <?php endif; ?>
                    <th scope="col" class="text-center">Kỳ hạn</th>
                    <th scope="col" class="text-end">Tiền góp / tháng</th>
                    <th scope="col" class="text-end">Tổng giá trị</th>
                    <th scope="col" class="text-center">Trạng thái hồ sơ</th>
                    <th scope="col" class="text-center">Cảnh báo nhắc nợ</th>
                    <th scope="col" class="text-center pe-4" style="width: 140px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($danhsach)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i data-feather="inbox" style="width: 36px; height: 36px;" class="mb-2 d-block mx-auto text-secondary"></i>
                            Chưa có hồ sơ trả góp nào theo điều kiện lọc.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($danhsach as $hs): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-primary">#TG-<?php echo $hs["id"]; ?></div>
                                <small class="text-muted">Đơn: #DH<?php echo $hs["donhang_id"]; ?></small>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?php echo htmlspecialchars($hs["hoten"]); ?></div>
                                <small class="text-secondary"><?php echo $hs["sodienthoai"]; ?> &bull; <?php echo $hs["email"]; ?></small>
                            </td>
                            <td>
                                <span class="font-monospace fw-bold text-dark"><?php echo $hs["cccd"]; ?></span>
                            </td>
                            <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                                <td>
                                    <?php if(!empty($hs["ten_nhanvien"])): ?>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                            <i class="align-middle me-1" data-feather="user-check" style="width:12px;"></i><?php echo htmlspecialchars($hs["ten_nhanvien"]); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Chưa chỉ định</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border"><?php echo $hs["sothang"]; ?> tháng</span>
                            </td>
                            <td class="text-end fw-bold text-primary">
                                <?php echo number_format($hs["tiengop_hangthang"]); ?> đ
                            </td>
                            <td class="text-end fw-bold text-dark">
                                <?php echo number_format($hs["tongtien"]); ?> đ
                            </td>
                            <td class="text-center">
                                <?php 
                                switch($hs["trangthai"]){
                                    case 0:
                                        echo '<span class="badge bg-warning text-dark px-2 py-1">Chờ duyệt CCCD</span>';
                                        break;
                                    case 1:
                                        echo '<span class="badge bg-primary px-2 py-1">Đang trả góp</span>';
                                        break;
                                    case 2:
                                        echo '<span class="badge bg-success px-2 py-1">Đã tất toán</span>';
                                        break;
                                    case 3:
                                        echo '<span class="badge bg-secondary px-2 py-1">Bị từ chối</span>';
                                        break;
                                    case 4:
                                        echo '<span class="badge bg-danger px-2 py-1">Nợ xấu (Blacklist)</span>';
                                        break;
                                    default:
                                        echo '<span class="badge bg-light text-dark">Chưa rõ</span>';
                                        break;
                                }
                                ?>
                            </td>
                            <td class="text-center">
                                <?php if($hs["trangthai"] == 2): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Khóa nhắc nợ (Tất toán)</span>
                                <?php elseif($hs["so_lan_nhac"] == 0): ?>
                                    <span class="text-muted small">Chưa nhắc</span>
                                <?php elseif($hs["so_lan_nhac"] == 1): ?>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle">Nhắc lần 1</span>
                                <?php elseif($hs["so_lan_nhac"] == 2): ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Cảnh báo lần 2</span>
                                <?php else: ?>
                                    <span class="badge bg-danger px-2 py-1">Cấm mua (Lần 3+)</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="index.php?action=chitiet&id=<?php echo $hs["id"]; ?>" class="btn btn-outline-primary" title="Xem hồ sơ & Lịch trả góp">
                                        <i class="align-middle" data-feather="eye"></i>
                                    </a>
                                    <?php if(isset($_SESSION["nguoidung"]) && $_SESSION["nguoidung"]["loai"] == 1): ?>
                                        <button type="button" class="btn btn-outline-danger" title="Xóa hồ sơ" onclick="xacNhanXoa('<?php echo $hs["id"]; ?>', 'Hồ sơ trả góp #TG-<?php echo $hs["id"]; ?> của <?php echo htmlspecialchars(addslashes($hs["hoten"])); ?>', 'index.php')">
                                            <i class="align-middle" data-feather="trash-2"></i>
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

<?php 
include("../inc/bottom.php"); 
?>