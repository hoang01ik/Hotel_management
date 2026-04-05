<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'LuxHome - Quản lý Khách sạn' ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
</head>
<body>
    <div class="blob" style="top: -200px; left: -200px;"></div>
    <div class="blob" style="bottom: -200px; right: -200px;"></div>

    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <i class="fas fa-hotel gradient-text" style="font-size: 2.5rem; margin-right: 0.5rem;"></i>
                <span class="gradient-text">LUXHOME</span>
            </div>
            
            <nav>
                <ul class="nav-links">
                    <li class="nav-item">
                        <a href="index.php?controller=dashboard" class="nav-link <?= ($activePage == 'dashboard' ? 'active' : '') ?>">
                            <i class="fas fa-columns"></i>
                            <span>Tổng quan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=room" class="nav-link <?= ($activePage == 'rooms' ? 'active' : '') ?>">
                            <i class="fas fa-bed"></i>
                            <span>Phòng & Sơ đồ</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=booking" class="nav-link <?= ($activePage == 'bookings' ? 'active' : '') ?>">
                            <i class="fas fa-calendar-check"></i>
                            <span>Đặt phòng</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=guest" class="nav-link <?= ($activePage == 'guests' ? 'active' : '') ?>">
                            <i class="fas fa-user-friends"></i>
                            <span>Khách hàng</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=staff" class="nav-link <?= ($activePage == 'staff' ? 'active' : '') ?>">
                            <i class="fas fa-id-badge"></i>
                            <span>Nhân viên</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=inventory" class="nav-link <?= ($activePage == 'inventory' ? 'active' : '') ?>">
                            <i class="fas fa-warehouse"></i>
                            <span>Kho & Vật tư</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=report" class="nav-link <?= ($activePage == 'reports' ? 'active' : '') ?>">
                            <i class="fas fa-chart-pie"></i>
                            <span>Báo cáo</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3.5rem;">
                <div>
                    <span style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 500;">Hành chính</span>
                    <h1 style="font-weight: 700; font-size: 2.25rem; font-family: 'Outfit', sans-serif; margin-top: 0.25rem;"><?= $pageHeader ?? 'Bảng điều khiển' ?></h1>
                </div>
                
                <div class="glass" style="padding: 0.6rem 1.25rem; display: flex; align-items: center; gap: 0.75rem; cursor: pointer; border-radius: 1.5rem;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--secondary)); display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: bold; color: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
                        AD
                    </div>
                    <div style="display: flex; flex-direction: column;">
                        <span style="font-weight: 600; font-size: 0.9rem;">Admin Lux</span>
                        <span style="font-size: 0.7rem; color: var(--text-muted);">Quản trị viên</span>
                    </div>
                    <i class="fas fa-chevron-down" style="font-size: 0.75rem; color: var(--text-muted); margin-left: 0.5rem;"></i>
                </div>
            </header>

            <!-- Page Specific Content -->
            <?= $content ?>
        </main>
    </div>
</body>
</html>
