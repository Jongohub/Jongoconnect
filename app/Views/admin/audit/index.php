<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h4>Audit Logs</h4>
        <p><?= count($logs) ?> record(s) on this page</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge badge-navy px-3 py-2 d-flex align-items-center gap-1" style="font-size:.78rem">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            Admin Only
        </span>
        <button class="btn btn-outline-danger d-flex align-items-center gap-1" id="clearLogsBtn" title="Clear screen">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
            <span class="btn-label">Clear Screen</span>
        </button>
        <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle d-flex align-items-center gap-1" data-bs-toggle="dropdown">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                <span class="btn-label">Download Report</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end mt-1">
                <li><h6 class="dropdown-header" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px">Weekly Report</h6></li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2"
                       href="<?= base_url('admin/audit-logs/download?period=weekly&format=pdf') ?>" target="_blank">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        This Week — PDF
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2"
                       href="<?= base_url('admin/audit-logs/download?period=weekly&format=csv') ?>">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        This Week — CSV
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><h6 class="dropdown-header" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.5px">Monthly Report</h6></li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2"
                       href="<?= base_url('admin/audit-logs/download?period=monthly&format=pdf') ?>" target="_blank">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        This Month — PDF
                    </a>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2"
                       href="<?= base_url('admin/audit-logs/download?period=monthly&format=csv') ?>">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        This Month — CSV
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <form method="GET" action="<?= base_url('admin/audit-logs') ?>" class="row g-2 align-items-end">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control"
                   placeholder="Search user, description, IP…"
                   value="<?= esc($filters['search'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <select name="action" class="form-select">
                <option value="">All Actions</option>
                <?php foreach ($actions as $a): ?>
                    <option value="<?= $a ?>" <?= ($filters['action'] ?? '') === $a ? 'selected' : '' ?>><?= $a ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="module" class="form-select">
                <option value="">All Modules</option>
                <?php foreach ($modules as $m): ?>
                    <option value="<?= $m ?>" <?= ($filters['module'] ?? '') === $m ? 'selected' : '' ?>><?= ucfirst($m) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="date_from" class="form-control" value="<?= esc($filters['dateFrom'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <input type="date" name="date_to" class="form-control" value="<?= esc($filters['dateTo'] ?? '') ?>">
        </div>
        <div class="col-auto d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                Filter
            </button>
            <a href="<?= base_url('admin/audit-logs') ?>" class="btn btn-outline-secondary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </a>
        </div>
    </form>
</div>

<!-- Stat Mini-Cards -->
<?php
$countByAction = array_count_values(array_column($logs, 'action'));
$statItems = [
    'CREATE'     => ['bg'=>'#dcfce7','color'=>'#166534',
        'svg'=>'<polyline points="20 6 9 17 4 12"/>'],
    'UPDATE'     => ['bg'=>'#fef9c3','color'=>'#854d0e',
        'svg'=>'<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>'],
    'DELETE'     => ['bg'=>'#fee2e2','color'=>'#991b1b',
        'svg'=>'<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>'],
    'LOGIN'      => ['bg'=>'#eff6ff','color'=>'#1d4ed8',
        'svg'=>'<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/>'],
    'LOGOUT'     => ['bg'=>'#f1f5f9','color'=>'#475569',
        'svg'=>'<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>'],
    'LOGIN_FAIL' => ['bg'=>'#fdf2f8','color'=>'#9d174d',
        'svg'=>'<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="15" y1="9" x2="9" y2="15"/>'],
];
?>
<div class="row g-2 mb-3">
    <?php foreach ($statItems as $key => $cfg): ?>
    <div class="col-6 col-sm-4 col-lg-2">
        <div class="card" style="border-top:3px solid <?= $cfg['color'] ?>">
            <div class="card-body p-3 d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:38px;height:38px;background:<?= $cfg['bg'] ?>">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                         stroke="<?= $cfg['color'] ?>" stroke-width="2.5"
                         stroke-linecap="round" stroke-linejoin="round">
                        <?= $cfg['svg'] ?>
                    </svg>
                </div>
                <div>
                    <div style="font-size:1.3rem;font-weight:800;color:var(--navy);line-height:1"><?= $countByAction[$key] ?? 0 ?></div>
                    <div style="font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:var(--text-muted)"><?= $key ?></div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Logs Table — 14 per page -->
