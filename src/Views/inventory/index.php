<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
    <div class="glass" style="padding: 2rem;">
        <h3 style="font-size: 1.1rem; margin-bottom: 1.5rem;">Cảnh báo tồn kho thấp</h3>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: rgba(239, 68, 68, 0.1); border-radius: 0.75rem;">
                <span>Bàn chải cá nhân</span>
                <span class="badge badge-danger">30 còn lại</span>
            </div>
        </div>
    </div>
    <div class="glass" style="padding: 2rem; display: flex; align-items: center; justify-content: center;">
        <button class="btn-premium"><i class="fas fa-plus"></i> Nhập kho mới</button>
    </div>
</div>

<div class="glass" style="padding: 2rem;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Vật tư / Tài sản</th>
                    <th>Số lượng</th>
                    <th>Đơn vị</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td style="font-weight: 600;"><?= $item['name'] ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td><?= $item['unit'] ?></td>
                    <td>
                        <span class="badge <?= $item['status'] == 'Sắp hết' ? 'badge-danger' : 'badge-success' ?>">
                            <?= $item['status'] ?>
                        </span>
                    </td>
                    <td>
                        <button class="glass" style="padding: 0.5rem;"><i class="fas fa-history"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
