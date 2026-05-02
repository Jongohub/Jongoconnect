<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php $isEdit = !is_null($user); ?>

<div class="page-header">
    <div class="d-flex align-items-center gap-3">
        <a href="<?= base_url('admin/contacts') ?>" class="btn btn-outline-secondary py-1 px-2">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div class="page-header-left">
            <h4><?= $isEdit ? 'Edit Contact' : 'Add New Contact' ?></h4>
            <p><?= $isEdit ? 'Update contact details' : 'Create a new contact' ?></p>
        </div>
    </div>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger mb-4">
        <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
        <ul class="mb-0 ps-3">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header dark">
                <i class="bi bi-person-fill me-2" style="color:var(--gold)"></i>
                <?= $isEdit ? 'Edit Contact Details' : 'New Contact Details' ?>
            </div>
            <div class="card-body" style="padding:1.75rem">
                <form method="POST"
                      action="<?= $isEdit ? base_url('admin/contacts/update/'.$user['id']) : base_url('admin/contacts/store') ?>">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= esc(old('name', $user['name'] ?? '')) ?>"
                                   placeholder="Full name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= esc(old('email', $user['email'] ?? '')) ?>"
                                   placeholder="email@example.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control"
                                   value="<?= esc(old('phone', $user['phone'] ?? '')) ?>"
                                   placeholder="Enter tel">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">
                                Password
                                <?= $isEdit
                                    ? '<span class="text-muted" style="font-size:.75rem;text-transform:none;letter-spacing:0">(leave blank to keep)</span>'
                                    : '<span class="text-danger">*</span>' ?>
                            </label>
                            <div class="input-group">
                                <input type="password" name="password" id="password"
                                       class="form-control"
                                       placeholder="<?= $isEdit ? 'Leave blank to keep current' : 'Min. 6 characters' ?>"
                                       <?= $isEdit ? '' : 'required' ?>>
                                <button type="button" class="input-group-text" id="togglePwd" style="cursor:pointer">
                                    <i class="bi bi-eye text-muted" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role <span class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                <option value="user"  <?= old('role', $user['role'] ?? 'user') === 'user'  ? 'selected' : '' ?>>User</option>
                                <option value="admin" <?= old('role', $user['role'] ?? 'user') === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department</label>
                            <select name="department" class="form-select">
                                <option value="">— Select Department —</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= esc($dept) ?>"
                                        <?= old('department', $user['department'] ?? '') === $dept ? 'selected' : '' ?>>
                                        <?= esc($dept) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="is_active" class="form-select">
                                <option value="1" <?= old('is_active', $user['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Active</option>
                                <option value="0" <?= old('is_active', $user['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex gap-2 pt-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-lg"></i>
                                <?= $isEdit ? 'Update Contact' : 'Create Contact' ?>
                            </button>
                            <a href="<?= base_url('admin/contacts') ?>" class="btn btn-outline-secondary px-4">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('togglePwd').addEventListener('click', function () {
    const input  = document.getElementById('password');
    const icon   = document.getElementById('eyeIcon');
    const isText = input.type === 'text';
    input.type     = isText ? 'password' : 'text';
    icon.className = isText ? 'bi bi-eye text-muted' : 'bi bi-eye-slash text-muted';
});
</script>
<?= $this->endSection() ?>
