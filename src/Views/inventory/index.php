<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; gap: 2rem; flex-wrap: wrap;">
    <div>
        <h1 style="font-size: 1.75rem; font-weight: 700; color: var(--slate-900); letter-spacing: -0.03em;">Quản lý kho vật tư</h1>
        <p style="color: var(--slate-500); font-size: 0.875rem; margin-top: 0.25rem;">Theo dõi tài sản, trang bị và vật tư tiêu hao trong toàn bộ khách sạn.</p>
    </div>
    
    <div style="display: flex; gap: 1rem;">
        <div style="display: flex; align-items: center; padding: 0.625rem 1rem; gap: 0.75rem; border: var(--border-main); background: #fff; border-radius: var(--radius-sm); min-width: 280px; box-shadow: var(--shadow-sm);">
            <i class="fas fa-search" style="color: var(--slate-300); font-size: 0.8125rem;"></i>
            <input type="text" id="inventory_search" placeholder="Tìm vật tư, công cụ..." style="border: none; outline: none; font-size: 0.8125rem; width: 100%; font-weight: 500; background: transparent;">
        </div>
        
        <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
        <a href="/index.php?controller=inventory&action=create" class="btn-premium" style="padding: 0.75rem 1.5rem; border-radius: 10px;">
            <i class="fas fa-plus" style="font-size: 0.75rem;"></i> 
            <span>Nhập kho mới</span>
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="stats-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2.5rem;">
    <div class="card" style="padding: 1.5rem; border-left: 4px solid var(--danger); box-shadow: var(--shadow-sm);">
        <span style="font-size: 0.75rem; font-weight: 700; color: var(--slate-400); text-transform: uppercase;">Cảnh báo hết màu</span>
        <?php 
            $lowStockCount = 0;
            foreach ($items as $item) if ($item->qty <= 50) $lowStockCount++;
        ?>
        <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--danger); margin-top: 0.5rem;"><?= $lowStockCount ?> <small style="font-size: 0.8125rem; opacity: 0.5;">vật tư sắp hết</small></h3>
    </div>
    <div class="card" style="padding: 1.5rem; box-shadow: var(--shadow-sm);">
        <span style="font-size: 0.75rem; font-weight: 700; color: var(--slate-400); text-transform: uppercase;">Tổng số loại vật tư</span>
        <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--slate-900); margin-top: 0.5rem;"><?= count($items) ?> <small style="font-size: 0.8125rem; opacity: 0.5;">loại hàng</small></h3>
    </div>
    <div class="card" style="padding: 1.5rem; background: var(--slate-950); color: #fff; box-shadow: var(--shadow-md);">
        <span style="font-size: 0.75rem; font-weight: 700; color: rgba(255,255,255,0.4); text-transform: uppercase;">Cập nhật cuối</span>
        <h3 style="font-size: 1.125rem; font-weight: 700; margin-top: 0.5rem;"><?= date('H:i, d/m/Y') ?></h3>
    </div>
</div>

<div class="card" style="box-shadow: var(--shadow-md);">
    <div class="table-container">
        <table id="inventoryTable">
            <thead>
                <tr>
                    <th style="padding-left: 2rem; width: 320px;">Vật tư / Tài sản</th>
                    <th>Số lượng tồn</th>
                    <th>Đơn vị tính</th>
                    <th>Tình trạng kho</th>
                    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                    <th style="text-align: right; padding-right: 2rem;">Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                <tr>
                    <td colspan="<?= (($_SESSION['user']['role'] ?? '') === 'admin') ? 5 : 4 ?>" style="text-align: center; color: var(--slate-400); padding: 8rem 0; font-size: 0.875rem; font-weight: 500;">
                        <i class="fas fa-boxes" style="font-size: 2rem; display: block; margin-bottom: 1rem; opacity: 0.2;"></i>
                        Chưa có dữ liệu vật tư nào được ghi nhận.
                    </td>
                </tr>
                <?php endif; ?>

                <?php foreach ($items as $item): ?>
                <tr class="item-row">
                    <td style="padding-left: 2rem;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 42px; height: 42px; background: var(--slate-50); border: 1px solid var(--slate-100); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--slate-400);">
                                <i class="fas fa-cube" style="font-size: 1rem;"></i>
                            </div>
                            <div>
                                <span style="font-weight: 700; color: var(--slate-900); display: block; font-size: 0.9375rem;"><?= $item->name ?></span>
                                <span style="font-size: 0.7rem; color: var(--slate-400); font-weight: 600;">SKU_<?= str_pad($item->id, 5, '0', STR_PAD_LEFT) ?></span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span style="color: var(--slate-900); font-weight: 800; font-size: 1rem;"><?= number_format($item->qty) ?></span>
                    </td>
                    <td>
                         <span style="color: var(--slate-500); font-size: 0.8125rem; font-weight: 700; background: var(--slate-50); padding: 0.25rem 0.6rem; border-radius: 6px; border: 1px solid var(--slate-200);"><?= $item->unit ?></span>
                    </td>
                    <td>
                         <?php 
                            $isLow = $item->qty <= 50;
                            $statusColor = $isLow ? '#fef2f2' : '#f0fdf4';
                            $statusTextColor = $isLow ? '#dc2626' : '#16a34a';
                            $statusText = $isLow ? 'SẮP HẾT' : 'ỔN ĐỊNH';
                         ?>
                         <span class="badge" style="background: <?= $statusColor ?>; color: <?= $statusTextColor ?>; border: none; font-size: 0.65rem; font-weight: 800; padding: 0.25rem 0.6rem;"><?= $statusText ?></span>
                    </td>
                    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                    <td style="text-align: right; padding-right: 2rem;">
                         <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <a href="/index.php?controller=inventory&action=edit&id=<?= $item->id ?>" style="width: 36px; height: 36px; border-radius: 10px; background: var(--slate-50); border: 1px solid var(--slate-200); color: var(--slate-600); display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s;" title="Chỉnh sửa">
                                <i class="fas fa-pen" style="font-size: 0.85rem;"></i>
                            </a>
                            <a href="/index.php?controller=inventory&action=delete&id=<?= $item->id ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa vật tư này khỏi kho?')" style="width: 36px; height: 36px; border-radius: 10px; background: #fef2f2; border: 1px solid #fee2e2; color: var(--danger); display: flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.2s;" title="Xóa bản ghi">
                                <i class="fas fa-trash-alt" style="font-size: 0.85rem;"></i>
                            </a>
                         </div>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const search = document.getElementById('inventory_search');
    search.addEventListener('input', function() {
        const val = this.value.toLowerCase();
        document.querySelectorAll('.item-row').forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(val) ? '' : 'none';
        });
    });
});
</script>

<style>
.item-row:hover td {
    background-color: #f8fafc;
}
.item-row td {
    transition: background 0.1s;
    vertical-align: middle;
}
</style>
