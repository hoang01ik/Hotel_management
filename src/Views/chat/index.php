<div class="card" style="height: calc(100vh - 200px); display: flex; flex-direction: column;">
    <div class="card-header">
        <h2 style="font-size: 1.1rem; font-weight: 700;">Thảo luận nội bộ</h2>
        <span class="badge badge-info">Trực tuyến</span>
    </div>
    
    <div id="chat-messages" style="flex: 1; overflow-y: auto; padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; background: var(--slate-50);">
        <?php foreach ($messages as $msg): ?>
            <?php $isMe = ($msg->sender_id == ($_SESSION['user']['id'] ?? 0)); ?>
            <div style="display: flex; flex-direction: column; align-items: <?= $isMe ? 'flex-end' : 'flex-start' ?>;">
                <div style="font-size: 0.65rem; color: var(--slate-500); margin-bottom: 0.25rem; font-weight: 600;">
                    <?= htmlspecialchars($msg->sender_name) ?> • <?= date('H:i', strtotime($msg->created_at)) ?>
                </div>
                <div style="max-width: 70%; padding: 0.75rem 1rem; border-radius: 14px; font-size: 0.875rem; line-height: 1.4; 
                    <?= $isMe ? 'background: var(--primary); color: #fff; border-bottom-right-radius: 2px;' : 'background: #fff; color: var(--slate-900); border: 1px solid var(--slate-200); border-bottom-left-radius: 2px;' ?>">
                    <?= nl2br(htmlspecialchars($msg->content)) ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="padding: 1.25rem; border-top: 1px solid var(--slate-200); background: #fff;">
        <form action="/Chat/send" method="POST" style="display: flex; gap: 0.75rem;">
            <input type="text" name="content" placeholder="Nhập tin nhắn..." required autocomplete="off" 
                   style="flex: 1; border-radius: 12px; border: 1px solid var(--slate-200); padding: 0.75rem 1.25rem;">
            <button type="submit" class="btn-premium" style="border-radius: 12px; width: 48px; height: 48px; padding: 0; justify-content: center;">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>

<script>
    const chatContainer = document.getElementById('chat-messages');
    chatContainer.scrollTop = chatContainer.scrollHeight;

    // Optional: Add AJAX polling for new messages
    function fetchMessages() {
        fetch('/Chat/getMessages')
            .then(response => response.json())
            .then(data => {
                // Logic to update UI without flickering could be added here
                // For now, simplicity is better for this demo
            });
    }
</script>
