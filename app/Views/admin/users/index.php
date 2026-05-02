<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h4>Contacts</h4>
        <p id="contactCount"><?= count($users) ?> contact(s) found</p>
    </div>
    <a href="<?= base_url('admin/contacts/create') ?>" class="btn btn-primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Contact
    </a>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <form method="GET" action="<?= base_url('admin/contacts') ?>" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" id="liveSearch" name="search" class="form-control"
                   placeholder="Search name, email, department…"
                   value="<?= esc($search ?? '') ?>" autocomplete="off">
        </div>
        <div class="col-md-2">
            <select name="role" id="filterRole" class="form-select">
                <option value="">All Roles</option>
                <option value="admin" <?= ($role ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="user"  <?= ($role ?? '') === 'user'  ? 'selected' : '' ?>>User</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="dept" id="filterDept" class="form-select">
                <option value="">All Departments</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= esc($d['department']) ?>"
                        <?= ($dept ?? '') === $d['department'] ? 'selected' : '' ?>>
                        <?= esc($d['department']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" id="filterStatus" class="form-select">
                <option value="">All Status</option>
                <option value="1" <?= ($status ?? '') === '1' ? 'selected' : '' ?>>Active</option>
                <option value="0" <?= ($status ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <div class="col-auto d-flex gap-2">
            <a href="<?= base_url('admin/contacts') ?>" class="btn btn-outline-secondary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </a>
        </div>
    </form>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="contactsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr data-empty><td colspan="9">
                            <div class="empty-state">
                                <i class="bi bi-people"></i>
                                <p>No contacts found.</p>
                            </div>
                        </td></tr>
                    <?php else: ?>
                        <?php foreach ($users as $i => $u): ?>
                        <tr data-row
                            data-name="<?= esc(strtolower($u['name'])) ?>"
                            data-email="<?= esc(strtolower($u['email'])) ?>"
                            data-dept="<?= esc(strtolower($u['department'] ?? '')) ?>"
                            data-role="<?= esc($u['role']) ?>"
                            data-status="<?= $u['is_active'] ? '1' : '0' ?>">
                            <td class="text-muted" style="font-size:.8rem"><?= $i + 1 ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?= renderAvatar($u['avatar'] ?? null, $u['name'], 36, '10px') ?>
                                    <span class="fw-600" style="font-weight:600"><?= esc($u['name']) ?></span>
                                </div>
                            </td>
                            <td class="text-muted"><?= esc($u['email']) ?></td>
                            <td>
                                <?php if ($u['role'] === 'admin'): ?>
                                    <span class="badge badge-role-admin">Admin</span>
                                <?php else: ?>
                                    <span class="badge badge-role-user">User</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($u['department']): ?>
                                    <span class="badge badge-dept"><?= esc($u['department']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted"><?= esc($u['phone'] ?? '—') ?></td>
                            <td>
                                <?php if ($u['is_active']): ?>
                                    <span class="badge" style="background:#dcfce7;color:#166534">
                                        <i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>Active
                                    </span>
                                <?php else: ?>
                                    <span class="badge" style="background:#fee2e2;color:#991b1b">
                                        <i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>Inactive
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted" style="font-size:.8rem">
                                <?= date('M d, Y', strtotime($u['created_at'])) ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="<?= base_url('admin/contacts/edit/'.$u['id']) ?>"
                                       class="btn btn-sm btn-outline-warning py-1 px-2" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if ($u['id'] !== (int) session()->get('user_id')): ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete"
                                            onclick="showConfirm(<?= $u['id'] ?>, '<?= esc($u['name']) ?>')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete confirmation is inline in the table rows -->

<!-- Confirmation Bar -->
<div id="confirmBar" style="
    display:none;
    position:fixed;
    top:1.25rem;
    left:50%;
    transform:translateX(-50%);
    z-index:9999;
    min-width:320px;
    max-width:90vw;
    background:#fff;
    border-radius:14px;
    box-shadow:0 8px 32px rgba(10,37,64,.18);
    border:1.5px solid #fee2e2;
    padding:1rem 1.25rem;
    animation:slideDown .25s ease;
">
    <div class="d-flex align-items-center gap-3">
        <div style="width:38px;height:38px;border-radius:10px;background:#fee2e2;display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="bi bi-trash" style="color:#dc2626;font-size:1rem"></i>
        </div>
        <div class="flex-grow-1">
            <div style="font-weight:700;color:var(--navy);font-size:.9rem">Delete Contact</div>
            <div style="font-size:.8rem;color:var(--text-muted)">Remove <strong id="confirmName"></strong> from the system?</div>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
            <form id="confirmForm" method="POST" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-sm px-3">
                    <i class="bi bi-trash me-1"></i>Delete
                </button>
            </form>
            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="hideConfirmBar()">
                Cancel
            </button>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
@keyframes slideDown {
    from { opacity:0; transform:translateX(-50%) translateY(-16px); }
    to   { opacity:1; transform:translateX(-50%) translateY(0); }
}
/* Make table horizontally scrollable on small screens */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.table-responsive table {
    min-width: 750px;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function showConfirm(id, name) {
    document.getElementById('confirmName').textContent = name;
    document.getElementById('confirmForm').action = '<?= base_url('admin/contacts/delete/') ?>' + id;
    document.getElementById('confirmBar').style.display = 'block';
}

function hideConfirmBar() {
    document.getElementById('confirmBar').style.display = 'none';
}

// Close on Escape key
document.addEventListener('keydown', e => { if (e.key === 'Escape') hideConfirmBar(); });

(function () {
    const searchInput  = document.getElementById('liveSearch');
    const roleSelect   = document.getElementById('filterRole');
    const deptSelect   = document.getElementById('filterDept');
    const statusSelect = document.getElementById('filterStatus');
    const tbody        = document.querySelector('#contactsTable tbody');
    const countEl      = document.getElementById('contactCount');

    function filterTable() {
        const search = searchInput.value.toLowerCase();
        const role   = roleSelect.value.toLowerCase();
        const dept   = deptSelect.value.toLowerCase();
        const status = statusSelect.value;

        let visible = 0;
        tbody.querySelectorAll('tr[data-row]').forEach(row => {
            const name       = (row.dataset.name   || '').toLowerCase();
            const email      = (row.dataset.email  || '').toLowerCase();
            const rowDept    = (row.dataset.dept   || '').toLowerCase();
            const rowRole    = (row.dataset.role   || '').toLowerCase();
            const rowStatus  =  row.dataset.status || '';

            const matchSearch = !search || name.includes(search) || email.includes(search) || rowDept.includes(search);
            const matchRole   = !role   || rowRole   === role;
            const matchDept   = !dept   || rowDept   === dept;
            const matchStatus = status === '' || rowStatus === status;

            const show = matchSearch && matchRole && matchDept && matchStatus;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        countEl.textContent = visible + ' contact(s) found';

        // show empty state row
        const emptyRow = tbody.querySelector('tr[data-empty]');
        if (emptyRow) emptyRow.style.display = visible === 0 ? '' : 'none';
    }

    searchInput.addEventListener('input', filterTable);
    roleSelect.addEventListener('change', filterTable);
    deptSelect.addEventListener('change', filterTable);
    statusSelect.addEventListener('change', filterTable);
})();
</script>
<?= $this->endSection() ?>
