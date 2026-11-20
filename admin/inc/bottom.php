				</div>
			</main>
			<footer class="footer">
				<div class="container-fluid">
					<div class="row text-muted">
						<div class="col-6 text-start">
							<p class="mb-0">
								<a class="text-muted text-decoration-none" href="#"><strong>UI Store</strong> &bull; Quản trị hệ thống</a> &copy; 2026
							</p>
						</div>
						<div class="col-6 text-end">
							<ul class="list-inline">
								<li class="list-inline-item">
									<a class="text-muted" href="../../public/index.php">Storefront</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</footer>
		</div>
	</div>

	<style>
	#modalXacNhanXoaAdmin {
		display: none !important;
		position: fixed !important;
		top: 0 !important;
		left: 0 !important;
		right: 0 !important;
		bottom: 0 !important;
		width: 100vw !important;
		height: 100vh !important;
		z-index: 99999999 !important;
		background: rgba(15, 23, 42, 0.72) !important;
		backdrop-filter: blur(6px) !important;
		-webkit-backdrop-filter: blur(6px) !important;
		align-items: center !important;
		justify-content: center !important;
		padding: 16px !important;
		margin: 0 !important;
		box-sizing: border-box !important;
	}
	#modalXacNhanXoaAdmin.show-modal {
		display: flex !important;
	}
	#modalXacNhanXoaAdmin .modal-dialog {
		position: relative !important;
		width: 100% !important;
		max-width: 480px !important;
		margin: auto !important;
		transform: none !important;
		pointer-events: auto !important;
		animation: modalCenterPop 0.22s cubic-bezier(0.16, 1, 0.3, 1) !important;
	}
	@keyframes modalCenterPop {
		from {
			opacity: 0;
			transform: scale(0.92) translateY(-20px);
		}
		to {
			opacity: 1;
			transform: scale(1) translateY(0);
		}
	}
	#modalXacNhanXoaAdmin .modal-content {
		background-color: #ffffff !important;
		border-radius: 20px !important;
		border: 1px solid rgba(226, 232, 240, 0.9) !important;
		box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5) !important;
		overflow: hidden !important;
		width: 100% !important;
	}
	</style>

	<div class="modal fade" id="modalXacNhanXoaAdmin" tabindex="-1" aria-hidden="true" style="display: none !important; position: fixed !important; top: 0 !important; left: 0 !important; width: 100vw !important; height: 100vh !important; z-index: 99999999 !important; background: rgba(15, 23, 42, 0.72) !important; backdrop-filter: blur(6px) !important; -webkit-backdrop-filter: blur(6px) !important; align-items: center !important; justify-content: center !important; margin: 0 !important; padding: 16px !important; box-sizing: border-box !important;">
		<div class="modal-dialog modal-dialog-centered" style="position: relative !important; width: 100% !important; max-width: 480px !important; margin: auto !important; transform: none !important;">
			<div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" style="background-color: #ffffff !important; border-radius: 20px !important; border: 1px solid rgba(226, 232, 240, 0.9) !important; box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5) !important; overflow: hidden !important; width: 100% !important;">
				<form method="post" id="formXacNhanXoaAdmin" action="">
					<div class="modal-header border-0 pb-0 pt-4 px-4">
						<h5 class="modal-title fw-bold text-danger d-flex align-items-center">
							<i class="align-middle me-2" data-feather="alert-triangle"></i>Xác nhận xóa dữ liệu
						</h5>
						<button type="button" class="btn-close" onclick="dongModalXacNhanXoa()" aria-label="Close"></button>
					</div>
					<div class="modal-body py-3 px-4">
						<p class="text-secondary small mb-3">
							Thao tác này sẽ xóa dữ liệu vĩnh viễn và không thể hoàn tác. Để đảm bảo an toàn, vui lòng nhập mật khẩu tài khoản quản trị viên của bạn để xác nhận.
						</p>
						<div class="p-3 bg-light rounded-3 border mb-3">
							<div class="small text-muted mb-1">Mục chuẩn bị xóa:</div>
							<div class="fw-bold text-dark" id="tenMucCanXoa">-</div>
						</div>
						<div class="mb-3">
							<label class="form-label small fw-semibold text-danger">Mật khẩu tài khoản quản trị *</label>
							<input type="password" name="admin_password" id="inputAdminPassword" class="form-control rounded-3 py-2" placeholder="Nhập mật khẩu tài khoản quản trị..." required autocomplete="current-password">
						</div>
						<input type="hidden" name="action" value="xoa">
						<input type="hidden" name="id" id="idMucCanXoa" value="">
					</div>
					<div class="modal-footer border-0 pt-0 pb-4 px-4 gap-2">
						<button type="button" class="btn btn-light border rounded-pill px-4" onclick="dongModalXacNhanXoa()">Hủy bỏ</button>
						<button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm">Xác nhận xóa</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<script>
	function dongModalXacNhanXoa() {
		var modalEl = document.getElementById('modalXacNhanXoaAdmin');
		if(modalEl){
			modalEl.classList.remove('show');
			modalEl.classList.remove('show-modal');
			modalEl.style.setProperty('display', 'none', 'important');
		}
	}

	function xacNhanXoa(id, ten, urlAction) {
		var modalEl = document.getElementById('modalXacNhanXoaAdmin');
		if(modalEl){
			var form = document.getElementById('formXacNhanXoaAdmin');
			form.action = urlAction || 'index.php';
			document.getElementById('idMucCanXoa').value = id;
			document.getElementById('tenMucCanXoa').innerText = ten || ('Mã: #' + id);
			document.getElementById('inputAdminPassword').value = '';
			
			modalEl.classList.add('show');
			modalEl.classList.add('show-modal');
			modalEl.style.setProperty('display', 'flex', 'important');
			
			setTimeout(function(){
				var pwd = document.getElementById('inputAdminPassword');
				if(pwd) pwd.focus();
				if(typeof feather !== 'undefined') feather.replace();
			}, 100);
		}
	}

	document.addEventListener('DOMContentLoaded', function(){
		var modalEl = document.getElementById('modalXacNhanXoaAdmin');
		if(modalEl){
			modalEl.style.setProperty('display', 'none', 'important');
			modalEl.addEventListener('click', function(e){
				if(e.target === modalEl){
					dongModalXacNhanXoa();
				}
			});
		}
		document.addEventListener('keydown', function(e){
			if(e.key === 'Escape'){
				dongModalXacNhanXoa();
			}
		});
	});
	</script>
</body>
</html>