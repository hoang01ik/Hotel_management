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
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <i class="fas fa-hotel" style="font-size: 1.5rem; color: var(--primary);"></i>
                <span>LUXHOME</span>
            </div>
            
            <nav>
                <ul class="nav-links">
                    <li class="nav-item">
                        <a href="index.php?controller=dashboard" class="nav-link <?= ($activePage == 'dashboard' ? 'active' : '') ?>">
                            <i class="fas fa-chart-line"></i>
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
                            <i class="fas fa-calendar-alt"></i>
                            <span>Đặt phòng</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=calendar" class="nav-link <?= ($activePage == 'calendar' ? 'active' : '') ?>">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Lịch đặt phòng</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=guest" class="nav-link <?= ($activePage == 'guests' ? 'active' : '') ?>">
                            <i class="fas fa-users"></i>
                            <span>Khách hàng</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=staff" class="nav-link <?= ($activePage == 'staff' ? 'active' : '') ?>">
                            <i class="fas fa-user-tie"></i>
                            <span>Nhân viên</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=inventory" class="nav-link <?= ($activePage == 'inventory' ? 'active' : '') ?>">
                            <i class="fas fa-boxes"></i>
                            <span>Kho & Vật tư</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=utility" class="nav-link <?= ($activePage == 'utilities' ? 'active' : '') ?>">
                            <i class="fas fa-concierge-bell"></i>
                            <span>Tiện ích</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=expense" class="nav-link <?= ($activePage == 'expenses' ? 'active' : '') ?>">
                            <i class="fas fa-wallet"></i>
                            <span>Chi tiêu</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=report" class="nav-link <?= ($activePage == 'reports' ? 'active' : '') ?>">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <span>Báo cáo</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2.5rem;">
                <div>
                    <span style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Hệ thống quản lý</span>
                    <h1 style="font-weight: 700; font-size: 1.75rem; margin-top: 0.25rem;"><?= $pageHeader ?? 'Bảng điều khiển' ?></h1>
                </div>
                
                <div class="glass" style="padding: 0.5rem 1rem; display: flex; align-items: center; gap: 0.75rem; cursor: pointer; border-radius: 0.5rem;">
                    <div style="width: 32px; height: 32px; border-radius: 4px; background: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold; color: var(--text-primary);">
                        AD
                    </div>
                    <div style="display: flex; flex-direction: column;">
                        <span style="font-weight: 600; font-size: 0.85rem;">Admin Lux</span>
                        <span style="font-size: 0.775rem; color: var(--text-muted);">Quản trị viên</span>
                    </div>
                </div>
            </header>

            <!-- Page Specific Content -->
            <?= $content ?>
        </main>
    </div>
</body>
</html>
