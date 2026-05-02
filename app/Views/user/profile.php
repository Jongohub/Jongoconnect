<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h4>My Profile</h4>
        <p>Update your profile picture, phone number and address</p>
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

<div class="row g-3 justify-content-center">

    <!-- Avatar Card -->
    <div class="col-lg-3">
        <div class="card text-center">
            <div class="card-body py-4 px-3">

                <!-- Profile picture upload -->
                <form method="POST" action="<?= base_url('user/profile/update') ?>"
                      enctype="multipart/form-data" id="avatarForm">
                    <?= csrf_field() ?>

                    <div class="position-relative d-inline-block mb-3">
                        <?php
                            $avatarFile = $user['avatar'] ?? null;
                            $hasAvatar  = !empty($avatarFile) && file_exists(FCPATH.'uploads/avatars/'.$avatarFile);
                        ?>
                        <!-- Current avatar display -->
                        <div id="avatarDisplay"
                             style="width:80px;height:80px;border-radius:22px;overflow:hidden;
                                    border:3px solid var(--border);box-shadow:0 4px 14px rgba(10,37,64,.12)">
                            <?php if ($hasAvatar): ?>
                                <img src="<?= base_url('uploads/avatars/'.$avatarFile) ?>"
                                     id="avatarPreview"
                                     style="width:100%;height:100%;object-fit:cover;display:block">
                            <?php else: ?>
                                <div id="avatarPreview" style="width:100%;height:100%">
                                    <svg viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg" width="80" height="80">
                                        <rect width="80" height="80" rx="22" fill="#e2e8f0"/>
                                        <circle cx="40" cy="30" r="14" fill="#94a3b8"/>
                                        <ellipse cx="40" cy="68" rx="24" ry="16" fill="#94a3b8"/>
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Camera overlay button -->
                        <label for="avatarInput" title="Change photo"
                               style="position:absolute;bottom:-6px;right:-6px;
                                      width:28px;height:28px;border-radius:50%;
                                      background:var(--blue);border:2px solid #fff;
                                      display:flex;align-items:center;justify-content:center;
                                      cursor:pointer;box-shadow:0 2px 8px rgba(37,99,235,.35)">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                <circle cx="12" cy="13" r="4"/>
                            </svg>
                        </label>
                        <input type="file" id="avatarInput" name="avatar"
                               accept="image/png,image/jpeg,image/webp"
                               class="d-none">
                    </div>

                    <!-- Save avatar button (hidden until file chosen) -->
                    <div id="saveAvatarWrap" style="display:none;margin-bottom:.75rem">
                        <button type="submit" class="btn btn-primary btn-sm px-3">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            Save Photo
                        </button>
                    </div>
                </form>

                <h6 class="fw-800 mb-1" style="font-weight:800;color:var(--navy)"><?= esc($user['name']) ?></h6>
                <p class="text-muted small mb-2"><?= esc($user['email']) ?></p>
                <span class="badge badge-role-user mb-2"><?= ucfirst($user['role']) ?></span>
                <?php if ($user['department']): ?>
                    <div class="mt-1">
                        <span class="badge badge-dept"><?= esc($user['department']) ?></span>
                    </div>
                <?php endif; ?>
                <div class="mt-3 text-muted small">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Member since <?= date('M Y', strtotime($user['created_at'])) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Info + Edit -->
    <div class="col-lg-7">

        <!-- Read-only info card -->
        <div class="card mb-3">
            <div class="card-header dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Account Information
                    <span class="badge ms-1" style="background:var(--bg);color:var(--text-muted);font-size:.65rem;font-weight:600">Read only</span>
                </span>
            </div>
            <div class="card-body" style="padding:1.5rem">
                <div class="row g-3">

                    <!-- Name -->
                    <div class="col-md-6">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:.35rem">Full Name</div>
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:var(--bg);border:1.5px solid var(--border)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span style="font-size:.9rem;font-weight:600;color:var(--navy)"><?= esc($user['name']) ?></span>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:.35rem">Email Address</div>
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:var(--bg);border:1.5px solid var(--border)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <span style="font-size:.9rem;font-weight:600;color:var(--navy)"><?= esc($user['email']) ?></span>
                        </div>
                    </div>

                    <!-- Department -->
                    <div class="col-md-6">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:.35rem">Department</div>
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:var(--bg);border:1.5px solid var(--border)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            <span style="font-size:.9rem;font-weight:600;color:var(--navy)"><?= esc($user['department'] ?? '—') ?></span>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="col-md-6">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:.35rem">Password</div>
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:var(--bg);border:1.5px solid var(--border)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <div>
                                <div style="font-size:.8rem;font-weight:600;color:var(--navy)">Set &amp; secured</div>
                                <div style="font-size:.72rem;color:var(--text-muted)">Contact your admin to reset it</div>
                            </div>
                        </div>
                    </div>

                    <!-- Phone (read-only display) -->
                    <div class="col-md-6">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:.35rem">Phone</div>
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:var(--bg);border:1.5px solid var(--border)">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.96a16 16 0 0 0 6.13 6.13l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            <span style="font-size:.9rem;font-weight:600;color:var(--navy)"><?= esc($user['phone'] ?? '—') ?></span>
                        </div>
                    </div>

                    <!-- Address (read-only display) -->
                    <div class="col-md-6">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:.35rem">Address / Location</div>
                        <div class="d-flex align-items-start gap-2 p-2 rounded-3" style="background:var(--bg);border:1.5px solid var(--border);min-height:42px">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-top:2px;flex-shrink:0"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span style="font-size:.9rem;font-weight:600;color:var(--navy);line-height:1.5"><?= nl2br(esc($user['address'] ?? '—')) ?></span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Editable fields card -->
        <div class="card">
            <div class="card-header dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit Contact Details
                </span>
            </div>
            <div class="card-body" style="padding:1.75rem">
                <form method="POST" action="<?= base_url('user/profile/update') ?>">
                    <?= csrf_field() ?>

                    <div class="row g-3">

                        <!-- Phone -->
                        <div class="col-12">
                            <label class="form-label">Phone Number</label>
                            <div class="position-relative">
                                <svg style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);pointer-events:none"
                                     width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.96a16 16 0 0 0 6.13 6.13l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                                <input type="text" name="phone" class="form-control ps-5"
                                       value="<?= esc(old('phone', $user['phone'] ?? '')) ?>"
                                       placeholder="Enter contact number">
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="col-12">
                            <label class="form-label">Address / Location</label>
                            <div class="position-relative">
                                <svg style="position:absolute;left:.85rem;top:.75rem;pointer-events:none"
                                     width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <textarea name="address" class="form-control ps-5" rows="3"
                                          placeholder="Street, City, Country…"><?= esc(old('address', $user['address'] ?? '')) ?></textarea>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-2 pt-1">
                            <button type="submit" class="btn btn-primary px-4">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                Save Changes
                            </button>
                            <a href="<?= base_url('user/dashboard') ?>" class="btn btn-outline-secondary px-4">Cancel</a>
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
// Avatar preview before upload
document.getElementById('avatarInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (e) {
        const display = document.getElementById('avatarDisplay');
        display.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;display:block">';
        document.getElementById('saveAvatarWrap').style.display = 'block';
    };
    reader.readAsDataURL(file);
});
</script>
<?= $this->endSection() ?>
