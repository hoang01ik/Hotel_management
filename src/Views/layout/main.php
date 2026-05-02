<?php
$currentController = strtolower($activePage ?? $_GET['controller'] ?? 'dashboard');
// Map common plural names to singular for consistency with breadcrumb/translations
$currentController = match($currentController) {
    'rooms' => 'room',
    'bookings' => 'booking',
    'guests' => 'guest',
    'staffs' => 'staff',
    'inventories' => 'inventory',
    'expenses' => 'expense',
    'reports' => 'report',
    default => $currentController
};
?>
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
    <style>
        /* Page Load Transitions */
        .page-loader-bar {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(to right, #4f46e5, #818cf8);
            z-index: 9999;
            width: 0;
            opacity: 0;
            transition: width 0.4s cubic-bezier(0.1, 0.7, 0.1, 1), opacity 0.3s;
            pointer-events: none;
        }
        .page-loader-bar.loading {
            width: 70%;
            opacity: 1;
        }
        .page-loader-bar.complete {
            width: 100%;
            opacity: 0;
        }
        
        .content-body {
            opacity: 0;
            transform: translateY(10px) scale(0.99);
            animation: pageEntry 0.5s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            animation-delay: 0.1s;
        }
        
        @keyframes pageEntry {
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Card micro-animation delay */
        .card {
            opacity: 0;
            animation: cardFadeIn 0.6s ease forwards;
        }
        @keyframes cardFadeIn {
            to { opacity: 1; }
        }
        .card:nth-child(1) { animation-delay: 0.15s; }
        .card:nth-child(2) { animation-delay: 0.25s; }
        .card:nth-child(3) { animation-delay: 0.35s; }
    </style>
</head>
<body>
    <div id="loader-bar" class="page-loader-bar"></div>
    
    <!-- Mobile Header -->
    <div class="mobile-header">
        <button id="sidebar-toggle" class="mobile-toggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="logo-wrapper">
             <span class="logo-text" style="color: var(--slate-900); font-size: 1.1rem; letter-spacing: -0.04em;">Lux<span style="opacity: 0.6; font-weight: 500;">Home</span></span>
        </div>
        <div style="width: 40px;"></div>
    </div>

    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" class="sidebar-overlay"></div>

    <div class="app-container">
        <!-- Sidebar Shell -->
        <!-- Sidebar Shell -->
        <aside id="sidebar" class="sidebar" style="background: var(--slate-900); color: #fff; border: none; box-shadow: var(--shadow-lg);">
            <div class="logo-container" style="border-bottom: 1px solid rgba(255,255,255,0.05); height: 90px;">
                <span style="width: 38px; height: 38px; background: #fff; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; margin-right: 14px; box-shadow: 0 0 20px rgba(255,255,255,0.15);">
                    <i class="fas fa-crown" style="color: var(--slate-900); font-size: 1.125rem;"></i>
                </span>
                <span class="logo-text" style="color: #fff; font-size: 1.375rem; letter-spacing: -0.04em;">Lux<span style="opacity: 0.6; font-weight: 500;">Home</span></span>
            </div>

            <div style="flex: 1; padding: 1.75rem 0.75rem; display: flex; flex-direction: column; gap: 2rem; overflow-y: auto;">
                <nav class="nav-section">
                    <p class="nav-label">PHÂN TÍCH</p>
                    <a href="index.php?controller=dashboard" class="nav-link <?= $currentController == 'dashboard' ? 'active' : '' ?>">
                        <i class="fas fa-th-large"></i>
                        <span>Tổng quan</span>
                    </a>
                    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                    <a href="index.php?controller=report" class="nav-link <?= $currentController == 'report' ? 'active' : '' ?>">
                        <i class="fas fa-chart-pie"></i>
                        <span>Báo cáo</span>
                    </a>
                    <?php endif; ?>
                </nav>

                <nav class="nav-section">
                    <p class="nav-label">VẬN HÀNH</p>
                    <a href="index.php?controller=booking" class="nav-link <?= $currentController == 'booking' ? 'active' : '' ?>">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Đặt phòng</span>
                    </a>
                    <a href="index.php?controller=room" class="nav-link <?= $currentController == 'room' ? 'active' : '' ?>">
                        <i class="fas fa-door-open"></i>
                        <span>Sơ đồ phòng</span>
                    </a>
                    <a href="index.php?controller=calendar" class="nav-link <?= $currentController == 'calendar' ? 'active' : '' ?>">
                        <i class="fas fa-stream"></i>
                        <span>Lịch tuần</span>
                    </a>
                </nav>

                <nav class="nav-section">
                    <p class="nav-label">QUẢN TRỊ</p>
                    <a href="index.php?controller=guest" class="nav-link <?= $currentController == 'guest' ? 'active' : '' ?>">
                        <i class="fas fa-users"></i>
                        <span>Khách hàng</span>
                    </a>
                    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                    <a href="index.php?controller=staff" class="nav-link <?= $currentController == 'staff' ? 'active' : '' ?>">
                        <i class="fas fa-user-shield"></i>
                        <span>Nhân sự</span>
                    </a>
                    <?php endif; ?>
                    <a href="index.php?controller=inventory" class="nav-link <?= $currentController == 'inventory' ? 'active' : '' ?>">
                        <i class="fas fa-boxes"></i>
                        <span>Vật tư</span>
                    </a>
                    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                    <a href="index.php?controller=finance" class="nav-link <?= $currentController == 'finance' ? 'active' : '' ?>">
                        <i class="fas fa-coins"></i>
                        <span>Tài chính</span>
                    </a>
                    <a href="index.php?controller=expense" class="nav-link <?= $currentController == 'expense' ? 'active' : '' ?>">
                        <i class="fas fa-wallet"></i>
                        <span>Thu chi</span>
                    </a>
                    <?php endif; ?>
                </nav>
                <nav class="nav-section">
                    <p class="nav-label">HỖ TRỢ</p>
                    <a href="index.php?controller=chat" class="nav-link <?= $currentController == 'chat' ? 'active' : '' ?>">
                        <i class="fas fa-comments"></i>
                        <span>Thảo luận</span>
                    </a>
                    <a href="index.php?controller=guide" class="nav-link <?= $currentController == 'guide' ? 'active' : '' ?>">
                        <i class="fas fa-question-circle"></i>
                        <span>Hướng dẫn</span>
                    </a>
                </nav>
            </div>

            <!-- Profile Area -->
            <div style="padding: 1.5rem; background: rgba(0,0,0,0.2); border-top: 1px solid rgba(255,255,255,0.05);">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 38px; height: 38px; border-radius: 12px; background: linear-gradient(135deg, #4f46e5, #312e81); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 0.875rem; font-weight: 700; border: 1px solid rgba(255,255,255,0.1);">
                        <?= substr($_SESSION['user']['name'] ?? 'U', 0, 1) ?>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <p style="font-size: 0.8125rem; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= $_SESSION['user']['name'] ?? 'User' ?></p>
                        <p style="font-size: 0.65rem; color: var(--slate-400); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 0.125rem;"><?= ($_SESSION['user']['role'] ?? '') === 'admin' ? 'Quản trị viên' : 'Nhân viên' ?></p>
                    </div>
                    <a href="index.php?controller=auth&action=logout" style="color: var(--slate-500); hover: color: #fff; transition: 0.2s; padding: 0.5rem; border-radius: 8px;">
                        <i class="fas fa-power-off" style="font-size: 0.875rem;"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Workspace Shell -->
        <main class="main-content">
            <header class="header" style="height: 72px; padding: 0 2.5rem; background: rgba(255,255,255,0.95); box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                <?php
                $translations = [
                    'dashboard' => 'Tổng quan',
                    'booking' => 'Đặt phòng',
                    'room' => 'Sơ đồ phòng',
                    'guest' => 'Khách hàng',
                    'staff' => 'Nhân sự',
                    'inventory' => 'Vật tư',
                    'expense' => 'Thu chi',
                    'report' => 'Báo cáo',
                    'finance' => 'Tài chính',
                    'chat' => 'Thảo luận nội bộ',
                    'notification' => 'Trung tâm thông báo',
                    'calendar' => 'Lịch tuần',
                    'guide' => 'Hướng dẫn'
                ];
                $currentControllerName = strtolower($activePage ?? $_GET['controller'] ?? 'dashboard');
                // Standardize common plural names
                $currentControllerName = match($currentControllerName) {
                    'rooms' => 'room',
                    'bookings' => 'booking',
                    'guests' => 'guest',
                    'staffs' => 'staff',
                    'inventories' => 'inventory',
                    'expenses' => 'expense',
                    'reports' => 'report',
                    default => $currentControllerName
                };
                $translatedLabel = $translations[$currentControllerName] ?? ucfirst($currentControllerName);
                ?>
                <div class="breadcrumb" style="font-size: 0.875rem; font-weight: 600;">
                    <span style="opacity: 0.4;">Quản trị</span>
                    <i class="fas fa-chevron-right" style="font-size: 0.625rem; opacity: 0.1; margin: 0 0.25rem;"></i>
                    <span class="breadcrumb-active" style="color: var(--slate-900); font-weight: 700;"><?php echo htmlspecialchars($translatedLabel); ?></span>
                </div>


                <div style="display: flex; gap: 1.5rem; align-items: center;">
                    <div style="display: flex; align-items: center; gap: 0.625rem; padding: 0.5rem 1.125rem; background: #fff; border: 1.5px solid #e2e8f0; border-radius: 12px; font-weight: 700; font-size: 0.8125rem; color: #475569; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                        <i class="far fa-calendar-alt" style="color: #4f46e5; font-size: 0.9375rem;"></i>
                        <?php
                            $days = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
                            $dayName = $days[date('w')];
                        ?>
                        <span><?= $dayName ?>, <?= date('d/m/Y') ?></span>
                    </div>
                    
                    <div style="width: 1px; height: 1.5rem; background: var(--slate-100);"></div>
                    
                    <div style="display: flex; gap: 0.75rem;">
                        <a href="index.php?controller=notification" id="notification-bell" style="width: 42px; height: 42px; border-radius: 12px; background: #fff; border: 1.5px solid #e2e8f0; color: #64748b; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; position: relative; text-decoration: none; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                            <i class="far fa-bell" style="font-size: 1.125rem;"></i>
                            <span id="unread-count" style="display: none; position: absolute; top: -4px; right: -4px; width: 20px; height: 20px; background: #ef4444; border-radius: 50%; border: 2.5px solid #fff; color: #fff; font-size: 0.65rem; font-weight: 800; align-items: center; justify-content: center;">0</span>
                        </a>
                    </div>
                </div>
            </header>

            <div class="content-body">
                <?php echo $content; ?>
            </div>
        </main>
    </div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Notification Polling
        const unreadBadge = document.getElementById('unread-count');
        
        function updateNotifications() {
            fetch('index.php?controller=notification&action=getUnread')
                .then(response => response.json())
                .then(data => {
                    if (data.unread_count > 0) {
                        unreadBadge.textContent = data.unread_count;
                        unreadBadge.style.display = 'flex';
                    } else {
                        unreadBadge.style.display = 'none';
                    }
                })
                .catch(err => console.error('Error fetching notifications:', err));
        }

        updateNotifications();
        setInterval(updateNotifications, 30000); // Poll every 30 seconds

        const loader = document.getElementById('loader-bar');
        
        // Show completion on load
        loader.classList.add('complete');
        setTimeout(() => {
            loader.classList.remove('complete');
            loader.style.width = '0';
        }, 500);

        // Intercept clicks on links
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (link && 
                link.href && 
                link.href.startsWith(window.location.origin) && 
                !link.target && 
                !link.href.includes('#') &&
                !link.getAttribute('onclick')) {
                
                // Exclude some links if needed
                if (link.getAttribute('href').includes('logout')) return;
                
                loader.classList.remove('complete');
                loader.classList.add('loading');
                
                // Allow some time for animation before browser starts navigating
                // But don't preventDefault as we want real navigation
            }
        });
    });

    // --- Mobile Sidebar Toggle Implementation ---
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebar-toggle');
    const overlay = document.getElementById('sidebar-overlay');

    if (toggleBtn && sidebar && overlay) {
        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });

        // Close sidebar when clicking overlay
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });

        // Close sidebar on link click (for mobile SPA feel)
        const sidebarLinks = sidebar.querySelectorAll('.nav-link');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 1024) {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                }
            });
        });
    }
</script>
</body>
</html>
