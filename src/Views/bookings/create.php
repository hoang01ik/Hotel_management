<div class="glass" style="max-width: 800px; margin: 0 auto; padding: 3rem; border-radius: 2rem;">
    <form action="/index.php?controller=booking&action=store" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="room_id" value="<?= $room->id ?? 0 ?>">
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Room Info -->
            <div class="glass" style="padding: 1.5rem; background: rgba(255,255,255,0.03);">
                <h3 style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 1rem;">Thông tin phòng</h3>
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">ROM <?= $room->name ?? 'N/A' ?></div>
                <div style="color: var(--text-muted);"><?= $room->type ?? 'N/A' ?></div>
                <div style="margin-top: 1rem; font-weight: 700; color: var(--accent);"><?= $room->price ?? '0' ?> / đêm</div>
            </div>

            <!-- Selection -->
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <input type="hidden" name="guest_id" id="guest_id_hidden" value="new">
                
                <div class="glass" style="padding: 1.5rem; background: rgba(var(--primary-rgb), 0.05); display: flex; flex-direction: column; gap: 1rem; position: relative;">
                    <h4 style="font-size: 0.8rem; color: var(--primary); text-transform: uppercase; margin-bottom: 0.5rem;">Thông tin khách hàng</h4>
                    
                    <div style="position: relative;">
                        <label style="display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.25rem;">Họ và tên *</label>
                        <input type="text" id="new_guest_name" name="new_guest_name" autocomplete="off" class="glass" style="width: 100%; padding: 0.5rem;" placeholder="Nguyễn Văn A" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div>
                            <label style="display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.25rem;">Số điện thoại *</label>
                            <input type="text" id="new_guest_phone" name="new_guest_phone" class="glass" style="width: 100%; padding: 0.5rem;" placeholder="090..." required>
                        </div>
                        <div style="position: relative;">
                            <label style="display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.25rem;">CCCD/Hộ chiếu *</label>
                            <input type="text" id="new_guest_id_card" name="new_guest_id_card" autocomplete="off" class="glass" style="width: 100%; padding: 0.5rem;" placeholder="Số định danh" required>
                        </div>
                    </div>
                    
                    <div>
                        <label style="display: block; font-size: 0.8rem; color: var(--text-muted); margin-bottom: 0.25rem;">Ảnh CCCD/Hộ chiếu</label>
                        <input type="file" name="new_guest_id_image" class="glass" style="width: 100%; padding: 0.5rem;" accept="image/*">
                    </div>

                    <!-- Suggestions Dropdown (Shared) -->
                    <div id="guest_suggestions" class="glass" style="position: absolute; left: 1rem; right: 1rem; z-index: 100; display: none; max-height: 200px; overflow-y: auto; background: var(--bg-light); box-shadow: 0 10px 25px rgba(0,0,0,0.1); margin-top: 5rem;">
                        <!-- Suggestions injected here -->
                    </div>
                </div>

                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Ngày nhận phòng</label>
                    <input type="date" name="check_in" value="<?= $preselectedDate ?>" min="<?= date('Y-m-d') ?>" required class="glass" style="width: 100%; padding: 0.75rem;">
                </div>

                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Ngày trả phòng (dự kiến)</label>
                    <input type="date" name="check_out" value="<?= date('Y-m-d', strtotime($preselectedDate . ' +1 day')) ?>" min="<?= date('Y-m-d') ?>" required class="glass" style="width: 100%; padding: 0.75rem;">
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 3rem; justify-content: flex-end;">
            <button type="button" onclick="history.back()" class="glass" style="padding: 0.75rem 2rem; border-radius: 1rem; cursor: pointer; color: var(--text-muted); border: none;">HỦY</button>
            <button type="submit" class="btn-premium" style="padding: 0.75rem 3rem;">XÁC NHẬN CHECK-IN</button>
        </div>
    </form>
    
    <script>
        const guests = <?= json_encode($guests) ?>;
        const nameInput = document.getElementById('new_guest_name');
        const idCardInput = document.getElementById('new_guest_id_card');
        const phoneInput = document.getElementById('new_guest_phone');
        const suggestionsBox = document.getElementById('guest_suggestions');
        const hiddenId = document.getElementById('guest_id_hidden');

        function handleInput(e) {
            const val = e.target.value.toLowerCase();
            const isIdSearch = e.target.id === 'new_guest_id_card';
            
            // Revert to new if user is typing
            hiddenId.value = 'new';
            
            if (val.length < 2) {
                suggestionsBox.style.display = 'none';
                return;
            }

            const filtered = guests.filter(g => {
                if (isIdSearch) {
                    return g.id_card && g.id_card.toLowerCase().includes(val);
                } else {
                    return g.name.toLowerCase().includes(val);
                }
            }).slice(0, 5);

            if (filtered.length === 0) {
                suggestionsBox.style.display = 'none';
                return;
            }

            suggestionsBox.innerHTML = '';
            filtered.forEach(g => {
                const div = document.createElement('div');
                div.style.padding = '0.75rem 1rem';
                div.style.cursor = 'pointer';
                div.className = 'suggestion-item';
                div.style.borderTop = '1px solid var(--border-light)';
                div.innerHTML = `<div>${g.name}</div><small style="color: var(--text-muted)">CCCD: ${g.id_card} | SĐT: ${g.phone}</small>`;
                div.onclick = () => selectGuest(g);
                suggestionsBox.appendChild(div);
            });

            // Position suggestions below the current input's parent or within the glass box
            suggestionsBox.style.display = 'block';
            suggestionsBox.style.marginTop = isIdSearch ? '8.5rem' : '4.5rem';
        }

        function selectGuest(g) {
            hiddenId.value = g.id;
            nameInput.value = g.name;
            phoneInput.value = g.phone;
            idCardInput.value = g.id_card;
            suggestionsBox.style.display = 'none';
        }

        nameInput.addEventListener('input', handleInput);
        idCardInput.addEventListener('input', handleInput);
        phoneInput.addEventListener('input', () => {
            hiddenId.value = 'new';
        });

        // Close dropdown when click outside
        document.addEventListener('click', (e) => {
            if (!nameInput.contains(e.target) && !idCardInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                suggestionsBox.style.display = 'none';
            }
        });
    </script>
</div>
