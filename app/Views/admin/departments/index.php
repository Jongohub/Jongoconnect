<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h4>Departments</h4>
        <p><?= count($departments) ?> department(s) in the system</p>
    </div>
</div>

<div class="row g-3">

    <!-- Add Form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Department
                </span>
            </div>
            <div class="card-body" style="padding:1.5rem">
                <form method="POST" action="<?= base_url('admin/departments/store') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Department Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control"
                               placeholder="e.g. Engineering" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Add Department
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- List -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header dark d-flex align-items-center justify-content-between">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    All Departments
                </span>
                <span class="badge badge-gold"><?= count($departments) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($departments)): ?>
                    <div class="empty-state">
                        <i class="bi bi-building"></i>
                        <p>No departments added yet.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Added</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($departments as $i => $d): ?>
                                <tr>
                                    <td class="text-muted" style="font-size:.8rem"><?= $i + 1 ?></td>
                                    <td><span class="badge badge-dept" style="font-size:.82rem;padding:.4em .8em"><?= esc($d['name']) ?></span></td>
                                    <td class="text-muted" style="font-size:.8rem"><?= date('M d, Y', strtotime($d['created_at'])) ?></td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2"
                                                onclick="confirmDelete(<?= $d['id'] ?>, '<?= esc($d['name']) ?>')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header dark">
                <h6 class="modal-title fw-700" style="font-weight:700;color:#fff">
                    <i class="bi bi-trash me-2" style="color:#f87171"></i>Confirm Delete
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Delete department <strong id="deptName"></strong>? Contacts assigned to it will keep their department label.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function confirmDelete(id, name) {
    document.getElementById('deptName').textContent = name;
    document.getElementById('deleteForm').action = '<?= base_url('admin/departments/delete/') ?>' + id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
<?= $this->endSection() ?>
