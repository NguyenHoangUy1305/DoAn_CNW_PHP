<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>UI Store - Enterprise Networking & Security Solutions</title>
    <style>
        :root {
            --ui-blue: #006fff;
            --ui-blue-hover: #0056cc;
            --ui-dark: #0f172a;
            --ui-dark-surface: #1e293b;
            --ui-gray-bg: #f8fafc;
            --ui-card-well: #f1f5f9;
            --ui-border: #e2e8f0;
            --ui-border-subtle: #f1f5f9;
            --ui-text-muted: #64748b;
            --ui-font: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        body {
            font-family: var(--ui-font);
            background-color: var(--ui-gray-bg);
            color: var(--ui-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            letter-spacing: -0.012em;
            -webkit-font-smoothing: antialiased;
        }
        .navbar-ui {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--ui-border);
            padding: 0.75rem 0;
            z-index: 1030;
        }
        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.04em;
            color: var(--ui-dark) !important;
            font-size: 1.25rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }
        .brand-badge {
            background: var(--ui-dark);
            color: #ffffff;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 800;
        }
        .nav-link {
            font-weight: 500;
            font-size: 0.88rem;
            color: #334155 !important;
            padding: 0.45rem 0.85rem !important;
            border-radius: 9999px;
            transition: all 0.15s ease-in-out;
            white-space: nowrap;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--ui-dark) !important;
            background: #f1f5f9;
        }
        .ui-search-input {
            background-color: #f1f5f9;
            border: 1px solid transparent;
            font-size: 0.85rem;
            padding: 0.45rem 1rem 0.45rem 2.2rem;
            border-radius: 9999px;
            transition: all 0.2s ease;
        }
        .ui-search-input:focus {
            background-color: #ffffff;
            border-color: var(--ui-blue);
            box-shadow: 0 0 0 3px rgba(0, 111, 255, 0.15);
        }
        .ui-search-wrapper {
            width: 170px;
            transition: width 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .ui-search-wrapper:focus-within {
            width: 220px;
        }
        .btn-ui-icon {
            width: 38px;
            height: 38px;
            border-radius: 9999px;
            border: 1px solid var(--ui-border);
            background: #ffffff;
            color: var(--ui-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.2s ease;
            text-decoration: none;
            flex-shrink: 0;
        }
        .btn-ui-icon:hover {
            background: #f1f5f9;
            color: var(--ui-blue);
            border-color: #cbd5e1;
        }
        .btn-ui-icon .icon-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.18rem 0.4rem;
            border-radius: 9999px;
            min-width: 17px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
        }
        .navbar-ui .container-xl {
            position: relative;
        }
        .nav-item.dropdown-mega {
            position: static;
        }
        .mega-dropdown-menu {
            position: absolute !important;
            left: 0.75rem !important;
            right: 0.75rem !important;
            top: calc(100% + 4px) !important;
            width: calc(100% - 1.5rem) !important;
            max-width: 1280px;
            margin: 0 auto !important;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 18px;
            padding: 0;
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.16), 0 0 0 1px rgba(15, 23, 42, 0.03);
            overflow: hidden;
            background-color: #ffffff;
        }
        .mega-zone-left {
            padding: 1.75rem 1.75rem 1.5rem 1.75rem;
        }
        .mega-zone-right {
            background-color: #f8fafc;
            border-left: 1px solid var(--ui-border);
            padding: 1.75rem 1.5rem 1.5rem 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .mega-solution-card {
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
            padding: 0.85rem;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid #f1f5f9;
            transition: all 0.2s ease;
            height: 100%;
        }
        .mega-solution-card:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            box-shadow: 0 6px 16px -4px rgba(15, 23, 42, 0.06);
            transform: translateY(-2px);
        }
        .mega-solution-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background-color: #eff6ff;
            color: #006fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }
        .mega-solution-card:hover .mega-solution-icon {
            background-color: #006fff;
            color: #ffffff;
        }
        .mega-solution-title {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--ui-dark);
            margin-bottom: 0.25rem;
            line-height: 1.25;
        }
        .mega-solution-desc {
            font-size: 0.76rem;
            color: #64748b;
            line-height: 1.35;
            margin-bottom: 0.5rem;
        }
        .mega-solution-links {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }
        .mega-sublink-item {
            font-size: 0.74rem;
            color: #334155;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 0.2rem 0.55rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            transition: all 0.15s ease;
        }
        .mega-sublink-item:hover {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }
        .mega-sublink-item svg {
            opacity: 0.5;
            transition: transform 0.15s ease;
        }
        .mega-sublink-item:hover svg {
            opacity: 1;
            transform: translateX(2px);
        }
        .mega-brand-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.55rem 0.75rem;
            border-radius: 10px;
            text-decoration: none;
            color: var(--ui-dark);
            font-size: 0.82rem;
            font-weight: 600;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            transition: all 0.15s ease;
        }
        .mega-brand-item:hover {
            border-color: #006fff;
            color: #006fff;
            box-shadow: 0 4px 12px rgba(0, 111, 255, 0.08);
            transform: translateX(2px);
        }
        .mega-footer-strip {
            background-color: #f8fafc;
            border-top: 1px solid var(--ui-border);
            padding: 0.75rem 1.75rem;
        }
        .card-product {
            border: 1px solid var(--ui-border);
            border-radius: 16px;
            background-color: #ffffff;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .card-product:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px -8px rgba(15, 23, 42, 0.08);
            border-color: #cbd5e1;
        }
        .product-img-box {
            background-color: var(--ui-card-well);
            aspect-ratio: 1 / 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            position: relative;
            overflow: hidden;
        }
        .product-img-box img {
            max-height: 90%;
            max-width: 90%;
            object-fit: contain;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .card-product:hover .product-img-box img {
            transform: scale(1.05);
        }
        .product-title {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--ui-dark);
            line-height: 1.35;
            letter-spacing: -0.015em;
        }
        .product-price {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--ui-dark);
            letter-spacing: -0.02em;
        }
        .btn-ui-black {
            background-color: var(--ui-dark);
            color: #ffffff !important;
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: 9999px;
            border: none;
            padding: 0.45rem 1rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            text-decoration: none;
            white-space: nowrap;
        }
        .btn-ui-black:hover {
            background-color: var(--ui-blue);
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 111, 255, 0.3);
        }
        .btn-ui-outline {
            border: 1px solid var(--ui-border);
            color: var(--ui-dark) !important;
            background-color: #ffffff;
            font-weight: 500;
            font-size: 0.85rem;
            border-radius: 9999px;
            padding: 0.45rem 0.85rem;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            text-decoration: none;
            white-space: nowrap;
        }
        .btn-ui-outline:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
            color: var(--ui-blue) !important;
        }
        .pill-badge {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.2rem 0.55rem;
            border-radius: 9999px;
            background: #ffffff;
            color: #475569;
            border: 1px solid var(--ui-border);
        }
        .btn-chon-mua {
            border: 1.5px solid #ef4444;
            color: #ef4444 !important;
            background: #ffffff;
            border-radius: 9999px;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.04em;
            padding: 0.45rem 1rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            text-decoration: none;
            width: 100%;
            text-transform: uppercase;
        }
        .btn-chon-mua:hover {
            background: #ef4444;
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.35);
            transform: translateY(-1px);
        }
        .badge-discount {
            background-color: #ef4444;
            color: #ffffff;
            font-weight: 800;
            font-size: 0.72rem;
            letter-spacing: 0.02em;
            padding: 0.25rem 0.55rem;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }
        .badge-brand-card {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.68rem;
            padding: 0.25rem 0.55rem;
            border-radius: 6px;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }
        .hero-banner {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid var(--ui-border);
            border-radius: 20px;
            padding: 3rem 2.5rem;
            margin-bottom: 2.5rem;
        }
        .filter-chip {
            background: #ffffff;
            border: 1px solid var(--ui-border);
            color: #334155;
            padding: 0.45rem 1rem;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.15s ease;
            cursor: pointer;
        }
        .filter-chip:hover {
            border-color: var(--ui-dark);
            color: var(--ui-dark);
            background: #f8fafc;
        }
        .filter-chip.active {
            background: var(--ui-dark);
            color: #ffffff !important;
            border-color: var(--ui-dark);
        }
        main {
            flex: 1 0 auto;
        }
        footer {
            margin-top: auto;
            background-color: #ffffff;
            border-top: 1px solid var(--ui-border);
        }
    </style>
