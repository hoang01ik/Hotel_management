<div class="card" style="max-width: 720px; margin: 2rem auto; padding: 3rem; box-shadow: var(--shadow-lg);">
    <div style="margin-bottom: 3rem; text-align: center;">
        <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--slate-900);">Hồ sơ nhân viên</h2>
        <p style="color: var(--slate-500); font-size: 0.8125rem; margin-top: 0.5rem; font-weight: 500;">Cập nhật thông tin chi tiết và phân quyền hệ thống cho ID: #<?= $member->id ?></p>
    </div>

    <form action="/index.php?controller=staff&action=update" method="POST">
        <input type="hidden" name="id" value="<?= $member->id ?>">
        
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            <!-- Personal Info Section -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Họ và tên</label>
                    <input type="text" name="name" value="<?= $member->name ?>" required style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--slate-900);">
                </div>

                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Chức vụ công tác</label>
                    <select name="position" required style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--slate-900);">
                        <?php 
                        $positions = ['Lễ tân', 'Quản lý khách sạn', 'Bếp trưởng', 'Dọn phòng', 'Bảo vệ / An ninh', 'Kỹ thuật viên'];
                        foreach($positions as $pos): ?>
                        <option value="<?= $pos ?>" <?= $member->position == $pos ? 'selected' : '' ?>><?= $pos ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Số điện thoại</label>
                    <input type="text" name="phone" value="<?= $member->phone ?>" required style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 500; color: var(--slate-900);">
                </div>
                <div>
                    <label style="display: block; font-size: 0.8125rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--slate-900);">Lương cơ bản (VNĐ)</label>
                    <input type="text" name="salary" value="<?= (int)$member->salary ?>" required style="width: 100%; padding: 0.75rem 1rem; border: var(--border-main); border-radius: 10px; font-size: 0.875rem; font-weight: 700; color: var(--slate-900);">
                </div>
            </div>

            <!-- Credentials Section -->
            <div style="background: var(--slate-50); padding: 2rem; border-radius: 14px; border: var(--border-light);">
                <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-key" style="font-size: 0.875rem; color: var(--slate-400);"></i>
                    <span style="font-size: 0.875rem; font-weight: 700; color: var(--slate-700);">Bảo mật tài khoản</span>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; margin-bottom: 0.4rem; color: var(--slate-500); text-transform: uppercase;">Tên đăng nhập</label>
                        <input type="text" name="username" value="<?= $member->username ?>" style="width: 100%; padding: 0.7rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 0.8125rem; font-weight: 600; color: var(--slate-400); background: #fdfdfd;" readonly>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; margin-bottom: 0.4rem; color: var(--slate-500); text-transform: uppercase;">Mật khẩu mới</label>
                        <input type="password" name="password" placeholder="Để trống nếu không đổi" style="width: 100%; padding: 0.7rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 0.8125rem;">
                    </div>
                </div>

                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 700; margin-bottom: 1rem; color: var(--slate-500); text-transform: uppercase;">Phân quyền hệ thống</label>
                    <div style="display: flex; gap: 2rem;">
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.8125rem; font-weight: 600; color: var(--slate-700);">
                            <input type="radio" name="role" value="receptionist" <?= $member->role == 'receptionist' ? 'checked' : '' ?> style="accent-color: var(--primary); width: 16px; height: 16px;"> Lễ tân (Receptionist)
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.8125rem; font-weight: 600; color: var(--slate-700);">
                            <input type="radio" name="role" value="admin" <?= $member->role == 'admin' ? 'checked' : '' ?> style="accent-color: var(--primary); width: 16px; height: 16px;"> Quản trị viên (Admin)
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 3.5rem;">
            <button type="button" onclick="history.back()" style="flex: 1; padding: 0.875rem; border-radius: 12px; cursor: pointer; color: var(--slate-400); border: var(--border-main); background: transparent; font-size: 0.875rem; font-weight: 700; transition: 0.2s;">Hủy bỏ</button>
            <button type="submit" class="btn-premium" style="flex: 2; padding: 0.875rem; border-radius: 12px; font-size: 0.875rem; font-weight: 700; justify-content: center; background: var(--primary);">Lưu thay đổi hồ sơ</button>
        </div>
    </form>
</div>
