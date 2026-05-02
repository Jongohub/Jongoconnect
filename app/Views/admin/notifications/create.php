<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="d-flex align-items-center gap-3">
        <a href="<?= base_url('admin/notifications') ?>" class="btn btn-outline-secondary py-1 px-2">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div class="page-header-left">
            <h4>Send Notification</h4>
            <p>Send a notification to a user or broadcast to all</p>
        </div>
    </div>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger mb-4">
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
                <i class="bi bi-bell-fill me-2" style="color:var(--gold)"></i>
                New Notification
            </div>
            <div class="card-body" style="padding:1.75rem">
                <form method="POST" action="<?= base_url('admin/notifications/send') ?>">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">To</label>
                            <select name="receiver_id" class="form-select">
                                <option value="">— Broadcast to All Users —</option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?= $u['id'] ?>" <?= old('receiver_id') == $u['id'] ? 'selected' : '' ?>>
                                        <?= esc($u['name']) ?><?= $u['department'] ? ' ('.esc($u['department']).')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="info"    <?= old('type') === 'info'    ? 'selected' : '' ?>>Info</option>
                                <option value="success" <?= old('type') === 'success' ? 'selected' : '' ?>>Success</option>
                                <option value="warning" <?= old('type') === 'warning' ? 'selected' : '' ?>>Warning</option>
                                <option value="danger"  <?= old('type') === 'danger'  ? 'selected' : '' ?>>Danger</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control"
                                   value="<?= esc(old('title')) ?>"
                                   placeholder="Notification title" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="5"
                                      placeholder="Notification message…" required><?= esc(old('message')) ?></textarea>
                        </div>
                        <div class="col-12 d-flex gap-2 pt-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-send me-1"></i>Send Notification
                            </button>
                            <a href="<?= base_url('admin/notifications') ?>" class="btn btn-outline-secondary px-4">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
