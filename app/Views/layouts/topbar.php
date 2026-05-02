<?php
$role      = session()->get('role');
$isAdmin   = $role === 'admin';
$base      = $isAdmin ? 'admin' : 'user';
$name      = session()->get('name') ?? 'User';
$avatar    = session()->get('avatar') ?? null;
$hasAvatar = !empty($avatar) && file_exists(FCPATH . 'uploads/avatars/' . $avatar);
$avatarUrl = $hasAvatar ? base_url('uploads/avatars/'.$avatar) : null;

// Default avatar SVG inline — used when no photo uploaded
$defaultSvg = '<svg viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
    <rect width="40" height="40" rx="10" fill="#e2e8f0"/>
    <circle cx="20" cy="15" r="7" fill="#94a3b8"/>
    <ellipse cx="20" cy="34" rx="12" ry="9" fill="#94a3b8"/>
</svg>';
?>
<header class="topbar">

    <div class="d-flex align-items-center gap-2">
        <!-- Hamburger toggle -->
        <button class="sidebar-toggle" id="sidebarToggle" title="Toggle sidebar">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <line x1="3" y1="6"  x2="21" y2="6"/>
                <line x1="3" y1="12" x2="21" y2="12"/>
                <line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>
        <div class="vr opacity-25 mx-1" style="height:22px"></div>
        <span class="topbar-title d-none d-md-block">
            <?= $isAdmin ? 'Admin Panel' : 'My Workspace' ?>
        </span>
    </div>

    <div class="d-flex align-items-center gap-2">

        <!-- Notification bell -->
        <a href="<?= base_url($base.'/notifications') ?>" class="topbar-bell" title="Notifications">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <span class="notif-count d-none">0</span>
        </a>

        <!-- User dropdown -->
        <div class="dropdown">
            <button class="btn btn-sm d-flex align-items-center gap-2 px-2 py-1"
                    style="border:1.5px solid var(--border);border-radius:10px;background:var(--surface)"
                    data-bs-toggle="dropdown" aria-expanded="false">
                <div style="width:30px;height:30px;border-radius:8px;overflow:hidden;flex-shrink:0">
                    <?php if ($avatarUrl): ?>
                        <img src="<?= $avatarUrl ?>" style="width:100%;height:100%;object-fit:cover" alt="">
                    <?php else: ?>
                        <?= $defaultSvg ?>
                    <?php endif; ?>
                </div>
                <span class="d-none d-md-inline" style="font-size:.85rem;color:var(--navy);font-weight:600">
                    <?= esc($name) ?>
                </span>
                <svg class="d-none d-md-inline" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"/>
                </svg>
            </button>
            <ul class="dropdown-menu dropdown-menu-end mt-1">
                <li>
                    <div class="px-3 py-2 border-bottom mb-1 d-flex align-items-center gap-2">
                        <div style="width:36px;height:36px;border-radius:10px;overflow:hidden;flex-shrink:0">
                            <?php if ($avatarUrl): ?>
                                <img src="<?= $avatarUrl ?>" style="width:100%;height:100%;object-fit:cover" alt="">
                            <?php else: ?>
                                <?= $defaultSvg ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div style="font-size:.85rem;color:var(--navy);font-weight:700"><?= esc($name) ?></div>
                            <div style="font-size:.75rem;color:var(--text-muted)"><?= ucfirst($role) ?></div>
                        </div>
                    </div>
                </li>
                <?php if (!$isAdmin): ?>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="<?= base_url('user/profile') ?>">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                        My Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <?php else: ?>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="<?= base_url('admin/profile') ?>">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                        My Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <?php endif; ?>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2" href="<?= base_url('logout') ?>" style="color:var(--danger)">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="var(--danger)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        Sign Out
                    </a>
                </li>
            </ul>
        </div>

    </div>
</header>
