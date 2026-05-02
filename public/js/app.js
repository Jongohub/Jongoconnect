/* JongoHub – Global JS */

// ---- Sidebar Toggle ----
document.addEventListener('DOMContentLoaded', function () {
    const toggle  = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const main    = document.getElementById('mainContent');

    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('open');
            } else {
                sidebar.classList.toggle('collapsed');
                main && main.classList.toggle('expanded');
            }
        });
    }

    // Auto-dismiss alerts after 5s
    document.querySelectorAll('.alert').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity .4s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 400);
        }, 5000);
    });
});

// ---- CSRF helpers for AJAX ----
function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

function getCsrfName() {
    return document.querySelector('meta[name="csrf-name"]')?.getAttribute('content') ?? 'csrf_token';
}

// Build a URLSearchParams object pre-loaded with the CSRF pair
function csrfParams(extra) {
    const p = new URLSearchParams();
    p.set(getCsrfName(), getCsrfToken());
    if (extra) Object.entries(extra).forEach(([k, v]) => p.set(k, v));
    return p;
}

// ---- Notification polling (every 15s) ----
function pollNotifications(url) {
    function fetchCount() {
        // Don't poll while a modal is open — avoids focus trap interference
        if (document.querySelector('.modal.show')) return;
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => {
                if (!r.ok) throw new Error('not ok');
                return r.json();
            })
            .then(data => {
                const badge = document.querySelector('.notif-count');
                if (badge) {
                    if (data.count > 0) {
                        badge.textContent = data.count > 99 ? '99+' : data.count;
                        badge.classList.remove('d-none');
                        badge.style.display = 'flex';
                    } else {
                        badge.classList.add('d-none');
                        badge.style.display = 'none';
                    }
                }
            })
            .catch(() => {});
    }
    fetchCount();
    setInterval(fetchCount, 15000);
}

// ---- Generic AJAX POST helper ----
function ajaxPost(url, data, onSuccess, onError) {
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: new URLSearchParams(data).toString(),
    })
    .then(r => r.json())
    .then(onSuccess)
    .catch(onError || (() => {}));
}
