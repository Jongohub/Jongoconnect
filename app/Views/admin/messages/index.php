<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h4>Messages</h4>
        <p>Send messages to users</p>
    </div>
    <a href="<?= base_url('admin/messages/compose') ?>" class="btn btn-primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        Compose
    </a>
</div>

<div class="row g-3">

    <!-- Sent Messages -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header dark d-flex align-items-center justify-content-between">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    Sent Messages
                </span>
                <span class="badge badge-gold"><?= count($messages) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($messages)): ?>
                    <div class="empty-state">
                        <i class="bi bi-envelope-open"></i>
                        <p>No messages sent yet.</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($messages as $msg): ?>
                        <div class="admin-msg-item list-group-item px-4 py-3">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <?php if ($msg['is_broadcast']): ?>
                                            <span class="badge badge-gold">
                                                <i class="bi bi-broadcast me-1"></i>Broadcast
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-dept">
                                                <i class="bi bi-person me-1"></i><?= esc($msg['receiver_name'] ?? 'User') ?>
                                            </span>
                                        <?php endif; ?>
                                        <span class="fw-600 small" style="font-weight:600"><?= esc($msg['subject']) ?></span>
                                    </div>
                                    <p class="text-muted small mb-0 text-truncate" style="max-width:480px">
                                        <?= esc($msg['body']) ?>
                                    </p>
                                </div>
                                <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                    <div class="text-end text-nowrap" style="font-size:.75rem;color:var(--text-muted)">
                                        <?= date('M d, Y', strtotime($msg['created_at'])) ?><br>
                                        <?= date('g:i A', strtotime($msg['created_at'])) ?>
                                    </div>
                                    <button class="admin-msg-delete-btn" onclick="deleteAdminMsg(this)" title="Delete">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Stats -->
        <div class="card mb-3">
            <div class="card-header dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    Message Stats
                </span>
            </div>
            <div class="card-body p-0">
                <?php
                $broadcasts = count(array_filter($messages, fn($m) => $m['is_broadcast']));
                $direct     = count($messages) - $broadcasts;
                $stats = [
                    ['label'=>'Total Sent',  'value'=>count($messages)],
                    ['label'=>'Broadcasts',  'value'=>$broadcasts],
                    ['label'=>'Direct',      'value'=>$direct],
                ];
                ?>
                <?php foreach ($stats as $s): ?>
                <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                    <span class="text-muted small"><?= $s['label'] ?></span>
                    <span class="fw-700" style="font-weight:700;color:var(--navy)"><?= $s['value'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Active Users -->
        <div class="card">
            <div class="card-header dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Active Users
                </span>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-0">Click <a href="<?= base_url('admin/messages/compose') ?>">Compose</a> to send a message.</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('styles') ?>
<style>
.admin-msg-item { position: relative; overflow: hidden; touch-action: pan-y; }
.admin-msg-delete-btn {
    width: 30px; height: 30px;
    border-radius: 8px;
    border: 1.5px solid #fca5a5;
    background: transparent;
    color: var(--danger);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    opacity: 0;
    transition: opacity .15s, background .15s;
    flex-shrink: 0;
}
.admin-msg-item:hover .admin-msg-delete-btn { opacity: 1; }
.admin-msg-delete-btn:hover { background: #fee2e2; }
.admin-msg-item.removing {
    animation: msgRemove .3s ease forwards;
}
@keyframes msgRemove {
    from { opacity:1; transform:translateX(0); max-height:100px; }
    to   { opacity:0; transform:translateX(60px); max-height:0; padding:0; overflow:hidden; }
}
</style>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function deleteAdminMsg(btn) {
    const item = btn.closest('.admin-msg-item');
    item.classList.add('removing');
    setTimeout(() => item.remove(), 300);
}

// Swipe left to delete
document.querySelectorAll('.admin-msg-item').forEach(item => {
    let startX = 0, currentX = 0, dragging = false;

    item.addEventListener('touchstart', e => {
        startX = e.touches[0].clientX;
        dragging = true;
    }, { passive: true });

    item.addEventListener('touchmove', e => {
        if (!dragging) return;
        currentX = e.touches[0].clientX - startX;
        if (currentX < 0) {
            item.style.transform = `translateX(${currentX}px)`;
            item.style.transition = 'none';
        }
    }, { passive: true });

    item.addEventListener('touchend', () => {
        dragging = false;
        if (currentX < -80) {
            item.classList.add('removing');
            setTimeout(() => item.remove(), 300);
        } else {
            item.style.transition = 'transform .25s ease';
            item.style.transform = 'translateX(0)';
        }
        currentX = 0;
    });
});
</script>
<?= $this->endSection() ?>
