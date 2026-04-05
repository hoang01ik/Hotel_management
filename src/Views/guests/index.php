<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <!-- Search Bar -->
<form action="index.php" method="GET" class="glass" style="display: flex; gap: 0.5rem; padding: 0.5rem 1rem; width: 400px; border-radius: 0.75rem;">
    <input type="hidden" name="controller" value="guest">
    <input type="hidden" name="action" value="search">
    <i class="fas fa-search" style="color: var(--text-muted); align-self: center;"></i>
    <input type="text" name="q" placeholder="Tìm tên hoặc số điện thoại..." style="flex: 1; background: transparent; border: none; outline: none; color: var(--text-primary); font-size: 0.875rem;">
    <button type="submit" style="display: none;"></button>
</form>
    
    <button class="btn-premium" onclick="location.href='index.php?controller=guest&action=create'" style="padding: 0.75rem 1.5rem; background: var(--primary); color: var(--text-primary); border: none; border-radius: 4px; font-weight: 600; cursor: pointer;">
        <i class="fas fa-user-plus"></i> Thêm khách mới
    </button>
</div>

<div class="glass" style="padding: 2rem;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Khách hàng</th>
                    <th>Số điện thoại</th>
                    <th>Email</th>
                    <th>CCCD/ID</th>
                    <th>Giấy tờ</th>
                    <th>Địa chỉ</th>
                    <th>Ghé thăm cuối</th>
                    <th style="text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($guests)): ?>
                <tr>
                    <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 3rem;">
                        Không tìm thấy khách hàng nào.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($guests as $guest): ?>
                <tr>
                    <td style="display: flex; align-items: center; gap: 0.75rem;">
                        <div style="width: 32px; height: 32px; border-radius: 4px; background: rgba(var(--primary-rgb), 0.1); border: 1px solid var(--primary); display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold; color: var(--primary);">
                            <?= substr($guest->name, 0, 1) ?>
                        </div>
                        <span style="color: var(--text-primary); font-weight: 500;"><?= $guest->name ?></span>
                    </td>
                    <td><?= $guest->phone ?? '-' ?></td>
                    <td style="font-size: 0.875rem; color: var(--text-muted);"><?= $guest->email ?? '-' ?></td>
                    <td><?= $guest->id_card ?? '-' ?></td>
                    <td>
                        <?php if ($guest->id_image_path): ?>
                            <a href="<?= $guest->id_image_path ?>" target="_blank" class="glass" style="padding: 0.25rem 0.5rem; font-size: 0.7rem; color: var(--primary); display: flex; align-items: center; gap: 0.25rem; width: fit-content; text-decoration: none;">
                                <i class="fas fa-image"></i> XEM ẢNH
                            </a>
                        <?php else: ?>
                            <span style="color: var(--text-muted); font-size: 0.75rem;">-</span>
                        <?php endif; ?>
                    </td>
                    <td style="font-size: 0.875rem; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        <?= $guest->address ?? '-' ?>
                    </td>
                    <td>
                        <span style="font-size: 0.75rem; color: var(--text-muted);"><?= $guest->last_visit ?? 'N/A' ?></span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="index.php?controller=guest&action=show&id=<?= $guest->id ?>" class="glass" title="Xem chi tiết" style="padding: 0.5rem; border: 1px solid var(--border-light); border-radius: 4px; color: var(--primary);"><i class="fas fa-eye"></i></a>
                            <a href="index.php?controller=guest&action=edit&id=<?= $guest->id ?>" class="glass" title="Sửa" style="padding: 0.5rem; border: 1px solid var(--border-light); border-radius: 4px; color: var(--primary);"><i class="fas fa-edit"></i></a>
                            <a href="index.php?controller=guest&action=delete&id=<?= $guest->id ?>" class="glass" onclick="return confirm('Xóa khách hàng này?')" title="Xóa" style="padding: 0.5rem; border: 1px solid var(--border-light); border-radius: 4px; color: var(--danger);"><i class="fas fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
