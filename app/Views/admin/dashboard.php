<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<div class="page-header">
    <div class="d-flex align-items-center gap-3">
        <div style="width:56px;height:56px;border-radius:16px;overflow:hidden;flex-shrink:0;box-shadow:0 4px 14px rgba(10,37,64,.15)">
            <?= renderAvatar($current_user['avatar'] ?? null, $current_user['name'], 56, '16px') ?>
        </div>
        <div class="page-header-left">
            <h4 class="mb-0">Welcome back, <strong><?= esc($current_user['name']) ?></strong></h4>
            <p class="mb-0">Here's what's happening today.</p>
        </div>
    </div>
    <span class="badge badge-role-admin px-3 py-2 d-flex align-items-center gap-1" style="font-size:.78rem">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Admin
    </span>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-sm-3 page-enter page-enter-delay-1">
        <div class="stat-card" style="background:linear-gradient(135deg,#0A2540,#1e3a5f)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $total_contacts ?></div>
                    <div class="stat-label">Total Contacts</div>
                </div>
                <div class="stat-icon"><i class="bi bi-person-lines-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-3 page-enter page-enter-delay-2">
        <div class="stat-card" style="background:linear-gradient(135deg,#d97706,#F59E0B)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $total_messages ?></div>
                    <div class="stat-label">Messages Sent</div>
                </div>
                <div class="stat-icon"><i class="bi bi-envelope-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-3 page-enter page-enter-delay-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#0f766e,#14b8a6)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= count($recent_logs) ?></div>
                    <div class="stat-label">Recent Activities</div>
                </div>
                <div class="stat-icon"><i class="bi bi-activity"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-3 page-enter page-enter-delay-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#7c3aed,#a78bfa)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $total_depts ?></div>
                    <div class="stat-label">Departments</div>
                </div>
                <div class="stat-icon"><i class="bi bi-building"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">

    <!-- Recent Contacts -->
    <div class="col-lg-7 page-enter page-enter-delay-2" id="contactsPanel">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Recent Contacts
                </span>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= base_url('admin/contacts') ?>" class="btn btn-sm btn-gold py-1 px-3">View All</a>
                    <button class="dash-clear-btn" id="clearContacts" title="Hide this panel">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Phone</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_contacts)): ?>
                                <tr><td colspan="4"><div class="empty-state"><i class="bi bi-inbox"></i><p>No contacts yet.</p></div></td></tr>
                            <?php else: ?>
                                <?php foreach ($recent_contacts as $c): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <?= renderAvatar($c['avatar'] ?? null, $c['name'], 32, '8px') ?>
                                            <span class="fw-600" style="font-weight:600"><?= esc($c['name']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($c['department']): ?>
                                            <span class="badge badge-dept"><?= esc($c['department']) ?></span>
                                        <?php else: ?>—<?php endif; ?>
                                    </td>
                                    <td class="text-muted"><?= esc($c['phone'] ?? '—') ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('admin/contacts/edit/'.$c['id']) ?>"
                                           class="btn btn-sm btn-outline-primary py-1 px-2">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="col-lg-5 page-enter page-enter-delay-3" id="activityPanel">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    Recent Activity
                    <span class="badge" style="background:rgba(255,255,255,.15);color:#fff;font-size:.65rem">
                        <?= count($recent_logs) ?>
                    </span>
                </span>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= base_url('admin/audit-logs') ?>" class="btn btn-sm btn-gold py-1 px-3">View All</a>
                    <button class="dash-clear-btn" id="clearActivityItems" title="Clear all activity items">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                    </button>
                    <button class="dash-clear-btn" id="clearActivity" title="Hide this panel">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
            </div>
            <div class="card-body p-0" id="activityList">
                <?php if (empty($recent_logs)): ?>
                    <div class="empty-state py-4">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:.3;margin-bottom:.5rem"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <p>No activity yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($recent_logs as $log): ?>
                    <?php
                        $badgeStyle = match($log['action']) {
                            'CREATE' => 'background:#dcfce7;color:#166534',
                            'UPDATE' => 'background:#fef9c3;color:#854d0e',
                            'DELETE' => 'background:#fee2e2;color:#991b1b',
                            'LOGIN'  => 'background:var(--blue-light);color:var(--blue)',
                            'LOGOUT' => 'background:#f1f5f9;color:#475569',
                            default  => 'background:#f1f5f9;color:#475569',
                        };
                    ?>
                    <div class="activity-item d-flex align-items-start gap-3 px-3 py-3"
                         style="border-bottom:1px solid var(--border)">

                        <!-- User avatar -->
                        <div style="flex-shrink:0">
                            <?= renderAvatar($log['user_avatar'] ?? null, $log['user_name'] ?? 'S', 34, '9px') ?>
                        </div>

                        <!-- Content -->
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="badge" style="<?= $badgeStyle ?>;font-size:.65rem"><?= esc($log['action']) ?></span>
                                <span class="fw-600" style="font-weight:600;font-size:.85rem;color:var(--navy)">
                                    <?= esc($log['user_name'] ?? 'System') ?>
                                </span>
                            </div>
                            <div class="text-muted text-truncate" style="font-size:.78rem;max-width:220px">
                                <?= esc($log['description']) ?>
                            </div>
                        </div>

                        <!-- Time + remove btn -->
                        <div class="d-flex flex-column align-items-end gap-1 flex-shrink-0">
                            <small class="text-muted text-nowrap" style="font-size:.7rem">
                                <?= date('M d, H:i', strtotime($log['created_at'])) ?>
                            </small>
                            <button class="activity-remove-btn" title="Remove from view">
                                <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                        </div>

                    </div>
                    <?php endforeach; ?>

                    <!-- Empty after clearing -->  
                    <div id="activityEmpty" style="display:none">
                        <div class="empty-state py-4">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:.3;margin-bottom:.5rem"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                            <p>Activity cleared.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<!-- Restore bar — shown when one or both panels are hidden -->
<div id="restoreBar" style="display:none" class="mt-3">
    <div class="card" style="border:1.5px dashed var(--border);background:var(--bg)">
        <div class="card-body py-2 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <span class="text-muted" style="font-size:.85rem">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                Some panels are hidden.
            </span>
            <button class="btn btn-sm btn-outline-primary" id="restoreAll">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-4.95"/></svg>
                Restore All Panels
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.dash-clear-btn {
    width: 26px; height: 26px;
    border-radius: 7px;
    border: 1.5px solid rgba(255,255,255,.2);
    background: rgba(255,255,255,.08);
    color: rgba(255,255,255,.7);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: background .15s, color .15s, transform .15s;
    flex-shrink: 0;
}
.dash-clear-btn:hover {
    background: rgba(248,113,113,.25);
    border-color: rgba(248,113,113,.5);
    color: #fca5a5;
    transform: scale(1.1);
}
/* Per-item remove button */
.activity-remove-btn {
    width: 20px; height: 20px;
    border-radius: 5px;
    border: 1px solid var(--border);
    background: var(--bg);
    color: var(--text-muted);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    opacity: 0;
    transition: opacity .15s, background .15s, color .15s;
    flex-shrink: 0;
}
.activity-item:hover .activity-remove-btn { opacity: 1; }
.activity-remove-btn:hover { background: #fee2e2; color: #991b1b; border-color: #fca5a5; }
/* Animations */
.panel-hiding { animation: panelHide .3s ease forwards; }
.item-removing { animation: itemHide .25s ease forwards; }
@keyframes panelHide {
    from { opacity:1; transform:translateY(0) scale(1); }
    to   { opacity:0; transform:translateY(-10px) scale(.97); }
}
@keyframes itemHide {
    from { opacity:1; transform:translateX(0); max-height:80px; }
    to   { opacity:0; transform:translateX(20px); max-height:0; padding:0; overflow:hidden; }
}
/* Responsive card headers */
@media (max-width: 480px) {
    .card-header .btn-sm { font-size: .72rem; padding: .25rem .55rem; }
    .card-header .d-flex.align-items-center.gap-2 { gap: .35rem !important; }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const STORAGE_KEY = 'jh_dash_hidden';

    function getHidden() {
        try { return JSON.parse(localStorage.getItem(STORAGE_KEY)) || []; }
        catch { return []; }
    }
    function setHidden(arr) { localStorage.setItem(STORAGE_KEY, JSON.stringify(arr)); }

    function hidePanel(id) {
        const panel = document.getElementById(id);
        if (!panel) return;
        panel.classList.add('panel-hiding');
        setTimeout(() => {
            panel.style.display = 'none';
            panel.classList.remove('panel-hiding');
            updateRestoreBar();
        }, 300);
        const hidden = getHidden();
        if (!hidden.includes(id)) hidden.push(id);
        setHidden(hidden);
    }

    function showPanel(id) {
        const panel = document.getElementById(id);
        if (!panel) return;
        panel.style.display = '';
        panel.style.opacity = '0';
        panel.style.transform = 'translateY(-10px)';
        requestAnimationFrame(() => {
            panel.style.transition = 'opacity .3s ease, transform .3s ease';
            panel.style.opacity = '1';
            panel.style.transform = 'translateY(0)';
        });
        setTimeout(() => {
            panel.style.transition = '';
            panel.style.opacity = '';
            panel.style.transform = '';
        }, 320);
        const hidden = getHidden().filter(h => h !== id);
        setHidden(hidden);
        updateRestoreBar();
    }

    function updateRestoreBar() {
        const bar = document.getElementById('restoreBar');
        if (bar) bar.style.display = getHidden().length > 0 ? 'block' : 'none';
    }

    function checkActivityEmpty() {
        const items = document.querySelectorAll('#activityList .activity-item');
        const empty = document.getElementById('activityEmpty');
        if (empty) empty.style.display = items.length === 0 ? 'block' : 'none';
    }

    // Remove single activity item
    function bindRemoveBtns() {
        document.querySelectorAll('.activity-remove-btn').forEach(btn => {
            if (btn.dataset.bound) return;
            btn.dataset.bound = '1';
            btn.addEventListener('click', function () {
                const item = this.closest('.activity-item');
                if (!item) return;
                item.classList.add('item-removing');
                setTimeout(() => { item.remove(); checkActivityEmpty(); }, 260);
            });
        });
    }
    bindRemoveBtns();

    // Clear all activity items (trash button)
    document.getElementById('clearActivityItems')?.addEventListener('click', function () {
        const items = document.querySelectorAll('#activityList .activity-item');
        items.forEach((item, i) => {
            setTimeout(() => {
                item.classList.add('item-removing');
                setTimeout(() => { item.remove(); checkActivityEmpty(); }, 260);
            }, i * 40);
        });
    });

    // Apply saved panel-hide state on load
    getHidden().forEach(id => {
        const panel = document.getElementById(id);
        if (panel) panel.style.display = 'none';
    });
    updateRestoreBar();

    // Hide panel buttons
    document.getElementById('clearContacts')?.addEventListener('click', () => hidePanel('contactsPanel'));
    document.getElementById('clearActivity')?.addEventListener('click', () => hidePanel('activityPanel'));

    // Restore all
    document.getElementById('restoreAll')?.addEventListener('click', () => {
        setHidden([]);
        ['contactsPanel', 'activityPanel'].forEach(showPanel);
    });
})();
</script>
<?= $this->endSection() ?>
