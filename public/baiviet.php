<?php include("inc/top.php"); ?>

<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Trang chủ</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tin tức & Bài viết công nghệ</li>
            </ol>
        </nav>
        <h3 class="fw-bold text-dark">
            Tin tức & Hướng dẫn kỹ thuật
        </h3>
        <p class="text-muted">Cập nhật xu hướng mạng không dây thế hệ mới, kiến thức hạ tầng viễn thông và giải pháp bảo mật UniFi.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="d-flex flex-column gap-4">
            <?php foreach($dsbaiviet as $bv): ?>
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <a href="index.php?action=baiviet_chitiet&id=<?php echo $bv['id']; ?>">
                                <img src="../<?php echo $bv['hinhanh']; ?>" class="img-fluid w-100 h-100" style="object-fit: cover; min-height: 220px;" alt="<?php echo $bv['tieude']; ?>">
                            </a>
                        </div>
                        <div class="col-md-7 d-flex flex-column p-4">
                            <div class="text-muted small mb-2 d-flex align-items-center gap-3">
                                <span><?php echo date("d/m/Y", strtotime($bv['ngaydang'])); ?></span>
                                <span><?php echo $bv['luotxem']; ?> lượt xem</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">
                                <a href="index.php?action=baiviet_chitiet&id=<?php echo $bv['id']; ?>" class="text-decoration-none text-dark">
                                    <?php echo $bv['tieude']; ?>
                                </a>
                            </h5>
                            <p class="text-secondary small mb-3 flex-grow-1">
                                <?php echo htmlspecialchars($bv['tomtat']); ?>
                            </p>
                            <div>
                                <a href="index.php?action=baiviet_chitiet&id=<?php echo $bv['id']; ?>" class="btn btn-ui-outline btn-sm">
                                    Đọc tiếp &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 rounded-3 bg-white mb-4">
            <h5 class="fw-bold mb-3">Bài viết xem nhiều</h5>
            <div class="d-flex flex-column gap-3">
                <?php foreach($baiviet_noibat as $nb): ?>
                    <div class="d-flex gap-3 align-items-center">
                        <img src="../<?php echo $nb['hinhanh']; ?>" class="rounded" style="width: 70px; height: 60px; object-fit: cover;">
                        <div>
                            <h6 class="small fw-bold mb-1">
                                <a href="index.php?action=baiviet_chitiet&id=<?php echo $nb['id']; ?>" class="text-decoration-none text-dark">
                                    <?php echo $nb['tieude']; ?>
                                </a>
                            </h6>
                            <span class="text-muted" style="font-size: 0.75rem;"><?php echo $nb['luotxem']; ?> lượt xem</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="p-4 rounded-3 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
            <h5 class="fw-bold mb-2">Tư vấn hệ thống UniFi</h5>
            <p class="small text-light mb-3">Đội ngũ kỹ sư mạng sẵn sàng hỗ trợ khảo sát và lên cấu hình tối ưu cho văn phòng và dự án của bạn.</p>
            <a href="index.php?action=baohanh" class="btn btn-sm btn-light fw-bold text-dark w-100">Liên hệ kỹ thuật ngay</a>
        </div>
    </div>
</div>

<?php include("inc/bottom.php"); ?>