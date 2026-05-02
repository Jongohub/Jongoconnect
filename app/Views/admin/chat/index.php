<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="page-header-left">
        <h4>Chat</h4>
        <p>Search and start a conversation</p>
    </div>
</div>

<!-- Search bar -->
<div class="filter-bar mb-4">
    <div class="position-relative">
        <svg style="position:absolute;left:.9rem;top:50%;transform:translateY(-50%);pointer-events:none"
             width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)"
             stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" id="chatSearch" class="form-control ps-5"
               placeholder="Search by name or department..."
               autocomplete="off">
    </div>
</div>

<?php if (empty($users)): ?>
    <div class="card">
        <div class="card-body">
            <div class="empty-state">
                <i class="bi bi-chat-dots"></i>
                <p>No users available to chat with.</p>
            </div>
        </div>
    </div>
<?php else: ?>

<div class="row g-3" id="chatGrid">
    <?php foreach ($users as $u):
        $conv = array_values(array_filter($conversations, fn($c) => (int)$c['id'] === (int)$u['id']))[0] ?? null;
        $avatarFile = $u['avatar'] ?? null;
        $hasAvatar  = !empty($avatarFile) && file_exists(FCPATH.'uploads/avatars/'.$avatarFile);
        $avatarSrc  = $hasAvatar ? base_url('uploads/avatars/'.$avatarFile) : base_url('assets/img/default.jpg');
    ?>
    <div class="col-sm-6 col-lg-4 col-xl-3 chat-item"
         data-name="<?= strtolower(esc($u['name'])) ?>"
         data-dept="<?= strtolower(esc($u['department'] ?? '')) ?>">
        <a href="<?= base_url('admin/chat/'.$u['id']) ?>" class="text-decoration-none">
            <div class="card chat-user-card h-100">
                <div class="card-body d-flex align-items-center gap-3 p-3">
                    <!-- Profile picture -->
                    <div style="width:48px;height:48px;border-radius:50%;overflow:hidden;flex-shrink:0;border:2px solid var(--border)">
                        <img src="<?= $avatarSrc ?>" alt="<?= esc($u['name']) ?>"
                             style="width:100%;height:100%;object-fit:cover;display:block">
                    </div>
                    <div class="overflow-hidden flex-grow-1">
                        <div class="fw-700" style="font-weight:700;color:var(--navy)"><?= esc($u['name']) ?></div>
                        <?php if (!empty($u['department'])): ?>
                            <div class="text-muted small"><?= esc($u['department']) ?></div>
                        <?php endif; ?>
                        <?php if ($conv): ?>
                            <div class="text-muted text-truncate" style="font-size:.75rem;margin-top:.1rem">
                                <?= esc($conv['last_message']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if ($conv && $conv['unread_count'] > 0): ?>
                        <span class="badge badge-blue rounded-pill"><?= $conv['unread_count'] ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<!-- No results -->
<div id="chatNoResults" class="card" style="display:none">
    <div class="card-body">
        <div class="empty-state">
            <i class="bi bi-search"></i>
            <p>No users match your search.</p>
        </div>
    </div>
</div>

<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.chat-user-card {
    transition: transform .2s var(--ease), box-shadow .2s var(--ease);
    border-left: 3px solid transparent !important;
}
.chat-user-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-lg) !important;
    border-left-color: var(--blue) !important;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const chatSearch    = document.getElementById('chatSearch');
const chatGrid      = document.getElementById('chatGrid');
const chatNoResults = document.getElementById('chatNoResults');

if (chatSearch && chatGrid) {
    chatSearch.addEventListener('input', function () {
        const term = this.value.toLowerCase().trim();
        const items = chatGrid.querySelectorAll('.chat-item');
        let visible = 0;
        items.forEach(item => {
            const name = item.dataset.name || '';
            const dept = item.dataset.dept || '';
            const show = !term || name.includes(term) || dept.includes(term);
            item.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        if (chatNoResults) chatNoResults.style.display = visible === 0 ? 'block' : 'none';
    });
}
</script>
<?= $this->endSection() ?>
