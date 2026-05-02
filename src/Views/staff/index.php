<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; gap: 2rem; flex-wrap: wrap;">
    <div>
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Quản lý nhân sự</h1>
        <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Hệ thống quản lý tài khoản, phân quyền và dữ liệu nhân viên toàn diện.</p>
    </div>
    
    <div style="display: flex; gap: 1rem;">
        <div style="display: flex; align-items: center; padding: 0.625rem 1rem; gap: 0.75rem; border: var(--border-main); background: #fff; border-radius: var(--radius-sm); min-width: 280px; box-shadow: var(--shadow-sm);">
            <i class="fas fa-search" style="color: var(--slate-300); font-size: 0.8125rem;"></i>
            <input type="text" id="staff_search" placeholder="Tìm theo tên hoặc tài khoản..." style="border: none; outline: none; font-size: 0.8125rem; width: 100%; font-weight: 500; background: transparent;">
        </div>
        
        <a href="/index.php?controller=staff&action=create" class="btn-premium" style="padding: 0.75rem 1.5rem; border-radius: 10px;">
            <i class="fas fa-plus" style="font-size: 0.75rem;"></i> 
            <span>Thêm nhân viên</span>
        </a>
    </div>
</div>

<div class="card" style="box-shadow: var(--shadow-md);">
    <div class="admin-toolbar" style="padding: 1.25rem 2rem; border-bottom: var(--border-main); background: var(--slate-50); display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; gap: 2rem; align-items: center;">
             <label style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8125rem; font-weight: 600; color: var(--slate-500); cursor: pointer;">
                <input type="checkbox" id="selectAll" style="width: 16px; height: 16px; accent-color: var(--primary);">
                <span>Chọn tất cả (<?= count($staff) ?>)</span>
             </label>
             <button id="bulkDelete" class="btn-secondary" style="border: none; background: transparent; color: var(--danger); font-size: 0.8125rem; visibility: hidden; display: flex; align-items: center; gap: 0.5rem; cursor: pointer; transition: 0.2s;">
                <i class="fas fa-trash-alt"></i> Xóa mục đã chọn
             </button>
        </div>
        
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <span style="font-size: 0.8125rem; font-weight: 600; color: var(--slate-400);">Lọc:</span>
            <select style="width: auto; padding: 0.4rem 0.75rem; border-radius: 6px; font-size: 0.8125rem; border: var(--border-main); background: #fff;">
                <option value="">Tất cả vai trò</option>
                <option value="admin">Quản trị viên</option>
                <option value="receptionist">Lễ tân</option>
                <option value="maintenance">Kỹ thuật</option>
            </select>
        </div>
    </div>
    
    <div class="table-container">
        <table id="staffTable">
            <thead>
                <tr>
                    <th style="padding-left: 1.25rem; width: 48px;"></th>
                    <th style="padding-left: 0.75rem; width: 280px;">Hồ sơ nhân viên</th>
                    <th>Vai trò & Chức vụ</th>
                    <th>Số điện thoại</th>
                    <th>Lương cơ bản</th>
                    <th>Ngày gia nhập</th>
                    <th style="text-align: right; padding-right: 2rem;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($staff)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--slate-400); padding: 8rem 0; font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-users-slash" style="font-size: 2rem; display: block; margin-bottom: 1rem; opacity: 0.2;"></i>
                        Chưa có dữ liệu nhân sự trong hệ thống.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($staff as $member): ?>
                <tr class="staff-row">
                    <td style="padding-left: 1.25rem;">
                         <input type="checkbox" class="staff-select" value="<?= $member->id ?>" style="width: 16px; height: 16px; accent-color: var(--primary);">
                    </td>
                    <td style="padding-left: 0.75rem;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div style="width: 42px; height: 42px; background: var(--slate-100); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 0.875rem; font-weight: 700; color: var(--slate-900);">
                                <?= substr($member->name, 0, 1) ?>
                            </div>
                            <div>
                                <span style="font-weight: 700; color: var(--slate-900); display: block; font-size: 0.9375rem;"><?= $member->name ?></span>
                                <span style="font-size: 0.75rem; color: var(--slate-400); font-weight: 600;">@<?= $member->username ?></span>
                            </div>
                        </div>
                    </td>
                    <td>
                         <?php 
                            $roleColor = match($member->role) {
                                'admin' => '#fee2e2',
                                'receptionist' => '#eff6ff',
                                'maintenance' => '#f0f9ff',
                                default => '#f1f5f9'
                            };
                            $roleTextColor = match($member->role) {
                                'admin' => '#991b1b',
                                'receptionist' => '#1e40af',
                                'maintenance' => '#075985',
                                default => '#475569'
                            };
                         ?>
                         <span class="badge" style="background: <?= $roleColor ?>; color: <?= $roleTextColor ?>; border: none; padding: 0.125rem 0.5rem; font-size: 0.65rem;"><?= strtoupper($member->role) ?></span>
                         <div style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 600; margin-top: 0.4rem;"><?= $member->position ?></div>
                    </td>
                    <td>
                        <div style="font-size: 0.8125rem; color: var(--slate-600); font-weight: 600;"><?= $member->phone ?></div>
                        <span style="font-size: 0.7rem; color: var(--slate-400); font-weight: 500;">Liên hệ trực tiếp</span>
                    </td>
                    <td>
                        <span style="color: var(--slate-900); font-weight: 800; font-size: 0.9375rem;"><?= number_format((float)str_replace(',', '', $member->salary), 0, ',', '.') ?> <small style="font-weight: 500; opacity: 0.5;">đ</small></span>
                    </td>
                    <td>
                         <span style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 600;"><?= date('d/m/Y', strtotime($member->join_date)) ?></span>
                    </td>
                    <td style="text-align: right; padding-right: 2rem;">
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="/index.php?controller=staff&action=pay&id=<?= $member->id ?>" style="width: 34px; height: 34px; border-radius: 8px; background: #ecfdf5; border: 1px solid #d1fae5; color: #059669; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s;" title="Trả lương">
                                <i class="fas fa-money-bill-wave" style="font-size: 0.8rem;"></i>
                            </a>
                            <a href="/index.php?controller=staff&action=edit&id=<?= $member->id ?>" style="width: 34px; height: 34px; border-radius: 8px; background: var(--slate-50); border: 1px solid var(--slate-200); color: var(--slate-600); display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s;" title="Chỉnh sửa">
                                <i class="fas fa-pen" style="font-size: 0.8rem;"></i>
                            </a>
                            <a href="/index.php?controller=staff&action=delete&id=<?= $member->id ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa nhân sự này?')" style="width: 34px; height: 34px; border-radius: 8px; background: #fef2f2; border: 1px solid #fee2e2; color: var(--danger); display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s;" title="Xóa tài khoản">
                                <i class="fas fa-trash-alt" style="font-size: 0.8rem;"></i>
                            </a>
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
    const search = document.getElementById('staff_search');
    const table = document.getElementById('staffTable');
    const selectAll = document.getElementById('selectAll');
    const selects = document.querySelectorAll('.staff-select');
    const bulkDelete = document.getElementById('bulkDelete');

    // Simple Search Logic
    search.addEventListener('input', function() {
        const val = this.value.toLowerCase();
        document.querySelectorAll('.staff-row').forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(val) ? '' : 'none';
        });
    });

    // Bulk Select Logic
    selectAll.addEventListener('change', function() {
        selects.forEach(cb => cb.checked = this.checked);
        updateToolbar();
    });

    selects.forEach(cb => cb.addEventListener('change', updateToolbar));

    function updateToolbar() {
        const checkedCount = Array.from(selects).filter(cb => cb.checked).length;
        if (checkedCount > 0) {
            bulkDelete.style.visibility = 'visible';
            bulkDelete.style.opacity = '1';
        } else {
            bulkDelete.style.visibility = 'hidden';
            bulkDelete.style.opacity = '0';
        }
    }
});
</script>

<style>
.staff-row:hover td {
    background-color: #f8fafc;
}
.staff-row td {
    transition: background 0.1s;
}
.admin-toolbar select:focus {
    outline: none;
    border-color: var(--primary);
}
</style>
