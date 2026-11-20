<?php include("inc/top.php"); ?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="index.php?action=baiviet" class="text-decoration-none">Bài viết</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($baiviet['tieude']); ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <article class="card border-0 shadow-sm p-4 p-md-5 rounded-3 bg-white">
            <div class="d-flex align-items-center gap-3 text-muted small mb-3">
                <span><?php echo date("d/m/Y H:i", strtotime($baiviet['ngaydang'])); ?></span>
                <span><?php echo $baiviet['luotxem']; ?> lượt xem</span>
                <span>Biên tập bởi UI Store</span>
            </div>

            <h2 class="fw-bold text-dark mb-4"><?php echo htmlspecialchars($baiviet['tieude']); ?></h2>

            <div class="lead text-secondary fw-semibold mb-4 pb-3 border-bottom fst-italic">
                <?php echo htmlspecialchars($baiviet['tomtat']); ?>
            </div>

            <?php if(!empty($baiviet['hinhanh'])): ?>
                <div class="text-center mb-4">
                    <img src="../<?php echo $baiviet['hinhanh']; ?>" class="img-fluid rounded-3 shadow-sm" style="max-height: 450px; width: 100%; object-fit: cover;" alt="<?php echo htmlspecialchars($baiviet['tieude']); ?>">
                </div>
            <?php endif; ?>

            <div class="article-content lh-lg text-dark">
                <?php echo $baiviet['noidung']; ?>
            </div>

            <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center">
                <a href="index.php?action=baiviet" class="btn btn-ui-outline btn-sm">
                    &larr; Quay lại danh sách bài viết
                </a>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-light border" onclick="window.print()">
                        In bài viết
                    </button>
                </div>
            </div>
        </article>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white mb-4">
            <h5 class="fw-bold mb-3">Bài viết cùng chuyên mục</h5>
            <div class="d-flex flex-column gap-3">
                <?php foreach($baiviet_khac as $bk): ?>
                    <?php if($bk['id'] != $baiviet['id']): ?>
                        <div class="d-flex gap-3 align-items-center">
                            <img src="../<?php echo $bk['hinhanh']; ?>" class="rounded" style="width: 70px; height: 60px; object-fit: cover;">
                            <div>
                                <h6 class="small fw-bold mb-1">
                                    <a href="index.php?action=baiviet_chitiet&id=<?php echo $bk['id']; ?>" class="text-decoration-none text-dark">
                                        <?php echo $bk['tieude']; ?>
                                    </a>
                                </h6>
                                <span class="text-muted" style="font-size: 0.75rem;"><?php echo $bk['luotxem']; ?> lượt xem</span>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white">
            <h5 class="fw-bold mb-3">Sản phẩm khuyên dùng</h5>
            <p class="small text-secondary mb-3">Tham khảo các thiết bị phần cứng chính hãng được đề cập trong bài viết.</p>
            <a href="index.php" class="btn btn-ui-black btn-sm w-100">Duyệt sản phẩm ngay</a>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>