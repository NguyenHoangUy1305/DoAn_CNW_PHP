<?php 
include("inc/top.php"); 
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Cửa hàng</a></li>
            <li class="breadcrumb-item active" aria-current="page">So sánh thiết bị</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Bảng so sánh thông số</h2>
            <p class="text-secondary small mb-0">Đặt cạnh nhau các thiết bị UniFi để dễ dàng đối chiếu hiệu năng và giá thành</p>
        </div>
        <?php if(!empty($dssosanh)){ ?>
            <a href="index.php?action=xoatatsosanh" class="btn btn-outline-danger btn-sm">
                Xóa tất cả so sánh
            </a>
        <?php } ?>
    </div>
</div>

<?php if(empty($dssosanh)){ ?>
    <div class="p-5 text-center bg-white rounded-4 border shadow-sm my-4">
        <h4 class="fw-bold mt-3">Chưa có thiết bị nào trong danh sách so sánh</h4>
        <p class="text-secondary small mb-4">Hãy bấm vào biểu tượng so sánh ở các sản phẩm bạn muốn đặt cạnh nhau để đối chiếu!</p>
        <a href="index.php" class="btn btn-ui-black px-4">Khám phá sản phẩm</a>
    </div>
<?php } else { ?>
    <div class="card border rounded-3 bg-white overflow-hidden shadow-sm my-3">
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 180px;" class="align-middle text-start ps-3">Đặc điểm / Thiết bị</th>
                        <?php foreach($dssosanh as $m): ?>
                            <th style="min-width: 240px; max-width: 280px;" class="position-relative p-3">
                                <a href="index.php?action=xoasosanh&id=<?php echo $m["id"]; ?>" class="btn btn-sm btn-light border position-absolute rounded-circle shadow-sm" style="top: 0.5rem; right: 0.5rem;" title="Xóa khỏi so sánh">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                </a>
                                <div class="p-2 mb-2 bg-light rounded">
                                    <?php if(!empty($m["hinhanh"]) && file_exists("../" . $m["hinhanh"])){ ?>
                                        <img src="../<?php echo $m["hinhanh"]; ?>" alt="<?php echo $m["tenmathang"]; ?>" style="max-height: 130px; max-width: 100%; object-fit: contain;">
                                    <?php } else { ?>
                                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#006fff" stroke-width="1.5"><rect width="20" height="8" x="2" y="14" rx="2"/><path d="M6 18h.01"/><path d="M10 18h.01"/><path d="M15 10v4"/></svg>
                                    <?php } ?>
                                </div>
                                <h6 class="fw-bold text-dark text-truncate mb-1" title="<?php echo $m["tenmathang"]; ?>"><?php echo $m["tenmathang"]; ?></h6>
                                <a href="index.php?action=chovaogio&id=<?php echo $m["id"]; ?>" class="btn btn-sm btn-ui-black mt-2 w-100">
                                    Mua ngay
                                </a>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-semibold text-start ps-3 bg-light">Giá bán niêm yết</td>
                        <?php foreach($dssosanh as $m): ?>
                            <td>
                                <span class="fs-5 fw-bold text-primary"><?php echo number_format($m["giaban"]); ?> đ</span>
                                <?php if(!empty($m["gianiemyet"]) && $m["gianiemyet"] > $m["giaban"]){ ?>
                                    <small class="text-muted text-decoration-line-through d-block"><?php echo number_format($m["gianiemyet"]); ?> đ</small>
                                <?php } ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <tr>
                        <td class="fw-semibold text-start ps-3 bg-light">Hệ sinh thái UniFi</td>
                        <?php foreach($dssosanh as $m): ?>
                            <td>
                                <span class="badge bg-primary-subtle text-primary px-3 py-2">
                                    <?php 
                                    $dm_info = $dm->laydanhmuctheoid($m["danhmuc_id"]);
                                    echo $dm_info["tendanhmuc"] ?? "Thiết bị mạng";
                                    ?>
                                </span>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <tr>
                        <td class="fw-semibold text-start ps-3 bg-light">Tình trạng kho hàng</td>
                        <?php foreach($dssosanh as $m): ?>
                            <td>
                                <?php if($m["soluongton"] > 0){ ?>
                                    <span class="badge bg-success-subtle text-success">Còn hàng (<?php echo $m["soluongton"]; ?>)</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger-subtle text-danger">Tạm hết hàng</span>
                                <?php } ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <tr>
                        <td class="fw-semibold text-start ps-3 bg-light">Bảo hành chính hãng</td>
                        <?php foreach($dssosanh as $m): ?>
                            <td class="text-success fw-semibold">
                                24 tháng chính hãng
                            </td>
                        <?php endforeach; ?>
                    </tr>

                    <tr>
                        <td class="fw-semibold text-start ps-3 bg-light">Thông số kỹ thuật & Mô tả</td>
                        <?php foreach($dssosanh as $m): ?>
                            <td class="text-start small text-secondary p-3 lh-base">
                                <?php echo $m["mota"]; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
<?php } ?>

<?php 
include("inc/bottom.php"); 
?>