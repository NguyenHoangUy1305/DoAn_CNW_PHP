        </div>
    </main>
    <footer class="py-5 bg-white border-top">
        <div class="container px-4 px-lg-5">
            <div class="row g-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-broadcast text-primary me-2"></i>UI STORE VIETNAM</h6>
                    <p class="text-secondary small">Nhà cung cấp giải pháp mạng và hạ tầng viễn thông Ubiquiti UniFi hàng đầu. Đơn giản hóa việc quản lý mạng quy mô gia đình và doanh nghiệp với hiệu năng vượt trội.</p>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold text-dark mb-3">Sản phẩm</h6>
                    <ul class="list-unstyled small text-secondary">
                        <li class="mb-2"><a href="index.php?action=group&id=1" class="text-decoration-none text-secondary">Cloud Gateways</a></li>
                        <li class="mb-2"><a href="index.php?action=group&id=2" class="text-decoration-none text-secondary">WiFi 7 / WiFi 6</a></li>
                        <li class="mb-2"><a href="index.php?action=group&id=3" class="text-decoration-none text-secondary">Switching PoE</a></li>
                        <li class="mb-2"><a href="index.php?action=group&id=4" class="text-decoration-none text-secondary">Camera Protect</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold text-dark mb-3">Hỗ trợ kỹ thuật</h6>
                    <ul class="list-unstyled small text-secondary">
                        <li class="mb-2">Trung tâm bảo hành chính hãng</li>
                        <li class="mb-2">Tài liệu hướng dẫn cài đặt UniFi OS</li>
                        <li class="mb-2">Cập nhật Firmware & Phần mềm</li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold text-dark mb-3">Chính sách & Bảo hành</h6>
                    <ul class="list-unstyled small text-secondary">
                        <li class="mb-2"><a href="index.php?action=baohanh" class="text-decoration-none text-secondary">Tra cứu bảo hành điện tử</a></li>
                        <li class="mb-2">Chính sách giao hàng toàn quốc</li>
                        <li class="mb-2">Chính sách bảo mật dữ liệu</li>
                        <li class="mb-2">Hỗ trợ trả góp lãi suất 0%</li>
                    </ul>
                </div>
            </div>
            <div class="border-top pt-4 text-center text-secondary small">
                <p class="m-0">&copy; 2026 UI Store - Đồ án Công Nghệ Web. Xây dựng theo phong cách Store Ubiquiti.</p>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function(){
        const searchInput = document.getElementById("liveSearchInput");
        const resultsBox = document.getElementById("liveSearchResults");
        if(!searchInput || !resultsBox) return;

        let timer = null;
        searchInput.addEventListener("input", function(){
            clearTimeout(timer);
            const query = this.value.trim();
            if(query.length === 0){
                resultsBox.classList.add("d-none");
                resultsBox.innerHTML = "";
                return;
            }
            timer = setTimeout(function(){
                fetch("index.php?action=timkiem_ajax&tukhoa=" + encodeURIComponent(query))
                    .then(res => res.json())
                    .then(data => {
                        resultsBox.innerHTML = "";
                        if(data && data.length > 0){
                            let html = '<div class="list-group list-group-flush small">';
                            data.forEach(item => {
                                const formattedPrice = new Intl.NumberFormat('vi-VN').format(item.giaban) + ' đ';
                                html += `
                                    <a href="index.php?action=detail&id=${item.id}" class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2">
                                        <img src="../${item.hinhanh}" class="rounded" style="width: 38px; height: 38px; object-fit: contain; background: #f8fafc; padding: 2px;">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="fw-semibold text-truncate text-dark">${item.tenmathang}</div>
                                            <div class="text-primary fw-bold">${formattedPrice}</div>
                                        </div>
                                    </a>
                                `;
                            });
                            html += `
                                <a href="index.php?action=timkiem&tukhoa=${encodeURIComponent(query)}" class="list-group-item list-group-item-action text-center text-primary bg-light fw-semibold py-2">
                                    Xem tất cả kết quả &raquo;
                                </a>
                            </div>`;
                            resultsBox.innerHTML = html;
                            resultsBox.classList.remove("d-none");
                        } else {
                            resultsBox.innerHTML = '<div class="p-3 text-center text-muted small">Không tìm thấy sản phẩm</div>';
                            resultsBox.classList.remove("d-none");
                        }
                    })
                    .catch(() => {
                        resultsBox.classList.add("d-none");
                    });
            }, 200);
        });

        document.addEventListener("click", function(e){
            if(!searchInput.contains(e.target) && !resultsBox.contains(e.target)){
                resultsBox.classList.add("d-none");
            }
        });
    });
    </script>
</body>
</html>
