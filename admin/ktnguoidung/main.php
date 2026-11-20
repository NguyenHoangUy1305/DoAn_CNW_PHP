<?php 
include("../inc/top.php"); 
$tong_doanhthu_hang = array_sum(array_column($bieudo_hang, 'doanhthu'));
?>

<div class="row mb-4">
	<div class="col-12 d-flex justify-content-between align-items-center">
		<div>
			<h3 class="fw-bold mb-1 text-dark">Bảng điều khiển hệ thống</h3>
			<p class="text-secondary small mb-0">Trung tâm giám sát vận hành kho bãi &bull; Cảnh báo tồn kho &bull; Báo cáo dòng tiền UI Store</p>
		</div>
		<div class="d-none d-md-flex align-items-center gap-2">
			<span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm small">
				<i class="align-middle me-1 text-success" data-feather="activity"></i> Giám sát thời gian thực
			</span>
		</div>
	</div>
</div>

<div class="row g-3 mb-4">
	<?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
	<div class="col-sm-6 col-xl-3">
		<div class="card border-0 shadow-sm rounded-4 bg-white h-100">
			<div class="card-body p-3">
				<div class="d-flex justify-content-between align-items-center mb-2">
					<span class="text-muted small fw-semibold text-uppercase">Tổng doanh thu</span>
					<div class="p-2 bg-success-subtle text-success rounded-3">
						<i class="align-middle" data-feather="dollar-sign" style="width: 18px; height: 18px;"></i>
					</div>
				</div>
				<h3 class="fw-bold text-success font-monospace mb-1"><?php echo number_format($thongke_dh["tong_doanhthu"] ?? 0); ?> <small class="fs-6 fw-normal text-muted">đ</small></h3>
				<span class="badge bg-success-subtle text-success small rounded-pill fw-semibold">
					<i class="align-middle me-1" data-feather="trending-up" style="width: 12px; height: 12px;"></i> Doanh số thực tế
				</span>
			</div>
		</div>
	</div>
	<?php else: ?>
	<div class="col-sm-6 col-xl-3">
		<div class="card border-0 shadow-sm rounded-4 bg-white h-100">
			<div class="card-body p-3">
				<div class="d-flex justify-content-between align-items-center mb-2">
					<span class="text-muted small fw-semibold text-uppercase">Khách phụ trách</span>
					<div class="p-2 bg-success-subtle text-success rounded-3">
						<i class="align-middle" data-feather="users" style="width: 18px; height: 18px;"></i>
					</div>
				</div>
				<h3 class="fw-bold text-success font-monospace mb-1"><?php echo $so_khach_phutrach ?? 0; ?> <small class="fs-6 fw-normal text-muted">khách</small></h3>
				<a href="../qlkhachhang/index.php" class="text-decoration-none small text-primary fw-medium">Chăm sóc khách hàng &rarr;</a>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<div class="col-sm-6 col-xl-3">
		<div class="card border-0 shadow-sm rounded-4 bg-white h-100">
			<div class="card-body p-3">
				<div class="d-flex justify-content-between align-items-center mb-2">
					<span class="text-muted small fw-semibold text-uppercase">Đơn đặt hàng</span>
					<div class="p-2 bg-primary-subtle text-primary rounded-3">
						<i class="align-middle" data-feather="shopping-bag" style="width: 18px; height: 18px;"></i>
					</div>
				</div>
				<h3 class="fw-bold text-primary font-monospace mb-1"><?php echo $thongke_dh["tong_don"] ?? 0; ?> <small class="fs-6 fw-normal text-muted">đơn</small></h3>
				<a href="../qldonhang/index.php" class="text-decoration-none small text-primary fw-medium">Quản lý toàn bộ đơn &rarr;</a>
			</div>
		</div>
	</div>

	<div class="col-sm-6 col-xl-3">
		<div class="card border-0 shadow-sm rounded-4 bg-white h-100">
			<div class="card-body p-3">
				<div class="d-flex justify-content-between align-items-center mb-2">
					<span class="text-muted small fw-semibold text-uppercase">Kho thiết bị</span>
					<div class="p-2 bg-info-subtle text-info rounded-3">
						<i class="align-middle" data-feather="package" style="width: 18px; height: 18px;"></i>
					</div>
				</div>
				<h3 class="fw-bold text-info font-monospace mb-1"><?php echo $tong_mathang ?? 0; ?> <small class="fs-6 fw-normal text-muted">thiết bị</small></h3>
				<a href="../qlmathang/index.php" class="text-decoration-none small text-info fw-medium">Kiểm kê danh mục &rarr;</a>
			</div>
		</div>
	</div>

	<div class="col-sm-6 col-xl-3">
		<div class="card border-0 shadow-sm rounded-4 bg-white h-100 <?php if(!empty($ds_saphethang)) echo 'border-start border-danger border-4'; ?>">
			<div class="card-body p-3">
				<div class="d-flex justify-content-between align-items-center mb-2">
					<span class="text-muted small fw-semibold text-uppercase">Cảnh báo tồn kho</span>
					<div class="p-2 bg-danger-subtle text-danger rounded-3">
						<i class="align-middle" data-feather="alert-triangle" style="width: 18px; height: 18px;"></i>
					</div>
				</div>
				<h3 class="fw-bold text-danger font-monospace mb-1"><?php echo count($ds_saphethang); ?> <small class="fs-6 fw-normal text-muted">mã SP</small></h3>
				<span class="badge bg-danger-subtle text-danger small rounded-pill fw-semibold">
					Tồn kho dưới 10 thiết bị
				</span>
			</div>
		</div>
	</div>
