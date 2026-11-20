<?php 
include("inc/top.php"); 
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Cửa hàng</a></li>
            <li class="breadcrumb-item active" aria-current="page">Sản phẩm yêu thích</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Danh sách yêu thích</h2>
            <p class="text-secondary small mb-0">Các thiết bị mạng & an ninh UniFi bạn đã lưu lại</p>
        </div>
        <span class="badge bg-light text-dark border px-3 py-2"><?php echo count($dsyeuthich ?? []); ?> thiết bị</span>
    </div>
</div>

<?php if(empty($dsyeuthich)){ ?>
    <div class="p-5 text-center bg-white rounded-4 border shadow-sm my-4">
        <h4 class="fw-bold mt-3">Danh sách yêu thích đang trống</h4>
        <p class="text-secondary small mb-4">Bạn chưa lưu sản phẩm nào. Hãy bấm biểu tượng trái tim ở các sản phẩm bạn quan tâm!</p>
        <a href="index.php" class="btn btn-ui-black px-4">Khám phá sản phẩm ngay</a>
    </div>
<?php } else { ?>
    <div class="row gx-4 gy-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 my-2">
        <?php foreach($dsyeuthich as $m): ?>
            <div class="col">
                <div class="card h-100 card-product position-relative">
                    <a href="index.php?action=xoayeuthich&id=<?php echo $m["id"]; ?>" class="btn btn-sm btn-light border position-absolute rounded-circle shadow-sm" style="top: 0.75rem; right: 0.75rem; z-index: 10;" title="Xóa khỏi yêu thích">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </a>

                    <a href="index.php?action=detail&id=<?php echo $m["id"]; ?>" class="product-img-box text-decoration-none">
                        <?php if(!empty($m["hinhanh"]) && file_exists("../" . $m["hinhanh"])){ ?>
                            <img src="../<?php echo $m["hinhanh"]; ?>" alt="<?php echo $m["tenmathang"]; ?>">
                        <?php } else { ?>
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#006fff" stroke-width="1.5"><rect width="20" height="8" x="2" y="14" rx="2"/><path d="M6 18h.01"/><path d="M10 18h.01"/><path d="M15 10v4"/></svg>
                        <?php } ?>
                    </a>

                    <div class="card-body p-4 d-flex flex-column">
                        <a class="text-decoration-none text-dark" href="index.php?action=detail&id=<?php echo $m["id"]; ?>">
                            <h6 class="fw-bold mb-2 text-truncate" title="<?php echo $m["tenmathang"]; ?>"><?php echo $m["tenmathang"]; ?></h6>
                        </a>
                        <div class="small text-secondary mb-3 text-truncate-2">
                            <?php echo strip_tags($m["mota"]); ?>
                        </div>
                        
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <?php if (!empty($m["gianiemyet"]) && $m["gianiemyet"] > $m["giaban"]){ ?>
                                    <small class="text-muted text-decoration-line-through d-block"><?php echo number_format($m["gianiemyet"]); ?> đ</small>
                                <?php } ?>
                                <span class="product-price text-danger"><?php echo number_format($m["giaban"]); ?> <small class="fw-normal text-muted" style="font-size: 0.75rem;">đ</small></span>
                            </div>
                            <div class="d-flex gap-1">
                                <a class="btn btn-sm btn-outline-secondary" href="index.php?action=themsosanh&id=<?php echo $m["id"]; ?>" title="So sánh thiết bị này">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 3 4 4-4 4"/><path d="M20 7H4"/><path d="m8 21-4-4 4-4"/><path d="M4 17h16"/></svg>
                                </a>
                                <a class="btn btn-sm btn-ui-black" href="index.php?action=chovaogio&id=<?php echo $m["id"]; ?>">
                                    Mua
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php } ?>

<?php 
include("inc/bottom.php"); 
?>