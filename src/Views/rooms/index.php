<div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 3rem; gap: 2rem; flex-wrap: wrap;">
    <div>
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Danh sách phòng</h1>
        <div style="display: flex; gap: 0.5rem; margin-top: 1rem; flex-wrap: wrap;">
            <a href="index.php?controller=room" class="btn-filter <?= !isset($_GET['type']) && !isset($_GET['status']) ? 'active' : '' ?>">Tất cả</a>
            <a href="index.php?controller=room&type=Phòng đơn" class="btn-filter <?= ($_GET['type'] ?? '') == 'Phòng đơn' ? 'active' : '' ?>">Phòng đơn</a>
            <a href="index.php?controller=room&type=Phòng đôi" class="btn-filter <?= ($_GET['type'] ?? '') == 'Phòng đôi' ? 'active' : '' ?>">Phòng đôi</a>
            <a href="index.php?controller=room&type=VIP Suite" class="btn-filter <?= ($_GET['type'] ?? '') == 'VIP Suite' ? 'active' : '' ?>">Suite cao cấp</a>
        </div>
    </div>
    
    <div style="display: flex; gap: 0.75rem; align-items: center;">
        <div style="display: flex; align-items: center; padding: 0.625rem 1rem; gap: 0.75rem; border: var(--border-main); background: #fff; border-radius: var(--radius-sm); width: 220px; box-shadow: var(--shadow-sm);">
            <i class="fas fa-search" style="color: var(--slate-300); font-size: 0.875rem;"></i>
            <input type="text" id="room_search" placeholder="Tìm số phòng..." style="border: none; outline: none; font-size: 0.875rem; width: 100%; font-weight: 500; background: transparent;">
        </div>
        
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <a href="/index.php?controller=room&action=create" class="btn-premium" style="padding: 0.625rem 1.25rem; border-radius: var(--radius-sm);">
            <i class="fas fa-plus" style="font-size: 0.75rem;"></i> <span>Thêm phòng</span>
        </a>
        <?php endif; ?>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
    <?php foreach ($rooms as $room): ?>
    <?php 
        $statusColor = match($room->status) {
            'Vacant' => '#10b981',
            'Occupied' => '#ef4444',
            'Cleaning' => '#f59e0b',
            'Stayover' => '#3b82f6',
            default => '#6b7280'
        };
        $statusLabel = match($room->status) {
            'Vacant' => 'Sẵn sàng',
            'Occupied' => 'Đang ở',
            'Cleaning' => 'Đang dọn',
            'Stayover' => 'Gia hạn',
            default => 'Khác'
        };
        $statusBadgeClass = match($room->status) {
            'Vacant' => 'badge-success',
            'Occupied' => 'badge-danger',
            'Cleaning' => 'badge-warning',
            'Stayover' => 'badge-info',
            default => ''
        };
    ?>
    <div class="room-card" style="background: #fff; border: var(--border-main); border-radius: var(--radius-md); padding: 1.75rem; display: flex; flex-direction: column; gap: 1.5rem; transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1); position: relative; box-shadow: var(--shadow-sm);">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <span class="room-name" style="font-size: 1.375rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.02em;">#<?= $room->name ?></span>
                <span style="color: var(--slate-400); font-size: 0.8125rem; font-weight: 600; margin-top: 0.125rem; display: block;"><?= $room->type ?></span>
            </div>
            <span class="badge <?= $statusBadgeClass ?>" style="padding: 0.35rem 0.75rem;"><?= $statusLabel ?></span>
        </div>

        <div style="padding: 1rem 0; border-top: var(--border-light); border-bottom: var(--border-light);">
            <div style="display: flex; align-items: baseline; gap: 0.25rem;">
                <span style="font-size: 1.5rem; font-weight: 700; color: var(--slate-900);"><?= number_format(floatval(str_replace(['.', ','], '', $room->price)), 0, ',', '.') ?></span>
                <span style="font-size: 0.8125rem; color: var(--slate-400); font-weight: 600;">đ / đêm</span>
            </div>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
            <?php foreach ($room->utilities as $utility): ?>
            <span style="font-size: 0.65rem; font-weight: 600; padding: 0.25rem 0.625rem; background: var(--slate-50); color: var(--slate-500); border-radius: 6px; border: 1px solid var(--slate-100);"><?= $utility ?></span>
            <?php endforeach; ?>
        </div>

        <div style="display: flex; gap: 0.625rem; margin-top: auto; align-items: stretch;">
            <?php if($room->status == 'Vacant'): ?>
            <a href="/index.php?controller=booking&action=create&room_id=<?= $room->id ?>" class="btn-premium" style="flex: 1; height: 46px; display: flex; align-items: center; justify-content: center; font-size: 0.8125rem; border-radius: 10px; text-decoration: none;">Nhận phòng</a>
            <?php elseif($room->status == 'Cleaning'): ?>
            <a href="/index.php?controller=room&action=updateStatus&id=<?= $room->id ?>&status=Vacant" class="btn-secondary" style="flex: 1; height: 46px; display: flex; align-items: center; justify-content: center; font-size: 0.8125rem; border-radius: 10px; background: #ecfdf5; color: #059669; border: 1px solid #dcfce7; font-weight: 700; text-decoration: none;">Hoàn tất dọn</a>
            <?php else: ?>
            <a href="/index.php?controller=booking&action=index" class="btn-secondary" style="flex: 1; height: 46px; display: flex; align-items: center; justify-content: center; font-size: 0.8125rem; border-radius: 10px; text-decoration: none; font-weight: 600; color: var(--slate-600);">CHI TIẾT</a>
            <?php endif; ?>
            
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <div class="admin-actions-dropdown" style="position: relative; display: flex;">
                <button class="btn-secondary admin-toggle" style="width: 46px; height: 46px; border-radius: 10px; padding: 0; display: flex; align-items: center; justify-content: center; color: var(--slate-400); cursor: pointer; background: #fff; border: 1px solid var(--slate-200); transition: 0.2s;">
                    <i class="fas fa-cog" style="font-size: 1rem;"></i>
                </button>
                <div class="admin-menu" style="display: none; position: absolute; bottom: calc(100% + 10px); right: 0; background: #fff; border: var(--border-main); border-radius: 12px; box-shadow: var(--shadow-lg); z-index: 100; min-width: 180px; padding: 0.5rem;">
                    <div style="padding: 0.5rem 1rem; font-size: 0.65rem; font-weight: 800; color: var(--slate-400); text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid var(--slate-50); margin-bottom: 0.25rem;">Quản trị phòng</div>
                    <a href="index.php?controller=room&action=edit&id=<?= $room->id ?>" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; color: var(--slate-700); text-decoration: none; font-size: 0.8125rem; font-weight: 600; border-radius: 8px; transition: 0.2s; background: transparent;" onmouseover="this.style.background='var(--slate-50)'" onmouseout="this.style.background='transparent'">
                        <i class="fas fa-edit" style="color: var(--slate-400); width: 14px;"></i> Chỉnh sửa
                    </a>
                    <a href="index.php?controller=room&action=delete&id=<?= $room->id ?>" onclick="return confirm('Xóa phòng này khỏi hệ thống?')" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; color: var(--danger); text-decoration: none; font-size: 0.8125rem; font-weight: 600; border-radius: 8px; transition: 0.2s; background: transparent;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='transparent'">
                        <i class="fas fa-trash-alt" style="width: 14px;"></i> Xóa phòng
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Room search toggle
    document.getElementById('room_search').addEventListener('input', function() {
        const val = this.value.toLowerCase();
        document.querySelectorAll('.room-card').forEach(card => {
            const roomName = card.querySelector('.room-name').innerText.toLowerCase();
            card.style.display = roomName.includes(val) ? 'flex' : 'none';
        });
    });

    // Admin menu toggle
    document.querySelectorAll('.admin-toggle').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const menu = this.nextElementSibling;
            const isVisible = menu.style.display === 'block';
            
            // Close all other menus
            document.querySelectorAll('.admin-menu').forEach(m => m.style.display = 'none');
            
            // Toggle current menu
            menu.style.display = isVisible ? 'none' : 'block';
        });
    });

    // Close menu when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('.admin-menu').forEach(m => m.style.display = 'none');
    });
});
</script>

<style>
.btn-filter {
    padding: 0.5rem 1rem;
    font-size: 0.8125rem;
    font-weight: 600;
    color: var(--slate-500);
    text-decoration: none;
    background: transparent;
    border-radius: 8px;
    transition: 0.2s;
}
.btn-filter:hover {
    background: var(--slate-100);
    color: var(--slate-900);
}
.btn-filter.active {
    background: var(--slate-900);
    color: #fff !important;
}
.room-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}
</style>
