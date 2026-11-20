<?php
include("inc/top.php");
$cur_th = intval($_GET["thuonghieu_id"] ?? 0);
$cur_dm = intval($_GET["danhmuc_id"] ?? 0);
$cur_gia = $_GET["mucgia"] ?? "";
$cur_sx = $_GET["sapxep"] ?? "";
$cur_giamgia = intval($_GET["giamgia"] ?? 0);

if (!isset($dsthuonghieu)) {
    require_once("../model/thuonghieu.php");
    $th_fallback = new THUONGHIEU();
    $dsthuonghieu = $th_fallback->laytatcathuonghieu();
}
if (!isset($danhmuc)) {
    require_once("../model/danhmuc.php");
    $dm_fallback = new DANHMUC();
    $danhmuc = $dm_fallback->laydanhmuc();
}
?>

<div class="hero-banner shadow-sm mb-4">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <span class="pill-badge mb-3 d-inline-block text-primary border-primary">
                HỆ THỐNG THIẾT BỊ MẠNG & BẢO MẬT DOANH NGHIỆP 2026
            </span>
            <h1 class="display-5 fw-bold text-dark mb-3" style="letter-spacing: -0.035em;">
                Enterprise Networking, Simplified.
            </h1>
            <p class="text-secondary mb-4" style="font-size: 1.05rem; line-height: 1.6; max-width: 620px;">
                Phân phối chính hãng thiết bị mạng thế hệ mới: WiFi 7, Switch PoE cấp nguồn, Router định tuyến bảo mật cao từ <strong>Ubiquiti UniFi, Cisco Systems, MikroTik, HPE Aruba</strong> và <strong>Ruijie Networks</strong>.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="#bo-loc" class="btn btn-ui-black px-4 py-2">
                    Khám phá kho thiết bị
                </a>
                <a href="index.php?action=baohanh" class="btn btn-ui-outline px-4 py-2">
                    Tra cứu bảo hành 24T
                </a>
            </div>
        </div>
        <div class="col-lg-5 text-center d-none d-lg-block">
            <div class="p-3 bg-white rounded-4 border shadow-sm d-inline-block text-start" style="max-width: 360px;">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <span class="brand-badge" style="width: 26px; height: 26px; font-size: 0.75rem;">UI</span>
                        <span class="fw-bold small text-dark">UniFi Enterprise Rack</span>
                    </div>
                    <span class="badge bg-success-subtle text-success small rounded-pill">Chính hãng 100%</span>
                </div>
                <div class="mb-3 text-center py-3 bg-light rounded-3 px-2">
                    <svg width="240" height="80" viewBox="0 0 240 80" fill="none" xmlns="http://www.w3.org/2000/svg" class="img-fluid">
                        <rect x="5" y="15" width="230" height="50" rx="6" fill="#0f172a"/>
                        <rect x="15" y="24" width="32" height="32" rx="4" fill="#1e293b" stroke="#006fff" stroke-width="1.5"/>
                        <circle cx="31" cy="40" r="6" fill="#006fff"/>
                        <rect x="58" y="32" width="12" height="16" rx="2" fill="#006fff"/>
                        <rect x="74" y="32" width="12" height="16" rx="2" fill="#006fff"/>
                        <rect x="90" y="32" width="12" height="16" rx="2" fill="#006fff"/>
                        <rect x="106" y="32" width="12" height="16" rx="2" fill="#006fff"/>
                        <rect x="126" y="32" width="12" height="16" rx="2" fill="#334155"/>
                        <rect x="142" y="32" width="12" height="16" rx="2" fill="#334155"/>
                        <rect x="158" y="32" width="12" height="16" rx="2" fill="#334155"/>
                        <rect x="174" y="32" width="12" height="16" rx="2" fill="#334155"/>
                        <rect x="194" y="32" width="16" height="16" rx="3" fill="#3b82f6"/>
                        <rect x="214" y="32" width="16" height="16" rx="3" fill="#3b82f6"/>
                        <circle cx="64" cy="26" r="2" fill="#22c55e"/>
                        <circle cx="80" cy="26" r="2" fill="#22c55e"/>
                        <circle cx="96" cy="26" r="2" fill="#22c55e"/>
                        <circle cx="112" cy="26" r="2" fill="#22c55e"/>
                        <circle cx="202" cy="26" r="2" fill="#006fff"/>
                        <circle cx="222" cy="26" r="2" fill="#006fff"/>
                    </svg>
                    <div class="small fw-bold text-dark mt-2">UniFi Cloud Gateway & 10G PoE Switch</div>
                    <div class="text-secondary" style="font-size: 11px;">Tích hợp Firewall Layer 7 & WiFi 7 Controller</div>
                </div>
                <div class="d-flex justify-content-between text-secondary" style="font-size: 11px;">
                    <span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5" class="me-1"><polyline points="20 6 9 17 4 12"/></svg>Sẵn sàng giao ngay</span>
                    <span><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#006fff" stroke-width="2.5" class="me-1"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>Bảo hành chính hãng 24T</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="bo-loc" class="card border-0 shadow-sm rounded-4 bg-white mb-4 overflow-hidden">
    <div class="px-3 py-2.5 border-bottom bg-white d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-1.5 overflow-auto py-0.5 flex-nowrap" style="scrollbar-width: none;">
            <a href="index.php" class="btn btn-sm rounded-pill px-3 fw-semibold <?php echo ($cur_th == 0 && $cur_dm == 0 && empty($cur_gia) && empty($cur_sx) && $cur_giamgia == 0) ? 'btn-dark' : 'btn-light text-secondary border'; ?>" style="font-size: 0.82rem; white-space: nowrap;">
                Tất cả sản phẩm
            </a>
            <a href="index.php?giamgia=1" class="btn btn-sm rounded-pill px-3 fw-semibold <?php echo ($cur_giamgia == 1) ? 'btn-danger text-white' : 'btn-outline-danger'; ?>" style="font-size: 0.82rem; white-space: nowrap;">
                Ưu đãi giảm giá
            </a>
            <a href="index.php?sapxep=muanhieu" class="btn btn-sm rounded-pill px-3 fw-semibold <?php echo ($cur_sx == 'muanhieu') ? 'btn-dark' : 'btn-light text-secondary border'; ?>" style="font-size: 0.82rem; white-space: nowrap;">
                Bán chạy nhất
            </a>
            <a href="index.php?sapxep=xemnhieu" class="btn btn-sm rounded-pill px-3 fw-semibold <?php echo ($cur_sx == 'xemnhieu') ? 'btn-dark' : 'btn-light text-secondary border'; ?>" style="font-size: 0.82rem; white-space: nowrap;">
                Quan tâm nhiều
            </a>
        </div>
        
        <?php if($cur_th > 0 || $cur_dm > 0 || !empty($cur_gia) || !empty($cur_sx) || $cur_giamgia > 0): ?>
            <a href="index.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-medium d-inline-flex align-items-center gap-1.5" style="font-size: 0.8rem;">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                <span>Xóa bộ lọc</span>
            </a>
        <?php endif; ?>
    </div>

    <div class="p-3 bg-light-subtle">
        <form method="get" action="index.php" id="filterForm">
            <input type="hidden" name="action" value="null">
            <input type="hidden" name="giamgia" value="<?php echo $cur_giamgia; ?>">
            <input type="hidden" name="thuonghieu_id" id="filterThuongHieuId" value="<?php echo $cur_th; ?>">

            <div class="row g-2 align-items-center">
                <div class="col-12 col-lg-6">
                    <div class="d-flex align-items-center gap-1.5 overflow-auto pb-1 pb-lg-0 flex-nowrap" style="scrollbar-width: none;">
                        <span class="small fw-bold text-muted text-uppercase me-1" style="font-size: 0.72rem; letter-spacing: 0.05em; white-space: nowrap;">Hãng:</span>
                        <a href="javascript:void(0)" onclick="chonThuongHieu(0)" 
                           class="btn btn-sm rounded-pill px-2.5 fw-semibold <?php echo ($cur_th == 0) ? 'btn-dark' : 'btn-white bg-white text-secondary border'; ?>" style="font-size: 0.8rem; white-space: nowrap;">
                            Tất cả
                        </a>
                        <?php if(isset($dsthuonghieu)): ?>
                            <?php 
                            $ten_ngan = [
                                1 => "UniFi",
                                2 => "Cisco",
                                3 => "MikroTik",
                                4 => "Aruba",
                                5 => "Ruijie"
                            ];
                            foreach($dsthuonghieu as $t): 
                                $label = $ten_ngan[$t["id"]] ?? $t["tenthuonghieu"];
                            ?>
                                <a href="javascript:void(0)" onclick="chonThuongHieu(<?php echo $t["id"]; ?>)" 
                                   class="btn btn-sm rounded-pill px-2.5 fw-semibold <?php echo ($cur_th == $t["id"]) ? 'btn-dark' : 'btn-white bg-white text-secondary border'; ?>" style="font-size: 0.8rem; white-space: nowrap;">
                                    <?php echo $label; ?>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="row g-2">
                        <div class="col-12 col-sm-4">
                            <select class="form-select form-select-sm rounded-pill px-3 border bg-white" name="danhmuc_id" onchange="this.form.submit()">
                                <option value="0">Tất cả danh mục</option>
                                <?php if(isset($danhmuc)): ?>
                                    <?php foreach($danhmuc as $d): ?>
                                        <option value="<?php echo $d["id"]; ?>" <?php if($cur_dm == $d["id"]) echo "selected"; ?>>
                                            <?php echo $d["tendanhmuc"]; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-6 col-sm-4">
                            <select class="form-select form-select-sm rounded-pill px-3 border bg-white" name="mucgia" onchange="this.form.submit()">
                                <option value="" <?php if($cur_gia == '') echo "selected"; ?>>Mức giá</option>
                                <option value="duoi5tr" <?php if($cur_gia == 'duoi5tr') echo "selected"; ?>>Dưới 5 triệu</option>
                                <option value="5tr-10tr" <?php if($cur_gia == '5tr-10tr') echo "selected"; ?>>5 - 10 triệu</option>
                                <option value="tren10tr" <?php if($cur_gia == 'tren10tr') echo "selected"; ?>>Trên 10 triệu</option>
                            </select>
                        </div>
                        <div class="col-6 col-sm-4">
                            <select class="form-select form-select-sm rounded-pill px-3 border bg-white" name="sapxep" onchange="this.form.submit()">
                                <option value="" <?php if($cur_sx == '') echo "selected"; ?>>Sắp xếp: Mới nhất</option>
                                <option value="giatang" <?php if($cur_sx == 'giatang') echo "selected"; ?>>Giá: Thấp đến Cao</option>
                                <option value="giagiam" <?php if($cur_sx == 'giagiam') echo "selected"; ?>>Giá: Cao đến Thấp</option>
                                <option value="xemnhieu" <?php if($cur_sx == 'xemnhieu') echo "selected"; ?>>Xem nhiều nhất</option>
                                <option value="muanhieu" <?php if($cur_sx == 'muanhieu') echo "selected"; ?>>Bán chạy nhất</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function chonThuongHieu(id) {
    var inp = document.getElementById('filterThuongHieuId');
    if (inp) {
        inp.value = id;
    }
    var form = document.getElementById('filterForm');
    if (form) {
        form.submit();
    }
}
</script>

