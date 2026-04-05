<div style="margin-bottom: 3rem;">
    <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Quản lý vật tư</h1>
    <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Theo dõi tồn kho, vật tư tiêu hao và tài sản khách sạn.</p>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card" style="padding: 1.5rem;">
        <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 1.25rem; color: var(--slate-900); display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-exclamation-triangle" style="color: #ef4444; font-size: 0.875rem;"></i>
            Cảnh báo tồn kho thấp
        </h3>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            <?php foreach ($items as $item): ?>
                <?php if ($item->qty <= 50): ?>
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; background: #fef2f2; border: 1px solid #fee2e2; border-radius: 10px;">
                    <span style="font-size: 0.875rem; font-weight: 600; color: #991b1b;"><?= $item->name ?></span>
                    <span class="badge" style="background: #ef4444; color: #fff; font-size: 0.7rem; border-radius: 6px; padding: 0.2rem 0.5rem; font-weight: 700;">
                        Chỉ còn <?= $item->qty ?> <?= $item->unit ?>
                    </span>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="card" style="padding: 1.5rem; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1rem; background: var(--slate-900); color: white;">
        <div style="width: 56px; height: 56px; background: rgba(255,255,255,0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-plus-circle" style="font-size: 1.5rem; color: #fff;"></i>
        </div>
        <div style="text-align: center;">
            <h4 style="font-size: 1rem; font-weight: 700;">Nhập kho mới</h4>
            <p style="font-size: 0.8125rem; opacity: 0.6; margin-top: 0.25rem;">Cập nhật thêm vật tư vào hệ thống</p>
        </div>
        <button class="btn-premium" onclick="location.href='/index.php?controller=inventory&action=create'" style="background: #fff; color: var(--slate-900); border: none; border-radius: 10px; padding: 0.75rem 1.5rem; width: 100%; font-weight: 700; cursor: pointer; transition: 0.2s;">
            Bắt đầu nhập kho
        </button>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="padding-left: 2rem;">Vật tư / Tài sản</th>
                    <th>Số lượng hiện tại</th>
                    <th>Đơn vị tính</th>
                    <th>Tình trạng</th>
                    <th style="text-align: right; padding-right: 2rem;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td style="padding-left: 2rem; font-weight: 600; color: var(--slate-900);">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <div style="width: 32px; height: 32px; background: var(--slate-50); border-radius: 8px; display: flex; align-items: center; justify-content: center; border: var(--border-light);">
                                <i class="fas fa-box-open" style="font-size: 0.8125rem; color: var(--slate-400);"></i>
                            </div>
                            <?= $item->name ?>
                        </div>
                    </td>
                    <td>
                        <span style="font-weight: 700; color: var(--slate-900);"><?= number_format($item->qty) ?></span>
                    </td>
                    <td><span style="font-weight: 500; color: var(--slate-500);"><?= $item->unit ?></span></td>
                    <td>
                        <?php 
                        $statusBadge = $item->qty <= 50 ? 'badge-danger' : 'badge-success';
                        $statusText = $item->qty <= 50 ? 'Sắp hết' : 'Ổn định';
                        ?>
                        <span class="badge <?= $statusBadge ?>"><?= $statusText ?></span>
                    </td>
                    <td style="text-align: right; padding-right: 2rem;">
                         <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                            <a href="/index.php?controller=inventory&action=edit&id=<?= $item->id ?>" style="color: var(--slate-400); hover: color: var(--slate-900); transition: 0.2s;" title="Chỉnh sửa"><i class="fas fa-pen"></i></a>
                            <a href="/index.php?controller=inventory&action=delete&id=<?= $item->id ?>" onclick="return confirm('Xóa vật tư này?')" style="color: var(--slate-400); hover: color: var(--danger); transition: 0.1s;" title="Xóa"><i class="fas fa-trash"></i></a>
                         </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
