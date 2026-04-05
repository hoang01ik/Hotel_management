<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; gap: 2rem; flex-wrap: wrap;">
    <div>
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Dữ liệu khách hàng</h1>
        <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Quản lý thông tin lưu trú, lịch sử và hồ sơ định danh của khách hàng.</p>
    </div>
    
    <div style="display: flex; gap: 1rem;">
        <div style="display: flex; align-items: center; padding: 0.625rem 1rem; gap: 0.75rem; border: var(--border-main); background: #fff; border-radius: var(--radius-sm); min-width: 280px; box-shadow: var(--shadow-sm);">
            <i class="fas fa-search" style="color: var(--slate-300); font-size: 0.8125rem;"></i>
            <input type="text" id="guest_search" placeholder="Tìm theo tên, phone hoặc CCCD..." style="border: none; outline: none; font-size: 0.8125rem; width: 100%; font-weight: 500; background: transparent;">
        </div>
        
        <a href="/index.php?controller=guest&action=create" class="btn-premium" style="padding: 0.75rem 1.5rem; border-radius: 10px;">
            <i class="fas fa-user-plus" style="font-size: 0.75rem;"></i> 
            <span>Thêm khách mới</span>
        </a>
    </div>
</div>

<div class="card" style="box-shadow: var(--shadow-md);">
    <div class="admin-toolbar" style="padding: 1.25rem 2rem; border-bottom: var(--border-main); background: var(--slate-50); display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; gap: 2rem; align-items: center;">
             <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; font-weight: 600; color: var(--slate-500); cursor: pointer;">
                <input type="checkbox" id="selectAllGuests" style="width: 16px; height: 16px; accent-color: var(--primary);">
                <span>Hồ sơ khách (<?= count($guests) ?>)</span>
             </label>
        </div>
        
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <span style="font-size: 0.8125rem; font-weight: 600; color: var(--slate-400);">Phân loại:</span>
            <select style="width: auto; padding: 0.4rem 0.75rem; border-radius: 6px; font-size: 0.8125rem; border: var(--border-main); background: #fff;">
                <option value="">Tất cả khách</option>
                <option value="vip">Khách hàng thân thiết</option>
                <option value="new">Khách mới</option>
            </select>
        </div>
    </div>
    
    <div class="table-container">
        <table id="guestTable">
            <thead>
                <tr>
                    <th style="padding-left: 1.25rem; width: 48px;"></th>
                    <th style="padding-left: 0.75rem; width: 280px;">Khách hàng</th>
                    <th>Định danh (CCCD)</th>
                    <th>Thông tin liên hệ</th>
                    <th>Địa chỉ cư trú</th>
                    <th>Ghé thăm cuối</th>
                    <th style="text-align: right; padding-right: 2rem;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($guests)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--slate-400); padding: 8rem 0; font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-user-slash" style="font-size: 2rem; display: block; margin-bottom: 1rem; opacity: 0.2;"></i>
                        Không tìm thấy khách hàng nào trong hệ thống.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($guests as $guest): ?>
                <tr class="guest-row">
                    <td style="padding-left: 1.25rem;">
                         <input type="checkbox" class="guest-select" value="<?= $guest->id ?>" style="width: 16px; height: 16px; accent-color: var(--primary);">
                    </td>
                    <td style="padding-left: 0.75rem;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div style="width: 42px; height: 42px; background: #eff6ff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 0.875rem; font-weight: 700; color: #1e40af;">
                                <?= substr($guest->name, 0, 1) ?>
                            </div>
                            <div>
                                <span style="font-weight: 700; color: var(--slate-900); display: block; font-size: 0.9375rem;"><?= $guest->name ?></span>
                                <span style="font-size: 0.75rem; color: #10b981; font-weight: 700;">Hạng: Standard</span>
                            </div>
                        </div>
                    </td>
                    <td>
                         <div style="font-size: 0.875rem; color: var(--slate-900); font-weight: 700;"><?= $guest->id_card ?? 'N/A' ?></div>
                         <?php if ($guest->id_image_path): ?>
                            <a href="<?= $guest->id_image_path ?>" target="_blank" style="font-size: 0.7rem; color: var(--primary); font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 4px; margin-top: 0.25rem;">
                                <i class="fas fa-id-card"></i> Xem ảnh CCCD
                            </a>
                         <?php endif; ?>
                    </td>
                    <td>
                        <div style="font-size: 0.875rem; color: var(--slate-900); font-weight: 600;"><?= $guest->phone ?? '-' ?></div>
                        <div style="font-size: 0.75rem; color: var(--slate-400); font-weight: 500;"><?= $guest->email ?? 'Không có email' ?></div>
                    </td>
                    <td style="max-width: 200px; font-size: 0.8125rem; color: var(--slate-500); font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        <?= $guest->address ?? 'N/A' ?>
                    </td>
                    <td>
                         <span style="color: var(--slate-600); font-size: 0.8125rem; font-weight: 600;"><?= $guest->last_visit ?? 'Lần đầu' ?></span>
                    </td>
                    <td style="text-align: right; padding-right: 2rem;">
                         <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="index.php?controller=guest&action=show&id=<?= $guest->id ?>" style="width: 34px; height: 34px; border-radius: 8px; background: var(--slate-50); border: 1px solid var(--slate-100); color: var(--slate-500); display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s;" title="Chi tiết">
                                <i class="fas fa-eye" style="font-size: 0.8rem;"></i>
                            </a>
                            <a href="index.php?controller=guest&action=edit&id=<?= $guest->id ?>" style="width: 34px; height: 34px; border-radius: 8px; background: var(--slate-50); border: 1px solid var(--slate-200); color: var(--slate-600); display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s;" title="Chỉnh sửa">
                                <i class="fas fa-pen" style="font-size: 0.8rem;"></i>
                            </a>
                            <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                            <a href="index.php?controller=guest&action=delete&id=<?= $guest->id ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa khách hàng này?')" style="width: 34px; height: 34px; border-radius: 8px; background: #fef2f2; border: 1px solid #fee2e2; color: var(--danger); display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s;" title="Xóa hồ sơ">
                                <i class="fas fa-trash-alt" style="font-size: 0.8rem;"></i>
                            </a>
                            <?php endif; ?>
                         </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const search = document.getElementById('guest_search');
    const selectAll = document.getElementById('selectAllGuests');
    const selects = document.querySelectorAll('.guest-select');

    search.addEventListener('input', function() {
        const val = this.value.toLowerCase();
        document.querySelectorAll('.guest-row').forEach(row => {
            const name = row.querySelector('.guest-row span').innerText.toLowerCase();
            const phone = row.innerText.toLowerCase();
            row.style.display = (name.includes(val) || phone.includes(val)) ? '' : 'none';
        });
    });

    selectAll.addEventListener('change', function() {
        selects.forEach(cb => cb.checked = this.checked);
    });
});
</script>

<style>
.guest-row:hover td {
    background-color: #f8fafc;
}
.guest-row td {
    transition: background 0.1s;
    vertical-align: middle;
}
</style>
