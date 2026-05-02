<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h4>Contacts</h4>
        <p id="contactCount"><?= count($contacts) ?> contact(s)</p>
    </div>
</div>

<!-- ── Filter Bar ── -->
<div class="filter-bar mb-3">
    <form method="GET" action="<?= base_url('user/contacts') ?>" id="filterForm">

        <div class="row g-2 align-items-end mb-3">

            <!-- Live name search -->
            <div class="col-md-5">
                <label class="form-label">Search by Name</label>
                <div class="position-relative">
                    <svg style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);pointer-events:none;color:var(--text-muted)"
                         width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" name="search" id="liveSearch" class="form-control ps-5"
                           placeholder="Type a name, email, phone…"
                           value="<?= esc($search ?? '') ?>"
                           autocomplete="off">
                </div>
            </div>

            <!-- Department filter -->
            <div class="col-md-3">
                <label class="form-label">Department</label>
                <select name="dept" class="form-select" id="deptFilter">
                    <option value="">All Departments</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?= esc($d['department']) ?>"
                            <?= ($dept ?? '') === $d['department'] ? 'selected' : '' ?>>
                            <?= esc($d['department']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Buttons -->
            <div class="col-auto d-flex gap-2 align-items-end">
                <button type="submit" class="btn btn-primary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                    </svg>
                    Filter
                </button>
                <?php if (!empty($search) || !empty($dept)): ?>
                <a href="<?= base_url('user/contacts') ?>" class="btn btn-outline-secondary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                    Clear
                </a>
                <?php endif; ?>
            </div>
        </div>

    </form>
</div>

<!-- ── Contacts Grid ── -->
<?php if (empty($contacts)): ?>
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:.3;margin-bottom:.75rem">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <p>No contacts found.</p>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3" id="contactsGrid">
        <?php foreach ($contacts as $c): ?>
        <?php
            $fullName   = $c['name'];
            $avatarFile = $c['avatar'] ?? null;
            $hasAvatar  = !empty($avatarFile) && file_exists(FCPATH.'uploads/avatars/'.$avatarFile);
        ?>
        <div class="col-sm-6 col-lg-4 col-xl-3 contact-item"
             data-name="<?= strtolower(esc($fullName)) ?>"
             data-dept="<?= strtolower(esc($c['department'] ?? '')) ?>">
            <div class="card h-100 contact-card">
                <div class="card-body text-center py-4 px-3">

                    <!-- Avatar -->
                    <div class="contact-avatar-wrap mx-auto mb-3">
                        <?php if ($hasAvatar): ?>
                            <img src="<?= base_url('uploads/avatars/'.$avatarFile) ?>"
                                 alt="<?= esc($fullName) ?>"
                                 class="contact-avatar-img">
                        <?php else: ?>
                            <div class="contact-avatar-default">
                                <svg viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                                    <rect width="80" height="80" rx="20" fill="#e2e8f0"/>
                                    <circle cx="40" cy="30" r="14" fill="#94a3b8"/>
                                    <ellipse cx="40" cy="68" rx="22" ry="16" fill="#94a3b8"/>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Name -->
                    <h6 class="fw-700 mb-1" style="font-weight:700;color:var(--navy);font-size:.95rem">
                        <?= esc($fullName) ?>
                    </h6>

                    <!-- Department badge -->
                    <?php if (!empty($c['department'])): ?>
                        <span class="badge badge-dept mb-2 d-inline-block">
                            <?= esc($c['department']) ?>
                        </span>
                    <?php endif; ?>

                    <!-- Contact info -->
                    <div class="d-flex flex-column gap-1 mt-2" style="font-size:.78rem;color:var(--text-muted)">
                        <?php if (!empty($c['phone'])): ?>
                        <div class="d-flex align-items-center justify-content-center gap-1">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.96a16 16 0 0 0 6.13 6.13l.95-.95a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <?= esc($c['phone']) ?>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($c['email'])): ?>
                        <div class="d-flex align-items-center justify-content-center gap-1 text-truncate px-2">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <span class="text-truncate"><?= esc($c['email']) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>

                </div>
                <div class="card-footer bg-transparent border-top text-center pb-3 pt-2">
                    <a href="<?= base_url('user/contacts/view/'.$c['id']) ?>"
                       class="btn btn-sm btn-outline-primary w-100">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        View Profile
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- No results message (shown by JS) -->
    <div id="noResults" class="card" style="display:none">
        <div class="card-body">
            <div class="empty-state">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="opacity:.3;margin-bottom:.75rem">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <p>No contacts match your search.</p>
            </div>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
/* Avatar wrapper */
.contact-avatar-wrap {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 14px rgba(10,37,64,.15);
}
.contact-avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.contact-avatar-default {
    width: 100%;
    height: 100%;
}

/* Card hover */
.contact-card {
    transition: transform .2s var(--ease), box-shadow .2s var(--ease);
    border-top: 3px solid transparent;
}
.contact-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 40px rgba(10,37,64,.12) !important;
    border-top-color: var(--blue);
}
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Live client-side name filter (instant, no page reload)
const searchInput  = document.getElementById('liveSearch');
const deptSelect   = document.getElementById('deptFilter');
const grid         = document.getElementById('contactsGrid');
const noResults    = document.getElementById('noResults');
const countEl      = document.getElementById('contactCount');

function applyLiveFilter() {
    if (!grid) return;
    const term = searchInput.value.toLowerCase().trim();
    const dept = deptSelect.value.toLowerCase().trim();
    const items = grid.querySelectorAll('.contact-item');
    let visible = 0;

    items.forEach(function (item) {
        const name     = item.dataset.name  || '';
        const itemDept = item.dataset.dept  || '';
        const matchName = !term || name.includes(term);
        const matchDept = !dept || itemDept === dept;

        if (matchName && matchDept) {
            item.style.display = '';
            visible++;
        } else {
            item.style.display = 'none';
        }
    });

    if (noResults) noResults.style.display = visible === 0 ? 'block' : 'none';
    if (countEl)   countEl.textContent = visible + ' contact(s)';
}

if (searchInput) searchInput.addEventListener('input', applyLiveFilter);
if (deptSelect)  deptSelect.addEventListener('change', applyLiveFilter);

// Run once on load to apply any server-side values
applyLiveFilter();
</script>
<?= $this->endSection() ?>