<div class="card" id="logsCard">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:.85rem" id="logsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Record</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="8">
                            <div class="empty-state">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:.3;margin-bottom:.5rem"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                <p>No audit logs found.</p>
                            </div>
                        </td></tr>
                    <?php else: ?>
                        <?php foreach ($logs as $i => $log):
                            $badgeStyle = match($log['action']) {
                                'CREATE'     => 'background:#dcfce7;color:#166534',
                                'UPDATE'     => 'background:#fef9c3;color:#854d0e',
                                'DELETE'     => 'background:#fee2e2;color:#991b1b',
                                'LOGIN'      => 'background:#eff6ff;color:#1d4ed8',
                                'LOGOUT'     => 'background:#f1f5f9;color:#475569',
                                'LOGIN_FAIL' => 'background:#fdf2f8;color:#9d174d',
                                default      => 'background:#f1f5f9;color:#475569',
                            };
                        ?>
                        <tr>
                            <td class="text-muted"><?= $i + 1 ?></td>
                            <td class="text-nowrap">
                                <div class="fw-600" style="font-weight:600"><?= date('M d, Y', strtotime($log['created_at'])) ?></div>
                                <div class="text-muted" style="font-size:.75rem"><?= date('g:i:s A', strtotime($log['created_at'])) ?></div>
                            </td>
                            <td>
                                <?php if ($log['user_name']): ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <?= renderAvatar($log['user_avatar'] ?? null, $log['user_name'], 30, '8px') ?>
                                        <span class="fw-600" style="font-weight:600"><?= esc($log['user_name']) ?></span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">Deleted User</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge" style="<?= $badgeStyle ?>"><?= esc($log['action']) ?></span>
                            </td>
                            <td>
                                <span class="badge badge-dept"><?= esc($log['module']) ?></span>
                            </td>
                            <td class="text-center text-muted"><?= $log['record_id'] ?? '—' ?></td>
                            <td class="text-muted" style="max-width:260px"><?= esc($log['description'] ?? '—') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($pager): ?>
    <div class="card-footer bg-transparent d-flex align-items-center justify-content-between flex-wrap gap-2 px-4 py-3">
        <span class="text-muted" style="font-size:.82rem">
            Showing page <?= $pager->getCurrentPage() ?> of <?= $pager->getPageCount() ?>
        </span>
        <nav>
            <?= $pager->links('default', 'jh_pager') ?>
        </nav>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<!-- Restore bar -->
<div id="logsRestoreBar" style="display:none;margin-top:1rem">
    <div class="card" style="border:1.5px dashed var(--border);background:var(--bg)">
        <div class="card-body py-2 px-4 d-flex align-items-center justify-content-between gap-2">
            <span class="text-muted" style="font-size:.85rem">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                The log table has been cleared from view. No data was deleted.
            </span>
            <button class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" id="restoreLogsBtn">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-4.95"/></svg>
                Restore
            </button>
        </div>
    </div>
</div>

<?= $this->section('styles') ?>
<style>
@keyframes rowFadeOut {
    from { opacity:1; transform:translateX(0); }
    to   { opacity:0; transform:translateX(20px); }
}
.row-hiding { animation: rowFadeOut .25s ease forwards; }

/* Responsive audit header buttons */
@media (max-width: 576px) {
    .btn-label { display: none; }
    #clearLogsBtn, .dropdown > .btn { padding: .45rem .6rem; }
}

/* Responsive scrollable table */
#logsCard .table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
#logsCard .table-responsive table {
    min-width: 800px;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const btn      = document.getElementById('clearLogsBtn');
    const tbody    = document.querySelector('#logsTable tbody');
    const card     = document.getElementById('logsCard');
    const restoreBar = document.getElementById('logsRestoreBar');

    if (!btn || !tbody) return;

    btn.addEventListener('click', function () {
        const rows = tbody.querySelectorAll('tr');
        rows.forEach((row, i) => {
            setTimeout(() => {
                row.classList.add('row-hiding');
                setTimeout(() => row.style.display = 'none', 260);
            }, i * 30);
        });
        // Show restore bar after all rows hidden
        setTimeout(() => {
            if (restoreBar) restoreBar.style.display = 'block';
            btn.style.display = 'none';
        }, rows.length * 30 + 300);
    });

    document.getElementById('restoreLogsBtn')?.addEventListener('click', function () {
        const rows = tbody.querySelectorAll('tr');
        rows.forEach(row => {
            row.style.display = '';
            row.classList.remove('row-hiding');
            row.style.opacity = '0';
            row.style.transform = 'translateX(20px)';
            requestAnimationFrame(() => {
                row.style.transition = 'opacity .25s ease, transform .25s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateX(0)';
            });
            setTimeout(() => {
                row.style.transition = '';
                row.style.opacity = '';
                row.style.transform = '';
            }, 280);
        });
        if (restoreBar) restoreBar.style.display = 'none';
        btn.style.display = '';
    });
})();
</script>
<?= $this->endSection() ?>
