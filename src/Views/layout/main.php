<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuxHome - Quản Lý Khách Sạn</title>
    <!-- Fonts - Modern Industrial Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar Shell -->
        <aside class="sidebar">
            <div class="logo-container">
                <span style="width: 32px; height: 32px; background: var(--slate-900); border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; margin-right: 12px;">
                    <i class="fas fa-h-square" style="color: #fff; font-size: 1.25rem;"></i>
                </span>
                <span class="logo-text">LuxHome</span>
            </div>

            <nav class="nav-section">
                <p class="nav-label">Chính</p>
                <a href="index.php?controller=dashboard" class="nav-link <?= ($_GET['controller'] ?? 'dashboard') == 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-th-large"></i>
                    <span>Tổng quan</span>
                </a>
                <a href="index.php?controller=booking" class="nav-link <?= ($_GET['controller'] ?? '') == 'booking' ? 'active' : '' ?>">
                    <i class="fas fa-calendar-check"></i>
                    <span>Đặt phòng</span>
                </a>
                <a href="index.php?controller=room" class="nav-link <?= ($_GET['controller'] ?? '') == 'room' ? 'active' : '' ?>">
                    <i class="fas fa-bed"></i>
                    <span>Sơ đồ phòng</span>
                </a>
                <a href="index.php?controller=calendar" class="nav-link <?= ($_GET['controller'] ?? '') == 'calendar' ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Lịch phòng</span>
                </a>
            </nav>

            <nav class="nav-section">
                <p class="nav-label">Quản lý</p>
                <a href="index.php?controller=guest" class="nav-link <?= ($_GET['controller'] ?? '') == 'guest' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i>
                    <span>Khách hàng</span>
                </a>
                <a href="index.php?controller=staff" class="nav-link <?= ($_GET['controller'] ?? '') == 'staff' ? 'active' : '' ?>">
                    <i class="fas fa-user-tie"></i>
                    <span>Nhân viên</span>
                </a>
                <a href="index.php?controller=inventory" class="nav-link <?= ($_GET['controller'] ?? '') == 'inventory' ? 'active' : '' ?>">
                    <i class="fas fa-boxes"></i>
                    <span>Vật tư</span>
                </a>
            </nav>

            <nav class="nav-section">
                <p class="nav-label">Tài chính</p>
                <a href="index.php?controller=expenses" class="nav-link <?= ($_GET['controller'] ?? '') == 'expenses' ? 'active' : '' ?>">
                    <i class="fas fa-receipt"></i>
                    <span>Chi phí</span>
                </a>
                <a href="index.php?controller=reports" class="nav-link <?= ($_GET['controller'] ?? '') == 'reports' ? 'active' : '' ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>Báo cáo</span>
                </a>
            </nav>
            
            <div style="margin-top: auto; padding: 1.5rem; border-top: var(--border-light);">
                <div style="background: var(--slate-50); padding: 1rem; border-radius: 12px; border: var(--border-light);">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--slate-900); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700;">
                            <?= substr($_SESSION['user']['name'] ?? 'U', 0, 1) ?>
                        </div>
                        <div style="flex: 1; overflow: hidden;">
                            <p style="font-size: 0.8125rem; font-weight: 700; color: var(--slate-900); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= $_SESSION['user']['name'] ?? 'User' ?></p>
                            <p style="font-size: 0.7rem; color: var(--slate-400); font-weight: 500; text-transform: capitalize;"><?= $_SESSION['user']['role'] ?? 'Staff' ?></p>
                        </div>
                        <a href="index.php?controller=Auth&action=logout" style="color: var(--slate-400); hover: color: var(--danger); transition: 0.2s;">
                            <i class="fas fa-sign-out-alt" style="font-size: 0.875rem;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Workspace Shell -->
        <main class="main-content">
            <header class="header">
                <div class="breadcrumb">
                    <span style="opacity: 0.5;">LuxHome</span>
                    <i class="fas fa-chevron-right" style="font-size: 0.6rem; opacity: 0.4;"></i>
                    <span class="breadcrumb-active"><?= ucfirst($_GET['controller'] ?? 'dashboard') ?></span>
                </div>

                <div style="display: flex; gap: 1rem; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.4rem 0.75rem; background: #fff; border: var(--border-main); border-radius: 8px; font-weight: 600; font-size: 0.8125rem; color: var(--slate-600); box-shadow: var(--shadow-sm);">
                        <i class="far fa-clock" style="opacity: 0.5;"></i>
                        <span><?= date('H:i, d M') ?></span>
                    </div>
                    <button style="width: 38px; height: 38px; border-radius: 8px; background: #fff; border: var(--border-main); color: var(--slate-400); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.2s; box-shadow: var(--shadow-sm);">
                        <i class="far fa-bell"></i>
                    </button>
                </div>
            </header>

            <div class="content-body">
                <?php echo $content; ?>
            </div>
        </main>
    </div>
</body>
</html>
