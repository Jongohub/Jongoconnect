<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$total  = count($notifications);
$unread = $total; // all shown are unread

$typeConfig = [
    'success' => ['border'=>'#22c55e', 'bg'=>'#dcfce7', 'color'=>'#166534',  'label'=>'Success',
        'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>'],
    'warning' => ['border'=>'#F59E0B', 'bg'=>'#fef9c3', 'color'=>'#854d0e',  'label'=>'Warning',
        'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>'],
    'danger'  => ['border'=>'#ef4444', 'bg'=>'#fee2e2', 'color'=>'#991b1b',  'label'=>'Alert',
        'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>'],
    'info'    => ['border'=>'#2563EB', 'bg'=>'#eff6ff', 'color'=>'#1d4ed8',  'label'=>'Info',
        'icon'=>'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>'],
];
?>

<!-- Page Header -->
<div class="page-header">
    <div class="page-header-left">
        <h4>Notifications</h4>
        <p id="notifSubtitle">
            <?php if ($total > 0): ?>
                <strong style="color:var(--gold)"><?= $total ?> unread</strong>
            <?php else: ?>
                All caught up!
            <?php endif; ?>
        </p>
    </div>
    <?php if ($total > 0): ?>
    <div class="d-flex align-items-center gap-2" id="notifActions">
        <button class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1" id="markAllBtn">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            Mark All Read
        </button>
        <button class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1" id="clearAllBtn">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
            Clear All
        </button>
    </div>
    <?php endif; ?>
</div>

<?php if (empty($notifications)): ?>
<!-- Empty state -->
<div class="card">
    <div class="card-body py-5 text-center">
        <div style="width:72px;height:72px;border-radius:20px;background:var(--bg);
                    display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)"
                 stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                <line x1="2" y1="2" x2="22" y2="22"/>
            </svg>
        </div>
        <h6 style="color:var(--navy);font-weight:700;margin-bottom:.35rem">All caught up!</h6>
        <p class="text-muted mb-0" style="font-size:.875rem">No notifications yet. Check back later.</p>
    </div>
</div>

<?php else: ?>

<!-- Stats row -->
<div class="row g-2 mb-4">
    <?php foreach ($typeConfig as $type => $cfg): ?>
    <?php $count = count(array_filter($notifications, fn($n) => $n['type'] === $type)); ?>
    <div class="col-6 col-sm-3">
        <div class="card" style="border-top:3px solid <?= $cfg['border'] ?>">
            <div class="card-body py-3 px-3 d-flex align-items-center gap-3">
                <div style="width:36px;height:36px;border-radius:10px;background:<?= $cfg['bg'] ?>;
                            display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="<?= $cfg['color'] ?>" stroke-width="2.5"
                         stroke-linecap="round" stroke-linejoin="round">
                        <?= strip_tags($cfg['icon'], '<polyline><path><line><circle>') ?>
                    </svg>
                </div>
                <div>
                    <div style="font-size:1.2rem;font-weight:800;color:var(--navy);line-height:1"><?= $count ?></div>
                    <div style="font-size:.72rem;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.4px"><?= $cfg['label'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Notifications list -->
<div class="d-flex flex-column gap-3" id="notifList">
    <?php foreach ($notifications as $i => $n):
        $tc      = $typeConfig[$n['type']] ?? $typeConfig['info'];
        $isUnread = !$n['is_read'];
    ?>
    <div class="notif-card page-enter"
         id="notif-<?= $n['id'] ?>"
         style="animation-delay:<?= $i * 0.04 ?>s">
        <div class="card"
             style="border-left:4px solid <?= $tc['border'] ?> !important;
                    <?= $isUnread ? 'background:linear-gradient(135deg,#fffdf5 0%,#fff 70%)' : '' ?>;
                    transition:opacity .3s,transform .3s">

            <div class="card-body" style="padding:1.1rem 1.4rem">
                <div class="d-flex align-items-start gap-3">

                    <!-- Type icon -->
                    <div style="width:42px;height:42px;border-radius:12px;background:<?= $tc['bg'] ?>;
                                display:flex;align-items:center;justify-content:center;flex-shrink:0;
                                box-shadow:0 2px 8px <?= $tc['bg'] ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                             stroke="<?= $tc['color'] ?>" stroke-width="2.5"
                             stroke-linecap="round" stroke-linejoin="round">
                            <?= strip_tags($tc['icon'], '<polyline><path><line><circle>') ?>
                        </svg>
                    </div>

                    <!-- Content -->
                    <div class="flex-grow-1" style="min-width:0">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="flex-grow-1">
                                <!-- Title row -->
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <?php if ($isUnread): ?>
                                        <span class="badge badge-gold" style="font-size:.62rem;letter-spacing:.3px">NEW</span>
                                    <?php endif; ?>
                                    <span style="font-weight:700;color:var(--navy);font-size:.95rem">
                                        <?= esc($n['title']) ?>
                                    </span>
                                    <!-- Type badge -->
                                    <span class="badge" style="background:<?= $tc['bg'] ?>;color:<?= $tc['color'] ?>;font-size:.62rem">
                                        <?= $tc['label'] ?>
                                    </span>
                                </div>
                                <!-- Message -->
                                <p style="font-size:.85rem;color:var(--text-muted);margin:0;line-height:1.6">
                                    <?= esc($n['message']) ?>
                                </p>
                            </div>

                            <!-- Right: time + actions -->
                            <div class="d-flex flex-column align-items-end gap-2 flex-shrink-0 ms-2">
                                <span style="font-size:.7rem;color:var(--text-muted);white-space:nowrap">
                                    <?= date('M d, Y', strtotime($n['created_at'])) ?><br>
                                    <span style="color:#94a3b8"><?= date('g:i A', strtotime($n['created_at'])) ?></span>
                                </span>

                                <!-- Action buttons -->
                                <div class="d-flex align-items-center gap-1">
                                    <?php if ($isUnread): ?>
                                    <button class="notif-action-btn mark-read-btn"
                                            title="Mark as read"
                                            data-id="<?= $n['id'] ?>"
                                            style="color:var(--blue)">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                    </button>
                                    <?php endif; ?>
                                    <button class="notif-action-btn delete-btn"
                                            title="Delete"
                                            data-id="<?= $n['id'] ?>"
                                            style="color:#f87171">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Empty after clear -->
<div id="allClearedMsg" style="display:none">
    <div class="card">
        <div class="card-body py-5 text-center">
            <div style="width:72px;height:72px;border-radius:20px;background:var(--bg);
                        display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)"
                     stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
            </div>
            <h6 style="color:var(--navy);font-weight:700;margin-bottom:.35rem">All cleared!</h6>
            <p class="text-muted mb-0" style="font-size:.875rem">You have no notifications.</p>
        </div>
    </div>