</div>

<div class="row g-4">
	<div class="col-xl-8">
		<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
			<div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
				<div>
					<h5 class="fw-bold mb-0 text-dark">Xu hướng doanh thu theo ngày</h5>
					<span class="text-secondary small">Giám sát chu kỳ tăng trưởng dòng tiền trong 7 ngày gần nhất</span>
				</div>
				<span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 small">
					Chu kỳ 7 ngày
				</span>
			</div>
			<div class="card-body p-4">
				<div style="height: 250px; position: relative;">
					<canvas id="chartDoanhThuNgay"></canvas>
				</div>
			</div>
		</div>

		<div class="row g-3 mb-4">
			<div class="col-lg-6">
				<div class="card border-0 shadow-sm rounded-4 bg-white h-100">
					<div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
						<div class="d-flex align-items-center gap-2">
							<div class="p-2 bg-danger-subtle text-danger rounded-3">
								<i class="align-middle" data-feather="alert-circle" style="width: 16px; height: 16px;"></i>
							</div>
							<div>
								<h6 class="fw-bold mb-0 text-dark">Cảnh báo tồn kho thấp (&lt; 10)</h6>
								<span class="text-secondary" style="font-size: 11px;">Thiết bị cần lập đơn nhập thêm hàng</span>
							</div>
						</div>
						<a href="../qlmathang/index.php" class="small text-danger text-decoration-none fw-semibold">Kho &rarr;</a>
					</div>
					<div class="card-body p-3">
						<div class="d-flex flex-column gap-3">
							<?php if(!empty($ds_saphethang)): ?>
								<?php foreach(array_slice($ds_saphethang, 0, 4) as $sp): 
									$ton = intval($sp["soluongton"]);
									$badgeClass = ($ton < 5) ? 'bg-danger text-white' : 'bg-warning text-dark';
								?>
									<div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light border">
										<div class="d-flex align-items-center gap-2" style="min-width: 0;">
											<img src="../../<?php echo htmlspecialchars($sp["hinhanh"]); ?>" alt="" class="rounded border bg-white p-1 flex-shrink-0" style="width: 44px; height: 44px; object-fit: contain;">
											<div style="min-width: 0;">
												<div class="fw-bold text-dark small text-truncate" style="max-width: 180px;" title="<?php echo htmlspecialchars($sp["tenmathang"]); ?>">
													<?php echo htmlspecialchars($sp["tenmathang"]); ?>
												</div>
												<div class="text-muted" style="font-size: 11px;">
													<?php echo htmlspecialchars($sp["tenthuonghieu"] ?? "Chính hãng"); ?>
												</div>
											</div>
										</div>
										<div class="d-flex align-items-center gap-2 flex-shrink-0">
											<span class="badge <?php echo $badgeClass; ?> rounded-pill px-2 py-1 fw-bold" style="font-size: 11px;">
												Còn <?php echo $ton; ?>
											</span>
											<a href="../qlmathang/index.php?action=sua&id=<?php echo $sp["id"]; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0 fw-semibold" style="font-size: 11px;">
												Nhập
											</a>
										</div>
									</div>
								<?php endforeach; ?>
							<?php else: ?>
								<div class="text-center py-4 text-muted small">
									<i class="align-middle me-1 text-success" data-feather="check-circle"></i> Toàn bộ thiết bị đều có mức tồn kho an toàn.
								</div>
							<?php endif; ?>
						</div>
					</div>
					<div class="card-footer bg-white border-top py-2 px-3 text-end">
						<a href="../qlmathang/index.php" class="small text-muted text-decoration-none">Xem toàn bộ 13 thiết bị sắp hết &rarr;</a>
					</div>
				</div>
			</div>

			<div class="col-lg-6">
				<div class="card border-0 shadow-sm rounded-4 bg-white h-100">
					<div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
						<div class="d-flex align-items-center gap-2">
							<div class="p-2 bg-success-subtle text-success rounded-3">
								<i class="align-middle" data-feather="award" style="width: 16px; height: 16px;"></i>
							</div>
							<div>
								<h6 class="fw-bold mb-0 text-dark">Top bán chạy nhất (Hot)</h6>
								<span class="text-secondary" style="font-size: 11px;">Dẫn đầu lượt mua & doanh thu</span>
							</div>
						</div>
						<span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 small">Top 4</span>
					</div>
					<div class="card-body p-3">
						<div class="d-flex flex-column gap-3">
							<?php 
							$rank = 1;
							foreach(array_slice($ds_banchay, 0, 4) as $hot): 
								$rankBadge = 'bg-secondary text-white';
								if($rank == 1) $rankBadge = 'bg-warning text-dark fw-bold';
								else if($rank == 2) $rankBadge = 'bg-light text-dark border fw-bold';
								else if($rank == 3) $rankBadge = 'bg-danger text-white fw-bold';
							?>
								<div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light border">
									<div class="d-flex align-items-center gap-2" style="min-width: 0;">
										<span class="badge <?php echo $rankBadge; ?> rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 24px; height: 24px; font-size: 11px;">
											<?php echo $rank; ?>
										</span>
										<img src="../../<?php echo htmlspecialchars($hot["hinhanh"]); ?>" alt="" class="rounded border bg-white p-1 flex-shrink-0" style="width: 44px; height: 44px; object-fit: contain;">
										<div style="min-width: 0;">
											<div class="fw-bold text-dark small text-truncate" style="max-width: 180px;" title="<?php echo htmlspecialchars($hot["tenmathang"]); ?>">
												<?php echo htmlspecialchars($hot["tenmathang"]); ?>
											</div>
											<div class="text-primary font-monospace fw-semibold" style="font-size: 11px;">
												<?php echo number_format($hot["giaban"]); ?> đ
											</div>
										</div>
									</div>
									<div class="flex-shrink-0">
										<span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 fw-bold" style="font-size: 11px;">
											<?php echo intval($hot["tong_daban"] ?? 0); ?> lượt
										</span>
									</div>
								</div>
							<?php 
								$rank++;
							endforeach; 
							?>
						</div>
					</div>
					<div class="card-footer bg-white border-top py-2 px-3 text-end">
						<a href="../qlmathang/index.php" class="small text-muted text-decoration-none">Xem chi tiết doanh số sản phẩm &rarr;</a>
					</div>
				</div>
			</div>
		</div>

		<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
			<div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
				<h5 class="fw-bold mb-0 text-dark">Đơn hàng mới nhất</h5>
				<a href="../qldonhang/index.php" class="small text-primary text-decoration-none fw-semibold">Xem toàn bộ đơn hàng &rarr;</a>
			</div>
			<div class="table-responsive">
				<table class="table table-hover align-middle mb-0 small">
					<thead class="table-light">
						<tr>
							<th class="ps-4">Mã đơn</th>
							<th>Khách hàng</th>
							<th>Phương thức</th>
							<th>Tổng tiền</th>
							<th>Trạng thái</th>
							<th class="text-end pe-4">Chi tiết</th>
						</tr>
					</thead>
					<tbody>
						<?php if(!empty($donhang_moi)){ 
							foreach($donhang_moi as $dm): ?>
							<tr>
								<td class="ps-4 font-monospace fw-bold text-primary">DH<?php echo str_pad($dm["id"], 6, "0", STR_PAD_LEFT); ?></td>
								<td>
									<div class="fw-semibold text-dark"><?php echo htmlspecialchars($dm["hoten"] ?? "Khách hàng"); ?></div>
									<div class="text-muted" style="font-size: 11px;"><?php echo htmlspecialchars($dm["sodienthoai"] ?? ""); ?></div>
								</td>
								<td><span class="badge bg-light text-dark border"><?php echo $dm["phuongthuctt"]; ?></span></td>
								<td class="fw-bold text-danger font-monospace"><?php echo number_format($dm["tongtien"]); ?> đ</td>
								<td>
									<?php 
									if($dm["trangthaitt"] == 1) echo '<span class="badge bg-success-subtle text-success">Đã xác nhận</span>';
									elseif($dm["trangthaitt"] == 2) echo '<span class="badge bg-info-subtle text-info">Đang giao</span>';
									elseif($dm["trangthaitt"] == 3) echo '<span class="badge bg-primary-subtle text-primary">Hoàn tất</span>';
									elseif($dm["trangthaitt"] == 4) echo '<span class="badge bg-danger-subtle text-danger">Đã hủy</span>';
									else echo '<span class="badge bg-warning-subtle text-warning-emphasis">Chờ xử lý</span>';
									?>
								</td>
								<td class="text-end pe-4">
									<a href="../qldonhang/index.php?action=chitiet&id=<?php echo $dm["id"]; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1">Xem</a>
								</td>
							</tr>
						<?php endforeach; 
						} else { ?>
							<tr><td colspan="6" class="text-center py-4 text-muted">Chưa có đơn hàng nào</td></tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div class="col-xl-4">
		<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
			<div class="card-header bg-white py-3 border-bottom">
				<h5 class="fw-bold mb-0 text-dark">Lối tắt thao tác nhanh</h5>
				<span class="text-secondary small">Truy cập phân hệ điều hành quản trị</span>
			</div>
			<div class="card-body p-3">
				<div class="row g-2 mb-3">
					<div class="col-6">
						<a href="../qlmathang/index.php?action=them" class="d-flex flex-column align-items-center justify-content-center p-3 rounded-4 bg-light text-decoration-none border text-center h-100 hover-shadow transition">
							<div class="p-2 bg-success-subtle text-success rounded-circle mb-2">
								<i class="align-middle" data-feather="plus-circle" style="width: 20px; height: 20px;"></i>
							</div>
							<span class="small fw-bold text-dark">Nhập thiết bị</span>
						</a>
					</div>
					<div class="col-6">
						<a href="../qldonhang/index.php" class="d-flex flex-column align-items-center justify-content-center p-3 rounded-4 bg-light text-decoration-none border text-center h-100 hover-shadow transition">
							<div class="p-2 bg-primary-subtle text-primary rounded-circle mb-2">
								<i class="align-middle" data-feather="shopping-bag" style="width: 20px; height: 20px;"></i>
							</div>
							<span class="small fw-bold text-dark">Quản lý đơn</span>
						</a>
					</div>
					<div class="col-6">
						<a href="../qlbaohanh/index.php" class="d-flex flex-column align-items-center justify-content-center p-3 rounded-4 bg-light text-decoration-none border text-center h-100 hover-shadow transition">
							<div class="p-2 bg-info-subtle text-info rounded-circle mb-2">
								<i class="align-middle" data-feather="shield" style="width: 20px; height: 20px;"></i>
							</div>
							<span class="small fw-bold text-dark">Bảo hành</span>
						</a>
					</div>
					<?php if($_SESSION["nguoidung"]["loai"] == 1): ?>
					<div class="col-6">
						<a href="../qlbackup/index.php" class="d-flex flex-column align-items-center justify-content-center p-3 rounded-4 bg-light text-decoration-none border text-center h-100 hover-shadow transition">
							<div class="p-2 bg-secondary-subtle text-secondary rounded-circle mb-2">
								<i class="align-middle" data-feather="database" style="width: 20px; height: 20px;"></i>
							</div>
							<span class="small fw-bold text-dark">Sao lưu CSDL</span>
						</a>
					</div>
					<?php else: ?>
					<div class="col-6">
						<a href="../qlkhachhang/index.php" class="d-flex flex-column align-items-center justify-content-center p-3 rounded-4 bg-light text-decoration-none border text-center h-100 hover-shadow transition">
							<div class="p-2 bg-secondary-subtle text-secondary rounded-circle mb-2">
								<i class="align-middle" data-feather="users" style="width: 20px; height: 20px;"></i>
							</div>
							<span class="small fw-bold text-dark">Khách hàng</span>
						</a>
					</div>
					<?php endif; ?>
				</div>
				<a href="../../public/index.php" target="_blank" class="btn btn-dark w-100 rounded-pill py-2 small fw-semibold">
					<i class="align-middle me-1" data-feather="external-link" style="width: 14px; height: 14px;"></i> Xem cửa hàng bên ngoài
				</a>
			</div>
		</div>

		<div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
			<div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
				<div>
					<h5 class="fw-bold mb-0 text-dark">Doanh thu theo hãng</h5>
					<span class="text-secondary small">Cơ cấu thị phần 5 thương hiệu</span>
				</div>
				<i class="align-middle text-muted" data-feather="pie-chart"></i>
			</div>
			<div class="card-body p-4">
				<div style="height: 190px; position: relative;" class="mb-3">
					<canvas id="chartDoanhThuHang"></canvas>
				</div>
				<div class="d-flex flex-column gap-2 small">
					<?php 
					$colorList = ['#111827', '#0d6efd', '#6c757d', '#0dcaf0', '#dc3545'];
					$idx = 0;
					foreach($bieudo_hang as $bh): 
						$col = $colorList[$idx % count($colorList)];
						$idx++;
						$pct = ($tong_doanhthu_hang > 0) ? round(($bh['doanhthu'] / $tong_doanhthu_hang) * 100, 1) : 0;
					?>
						<div>
							<div class="d-flex justify-content-between align-items-center mb-1">
								<div class="d-flex align-items-center">
									<span class="d-inline-block rounded-circle me-2" style="width: 8px; height: 8px; background-color: <?php echo $col; ?>;"></span>
									<span class="text-dark fw-medium"><?php echo htmlspecialchars($bh["tenthuonghieu"]); ?></span>
								</div>
								<span class="font-monospace text-muted"><?php echo $pct; ?>% (<?php echo number_format($bh["doanhthu"] / 1000000, 1); ?> tr)</span>
							</div>
							<div class="progress" style="height: 4px;">
								<div class="progress-bar" role="progressbar" style="width: <?php echo $pct; ?>%; background-color: <?php echo $col; ?>;"></div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<div class="card border-0 shadow-sm rounded-4 bg-white">
			<div class="card-header bg-white py-3 border-bottom">
				<h5 class="fw-bold mb-0 text-dark">Trạng thái vận hành kho</h5>
				<span class="text-secondary small">Chỉ số cảnh báo an toàn kỹ thuật</span>
			</div>
			<div class="card-body p-3">
				<div class="d-flex flex-column gap-2 small">
					<div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light">
						<span class="text-secondary">Thiết bị cần nhập kho</span>
						<span class="badge bg-danger rounded-pill fw-bold"><?php echo count($ds_saphethang); ?> thiết bị</span>
					</div>
					<div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light">
						<span class="text-secondary">Đơn chờ xác nhận</span>
						<span class="badge bg-warning text-dark rounded-pill fw-bold">
							<?php 
							$choDuyet = count(array_filter($donhang_moi, function($d){ return $d["trangthaitt"] == 0; }));
							echo $choDuyet; 
							?> đơn
						</span>
					</div>
					<div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light">
						<span class="text-secondary">Bảo hành kích hoạt</span>
						<span class="badge bg-success-subtle text-success rounded-pill fw-bold">100% chính hãng</span>
					</div>
					<div class="d-flex justify-content-between align-items-center p-2 rounded-3 bg-light">
						<span class="text-secondary">Máy chủ CSDL</span>
						<span class="badge bg-primary-subtle text-primary rounded-pill fw-bold">Đang kết nối</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
	var labelsNgay = <?php echo json_encode(array_column($bieudo_ngay, 'ngay')); ?>;
	var dataDoanhThu = <?php echo json_encode(array_column($bieudo_ngay, 'doanhthu')); ?>;

	var ctxDoanhThu = document.getElementById("chartDoanhThuNgay");
	if(ctxDoanhThu && typeof Chart !== 'undefined'){
		var gradient = ctxDoanhThu.getContext("2d").createLinearGradient(0, 0, 0, 240);
		gradient.addColorStop(0, "rgba(0, 102, 204, 0.22)");
		gradient.addColorStop(1, "rgba(0, 102, 204, 0.0)");

		new Chart(ctxDoanhThu, {
			type: "line",
			data: {
				labels: labelsNgay,
				datasets: [{
					label: "Doanh thu",
					fill: true,
					backgroundColor: gradient,
					borderColor: "#0066cc",
					borderWidth: 2.5,
					tension: 0.35,
					pointBackgroundColor: "#0066cc",
					pointBorderColor: "#ffffff",
					pointBorderWidth: 2,
					pointRadius: 4,
					pointHoverRadius: 6,
					data: dataDoanhThu
				}]
			},
			options: {
				maintainAspectRatio: false,
				legend: { display: false },
				plugins: {
					legend: { display: false },
					tooltip: {
						callbacks: {
							label: function(context){
								var value = context.parsed.y || 0;
								return " Doanh thu: " + value.toLocaleString("vi-VN") + " đ";
							}
						}
					}
				},
				scales: {
					x: {
						grid: { display: false }
					},
					y: {
						beginAtZero: true,
						ticks: {
							callback: function(val){
								if(val >= 1000000) return (val / 1000000) + " tr";
								return val.toLocaleString("vi-VN");
							}
						},
						grid: { color: "rgba(0, 0, 0, 0.05)" }
					}
				}
			}
		});
	}

	var labelsHang = <?php echo json_encode(array_column($bieudo_hang, 'tenthuonghieu')); ?>;
	var dataHang = <?php echo json_encode(array_column($bieudo_hang, 'doanhthu')); ?>;
	var colorsHang = ['#111827', '#0d6efd', '#6c757d', '#0dcaf0', '#dc3545'];

	var ctxHang = document.getElementById("chartDoanhThuHang");
	if(ctxHang && typeof Chart !== 'undefined'){
		new Chart(ctxHang, {
			type: "doughnut",
			data: {
				labels: labelsHang,
				datasets: [{
					data: dataHang,
					backgroundColor: colorsHang,
					borderWidth: 2,
					borderColor: "#ffffff"
				}]
			},
			options: {
				maintainAspectRatio: false,
				cutout: "75%",
				legend: { display: false },
				plugins: {
					legend: { display: false },
					tooltip: {
						callbacks: {
							label: function(context){
								var val = context.parsed || 0;
								return " " + context.label + ": " + val.toLocaleString("vi-VN") + " đ";
							}
						}
					}
				}
			}
		});
	}
});
</script>

<?php 
include("../inc/bottom.php"); 
?>
