<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In – JongoHub</title>
    <meta name="theme-color" content="#0A2540">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="JongoHub">
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/logo.png') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy:   #0A2540;
            --blue:   #2563EB;
            --blue2:  #1d4ed8;
            --gold:   #F59E0B;
            --gold2:  #d97706;
            --light:  #f8fafc;
            --muted:  #64748b;
            --border: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--navy);
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* ── Left branding panel ── */
        .login-left {
            flex: 1;
            background: linear-gradient(145deg, #0A2540 0%, #0f3460 45%, #1a1a4e 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        /* animated mesh blobs */
        .login-left::before,
        .login-left::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: .35;
            animation: blob 8s ease-in-out infinite alternate;
        }
        .login-left::before {
            width: 420px; height: 420px;
            background: radial-gradient(circle, #2563EB, transparent 70%);
            top: -80px; left: -80px;
        }
        .login-left::after {
            width: 360px; height: 360px;
            background: radial-gradient(circle, #F59E0B, transparent 70%);
            bottom: -60px; right: -60px;
            animation-delay: -4s;
        }
        @keyframes blob {
            0%   { transform: scale(1) translate(0, 0); }
            100% { transform: scale(1.15) translate(30px, -20px); }
        }

        /* floating grid dots */
        .dot-grid {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.07) 1px, transparent 1px);
            background-size: 32px 32px;
        }

        .brand-content { position: relative; z-index: 1; text-align: center; max-width: 380px; }

        .brand-icon-wrap {
            width: 110px; height: 110px;
            border-radius: 24px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,.25);
            animation: iconFloat 4s ease-in-out infinite;
            backdrop-filter: blur(8px);
        }
        @keyframes iconFloat {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-8px); }
        }
        .brand-icon-wrap i { font-size: 2.4rem; color: #fff; }

        .brand-title {
            font-size: 2.6rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.5px;
            line-height: 1.1;
            margin-bottom: .75rem;
        }
        .brand-title span { color: var(--gold); }

        .brand-sub {
            font-size: 1rem;
            color: rgba(255,255,255,.6);
            line-height: 1.6;
            margin-bottom: 2.5rem;
        }

        /* feature pills */
        .feature-list { display: flex; flex-direction: column; gap: .75rem; text-align: left; }
        .feature-item {
            display: flex; align-items: center; gap: .85rem;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 12px;
            padding: .75rem 1rem;
            backdrop-filter: blur(8px);
            animation: fadeSlideIn .6s ease both;
        }
        .feature-item:nth-child(1) { animation-delay: .1s; }
        .feature-item:nth-child(2) { animation-delay: .2s; }
        .feature-item:nth-child(3) { animation-delay: .3s; }
        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateX(-16px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        .feature-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, var(--blue), #60a5fa);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .feature-icon i { color: #fff; font-size: .95rem; }
        .feature-text { font-size: .85rem; color: rgba(255,255,255,.75); font-weight: 500; }

        /* ── Right form panel ── */
        .login-right {
            width: 480px;
            flex-shrink: 0;
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 3.5rem;
            position: relative;
        }

        .login-right::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
            background: linear-gradient(180deg, var(--blue), var(--gold));
        }

        .form-header { width: 100%; margin-bottom: 2.25rem; }
        .form-header h1 {
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -.4px;
            margin-bottom: .35rem;
        }
        .form-header p { font-size: .9rem; color: var(--muted); }

        /* form fields */
        .field-group { margin-bottom: 1.25rem; }
        .field-group label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: .5rem;
        }
        .field-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .field-icon {
            position: absolute;
            left: 1rem;
            color: var(--muted);
            font-size: 1rem;
            pointer-events: none;
            transition: color .2s;
            z-index: 2;
        }
        .field-wrap:focus-within .field-icon { color: var(--blue); }

        .field-wrap input {
            width: 100%;
            padding: .85rem 1rem .85rem 2.75rem;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: .95rem;
            font-family: 'Inter', sans-serif;
            color: var(--navy);
            background: var(--light);
            transition: border-color .2s, box-shadow .2s, background .2s;
            outline: none;
        }
        .field-wrap input:focus {
            border-color: var(--blue);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37,99,235,.1);
        }
        .field-wrap input::placeholder { color: #b0bec5; }

        .toggle-pwd {
            position: absolute;
            right: 1rem;
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            padding: 0;
            font-size: 1rem;
            transition: color .2s;
            z-index: 2;
        }
        .toggle-pwd:hover { color: var(--blue); }

        /* submit button */
        .btn-signin {
            width: 100%;
            padding: .9rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
            margin-top: .5rem;
        }
        .btn-signin::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,.15) 50%, transparent 100%);
            transform: translateX(-100%);
            transition: transform .5s ease;
        }
        .btn-signin:hover::after { transform: translateX(100%); }
        .btn-signin:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(10,37,64,.3);
        }
        .btn-signin:active { transform: translateY(0); }

        /* alerts */
        .alert {
            border-radius: 10px;
            font-size: .875rem;
            padding: .75rem 1rem;
            margin-bottom: 1.25rem;
            border: none;
        }
        .alert-danger { background: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444; }
        .alert-success { background: #f0fdf4; color: #166534; border-left: 4px solid #22c55e; }

        /* divider */
        .form-divider {
            display: flex; align-items: center; gap: 1rem;
            margin: 1.5rem 0;
            color: var(--muted);
            font-size: .8rem;
        }
        .form-divider::before, .form-divider::after {
            content: ''; flex: 1;
            height: 1px; background: var(--border);
        }

        .form-footer {
            margin-top: 2rem;
            text-align: center;
            font-size: .78rem;
            color: var(--muted);
        }

        /* responsive: stack on small screens */
        @media (max-width: 900px) {
            body { flex-direction: column; }
            .login-left { min-height: 260px; padding: 2rem; }
            .brand-title { font-size: 1.8rem; }
            .feature-list { display: none; }
            .login-right {
                width: 100%;
                padding: 2.5rem 1.75rem;
            }
            .login-right::before { width: 100%; height: 4px; top: 0; left: 0; }
        }
    </style>
</head>
<body>

<!-- ── Left Panel ── -->
<div class="login-left">
    <div class="dot-grid"></div>
    <div class="brand-content">

        <div class="brand-icon-wrap">
            <img src="<?= base_url('assets/img/logo.png') ?>" alt="JongoHub" style="width:48px;height:48px;object-fit:contain">
        </div>

        <h1 class="brand-title">Jongo<span>Hub</span></h1>
        <p class="brand-sub">
            The smarter way to manage your team's<br>
            contacts, communications &amp; collaboration.
        </p>

        <div class="feature-list">
            <div class="feature-item">
                <div class="feature-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <span class="feature-text">One place for all your team contacts</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </div>
                <span class="feature-text">Instant messaging &amp; real-time chat</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <span class="feature-text">Secure, role-based access control</span>
            </div>
        </div>

        <!-- Quote -->
        <div style="margin-top:2rem;padding:1.1rem 1.25rem;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:14px;backdrop-filter:blur(8px);text-align:left;position:relative;z-index:1">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="rgba(245,158,11,.6)" style="margin-bottom:.5rem"><path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/></svg>
            <p style="font-size:.85rem;color:rgba(255,255,255,.75);line-height:1.7;margin:0 0 .75rem">
                JongoHub keeps our entire team connected and organised. Everything we need is in one place.
            </p>
            <div style="display:flex;align-items:center;gap:.6rem">
                <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#2563EB,#F59E0B);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;color:#fff">JH</div>
                <div>
                    <div style="font-size:.78rem;font-weight:600;color:#fff">JongoHub Team</div>
                    <div style="font-size:.7rem;color:rgba(255,255,255,.45)">Internal Communications</div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ── Right Panel ── -->
<div class="login-right">

    <div class="form-header">
        <h1>Sign in to JongoHub</h1>
        <p>Enter your credentials to access your workspace</p>
    </div>

    <!-- Flash messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success w-100" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger w-100" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i><?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger w-100">
            <ul class="mb-0 ps-3">
                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Form -->
    <form action="<?= base_url('login') ?>" method="POST" novalidate style="width:100%">
        <?= csrf_field() ?>

        <div class="field-group">
            <label for="email">Email Address</label>
            <div class="field-wrap">
                <svg class="field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                    <polyline points="22,6 12,13 2,6"/>
                </svg>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="you@example.com"
                    value="<?= esc(old('email')) ?>"
                    required
                    autofocus
                >
            </div>
        </div>

        <div class="field-group">
            <label for="password">Password</label>
            <div class="field-wrap">
                <svg class="field-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                >
                <button type="button" class="toggle-pwd" id="togglePassword" tabindex="-1">
                    <svg id="eyeIcon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-signin">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right:.5rem;vertical-align:middle">
                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                <polyline points="10 17 15 12 10 7"/>
                <line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
            Sign In
        </button>

        <!-- Trust row -->
        <div style="display:flex;align-items:center;justify-content:center;gap:1.25rem;margin-top:1.25rem;flex-wrap:wrap">
            <span style="display:flex;align-items:center;gap:.35rem;font-size:.75rem;color:var(--muted)">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Secure &amp; Encrypted
            </span>
            <span style="display:flex;align-items:center;gap:.35rem;font-size:.75rem;color:var(--muted)">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Always Available
            </span>
            <span style="display:flex;align-items:center;gap:.35rem;font-size:.75rem;color:var(--muted)">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                Team-First Design
            </span>
        </div>
    </form>

    <div class="form-footer">
        &copy; <?= date('Y') ?> JongoHub &mdash; Built for modern teams.
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('<?= base_url('sw.js') ?>').catch(() => {});
    }

    // Toggle password visibility
    const eyeOpen  = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
    const eyeClosed = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`;
    document.getElementById('togglePassword').addEventListener('click', function () {
        const input  = document.getElementById('password');
        const icon   = document.getElementById('eyeIcon');
        const isText = input.type === 'text';
        input.type    = isText ? 'password' : 'text';
        icon.innerHTML = isText ? eyeOpen : eyeClosed;
    });

    // Auto-dismiss alerts after 5s
    document.querySelectorAll('.alert').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity .4s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 400);
        }, 5000);
    });
</script>
</body>
</html>