</div>

<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.notif-action-btn {
    width: 28px; height: 28px;
    border-radius: 8px;
    border: 1.5px solid var(--border);
    background: var(--surface);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: background .15s, border-color .15s, transform .15s;
}
.notif-action-btn:hover { background: var(--bg); transform: scale(1.1); }

.notif-card .card { transition: box-shadow .2s var(--ease); }
.notif-card .card:hover { box-shadow: var(--shadow) !important; }

/* Fade-out animation when removing */
.notif-removing {
    opacity: 0 !important;
    transform: translateX(20px) !important;
    pointer-events: none;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const CSRF_NAME = '<?= csrf_token() ?>';
const CSRF_VAL  = '<?= csrf_hash() ?>';
const BASE      = '<?= base_url() ?>';
const POLL_URL  = '<?= base_url('user/notifications/poll') ?>';

function ajaxPost(url, onSuccess) {
    fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body: CSRF_NAME + '=' + CSRF_VAL,
    })
    .then(r => r.json())
    .then(data => { if (data.success) onSuccess(); })
    .catch(() => {});
}

function refreshBell() {
    fetch(POLL_URL, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.json())
        .then(data => {
            const badge = document.querySelector('.notif-count');
            if (!badge) return;
            if (data.count > 0) {
                badge.textContent = data.count > 99 ? '99+' : data.count;
                badge.classList.remove('d-none');
                badge.style.display = 'flex';
            } else {
                badge.classList.add('d-none');
                badge.style.display = 'none';
            }
        })
        .catch(() => {});
}

function removeCard(id) {
    const card = document.getElementById('notif-' + id);
    if (!card) return;
    card.classList.add('notif-removing');
    setTimeout(() => {
        card.remove();
        updateUI();
    }, 300);
}

function updateUI() {
    const remaining = document.querySelectorAll('#notifList .notif-card').length;
    const subtitle  = document.getElementById('notifSubtitle');

    if (subtitle) {
        subtitle.innerHTML = remaining > 0
            ? '<strong style="color:var(--gold)">' + remaining + ' unread</strong>'
            : 'All caught up!';
    }

    if (remaining === 0) {
        const list = document.getElementById('notifList');
        const cleared = document.getElementById('allClearedMsg');
        const actions = document.getElementById('notifActions');
        if (list) list.style.display = 'none';
        if (cleared) cleared.style.display = 'block';
        if (actions) actions.style.display = 'none';
    }

    refreshBell();
}

// Mark single as read → remove from view
document.querySelectorAll('.mark-read-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;
        ajaxPost(BASE + 'user/notifications/read/' + id, () => removeCard(id));
    });
});

// Delete single
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;
        ajaxPost(BASE + 'user/notifications/delete/' + id, () => removeCard(id));
    });
});

// Mark all read → remove all cards
document.getElementById('markAllBtn')?.addEventListener('click', function () {
    ajaxPost(BASE + 'user/notifications/read-all', () => {
        document.querySelectorAll('#notifList .notif-card').forEach((card, i) => {
            setTimeout(() => card.classList.add('notif-removing'), i * 50);
        });
        setTimeout(() => {
            document.querySelectorAll('#notifList .notif-card').forEach(c => c.remove());
            updateUI();
        }, document.querySelectorAll('#notifList .notif-card').length * 50 + 320);
    });
});

// Clear all → delete from DB and remove all cards
document.getElementById('clearAllBtn')?.addEventListener('click', function () {
    if (!confirm('Delete all notifications? This cannot be undone.')) return;
    ajaxPost(BASE + 'user/notifications/clear', () => {
        document.querySelectorAll('#notifList .notif-card').forEach((card, i) => {
            setTimeout(() => card.classList.add('notif-removing'), i * 50);
        });
        setTimeout(() => {
            document.querySelectorAll('#notifList .notif-card').forEach(c => c.remove());
            updateUI();
        }, document.querySelectorAll('#notifList .notif-card').length * 50 + 320);
    });
});

// Poll bell every 15s
pollNotifications(POLL_URL);
</script>
<?= $this->endSection() ?>
