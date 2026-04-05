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
                <i class="fas fa-hotel gradient-text"></i>
                <span class="gradient-text">LUXHOME</span>
            </div>
            
            <nav>
                <ul class="nav-links">
                    <li class="nav-item">
                        <a href="index.php?controller=dashboard" class="nav-link <?= $activePage == 'dashboard' ? 'active' : '' ?>">
                            <i class="fas fa-th-large"></i>
                            <span>Tổng quan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=room" class="nav-link <?= $activePage == 'rooms' ? 'active' : '' ?>">
                            <i class="fas fa-bed"></i>
                            <span>Phòng & Sơ đồ</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=booking" class="nav-link <?= $activePage == 'bookings' ? 'active' : '' ?>">
                            <i class="fas fa-calendar-check"></i>
                            <span>Đặt phòng</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=guest" class="nav-link <?= $activePage == 'guests' ? 'active' : '' ?>">
                            <i class="fas fa-user-friends"></i>
                            <span>Khách hàng</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=staff" class="nav-link <?= $activePage == 'staff' ? 'active' : '' ?>">
                            <i class="fas fa-users-gear"></i>
                            <span>Nhân viên</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?controller=report" class="nav-link <?= $activePage == 'reports' ? 'active' : '' ?>">
                            <i class="fas fa-chart-line"></i>
                            <span>Báo cáo</span>
                        </a>
                    </li>
                    <li class="nav-item" style="margin-top: 4rem;">
                        <a href="/settings" class="nav-link">
                            <i class="fas fa-wrench"></i>
                            <span>Cài đặt</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1 style="font-weight: 600; font-size: 1.5rem;"><?= $pageHeader ?? 'Chào mừng back!' ?></h1>
                <div class="glass" style="padding: 0.5rem 1rem; display: flex; align-items: center; gap: 0.5rem;">
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--secondary)); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold;">
                        AD
                    </div>
                    <span>Admin</span>
                    <i class="fas fa-angle-down" style="font-size: 0.75rem; color: var(--text-muted);"></i>
                </div>
            </header>

            <!-- Page Specific Content -->
            <?= $content ?>
        </main>
    </div>
</body>
</html>
