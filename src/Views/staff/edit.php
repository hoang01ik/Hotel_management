<div class="glass" style="max-width: 600px; margin: 0 auto; padding: 2rem; border-radius: 8px; border: 1px solid var(--border-light);">
    <form action="/index.php?controller=staff&action=update" method="POST">
        <input type="hidden" name="id" value="<?= $member->id ?>">
        
        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Họ và tên</label>
                <input type="text" name="name" value="<?= $member->name ?>" required class="glass" style="width: 100%; padding: 0.75rem; ">
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Chức vụ</label>
                <select name="position" class="glass" style="width: 100%; padding: 0.75rem; ">
                    <option value="Lễ tân" <?= $member->position == 'Lễ tân' ? 'selected' : '' ?>>Lễ tân</option>
                    <option value="Quản lý" <?= $member->position == 'Quản lý' ? 'selected' : '' ?>>Quản lý</option>
                    <option value="Bếp" <?= $member->position == 'Bếp' ? 'selected' : '' ?>>Bếp</option>
                    <option value="Dọn phòng" <?= $member->position == 'Dọn phòng' ? 'selected' : '' ?>>Dọn phòng</option>
                    <option value="Bảo vệ" <?= $member->position == 'Bảo vệ' ? 'selected' : '' ?>>Bảo vệ</option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Số điện thoại</label>
                    <input type="text" name="phone" value="<?= $member->phone ?>" required class="glass" style="width: 100%; padding: 0.75rem; ">
                </div>
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Mức lương (VNĐ)</label>
                    <input type="text" name="salary" value="<?= $member->salary ?>" required class="glass" style="width: 100%; padding: 0.75rem; ">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Tên đăng nhập</label>
                    <input type="text" name="username" value="<?= $member->username ?>" class="glass" style="width: 100%; padding: 0.75rem; ">
                </div>
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Mật khẩu mới (Để trống nếu không đổi)</label>
                    <input type="password" name="password" class="glass" style="width: 100%; padding: 0.75rem; " placeholder="••••••••">
                </div>
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Phân quyền</label>
                <select name="role" class="glass" style="width: 100%; padding: 0.75rem; ">
                    <option value="receptionist" <?= $member->role == 'receptionist' ? 'selected' : '' ?>>Lễ tân</option>
                    <option value="admin" <?= $member->role == 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
                    <option value="maintenance" <?= $member->role == 'maintenance' ? 'selected' : '' ?>>Kỹ thuật / Bảo trì</option>
                </select>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem; justify-content: flex-end;">
            <button type="button" onclick="history.back()" class="glass" style="padding: 0.6rem 1.5rem; border-radius: 4px; cursor: pointer; color: var(--text-muted); border: 1px solid var(--border-light); background: transparent;">HỦY</button>
            <button type="submit" class="btn-premium" style="padding: 0.6rem 2.5rem; background: var(--primary); border: none; border-radius: 4px; color: var(--text-primary);">LƯU THAY ĐỔI</button>
        </div>
    </form>
</div>
