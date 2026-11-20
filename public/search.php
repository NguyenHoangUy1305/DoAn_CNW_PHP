<?php include("inc/top.php"); ?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Trang chủ</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tìm kiếm sản phẩm</li>
            </ol>
        </nav>
        <h3 class="fw-bold text-dark">
            Tìm kiếm sản phẩm
        </h3>
        <?php if(!empty($tukhoa)): ?>
            <p class="text-muted">Kết quả tìm kiếm cho từ khóa: <strong class="text-dark">"<?php echo htmlspecialchars($tukhoa); ?>"</strong></p>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-lg-3">
        <div class="card border-0 shadow-sm p-3 mb-4 rounded-4 bg-white border">
            <h5 class="fw-bold mb-3">Bộ lọc tìm kiếm</h5>
            <form action="index.php" method="get">
                <input type="hidden" name="action" value="timkiem">
                
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Từ khóa</label>
                    <input type="text" name="tukhoa" class="form-control form-control-sm" value="<?php echo htmlspecialchars($tukhoa); ?>" placeholder="Tên sản phẩm, mô tả...">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Danh mục hệ sinh thái</label>
                    <select name="danhmuc_id" class="form-select form-select-sm">
                        <option value="0">Tất cả danh mục</option>
                        <?php foreach($danhmuc as $dm): ?>
                            <option value="<?php echo $dm['id']; ?>" <?php if($danhmuc_id == $dm['id']) echo "selected"; ?>>
                                <?php echo $dm['tendanhmuc']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Khoảng giá</label>
                    <select name="mucgia" class="form-select form-select-sm">
                        <option value="" <?php if(empty($mucgia)) echo "selected"; ?>>Tất cả mức giá</option>
                        <option value="duoi5tr" <?php if($mucgia == "duoi5tr") echo "selected"; ?>>Dưới 5.000.000 đ</option>
                        <option value="5tr-10tr" <?php if($mucgia == "5tr-10tr") echo "selected"; ?>>5.000.000 đ - 10.000.000 đ</option>
                        <option value="tren10tr" <?php if($mucgia == "tren10tr") echo "selected"; ?>>Trên 10.000.000 đ</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Sắp xếp theo</label>
                    <select name="sapxep" class="form-select form-select-sm">
                        <option value="" <?php if(empty($sapxep)) echo "selected"; ?>>Mặc định (Mới nhất)</option>
                        <option value="giatang" <?php if($sapxep == "giatang") echo "selected"; ?>>Giá: Thấp đến Cao</option>
                        <option value="giagiam" <?php if($sapxep == "giagiam") echo "selected"; ?>>Giá: Cao đến Thấp</option>
                        <option value="xemnhieu" <?php if($sapxep == "xemnhieu") echo "selected"; ?>>Xem nhiều nhất</option>
                        <option value="muanhieu" <?php if($sapxep == "muanhieu") echo "selected"; ?>>Bán chạy nhất</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-ui-black btn-sm">Áp dụng bộ lọc</button>
                    <a href="index.php?action=timkiem" class="btn btn-light btn-sm text-secondary border">Xóa bộ lọc</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-secondary small">Tìm thấy <strong><?php echo count($mathang); ?></strong> thiết bị phù hợp</span>
        </div>

        <?php if(empty($mathang)): ?>
            <div class="card border-0 shadow-sm p-5 text-center rounded-4 bg-white border">
                <h5 class="fw-bold text-dark">Không tìm thấy sản phẩm phù hợp</h5>
                <p class="text-secondary small mb-4">Vui lòng thử tìm kiếm với từ khóa khác hoặc bỏ bớt các tiêu chí lọc.</p>
                <div>
                    <a href="index.php" class="btn btn-ui-black btn-sm">Quay về trang chủ</a>
                </div>
            </div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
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
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include("inc/bottom.php"); ?>