<div class="row gx-3 gy-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 mb-5">
    <?php if(empty($mathang)): ?>
        <div class="col-12 w-100 text-center py-5 text-muted">
            <div class="p-5 bg-white rounded-4 border">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" class="mb-3 mx-auto d-block"><rect width="20" height="8" x="2" y="14" rx="2"/><path d="M6 18h.01"/><path d="M10 18h.01"/><path d="M15 10v4"/></svg>
                <h5 class="fw-bold text-dark mb-1">Không tìm thấy thiết bị nào phù hợp</h5>
                <p class="small text-secondary mb-3">Vui lòng điều chỉnh lại tiêu chí bộ lọc hãng hoặc khoảng giá để xem thêm thiết bị.</p>
                <a href="index.php" class="btn btn-ui-black btn-sm">Xem toàn bộ kho hàng</a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach($mathang as $m): ?>
            <?php 
            $tienGopHangThang = round($m["giaban"] / 6);
            $hinhAnhPath = (!empty($m["hinhanh"]) && file_exists("../" . $m["hinhanh"])) 
                ? "../" . $m["hinhanh"] 
                : "../images/products/udm-se.png";
            $coGiamGia = (!empty($m["gianiemyet"]) && $m["gianiemyet"] > $m["giaban"]);
            $ptGiam = $coGiamGia ? round((($m["gianiemyet"] - $m["giaban"]) / $m["gianiemyet"]) * 100) : 0;
            ?>
            <div class="col">
                <div class="card card-product position-relative">
                    <?php if($coGiamGia): ?>
                        <div class="position-absolute" style="top: 0.75rem; left: 0.75rem; z-index: 5;">
                            <span class="badge-discount">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                                <span>-<?php echo $ptGiam; ?>%</span>
                            </span>
                        </div>
                    <?php endif; ?>

                    <div class="position-absolute" style="top: 0.75rem; right: 0.75rem; z-index: 5;">
                        <span class="badge-brand-card">
                            <?php echo htmlspecialchars($m["tenthuonghieu"] ?? "Chính hãng"); ?>
                        </span>
                    </div>

                    <div class="position-absolute d-flex flex-column gap-1" style="top: 2.25rem; right: 0.75rem; z-index: 5;">
                        <a href="index.php?action=themyeuthich&id=<?php echo $m["id"]; ?>" class="btn btn-sm btn-light border rounded-circle shadow-sm p-1 d-flex align-items-center justify-content-center" style="width: 26px; height: 26px;" title="Yêu thích">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="<?php echo (isset($_SESSION['yeuthich']) && in_array($m['id'], $_SESSION['yeuthich'])) ? '#ef4444' : 'none'; ?>" stroke="<?php echo (isset($_SESSION['yeuthich']) && in_array($m['id'], $_SESSION['yeuthich'])) ? '#ef4444' : '#64748b'; ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        </a>
                        <a href="index.php?action=themsosanh&id=<?php echo $m["id"]; ?>" class="btn btn-sm btn-light border rounded-circle shadow-sm p-1 d-flex align-items-center justify-content-center" style="width: 26px; height: 26px;" title="So sánh">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 3 4 4-4 4"/><path d="M20 7H4"/><path d="m8 21-4-4 4-4"/><path d="M4 17h16"/></svg>
                        </a>
                    </div>

                    <a href="index.php?action=detail&id=<?php echo $m["id"]; ?>" class="product-img-box text-decoration-none">
                        <img src="<?php echo $hinhAnhPath; ?>" alt="<?php echo htmlspecialchars($m["tenmathang"]); ?>">
                    </a>

                    <div class="card-body p-3 d-flex flex-column">
                        <a class="text-decoration-none text-dark" href="index.php?action=detail&id=<?php echo $m["id"]; ?>">
                            <h6 class="product-title mb-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 2.7em; font-weight: 700;" title="<?php echo htmlspecialchars($m["tenmathang"]); ?>">
                                <?php echo htmlspecialchars($m["tenmathang"]); ?>
                            </h6>
                        </a>

                        <div class="mt-auto pt-2">
                            <?php if($coGiamGia): ?>
                                <div class="text-muted text-decoration-line-through small" style="font-size: 12px; min-height: 18px;">
                                    <?php echo number_format($m["gianiemyet"]); ?> đ
                                </div>
                            <?php else: ?>
                                <div class="small" style="min-height: 18px;">&nbsp;</div>
                            <?php endif; ?>

                            <?php if($coGiamGia): ?>
                                <div class="fs-5 fw-bold text-danger mb-2" style="letter-spacing: -0.02em;">
                                    <?php echo number_format($m["giaban"]); ?> đ
                                </div>
                            <?php else: ?>
                                <div class="fs-5 fw-bold text-dark mb-2" style="letter-spacing: -0.02em;">
                                    <?php echo number_format($m["giaban"]); ?> đ
                                </div>
                            <?php endif; ?>

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size: 10px;">
                                    Trả góp từ <?php echo number_format($tienGopHangThang); ?> đ/th
                                </span>
                                <?php if($m["soluongton"] > 2): ?>
                                    <small class="text-success fw-semibold" style="font-size: 11px;">Còn hàng</small>
                                <?php elseif($m["soluongton"] > 0): ?>
                                    <small class="text-danger fw-semibold" style="font-size: 11px;">Còn <?php echo $m["soluongton"]; ?> cái</small>
                                <?php else: ?>
                                    <small class="text-muted fw-semibold" style="font-size: 11px;">Hết hàng</small>
                                <?php endif; ?>
                            </div>

                            <a href="index.php?action=chovaogio&id=<?php echo $m["id"]; ?>" class="btn-chon-mua">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                                <span>CHỌN MUA</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php 
include("inc/bottom.php"); 
?>