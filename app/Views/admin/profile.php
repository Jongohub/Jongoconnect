<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h4>My Profile</h4>
        <p>Manage your account information</p>
    </div>
    <span class="badge badge-role-admin px-3 py-2 d-flex align-items-center gap-1" style="font-size:.78rem">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Admin
    </span>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success mb-4">
        <i class="bi bi-check-circle-fill flex-shrink-0"></i>
        <span><?= esc(session()->getFlashdata('success')) ?></span>
    </div>
<?php endif; ?>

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

<?php
    $avatarFile = $user['avatar'] ?? null;
    $hasAvatar  = !empty($avatarFile) && file_exists(FCPATH.'uploads/avatars/'.$avatarFile);
    $avatarSrc  = $hasAvatar ? base_url('uploads/avatars/'.$avatarFile) : base_url('assets/img/default.jpg');
?>

<div class="row g-4">

    <!-- ── Avatar Card ── -->
    <div class="col-12 col-md-4 col-lg-3">
        <div class="card h-100">
            <div class="card-header dark text-center" style="padding:1.5rem 1rem 1rem">
                <!-- Avatar with camera overlay -->
                <form method="POST" action="<?= base_url('admin/profile/update') ?>"
                      enctype="multipart/form-data" id="avatarForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="name"       value="<?= esc($user['name']) ?>">
                    <input type="hidden" name="email"      value="<?= esc($user['email']) ?>">
                    <input type="hidden" name="phone"      value="<?= esc($user['phone'] ?? '') ?>">
                    <input type="hidden" name="address"    value="<?= esc($user['address'] ?? '') ?>">
                    <input type="hidden" name="department" value="<?= esc($user['department'] ?? '') ?>">

                    <div class="position-relative d-inline-block mb-3">
                        <div id="avatarDisplay" style="width:100px;height:100px;border-radius:50%;overflow:hidden;border:3px solid rgba(255,255,255,.2);box-shadow:0 4px 20px rgba(0,0,0,.25);margin:0 auto">
                            <img id="avatarImg" src="<?= $avatarSrc ?>" alt="<?= esc($user['name']) ?>"
                                 style="width:100%;height:100%;object-fit:cover;display:block">
                        </div>
                        <label for="avatarInput" title="Change photo"
                               style="position:absolute;bottom:2px;right:2px;width:28px;height:28px;border-radius:50%;background:var(--blue);border:2px solid #fff;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 8px rgba(37,99,235,.5)">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                <circle cx="12" cy="13" r="4"/>
                            </svg>
                        </label>
                        <input type="file" id="avatarInput" name="avatar"
                               accept="image/png,image/jpeg,image/webp" class="d-none">
                    </div>

                    <div id="saveAvatarWrap" style="display:none;margin-bottom:.5rem">
                        <button type="submit" class="btn btn-primary btn-sm px-3">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            Save Photo
                        </button>
                    </div>
                </form>

                <h6 style="font-weight:800;color:#fff;margin:0 0 .2rem"><?= esc($user['name']) ?></h6>
                <p style="font-size:.8rem;color:rgba(255,255,255,.6);margin:0"><?= esc($user['email']) ?></p>
            </div>

            <div class="card-body text-center py-3 px-3">
                <span class="badge badge-role-admin mb-2">Administrator</span>

                <?php if (!empty($user['department'])): ?>
                    <div class="mb-2">
                        <span class="badge badge-dept"><?= esc($user['department']) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($user['phone'])): ?>
                    <div class="d-flex align-items-center justify-content-center gap-2 text-muted small mb-2">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L7.91 8.96a16 16 0 0 0 6.13 6.13l.95-.95a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <?= esc($user['phone']) ?>
                    </div>
                <?php endif; ?>

                <div class="d-flex align-items-center justify-content-center gap-2 text-muted small">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Member since <?= date('M Y', strtotime($user['created_at'])) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Edit Form ── -->
    <div class="col-12 col-md-8 col-lg-9">
        <div class="card">
            <div class="card-header dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit Profile
                </span>
            </div>
            <div class="card-body" style="padding:1.75rem">
                <form method="POST" action="<?= base_url('admin/profile/update') ?>"
                      enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="avatar" value="">

                    <div class="row g-3">

                        <div class="col-12 col-sm-6">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= esc(old('name', $user['name'])) ?>"
                                   placeholder="Full name" required>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= esc(old('email', $user['email'])) ?>"
                                   placeholder="email@example.com" required>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                   value="<?= esc(old('phone', $user['phone'] ?? '')) ?>"
                                   placeholder="Enter tel">
                        </div>

                        <div class="col-12 col-sm-6">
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

                        <div class="col-12">
                            <label class="form-label">Address / Location</label>
                            <textarea name="address" class="form-control" rows="2"
                                      placeholder="Street, City, Country..."><?= esc(old('address', $user['address'] ?? '')) ?></textarea>
                        </div>

                        <!-- Password divider -->
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 my-1">
                                <hr style="flex:1;border-color:var(--border);margin:0">
                                <span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--text-muted);white-space:nowrap">Change Password</span>
                                <hr style="flex:1;border-color:var(--border);margin:0">
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label">
                                New Password
                                <span class="text-muted" style="font-size:.72rem;text-transform:none;letter-spacing:0;font-weight:400">(leave blank to keep)</span>
                            </label>
                            <div class="input-group">
                                <input type="password" name="password" id="newPassword"
                                       class="form-control" placeholder="Min. 6 characters">
                                <button type="button" class="input-group-text" id="togglePwd" style="cursor:pointer">
                                    <svg id="eyeIcon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" id="confirmPassword" class="form-control"
                                   placeholder="Repeat new password">
                            <div id="pwdMismatch" class="form-text text-danger" style="display:none;font-size:.75rem">
                                Passwords do not match.
                            </div>
                        </div>

                        <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                            <button type="submit" class="btn btn-primary px-4" id="saveBtn">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                Save Changes
                            </button>
                            <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-secondary px-4">Cancel</a>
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
document.getElementById('avatarInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('avatarImg').src = e.target.result;
        document.getElementById('saveAvatarWrap').style.display = 'block';
    };
    reader.readAsDataURL(file);
});

const eyeOpen   = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
const eyeClosed = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>';
document.getElementById('togglePwd').addEventListener('click', function () {
    const input = document.getElementById('newPassword');
    const icon  = document.getElementById('eyeIcon');
    const isText = input.type === 'text';
    input.type     = isText ? 'password' : 'text';
    icon.innerHTML = isText ? eyeOpen : eyeClosed;
});

function checkPasswords() {
    const pwd     = document.getElementById('newPassword').value;
    const confirm = document.getElementById('confirmPassword').value;
    const msg     = document.getElementById('pwdMismatch');
    const btn     = document.getElementById('saveBtn');
    const mismatch = confirm && pwd !== confirm;
    msg.style.display = mismatch ? 'block' : 'none';
    btn.disabled      = mismatch;
}
document.getElementById('newPassword').addEventListener('input', checkPasswords);
document.getElementById('confirmPassword').addEventListener('input', checkPasswords);
</script>
<?= $this->endSection() ?>
