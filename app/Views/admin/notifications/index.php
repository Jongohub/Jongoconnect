<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h4>Notifications</h4>
        <p>Send and manage notifications</p>
    </div>
    <a href="<?= base_url('admin/notifications/create') ?>" class="btn btn-primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        Send Notification
    </a>
</div>

<div class="row g-3">

    <!-- Notifications List -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header dark d-flex align-items-center justify-content-between">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    All Notifications
                </span>
                <span class="badge badge-gold"><?= count($notifications) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($notifications)): ?>
                    <div class="empty-state">
                        <i class="bi bi-bell-slash"></i>
                        <p>No notifications sent yet.</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($notifications as $n):
                            $tc = match($n['type']) {
                                'success' => ['bg'=>'#dcfce7','color'=>'#166534','icon'=>'bi-check-circle-fill'],
                                'warning' => ['bg'=>'#fef9c3','color'=>'#854d0e','icon'=>'bi-exclamation-triangle-fill'],
                                'danger'  => ['bg'=>'#fee2e2','color'=>'#991b1b','icon'=>'bi-x-circle-fill'],
                                default   => ['bg'=>'var(--blue-light)','color'=>'var(--blue)','icon'=>'bi-info-circle-fill'],
                            };
                        ?>
                        <div class="admin-notif-item list-group-item px-4 py-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:38px;height:38px;background:<?= $tc['bg'] ?>">
                                    <i class="bi <?= $tc['icon'] ?>" style="color:<?= $tc['color'] ?>"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                                <span class="fw-600 small" style="font-weight:600"><?= esc($n['title']) ?></span>
                                                <?php if (is_null($n['user_id'])): ?>
                                                    <span class="badge badge-gold" style="font-size:.65rem">
                                                        <i class="bi bi-broadcast me-1"></i>Broadcast
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-dept" style="font-size:.65rem">Direct</span>
                                                <?php endif; ?>
                                                <span class="badge" style="background:<?= $tc['bg'] ?>;color:<?= $tc['color'] ?>;font-size:.65rem">
                                                    <?= ucfirst($n['type']) ?>
                                                </span>
                                            </div>
                                            <p class="text-muted small mb-0"><?= esc($n['message']) ?></p>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                            <div class="text-nowrap text-end" style="font-size:.72rem;color:var(--text-muted)">
                                                <?= date('M d, Y', strtotime($n['created_at'])) ?><br>
                                                <?= date('g:i A', strtotime($n['created_at'])) ?>
                                            </div>
                                            <button class="admin-notif-delete-btn" onclick="deleteAdminNotif(this)" title="Delete">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                            </button>
                                        </div>
                                    </div>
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
        <?php
        $broadcasts = count(array_filter($notifications, fn($n) => is_null($n['user_id'])));
        $direct     = count($notifications) - $broadcasts;
        $byType     = array_count_values(array_column($notifications, 'type'));
        ?>
        <div class="card mb-3">
            <div class="card-header dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    Stats
                </span>
            </div>
            <div class="card-body p-0">
                <?php foreach ([
                    ['Total Sent', count($notifications)],
                    ['Broadcasts', $broadcasts],
                    ['Direct',     $direct],
                ] as [$label, $val]): ?>
                <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                    <span class="text-muted small"><?= $label ?></span>
                    <span class="fw-700" style="font-weight:700;color:var(--navy)"><?= $val ?></span>
                </div>
                <?php endforeach; ?>
                <?php foreach ($byType as $type => $count): ?>
                <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                    <span class="text-muted small"><?= ucfirst($type) ?></span>
                    <span class="fw-700" style="font-weight:700;color:var(--navy)"><?= $count ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Types
                </span>
            </div>
            <div class="card-body d-flex flex-column gap-3">
                <?php foreach ([
                    ['bi-info-circle-fill',             'var(--blue)',  'Info',    'General information'],
                    ['bi-check-circle-fill',            '#166534',      'Success', 'Positive updates'],
                    ['bi-exclamation-triangle-fill',    '#854d0e',      'Warning', 'Attention needed'],
                    ['bi-x-circle-fill',                '#991b1b',      'Danger',  'Critical alerts'],
                ] as [$icon, $color, $type, $desc]): ?>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi <?= $icon ?> fs-5" style="color:<?= $color ?>"></i>
                    <div>
                        <div class="small fw-600" style="font-weight:600"><?= $type ?></div>
                        <div class="text-muted" style="font-size:.75rem"><?= $desc ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Send Modal removed - now a separate page -->

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.admin-notif-item { position: relative; overflow: hidden; touch-action: pan-y; }
.admin-notif-delete-btn {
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
.admin-notif-item:hover .admin-notif-delete-btn { opacity: 1; }
.admin-notif-delete-btn:hover { background: #fee2e2; }
.admin-notif-item.removing {
    animation: notifRemove .3s ease forwards;
}
@keyframes notifRemove {
    from { opacity:1; transform:translateX(0); max-height:100px; }
    to   { opacity:0; transform:translateX(60px); max-height:0; padding:0; overflow:hidden; }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function deleteAdminNotif(btn) {
    const item = btn.closest('.admin-notif-item');
    item.classList.add('removing');
    setTimeout(() => item.remove(), 300);
}

document.querySelectorAll('.admin-notif-item').forEach(item => {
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
