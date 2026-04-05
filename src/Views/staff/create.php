<div class="glass" style="max-width: 600px; margin: 0 auto; padding: 2rem; border-radius: 8px; border: 1px solid var(--border-light);">
    <form action="/index.php?controller=staff&action=store" method="POST">
        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Họ và tên</label>
                <input type="text" name="name" required class="glass" style="width: 100%; padding: 0.75rem; ">
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Chức vụ</label>
                <select name="position" class="glass" style="width: 100%; padding: 0.75rem; ">
                    <option value="Lễ tân">Lễ tân</option>
                    <option value="Quản lý">Quản lý</option>
                    <option value="Bếp">Bếp</option>
                    <option value="Dọn phòng">Dọn phòng</option>
                    <option value="Bảo vệ">Bảo vệ</option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Số điện thoại</label>
                    <input type="text" name="phone" required class="glass" style="width: 100%; padding: 0.75rem; ">
                </div>
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Mức lương (VNĐ)</label>
                    <input type="text" name="salary" required class="glass" style="width: 100%; padding: 0.75rem; ">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Tên đăng nhập</label>
                    <input type="text" name="username" class="glass" style="width: 100%; padding: 0.75rem; ">
                </div>
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Mật khẩu</label>
                    <input type="password" name="password" class="glass" style="width: 100%; padding: 0.75rem; ">
                </div>
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted);">Phân quyền</label>
                <select name="role" class="glass" style="width: 100%; padding: 0.75rem; ">
                    <option value="receptionist">Lễ tân</option>
                    <option value="admin">Quản trị viên</option>
                    <option value="maintenance">Kỹ thuật / Bảo trì</option>
                </select>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem; justify-content: flex-end;">
            <button type="button" onclick="history.back()" class="glass" style="padding: 0.6rem 1.5rem; border-radius: 4px; cursor: pointer; color: var(--text-muted); border: 1px solid var(--border-light); background: transparent;">HỦY</button>
            <button type="submit" class="btn-premium" style="padding: 0.6rem 2.5rem; background: var(--primary); border: none; border-radius: 4px; color: var(--text-primary);">THÊM NHÂN VIÊN</button>
        </div>
    </form>
</div>
