<?php 
include("../inc/top.php"); 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Quản lý kho hàng & Danh mục thiết bị</h3>
        <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
            <p class="text-secondary small mb-0">Quản trị viên toàn quyền: Phân bổ Hãng &bull; Danh mục &bull; Giá vốn &bull; Giá niêm yết &bull; Thêm/Sửa/Xóa hàng</p>
        <?php else: ?>
            <p class="text-secondary small mb-0">Chế độ Nhân viên tư vấn: Tra cứu cấu hình, giá niêm yết & số lượng tồn kho để hỗ trợ khách hàng</p>
        <?php endif; ?>
    </div>
    <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
        <a href="index.php?action=them" class="btn btn-primary rounded-pill px-3">
            <i class="align-middle me-1" data-feather="plus-circle"></i> Nhập thiết bị mới
        </a>
    <?php else: ?>
        <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small">
            <i class="align-middle me-1" data-feather="eye"></i> Chế độ chỉ đọc (Read-only)
        </span>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
    <div class="card-body p-3">
        <form method="get" action="index.php" class="row g-2 align-items-center">
            <input type="hidden" name="action" value="xem">
            <div class="col-md-3">
                <select class="form-select form-select-sm" name="thuonghieu_id" onchange="this.form.danhmuc_id.value='0'; this.form.submit()">
                    <option value="0">-- Tất cả hãng sản xuất --</option>
                    <?php foreach($dsthuonghieu as $th): ?>
                        <option value="<?php echo $th["id"]; ?>" <?php if(($loc_th ?? 0) == $th["id"]) echo "selected"; ?>>
                            <?php echo $th["tenthuonghieu"]; ?> (<?php echo $th["tongsosanpham"]; ?> SP)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select form-select-sm" name="danhmuc_id" onchange="this.form.submit()">
                    <option value="0">-- Tất cả danh mục <?php if(($loc_th ?? 0) > 0) echo "thuộc hãng"; ?> --</option>
                    <?php 
                    foreach($dsdanhmuc as $d): 
                        if(($loc_th ?? 0) > 0 && ($d["thuonghieu_id"] ?? 0) != $loc_th) continue;
                    ?>
                        <option value="<?php echo $d["id"]; ?>" <?php if(($loc_dm ?? 0) == $d["id"]) echo "selected"; ?>>
                            <?php echo $d["tendanhmuc"]; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select form-select-sm" name="sapxep" onchange="this.form.submit()">
                    <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                        <option value="loinhuan_desc" <?php if(($sapxep ?? '') == 'loinhuan_desc') echo 'selected'; ?>>Lợi nhuận (%) cao nhất</option>
                        <option value="tienlai_desc" <?php if(($sapxep ?? '') == 'tienlai_desc') echo 'selected'; ?>>Tiền lãi (VNĐ) cao nhất</option>
                        <option value="loinhuan_asc" <?php if(($sapxep ?? '') == 'loinhuan_asc') echo 'selected'; ?>>Lợi nhuận (%) thấp nhất</option>
                    <?php endif; ?>
                    <option value="moinhat" <?php if(($sapxep ?? '') == 'moinhat') echo 'selected'; ?>>Mới nhập gần đây</option>
                    <option value="giaban_desc" <?php if(($sapxep ?? '') == 'giaban_desc') echo 'selected'; ?>>Giá bán cao nhất</option>
                    <option value="giaban_asc" <?php if(($sapxep ?? '') == 'giaban_asc') echo 'selected'; ?>>Giá bán thấp nhất</option>
                    <option value="tonkho_asc" <?php if(($sapxep ?? '') == 'tonkho_asc') echo 'selected'; ?>>Tồn kho ít nhất</option>
                </select>
            </div>
            <div class="col-md-3 text-end">
                <span class="badge bg-light text-dark border px-2.5 py-2 rounded-pill me-1">
                    Tổng: <?php echo count($mathang); ?> SP
                </span>
                <?php if(($loc_th ?? 0) > 0 || ($loc_dm ?? 0) > 0 || !empty($_GET["sapxep"])): ?>
                    <a href="index.php" class="btn btn-sm btn-light border rounded-pill">
                        <i class="align-middle me-1" data-feather="rotate-ccw"></i> Đặt lại
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class=1305"table-light">
                <tr>
                    <th scope="col" style="width: 70px;" class="ps-4">Hình</th>
                    <th scope="col">Tên thiết bị & Thông số</th>
                    <th scope="col">Hãng sản xuất</th>
                    <th scope="col">Danh mục</th>
                    <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                        <th scope="col" class="text-end text-danger">Giá vốn (COGS)</th>
                    <?php endif; ?>
                    <th scope="col" class="text-end text-primary">Giá bán</th>
                    <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                        <th scope="col" class="text-end text-success">
                            <?php 
                            $next_sort = (($sapxep ?? '') == 'loinhuan_desc') ? 'loinhuan_asc' : 'loinhuan_desc';
                            $icon_sort = (($sapxep ?? '') == 'loinhuan_desc') ? 'trending-up' : ((($sapxep ?? '') == 'loinhuan_asc') ? 'trending-down' : 'filter');
                            ?>
                            <a href="index.php?thuonghieu_id=<?php echo $loc_th ?? 0; ?>&danhmuc_id=<?php echo $loc_dm ?? 0; ?>&sapxep=<?php echo $next_sort; ?>" class="text-success text-decoration-none d-inline-flex align-items-center gap-1 justify-content-end" title="Bấm để đảo chiều sắp xếp lợi nhuận">
                                <span>Lợi nhuận (%)</span>
                                <i class="align-middle" data-feather="<?php echo $icon_sort; ?>" style="width: 13px; height: 13px;"></i>
                            </a>
                        </th>
                    <?php endif; ?>
                    <th scope="col" class="text-center">Tồn kho</th>
                    <th scope="col" class="text-center" style="width: 70px;">Sửa</th>
                    <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                        <th scope="col" class="text-center pe-4" style="width: 70px;">Xóa</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($mathang)): ?>
                    <tr>
                        <td colspan="<?php echo ($_SESSION["nguoidung"]["loai"] == 1) ? '10' : '8'; ?>" class="text-center py-5 text-muted">
                            <i data-feather="box" style="width: 36px; height: 36px;" class="mb-2 d-block mx-auto text-secondary"></i>
                            Chưa tìm thấy thiết bị nào phù hợp với bộ lọc.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach($mathang as $m): ?>
                    <?php 
                    $lai = $m["giaban"] - $m["giagoc"];
                    $margin = ($m["giaban"] > 0) ? round(($lai / $m["giaban"]) * 100, 1) : 0;
                    ?>
                    <tr>
                        <td class="ps-4">
                            <a href="index.php?action=chitiet&id=<?php echo $m["id"]; ?>">
                                <?php if(!empty($m["hinhanh"]) && file_exists("../../" . $m["hinhanh"])){ ?>
                                    <img src="../../<?php echo $m["hinhanh"]; ?>" width="55" class="rounded border p-1 bg-light">
                                <?php } else { ?>
                                    <div class="border rounded p-2 text-center text-primary bg-light" style="width: 55px;"><i class="align-middle" data-feather="box"></i></div>
                                <?php } ?>
                            </a>
                        </td>
                        <td>
                            <a class="text-decoration-none fw-semibold text-dark d-block" href="index.php?action=chitiet&id=<?php echo $m["id"]; ?>">
                                <?php echo htmlspecialchars($m["tenmathang"]); ?>
                            </a>
                            <small class="text-muted font-monospace">Mã: #SP-<?php echo str_pad($m["id"], 5, "0", STR_PAD_LEFT); ?></small>
                        </td>
                        <td>
                            <span class="badge bg-dark-subtle text-dark border px-2 py-1">
                                <?php echo htmlspecialchars($m["tenthuonghieu"] ?? "Ubiquiti Networks"); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border">
                                <?php echo htmlspecialchars($m["tendanhmuc"] ?? "Thiết bị mạng"); ?>
                            </span>
                        </td>
                        <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                            <td class="text-end font-monospace text-muted">
                                <?php echo number_format($m["giagoc"]); ?> đ
                            </td>
                        <?php endif; ?>
                        <td class="text-end font-monospace">
                            <div class="fw-bold text-primary"><?php echo number_format($m["giaban"]); ?> đ</div>
                            <?php if(!empty($m["gianiemyet"]) && $m["gianiemyet"] > $m["giaban"]): ?>
                                <?php $pt = round((($m["gianiemyet"] - $m["giaban"]) / $m["gianiemyet"]) * 100); ?>
                                <div class="small d-flex justify-content-end align-items-center gap-1 mt-1">
                                    <span class="text-muted text-decoration-line-through" style="font-size: 11px;"><?php echo number_format($m["gianiemyet"]); ?> đ</span>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-1 py-0" style="font-size: 10px;">-<?php echo $pt; ?>%</span>
                                </div>
                            <?php endif; ?>
                        </td>
                        <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                            <td class="text-end">
                                <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace">
                                    +<?php echo $margin; ?>%
                                </span>
                            </td>
                        <?php endif; ?>
                        <td class="text-center">
                            <?php if($m["soluongton"] <= 2): ?>
                                <span class="badge bg-danger px-2 py-1" title="Sắp hết hàng"><?php echo $m["soluongton"]; ?></span>
                            <?php else: ?>
                                <span class="badge bg-light text-dark border px-2 py-1"><?php echo $m["soluongton"]; ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center <?php if($_SESSION["nguoidung"]["loai"] != 1) echo "pe-4"; ?>">
                            <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                                <a class="btn btn-outline-warning btn-sm" href="index.php?action=sua&id=<?php echo $m["id"]; ?>" title="Chỉnh sửa sản phẩm">
                                    <i class="align-middle" data-feather="edit-2"></i>
                                </a>
                            <?php else: ?>
                                <a class="btn btn-outline-primary btn-sm" href="index.php?action=chitiet&id=<?php echo $m["id"]; ?>" title="Xem thông số kỹ thuật & Tồn kho">
                                    <i class="align-middle" data-feather="eye"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                        <?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
                        <td class="text-center pe-4">
                            <button type="button" class="btn btn-outline-danger btn-sm" title="Xóa thiết bị" onclick="xacNhanXoa('<?php echo $m["id"]; ?>', '<?php echo htmlspecialchars(addslashes($m["tenmathang"])); ?>', 'index.php')">
                                <i class="align-middle" data-feather="trash-2"></i>
                            </button>
                        </td>
                        <?php endif; ?>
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