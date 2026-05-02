<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="d-flex align-items-center gap-3">
        <a href="<?= base_url('user/contacts') ?>" class="btn btn-outline-secondary py-1 px-2">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
        <div class="page-header-left">
            <h4>Contact Details</h4>
            <p>Viewing full profile</p>
        </div>
    </div>
</div>

<div class="row g-3 justify-content-center">

    <!-- Profile Card -->
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body py-4 px-3">
                <div class="mx-auto mb-3" style="display:inline-block">
                    <?= renderAvatar($contact['avatar'] ?? null, $contact['name'], 80, '22px') ?>
                </div>
                <h5 class="fw-800 mb-1" style="font-weight:800;color:var(--navy)">
                    <?= esc($contact['name']) ?>
                </h5>
                <?php if ($contact['department']): ?>
                    <span class="badge badge-dept px-3 py-2 d-inline-block mb-3">
                        <?= esc($contact['department']) ?>
                    </span>
                <?php endif; ?>

                <div class="d-flex flex-column gap-2 mt-2">
                    <?php if ($contact['email']): ?>
                    <a href="mailto:<?= esc($contact['email']) ?>" class="btn btn-outline-primary btn-sm">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <?= esc($contact['email']) ?>
                    </a>
                    <?php endif; ?>
                    <?php if ($contact['phone']): ?>
                    <a href="tel:<?= esc($contact['phone']) ?>" class="btn btn-outline-secondary btn-sm">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.96a16 16 0 0 0 6.13 6.13l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <?= esc($contact['phone']) ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Details Card -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Contact Information
                </span>
            </div>
            <div class="card-body" style="padding:1.5rem">
                <div class="row g-4">
                    <?php
                    $fields = [
                        ['label'=>'Email',      'value'=>$contact['email']      ?? null, 'link'=>'mailto:'],
                        ['label'=>'Phone',      'value'=>$contact['phone']      ?? null, 'link'=>'tel:'],
                        ['label'=>'Department', 'value'=>$contact['department'] ?? null, 'link'=>null],
                        ['label'=>'Role',       'value'=>ucfirst($contact['role'] ?? ''), 'link'=>null],
                    ];
                    foreach ($fields as $f):
                    ?>
                    <div class="col-sm-6">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:.35rem">
                            <?= $f['label'] ?>
                        </div>
                        <?php if ($f['value']): ?>
                            <?php if ($f['link']): ?>
                                <a href="<?= $f['link'].esc($f['value']) ?>"
                                   class="fw-600 text-decoration-none" style="font-weight:600;color:var(--blue)">
                                    <?= esc($f['value']) ?>
                                </a>
                            <?php else: ?>
                                <span class="fw-600" style="font-weight:600;color:var(--navy)"><?= esc($f['value']) ?></span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>

                    <?php if (!empty($contact['address'])): ?>
                    <div class="col-12">
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:.35rem">Address</div>
                        <span class="fw-600" style="font-weight:600;color:var(--navy)"><?= esc($contact['address']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
