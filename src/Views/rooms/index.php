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
        <a href="index.php?controller=room&action=create" class="btn-premium" style="height: 44px; padding: 0 1.25rem; border-radius: var(--radius-sm); display: flex; align-items: center; gap: 0.5rem; text-decoration: none;">
            <i class="fas fa-plus" style="font-size: 0.75rem;"></i> <span>Thêm phòng</span>
        </a>
        <?php endif; ?>
    </div>
</div>

<?php
// Group rooms by floor for better organization
$groupedRooms = [];
foreach ($rooms as $room) {
    $groupedRooms[$room->floor][] = $room;
}
ksort($groupedRooms);

// Pre-selected date from query if exists
$preselectedDate = $_GET['date'] ?? null;
?>

<?php if (empty($groupedRooms)): ?>
    <div style="text-align: center; padding: 8rem 0; background: #fff; border-radius: var(--radius-lg); border: var(--border-main); box-shadow: var(--shadow-sm);">
        <i class="fas fa-door-closed" style="font-size: 3rem; color: var(--slate-200); margin-bottom: 1.5rem;"></i>
        <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--slate-900);">Không tìm thấy phòng nào</h3>
        <p style="color: var(--slate-500); margin-top: 0.5rem;">Vui lòng điều chỉnh bộ lọc hoặc thêm phòng mới.</p>
    </div>
<?php endif; ?>