</head>
<body id="top">
    <nav class="navbar navbar-expand-xl navbar-ui sticky-top">
        <div class="container-xl px-3 px-lg-4">
            <a class="navbar-brand" href="index.php">
                <span class="brand-badge">UI</span>
                <span>STORE</span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto mb-2 mb-xl-0 ms-xl-3 align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Cửa hàng</a></li>
                    
                    <li class="nav-item dropdown dropdown-mega">
                        <a class="nav-link dropdown-toggle" href="#" id="menuDanhMuc" role="button" data-bs-toggle="dropdown" data-bs-display="static">
                            Hệ sinh thái & Thiết bị
                        </a>
                        <div class="dropdown-menu mega-dropdown-menu shadow-lg border-0" aria-labelledby="menuDanhMuc">
                            <div class="row g-0">
                                <div class="col-lg-8 mega-zone-left">
                                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                                        <span class="small fw-bold text-uppercase text-secondary" style="letter-spacing: 0.05em; font-size: 11px;">
                                            Giải pháp hạ tầng mạng doanh nghiệp
                                        </span>
                                        <span class="badge bg-light text-secondary border font-monospace" style="font-size: 10px;">Enterprise Hardware</span>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <div class="mega-solution-card">
                                                <div class="mega-solution-icon">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="8" x="2" y="14" rx="2"/><path d="M6 18h.01"/><path d="M10 18h.01"/><path d="M15 10v4"/><path d="M4 10h16"/><path d="M12 2v8"/></svg>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="mega-solution-title">Gateways & Tường lửa UTM</div>
                                                    <div class="mega-solution-desc">Cân bằng tải đa WAN, VPN Site-to-Site, bảo mật IPS/IDS.</div>
                                                    <div class="mega-solution-links">
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=1">
                                                            <span>UniFi Gateway</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=8">
                                                            <span>Cisco ISR</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=10">
                                                            <span>MikroTik CCR</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <div class="mega-solution-card">
                                                <div class="mega-solution-icon">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/><circle cx="6" cy="15" r="1"/><circle cx="10" cy="15" r="1"/><circle cx="14" cy="15" r="1"/><circle cx="18" cy="15" r="1"/></svg>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="mega-solution-title">Switch chuyển mạch & PoE</div>
                                                    <div class="mega-solution-desc">Layer 3 Routing, cổng quang 10G SFP+, cấp nguồn PoE++.</div>
                                                    <div class="mega-solution-links">
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=3">
                                                            <span>UniFi Switch</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=7">
                                                            <span>Cisco Catalyst</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=11">
                                                            <span>MikroTik CRS</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=13">
                                                            <span>Aruba CX</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=14">
                                                            <span>Reyee Switch</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <div class="mega-solution-card">
                                                <div class="mega-solution-icon">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="mega-solution-title">Phát sóng WiFi 7 & WiFi 6</div>
                                                    <div class="mega-solution-desc">Chịu tải 300+ User/AP, Roaming tốc độ cao, độ trễ cực thấp.</div>
                                                    <div class="mega-solution-links">
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=2">
                                                            <span>UniFi WiFi 7</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=9">
                                                            <span>Cisco Meraki</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=12">
                                                            <span>Aruba AP</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=15">
                                                            <span>Reyee Mesh</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <div class="mega-solution-card">
                                                <div class="mega-solution-icon">
                                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="mega-solution-title">Camera Protect & Phụ kiện</div>
                                                    <div class="mega-solution-desc">Camera giám sát AI 4K, Module quang SFP+, Cáp đúc CAT6A.</div>
                                                    <div class="mega-solution-links">
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=4">
                                                            <span>UniFi Protect</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                        <a class="mega-sublink-item" href="index.php?action=group&id=5">
                                                            <span>Cáp & Phụ kiện</span>
                                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m9 18 6-6-6-6"/></svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 mega-zone-right">
                                    <div>
                                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                                            <span class="small fw-bold text-uppercase text-secondary" style="letter-spacing: 0.05em; font-size: 11px;">
                                                Hãng phân phối chính thức
                                            </span>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">Chính hãng 100%</span>
                                        </div>
                                        
                                        <div class="d-flex flex-column gap-2 mb-3">
                                            <a href="index.php?thuonghieu_id=1" class="mega-brand-item">
                                                <span>Ubiquiti Networks</span>
                                                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 10px;">41 thiết bị</span>
                                            </a>
                                            <a href="index.php?thuonghieu_id=2" class="mega-brand-item">
                                                <span>Cisco Systems</span>
                                                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 10px;">5 thiết bị</span>
                                            </a>
                                            <a href="index.php?thuonghieu_id=3" class="mega-brand-item">
                                                <span>MikroTik Network</span>
                                                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 10px;">4 thiết bị</span>
                                            </a>
                                            <a href="index.php?thuonghieu_id=4" class="mega-brand-item">
                                                <span>Aruba Networks (HPE)</span>
                                                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 10px;">3 thiết bị</span>
                                            </a>
                                            <a href="index.php?thuonghieu_id=5" class="mega-brand-item">
                                                <span>Ruijie Networks</span>
                                                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 10px;">3 thiết bị</span>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="p-2.5 bg-white rounded-3 border">
                                        <div class="d-flex align-items-center gap-2 mb-1.5 text-dark" style="font-size: 11px; font-weight: 600;">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/></svg>
                                            <span>Bảo hành phần cứng 24 tháng chính hãng</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 text-dark" style="font-size: 11px; font-weight: 600;">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#006fff" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                                            <span>Cung cấp hồ sơ CO/CQ & Hóa đơn VAT</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mega-footer-strip d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div class="d-flex align-items-center gap-4 text-secondary small">
                                    <span class="d-inline-flex align-items-center gap-1.5 fw-medium text-dark" style="font-size: 12px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/></svg>
                                        Bảo hành 24T (1 đổi 1 trong 30 ngày)
                                    </span>
                                    <span class="d-none d-md-inline-flex align-items-center gap-1.5 fw-medium text-dark" style="font-size: 12px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#006fff" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
                                        Hỗ trợ kỹ thuật cấu hình VLAN, Routing 24/7
                                    </span>
                                </div>
                                <a href="index.php" class="btn btn-sm btn-dark rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5 text-white text-decoration-none" style="font-size: 12px;">
                                    <span>Xem tất cả thiết bị</span>
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    </li>

                    <?php if(!isset($_SESSION["khachhang"])): ?>
                        <li class="nav-item"><a class="nav-link" href="index.php?action=baohanh">Bảo hành</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?action=baiviet">Tin công nghệ</a></li>
                </ul>

                <div class="d-flex align-items-center gap-2 flex-nowrap ms-auto">
                    <div class="position-relative ui-search-wrapper">
                        <form action="index.php" method="get" class="m-0">
                            <input type="hidden" name="action" value="timkiem">
                            <div class="position-relative">
                                <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-secondary" style="pointer-events: none;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                                </span>
                                <input type="text" name="tukhoa" id="liveSearchInput" class="form-control ui-search-input" placeholder="Tìm thiết bị..." autocomplete="off" value="<?php echo htmlspecialchars($_GET['tukhoa'] ?? ''); ?>">
                            </div>
                        </form>
                        <div id="liveSearchResults" class="position-absolute start-0 end-0 bg-white shadow-lg rounded-3 border mt-1 d-none" style="z-index: 1050; max-height: 380px; overflow-y: auto;"></div>
                    </div>

                    <a href="index.php?action=sosanh" class="btn-ui-icon" title="So sánh thiết bị">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m16 3 4 4-4 4"/><path d="M20 7H4"/><path d="m8 21-4-4 4-4"/><path d="M4 17h16"/></svg>
                        <?php if(count($_SESSION['sosanh'] ?? []) > 0): ?>
                            <span class="badge bg-secondary icon-badge"><?php echo count($_SESSION['sosanh']); ?></span>
                        <?php endif; ?>
                    </a>

                    <a href="index.php?action=yeuthich" class="btn-ui-icon" title="Danh sách yêu thích">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                        <?php if(count($_SESSION['yeuthich'] ?? []) > 0): ?>
                            <span class="badge bg-danger icon-badge"><?php echo count($_SESSION['yeuthich']); ?></span>
                        <?php endif; ?>
                    </a>

                    <?php if(isset($_SESSION["khachhang"])){ 
                        $kh_avatar = $_SESSION["khachhang"]["hinhanh"] ?? "";
                        $avatar_url = "";
                        if(!empty($kh_avatar)){
                            $avatar_url = (strpos($kh_avatar, "http") === 0) ? $kh_avatar : "../images/users/" . $kh_avatar;
                        }
                    ?>
                        <div class="dropdown">
                            <button class="btn btn-ui-outline btn-sm dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                <?php if(!empty($avatar_url)): ?>
                                    <img src="<?php echo htmlspecialchars($avatar_url); ?>" referrerpolicy="no-referrer" class="rounded-circle border" style="width: 22px; height: 22px; object-fit: cover;" onerror="this.onerror=null; this.src='../images/users/user.png';" alt="Avatar">
                                <?php else: ?>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <?php endif; ?>
                                <span><?php echo htmlspecialchars($_SESSION["khachhang"]["hoten"]); ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3" style="min-width: 240px;">
                                <li class="px-3 py-2 border-bottom mb-1 bg-light rounded-top-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if(!empty($avatar_url)): ?>
                                            <img src="<?php echo htmlspecialchars($avatar_url); ?>" referrerpolicy="no-referrer" class="rounded-circle border" style="width: 36px; height: 36px; object-fit: cover;" onerror="this.onerror=null; this.src='../images/users/user.png';" alt="Avatar">
                                        <?php else: ?>
                                            <div class="brand-badge" style="width: 36px; height: 36px; font-size: 0.85rem;">UI</div>
                                        <?php endif; ?>
                                        <div class="overflow-hidden">
                                            <div class="fw-bold text-dark text-truncate" style="font-size: 0.9rem;"><?php echo htmlspecialchars($_SESSION["khachhang"]["hoten"]); ?></div>
                                            <div class="text-secondary small text-truncate" style="font-size: 0.75rem;"><?php echo htmlspecialchars($_SESSION["khachhang"]["email"]); ?></div>
                                        </div>
                                    </div>
                                </li>
                                <li><a class="dropdown-item py-2 fw-medium text-primary" href="index.php?action=hoso"><svg class="me-2" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>Hồ sơ của tôi</a></li>
                                <li><a class="dropdown-item py-2" href="index.php?action=thongtin"><svg class="me-2" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>Đơn hàng của tôi</a></li>
                                <li><a class="dropdown-item py-2" href="index.php?action=tragop"><svg class="me-2" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>Hợp đồng trả góp 0%</a></li>
                                <li><a class="dropdown-item py-2" href="index.php?action=baohanh"><svg class="me-2" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>Tra cứu bảo hành</a></li>
                                <li><a class="dropdown-item py-2" href="index.php?action=yeuthich"><svg class="me-2" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>Danh sách yêu thích</a></li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="index.php?action=dangxuat"><svg class="me-2" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Đăng xuất</a></li>
                            </ul>
                        </div>
                    <?php } else { ?>
                        <a href="index.php?action=dangnhap" class="btn btn-ui-outline btn-sm">
                            Đăng nhập
                        </a>
                    <?php } ?>

                    <a href="index.php?action=giohang" class="btn btn-ui-black btn-sm">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        <span>Giỏ hàng</span>
                        <span class="badge bg-primary rounded-pill"><?php echo demhangtronggio(); ?></span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <main class="py-4">
        <div class="container-xl px-3 px-lg-4">
