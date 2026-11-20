<?php include("../inc/top.php"); ?>

<div class="row">
    <div class="col-12 col-xl-10 mx-auto">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0 text-dark">Thêm bài viết mới</h3>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="align-middle me-1" data-feather="arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form action="index.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="xlthem">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tiêu đề bài viết</label>
                        <input type="text" name="txttieude" class="form-control" required placeholder="Nhập tiêu đề bài viết...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Hình ảnh đại diện</label>
                        <input type="file" name="filehinhanh" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tóm tắt ngắn</label>
                        <textarea name="txttomtat" rows="3" class="form-control" required placeholder="Tóm tắt ngắn gọn nội dung bài viết..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Nội dung chi tiết (HTML)</label>
                        <textarea name="txtnoidung" rows="10" class="form-control" required placeholder="Soạn thảo nội dung bài viết (chấp nhận thẻ HTML: &lt;p&gt;, &lt;h4&gt;, &lt;ul&gt;, &lt;li&gt;...)..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="index.php" class="btn btn-secondary">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="align-middle me-1" data-feather="save"></i> Lưu bài viết
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include("../inc/bottom.php"); ?>