<?php foreach ($groupedRooms as $floor => $floorRooms): ?>
<div class="floor-section" style="margin-bottom: 3.5rem;">
    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.75rem; padding-bottom: 1rem; border-bottom: 2px solid var(--slate-100);">
        <div style="background: var(--slate-950); color: #fff; width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1rem; font-weight: 800; box-shadow: var(--shadow-md);">
            <?= $floor ?>
        </div>
        <div>
            <h2 style="font-size: 1.25rem; font-weight: 800; color: var(--slate-900); margin: 0;">Tầng <?= $floor ?></h2>
            <p style="font-size: 0.75rem; color: var(--slate-400); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-top: 0.125rem;"><?= count($floorRooms) ?> Phòng</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem; max-width: 100%;">
        <?php foreach ($floorRooms as $room): ?>
        <?php 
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
        <div class="room-card" style="background: #fff; border: var(--border-main); border-radius: var(--radius-md); overflow: hidden; display: flex; flex-direction: column; transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1); position: relative; box-shadow: var(--shadow-sm);">
            <div style="position: relative; height: 180px; overflow: hidden;">
                <img src="<?= $room->image_url ?: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?q=80&w=800&auto=format&fit=crop' ?>" alt="Room Image" style="width: 100%; height: 100%; object-fit: cover; transition: 0.5s;">
                <div style="position: absolute; top: 1rem; right: 1rem;">
                    <span class="badge <?= $statusBadgeClass ?>" style="padding: 0.35rem 0.75rem; box-shadow: var(--shadow-md);"><?= $statusLabel ?></span>
                </div>
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.7)); padding: 1.5rem 1rem 0.75rem; display: flex; justify-content: space-between; align-items: flex-end;">
                    <div>
                        <h3 class="room-name" style="color: #fff; font-size: 1.25rem; font-weight: 700; margin: 0;">#<?= $room->name ?></h3>
                    </div>
                    <div style="background: rgba(255,255,255,0.2); backdrop-filter: blur(4px); padding: 0.25rem 0.625rem; border-radius: 6px; color: #fff; font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; gap: 0.4rem;">
                        <i class="fas fa-users"></i> <?= $room->capacity ?>
                    </div>
                </div>
            </div>

            <div style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; flex: 1;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 600;"><?= $room->type ?></span>
                    <?php if($room->area): ?>
                    <span style="color: var(--slate-400); font-size: 0.75rem; font-weight: 600;"><i class="fas fa-expand-arrows-alt"></i> <?= $room->area ?> m²</span>
                    <?php endif; ?>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin: 0.5rem 0;">
                    <div style="display: flex; align-items: baseline; gap: 0.25rem;">
                        <span style="font-size: 1.25rem; font-weight: 700; color: var(--slate-900);"><?= number_format((float)str_replace(',', '', $room->price), 0, ',', '.') ?></span>
                        <span style="font-size: 0.75rem; color: var(--slate-400); font-weight: 600;">đ / đêm</span>
                    </div>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: auto; padding-bottom: 1rem;">
                    <?php foreach (array_slice($room->utilities, 0, 4) as $utility): ?>
                    <span style="font-size: 0.625rem; font-weight: 600; padding: 0.2rem 0.5rem; background: var(--slate-50); color: var(--slate-500); border-radius: 4px; border: 1px solid var(--slate-100);"><?= $utility ?></span>
                    <?php endforeach; ?>
                </div>

                <div style="display: flex; gap: 0.625rem; margin-top: auto; align-items: stretch;">
                    <?php if($room->status == 'Vacant'): ?>
                    <a href="index.php?controller=booking&action=create&room_id=<?= $room->id ?><?= $preselectedDate ? '&date=' . urlencode($preselectedDate) : '' ?>" class="btn-premium" style="flex: 1; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 0.8125rem; border-radius: 10px; text-decoration: none; padding: 0;">Nhận phòng</a>
                    <?php elseif($room->status == 'Cleaning'): ?>
                    <a href="index.php?controller=room&action=updateStatus&id=<?= $room->id ?>&status=Vacant" class="btn-secondary" style="flex: 1; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 0.8125rem; border-radius: 10px; background: #ecfdf5; color: #059669; border: 1px solid #dcfce7; font-weight: 700; text-decoration: none; padding: 0;">Hoàn tất dọn</a>
                    <?php elseif($room->status == 'Occupied' && $room->active_booking_id): ?>
                    <a href="index.php?controller=booking&action=checkout&id=<?= $room->active_booking_id ?>" class="btn-secondary" style="flex: 1; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 0.8125rem; border-radius: 10px; background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; font-weight: 700; text-decoration: none; padding: 0;">Trả phòng</a>
                    <?php else: ?>
                    <a href="index.php?controller=booking&action=index&room_id=<?= $room->id ?>" class="btn-secondary" style="flex: 1; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 0.8125rem; border-radius: 10px; text-decoration: none; font-weight: 700; color: var(--slate-700); padding: 0;">Đang ở</a>
                    <?php endif; ?>

                    <a href="index.php?controller=room&action=details&id=<?= $room->id ?>" class="btn-secondary" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; border-radius: 10px; text-decoration: none; color: var(--slate-400); border: 1px solid var(--slate-200); background: #fff;" title="Xem chi tiết">
                        <i class="fas fa-info-circle"></i>
                    </a>
                    
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <div class="admin-actions-dropdown" style="position: relative; display: flex;">
                        <button class="btn-secondary admin-toggle" style="width: 44px; height: 44px; border-radius: 10px; padding: 0; display: flex; align-items: center; justify-content: center; color: var(--slate-400); cursor: pointer; background: #fff; border: 1px solid var(--slate-200); transition: 0.2s;">
                            <i class="fas fa-cog" style="font-size: 0.9rem;"></i>
                        </button>
                        <div class="admin-menu" style="display: none; position: absolute; bottom: calc(100% + 10px); right: 0; background: #fff; border: var(--border-main); border-radius: 12px; box-shadow: var(--shadow-lg); z-index: 100; min-width: 180px; padding: 0.5rem;">
                            <div style="padding: 0.5rem 1rem; font-size: 0.65rem; font-weight: 800; color: var(--slate-400); text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid var(--slate-50); margin-bottom: 0.25rem;">Quản trị phòng</div>
                            <a href="index.php?controller=booking&action=index&room_id=<?= $room->id ?>" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; color: var(--slate-700); text-decoration: none; font-size: 0.8125rem; font-weight: 600; border-radius: 8px; transition: 0.2s; background: transparent;" onmouseover="this.style.background='var(--slate-50)'" onmouseout="this.style.background='transparent'">
                                <i class="fas fa-history" style="color: var(--slate-400); width: 14px;"></i> Lịch sử thuê
                            </a>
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
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endforeach; ?>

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
