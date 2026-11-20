<?php 
include("inc/top.php"); 
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Cửa hàng</a></li>
            <li class="breadcrumb-item"><a href="index.php?action=group&id=<?php echo $mhct["danhmuc_id"]; ?>" class="text-decoration-none"><?php echo $tendm ?? "Danh mục"; ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $mhct["tenmathang"]; ?></li>
        </ol>
    </nav>
</div>

<div class="row g-5 mb-5">
    <div class="col-lg-6">
        <div class="p-4 bg-white rounded-3 border text-center shadow-sm">
            <?php if(!empty($mhct["hinhanh"]) && file_exists("../" . $mhct["hinhanh"])){ ?>
                <img class="img-fluid rounded" style="max-height: 400px;" src="../<?php echo $mhct["hinhanh"]; ?>" alt="<?php echo $mhct["tenmathang"]; ?>">
            <?php } else { ?>
                <div class="py-5 text-secondary">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#006fff" stroke-width="1.5"><rect width="20" height="8" x="2" y="14" rx="2"/><path d="M6 18h.01"/><path d="M10 18h.01"/><path d="M15 10v4"/></svg>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="col-lg-6">
        <h2 class="fw-bold mb-3"><?php echo $mhct["tenmathang"]; ?></h2>
        
        <div class="d-flex align-items-baseline gap-3 mb-3">
            <h3 class="text-danger fw-bold mb-0"><?php echo number_format($mhct["giaban"]); ?> đ</h3>
            <?php if (!empty($mhct["gianiemyet"]) && $mhct["gianiemyet"] > $mhct["giaban"]){ ?>
                <?php $ptGiam = round((($mhct["gianiemyet"] - $mhct["giaban"]) / $mhct["gianiemyet"]) * 100); ?>
                <span class="text-muted text-decoration-line-through fs-6"><?php echo number_format($mhct["gianiemyet"]); ?> đ</span>
                <span class="badge bg-danger rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    <span>-<?php echo $ptGiam; ?>%</span>
                </span>
                <span class="badge bg-light text-secondary border">Tiết kiệm <?php echo number_format($mhct["gianiemyet"] - $mhct["giaban"]); ?> đ</span>
            <?php } ?>
        </div>

        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="fw-bold text-dark"><?php echo $thongkedanhgia["diem"] ?? "5.0"; ?> / 5.0</span>
            <span class="text-muted small">(<?php echo $thongkedanhgia["tong"] ?? 0; ?> đánh giá từ khách hàng)</span>
        </div>

        <div class="d-flex gap-2 mb-4">
            <a href="index.php?action=themyeuthich&id=<?php echo $mhct["id"]; ?>" class="btn btn-outline-danger btn-sm">
                Lưu yêu thích
            </a>
            <a href="index.php?action=themsosanh&id=<?php echo $mhct["id"]; ?>" class="btn btn-outline-secondary btn-sm">
                Thêm vào so sánh
            </a>
        </div>

        <div class="p-3 bg-light rounded-3 border mb-4">
            <div class="row g-2 text-secondary small">
                <div class="col-sm-6 d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Tình trạng: <strong class="text-success"><?php echo ($mhct["soluongton"] > 0) ? "Còn hàng (" . $mhct["soluongton"] . " thiết bị)" : "Tạm hết hàng"; ?></strong></span>
                </div>
                <div class="col-sm-6 d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#006fff" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>Bảo hành: <strong class="text-dark">24 tháng chính hãng</strong></span>
                </div>
                <div class="col-sm-6 d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0f172a" stroke-width="2.5"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    <span>Thương hiệu: <strong class="text-dark"><?php echo htmlspecialchars($mhct["tenthuonghieu"] ?? "Chính hãng"); ?></strong></span>
                </div>
                <div class="col-sm-6 d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>Giao hàng: <strong class="text-dark">Hỏa tốc 2 giờ nội thành</strong></span>
                </div>
            </div>
        </div>

        <form method="post" action="index.php" class="mb-4">
            <input type="hidden" name="action" value="chovaogio">
            <input type="hidden" name="id" value="<?php echo $mhct["id"]; ?>">
            <div class="row g-2 align-items-center mb-3">
                <div class="col-auto">
                    <label class="col-form-label fw-semibold small">Số lượng:</label>
                </div>
                <div class="col-3">
                    <input type="number" class="form-control form-control-sm text-center fw-bold" name="soluong" value="1" min="1" max="<?php echo max(1, $mhct["soluongton"]); ?>">
                </div>
                <div class="col">
                    <button type="submit" class="btn btn-ui-black w-100 py-2 fw-semibold">
                        Thêm vào giỏ hàng
                    </button>
                </div>
            </div>
            <a href="index.php?action=chovaogio&id=<?php echo $mhct["id"]; ?>" class="btn btn-outline-danger w-100 py-2 rounded-pill fw-bold text-uppercase d-inline-flex align-items-center justify-content-center gap-2" style="font-size: 13px; letter-spacing: 0.03em;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                <span>MUA TRẢ GÓP 0% (DUYỆT CCCD 15 PHÚT)</span>
            </a>
        </form>

        <div class="card border-0 rounded-4 shadow-sm bg-white p-3 mb-4 border">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-danger rounded-pill px-2.5 py-1 fw-bold" style="font-size: 11px;">Trả góp 0%</span>
                    <strong class="small text-dark">Dự toán thanh toán hàng tháng</strong>
                </div>
                <span class="text-muted small" style="font-size: 11px;">Thủ tục CCCD gắn chip</span>
            </div>
            
            <div class="btn-group w-100 mb-3" role="group">
                <button type="button" class="btn btn-sm btn-outline-dark active" onclick="tinhChiTietGop(3, this)">3 tháng</button>
                <button type="button" class="btn btn-sm btn-outline-dark" onclick="tinhChiTietGop(6, this)">6 tháng</button>
                <button type="button" class="btn btn-sm btn-outline-dark" onclick="tinhChiTietGop(12, this)">12 tháng</button>
            </div>

            <div class="p-3 bg-light rounded-3">
                <div class="d-flex justify-content-between mb-1 small">
                    <span class="text-secondary">Trả trước (20%):</span>
                    <strong class="text-dark" id="lbl_tra_truoc"><?php echo number_format($mhct["giaban"] * 0.2); ?> đ</strong>
                </div>
                <div class="d-flex justify-content-between mb-1 small">
                    <span class="text-secondary">Góp mỗi tháng:</span>
                    <strong class="text-danger fs-6" id="lbl_gop_thang"><?php echo number_format(($mhct["giaban"] * 0.8) / 3); ?> đ/tháng</strong>
                </div>
                <div class="d-flex justify-content-between small">
                    <span class="text-secondary">Chênh lệch lãi suất:</span>
                    <span class="badge bg-success-subtle text-success">0 đ (Ưu đãi 0%)</span>
                </div>
            </div>
        </div>

        <div class="p-4 bg-white rounded-4 border shadow-sm">
            <h6 class="fw-bold mb-3 text-dark d-flex align-items-center gap-2">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#006fff" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <span>Mô tả thiết bị & Thông số kỹ thuật</span>
            </h6>
            <div class="small text-secondary lh-lg">
                <?php echo $mhct["mota"]; ?>
            </div>
        </div>
    </div>
</div>

<div class="mt-5 pt-4 border-top">
    <div class="row g-4">
        <div class="col-lg-7">
            <h4 class="fw-bold mb-4">
                Đánh giá & Bình luận của khách hàng
            </h4>

            <?php if(isset($_GET['msg']) && $_GET['msg'] == 'danhgia_thanhcong'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Cảm ơn bạn! Đánh giá của bạn đã được ghi nhận và đang chờ quản trị viên duyệt trước khi hiển thị công khai.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(empty($dsdanhgia)): ?>
                <div class="p-4 bg-light rounded-3 border text-center text-muted">
                    Chưa có đánh giá nào được duyệt cho sản phẩm này. Hãy là người đầu tiên chia sẻ trải nghiệm của bạn!
                </div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach($dsdanhgia as $dg_item): ?>
                        <?php 
                        $is_verified_buyer = !empty($dg_item['nguoidung_id']) && $dg->kiemtradangmuahang($dg_item['nguoidung_id'], $mhct['id']);
                        ?>
                        <div class="p-3 bg-white rounded-3 border shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px;">
                                        <?php echo mb_substr($dg_item['hoten'], 0, 1, 'UTF-8'); ?>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-bold text-dark small"><?php echo htmlspecialchars($dg_item['hoten']); ?></span>
                                            <?php if($is_verified_buyer): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1" style="font-size: 10px;">
                                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                                    Đã mua hàng
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-muted" style="font-size: 0.75rem;"><?php echo date("d/m/Y H:i", strtotime($dg_item['ngay'])); ?></div>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark border">
                                    <?php echo $dg_item['sosa']; ?> / 5 sao
                                </span>
                            </div>
                            <div class="text-secondary small">
                                <?php echo nl2br(htmlspecialchars($dg_item['noidung'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-5">
            <?php if(!isset($_SESSION["khachhang"])): ?>
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-white text-center">
                    <div class="p-3 bg-light rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#006fff" stroke-width="2"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Đăng nhập để gửi đánh giá</h5>
                    <p class="text-secondary small mb-4">
                        Theo chuẩn cộng đồng UI Store, chỉ thành viên đã đăng nhập tài khoản mới có quyền gửi nhận xét để đảm bảo tính xác thực 100%, ngăn ngừa bình luận nặc danh và tin rác.
                    </p>
                    <div class="d-grid gap-2">
                        <a href="index.php?action=dangnhap&redirect=<?php echo urlencode('index.php?action=detail&id=' . $mhct['id']); ?>" class="btn btn-ui-black btn-sm py-2 fw-semibold">
                            Đăng nhập tài khoản &rarr;
                        </a>
                        <a href="index.php?action=dangky" class="btn btn-light border btn-sm py-2 text-secondary">
                            Chưa có tài khoản? Đăng ký tại đây
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <?php 
                $da_mua_hang = $dg->kiemtradangmuahang($_SESSION["khachhang"]["id"], $mhct["id"]);
                ?>
                <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Gửi đánh giá của bạn</h5>
                        <?php if($da_mua_hang): ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 11px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="me-1"><polyline points="20 6 9 17 4 12"/></svg>Đã mua hàng
                            </span>
                        <?php else: ?>
                            <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 11px;">Thành viên đã xác thực</span>
                        <?php endif; ?>
                    </div>

                    <div class="p-2.5 bg-light rounded-3 border d-flex align-items-center gap-2.5 mb-3">
                        <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; font-size: 13px;">
                            <?php echo mb_substr($_SESSION['khachhang']['hoten'], 0, 1, 'UTF-8'); ?>
                        </div>
                        <div class="text-truncate">
                            <div class="fw-bold text-dark small text-truncate"><?php echo htmlspecialchars($_SESSION['khachhang']['hoten']); ?></div>
                            <div class="text-muted" style="font-size: 11px;"><?php echo htmlspecialchars($_SESSION['khachhang']['email']); ?></div>
                        </div>
                    </div>

                    <form action="index.php" method="post">
                        <input type="hidden" name="action" value="guidanhgia">
                        <input type="hidden" name="mathang_id" value="<?php echo $mhct['id']; ?>">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Mức độ hài lòng của bạn</label>
                            <select name="sosa" class="form-select form-select-sm">
                                <option value="5" selected>5 sao - Cực kỳ hài lòng (Khuyên dùng)</option>
                                <option value="4">4 sao - Rất tốt</option>
                                <option value="3">3 sao - Tạm ổn</option>
                                <option value="2">2 sao - Chưa hài lòng</option>
                                <option value="1">1 sao - Rất không hài lòng</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Nội dung đánh giá & Trải nghiệm thực tế</label>
                            <textarea name="noidung" rows="3" class="form-control form-control-sm" required placeholder="Chia sẻ cảm nhận về tốc độ, nhiệt độ, độ ổn định, tính năng UniFi..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-ui-black btn-sm w-100 py-2 fw-semibold">
                            Gửi đánh giá (Chờ kiểm duyệt)
                        </button>
                        <div class="text-center text-muted mt-2" style="font-size: 11px;">
                            Đánh giá sẽ được kiểm duyệt nội dung trước khi hiển thị công khai.
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="mt-5 pt-4 border-top">
    <h4 class="fw-bold mb-4">Thiết bị cùng hệ sinh thái</h4>
    <div class="row gx-4 gy-4 row-cols-1 row-cols-sm-2 row-cols-md-4">
    <?php
    $count = 0;
    foreach($mathang as $m):
        if($m["id"] != $mhct["id"] && $count < 4){
            $count++;
    ?>
        <div class="col">
            <div class="card h-100 card-product position-relative">
                <div class="position-absolute d-flex gap-1" style="top: 0.5rem; right: 0.5rem; z-index: 5;">
                    <a href="index.php?action=themyeuthich&id=<?php echo $m["id"]; ?>" class="btn btn-sm btn-light border rounded-circle shadow-sm" title="Yêu thích">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="<?php echo (isset($_SESSION['yeuthich']) && in_array($m['id'], $_SESSION['yeuthich'])) ? '#ef4444' : 'none'; ?>" stroke="<?php echo (isset($_SESSION['yeuthich']) && in_array($m['id'], $_SESSION['yeuthich'])) ? '#ef4444' : '#64748b'; ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                    </a>
                </div>
                <a href="index.php?action=detail&id=<?php echo $m["id"]; ?>" class="product-img-box text-decoration-none">
                    <?php if(!empty($m["hinhanh"]) && file_exists("../" . $m["hinhanh"])){ ?>
                        <img src="../<?php echo $m["hinhanh"]; ?>" alt="<?php echo $m["tenmathang"]; ?>">
                    <?php } else { ?>
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#006fff" stroke-width="1.5"><rect width="20" height="8" x="2" y="14" rx="2"/><path d="M6 18h.01"/><path d="M10 18h.01"/><path d="M15 10v4"/></svg>
                    <?php } ?>
                </a>
                <div class="card-body p-3 d-flex flex-column">
                    <a class="text-decoration-none text-dark" href="index.php?action=detail&id=<?php echo $m["id"]; ?>">
                        <h6 class="fw-bold mb-1 text-truncate"><?php echo $m["tenmathang"]; ?></h6>
                    </a>
                    <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                        <span class="product-price small"><?php echo number_format($m["giaban"]); ?> <small class="fw-normal text-muted" style="font-size: 0.75rem;">đ</small></span>
                        <a class="btn btn-sm btn-ui-black" href="index.php?action=chovaogio&id=<?php echo $m["id"]; ?>">Mua</a>
                    </div>
                </div>
            </div>
        </div>
    <?php
        }
    endforeach;
    ?>
    </div>
</div>

<?php if(!empty($mathang_xemnhieu)): ?>
<div class="mt-5 pt-4 border-top">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            Sản phẩm được quan tâm nhiều nhất
        </h4>
        <span class="text-muted small">Xu hướng thiết bị mạng thịnh hành</span>
    </div>
    <div class="row gx-3 gy-4 row-cols-1 row-cols-sm-2 row-cols-md-4">
        <?php foreach($mathang_xemnhieu as $mxn): ?>
            <?php 
            $coGiamGiaXN = (!empty($mxn["gianiemyet"]) && $mxn["gianiemyet"] > $mxn["giaban"]);
            $ptGiamXN = $coGiamGiaXN ? round((($mxn["gianiemyet"] - $mxn["giaban"]) / $mxn["gianiemyet"]) * 100) : 0;
            $hinhAnhPathXN = (!empty($mxn["hinhanh"]) && file_exists("../" . $mxn["hinhanh"])) 
                ? "../" . $mxn["hinhanh"] 
                : "../images/products/udm-se.png";
            ?>
            <div class="col">
                <div class="card card-product position-relative">
                    <?php if($coGiamGiaXN): ?>
                        <div class="position-absolute" style="top: 0.75rem; left: 0.75rem; z-index: 5;">
                            <span class="badge-discount">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                                <span>-<?php echo $ptGiamXN; ?>%</span>
                            </span>
                        </div>
                    <?php endif; ?>

                    <div class="position-absolute d-flex flex-column gap-1" style="top: 0.75rem; right: 0.75rem; z-index: 5;">
                        <a href="index.php?action=themyeuthich&id=<?php echo $mxn["id"]; ?>" class="btn btn-sm btn-light border rounded-circle shadow-sm p-1 d-flex align-items-center justify-content-center" style="width: 26px; height: 26px;" title="Yêu thích">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="<?php echo (isset($_SESSION['yeuthich']) && in_array($mxn['id'], $_SESSION['yeuthich'])) ? '#ef4444' : 'none'; ?>" stroke="<?php echo (isset($_SESSION['yeuthich']) && in_array($mxn['id'], $_SESSION['yeuthich'])) ? '#ef4444' : '#64748b'; ?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        </a>
                    </div>

                    <a href="index.php?action=detail&id=<?php echo $mxn["id"]; ?>" class="product-img-box text-decoration-none">
                        <img src="<?php echo $hinhAnhPathXN; ?>" alt="<?php echo htmlspecialchars($mxn["tenmathang"]); ?>">
                    </a>

                    <div class="card-body p-3 d-flex flex-column">
                        <a class="text-decoration-none text-dark" href="index.php?action=detail&id=<?php echo $mxn["id"]; ?>">
                            <h6 class="product-title mb-2 text-truncate" title="<?php echo htmlspecialchars($mxn["tenmathang"]); ?>">
                                <?php echo htmlspecialchars($mxn["tenmathang"]); ?>
                            </h6>
                        </a>

                        <div class="mt-auto pt-2">
                            <?php if($coGiamGiaXN): ?>
                                <div class="text-muted text-decoration-line-through small" style="font-size: 11px;">
                                    <?php echo number_format($mxn["gianiemyet"]); ?> đ
                                </div>
                            <?php else: ?>
                                <div class="small" style="font-size: 11px;">&nbsp;</div>
                            <?php endif; ?>

                            <div class="fs-6 fw-bold text-danger mb-2">
                                <?php echo number_format($mxn["giaban"]); ?> đ
                            </div>

                            <a href="index.php?action=chovaogio&id=<?php echo $mxn["id"]; ?>" class="btn-chon-mua py-1.5">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                                <span>CHỌN MUA</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<script>
function tinhChiTietGop(thang, btn) {
    var btns = btn.parentElement.querySelectorAll("button");
    btns.forEach(b => b.classList.remove("active"));
    btn.classList.add("active");

    var giaBan = <?php echo floatval($mhct["giaban"]); ?>;
    var traTruoc = Math.round(giaBan * 0.2);
    var conLai = giaBan - traTruoc;
    var gopThang = Math.round(conLai / thang);

    document.getElementById("lbl_tra_truoc").innerText = traTruoc.toLocaleString("vi-VN") + " đ";
    document.getElementById("lbl_gop_thang").innerText = gopThang.toLocaleString("vi-VN") + " đ/tháng";
}
</script>

<?php 
include("inc/bottom.php"); 
?>