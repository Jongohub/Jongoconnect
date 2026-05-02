<?php
$role    = session()->get('role');
$isAdmin = $role === 'admin';
$base    = $isAdmin ? 'admin' : 'user';
$current = current_url();

// Custom SVG icons — clean 24px stroke-based
$icons = [
    'dashboard' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>',
    'contacts'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    'users'     => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>',
    'messages'  => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
    'notifs'    => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>',
    'audit'     => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>',
    'chat'      => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
    'updates'   => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
    'profile'   => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
    'departments' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
    'logout'    => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>',
];

$navItems = [
    ['url' => base_url($base.'/dashboard'), 'label' => 'Dashboard',    'icon' => $icons['dashboard'], 'match' => 'dashboard'],
    ['url' => base_url($base.'/contacts'),  'label' => 'Contacts',     'icon' => $icons['contacts'],  'match' => 'contacts'],
];

if ($isAdmin) {
    $navItems[] = ['url' => base_url('admin/departments'),   'label' => 'Departments',   'icon' => $icons['departments'], 'match' => 'departments'];
    $navItems[] = ['url' => base_url('admin/messages'),      'label' => 'Messages',      'icon' => $icons['messages'],    'match' => 'messages'];
    $navItems[] = ['url' => base_url('admin/notifications'), 'label' => 'Notifications', 'icon' => $icons['notifs'],      'match' => 'notifications'];
    $navItems[] = ['url' => base_url('admin/audit-logs'),    'label' => 'Audit Logs',    'icon' => $icons['audit'],       'match' => 'audit'];
} else {
    $navItems[] = ['url' => base_url('user/notifications'),  'label' => 'Notifications', 'icon' => $icons['notifs'],   'match' => 'notifications'];
    $navItems[] = ['url' => base_url('user/messages'),       'label' => 'Updates',       'icon' => $icons['updates'],  'match' => 'messages'];
}

$navItems[] = ['url' => base_url($base.'/chat'), 'label' => 'Chat', 'icon' => $icons['chat'], 'match' => 'chat'];
?>

<nav id="sidebar" class="sidebar">

    <!-- Brand / Logo -->
    <a href="<?= base_url($base.'/dashboard') ?>" class="sidebar-brand">
        <div class="sidebar-brand-icon" style="background:transparent;padding:2px">
            <img src="<?= base_url('assets/img/logo.png') ?>" alt="JongoHub" style="width:34px;height:34px;object-fit:contain">
        </div>
        <span class="sidebar-brand-name">Jongo<span>Hub</span></span>
    </a>

    <!-- Section label -->
    <div class="sidebar-label">Navigation</div>

    <!-- Nav links -->
    <ul class="sidebar-nav">
        <?php foreach ($navItems as $item): ?>
        <li>
            <a href="<?= $item['url'] ?>"
               class="nav-link <?= str_contains($current, $item['match']) ? 'active' : '' ?>">
                <span class="nav-icon"><?= $item['icon'] ?></span>
                <?= $item['label'] ?>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>

    <!-- Footer -->
    <div class="sidebar-footer">
        <?php if (!$isAdmin): ?>
        <a href="<?= base_url('user/profile') ?>" class="nav-link mb-1" style="color:var(--sidebar-text)">
            <span class="nav-icon" style="background:rgba(255,255,255,.06)"><?= $icons['profile'] ?></span>
            My Profile
        </a>
        <?php else: ?>
        <a href="<?= base_url('admin/profile') ?>" class="nav-link mb-1" style="color:var(--sidebar-text)">
            <span class="nav-icon" style="background:rgba(255,255,255,.06)"><?= $icons['profile'] ?></span>
            My Profile
        </a>
        <?php endif; ?>
        <a href="<?= base_url('logout') ?>" class="nav-link">
            <span class="nav-icon" style="background:rgba(248,113,113,.12);color:#f87171"><?= $icons['logout'] ?></span>
            Sign Out
        </a>
    </div>

</nav>
