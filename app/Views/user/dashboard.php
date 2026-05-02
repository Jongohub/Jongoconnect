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
            <p class="mb-0">Here's your workspace overview</p>
        </div>
    </div>
    <span class="badge badge-blue px-3 py-2 d-flex align-items-center gap-1" style="font-size:.78rem">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        User
    </span>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-sm-3 page-enter page-enter-delay-1">
        <div class="stat-card" style="background:linear-gradient(135deg,#0A2540,#1e3a5f)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $total_contacts ?></div>
                    <div class="stat-label">Contacts</div>
                </div>
                <div class="stat-icon"><i class="bi bi-person-lines-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-3 page-enter page-enter-delay-2">
        <div class="stat-card" style="background:linear-gradient(135deg,#d97706,#F59E0B)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $unread_messages ?></div>
                    <div class="stat-label">Unread Messages</div>
                </div>
                <div class="stat-icon"><i class="bi bi-envelope-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-sm-3 page-enter page-enter-delay-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#2563EB,#3b82f6)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $unread_notifs ?></div>
                    <div class="stat-label">Notifications</div>
                </div>
                <div class="stat-icon"><i class="bi bi-bell-fill"></i></div>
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
    <div class="col-lg-6 page-enter page-enter-delay-2">
        <div class="card">
            <div class="card-header dark d-flex align-items-center gap-2">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Recent Contacts
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Department</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_contacts)): ?>
                                <tr><td colspan="3"><div class="empty-state"><i class="bi bi-inbox"></i><p>No contacts yet.</p></div></td></tr>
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
                                    <td class="text-center">
                                        <a href="<?= base_url('user/contacts/view/'.$c['id']) ?>"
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

    <!-- Recent Messages -->
    <div class="col-lg-6 page-enter page-enter-delay-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center dark">
                <span class="d-flex align-items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    Recent Updates
                </span>
                <a href="<?= base_url('user/messages') ?>" class="btn btn-sm btn-gold py-1 px-3">View All</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php if (empty($recent_messages)): ?>
                        <li class="list-group-item"><div class="empty-state"><i class="bi bi-envelope-open"></i><p>No messages yet.</p></div></li>
                    <?php else: ?>
                        <?php foreach (array_slice($recent_messages, 0, 5) as $msg): ?>
                        <li class="list-group-item px-4 py-3 <?= !$msg['is_read'] ? 'unread' : '' ?>"
                            style="<?= !$msg['is_read'] ? 'background:#fffdf5' : '' ?>">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <?php if (!$msg['is_read']): ?>
                                            <span class="badge badge-gold">New</span>
                                        <?php endif; ?>
                                        <span class="fw-600 small" style="font-weight:600"><?= esc($msg['subject']) ?></span>
                                    </div>
                                    <div class="text-muted" style="font-size:.78rem">
                                        <i class="bi bi-person me-1"></i><?= esc($msg['sender_name'] ?? 'Admin') ?>
                                    </div>
                                </div>
                                <small class="text-muted text-nowrap" style="font-size:.72rem">
                                    <?= date('M d', strtotime($msg['created_at'])) ?>
                                </small>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>pollNotifications('<?= base_url('user/notifications/poll') ?>');</script>
<?= $this->endSection() ?>
