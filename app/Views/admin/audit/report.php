<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($label) ?> – JongoHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy: #0A2540;
            --blue: #2563EB;
            --gold: #F59E0B;
            --border: #e2e8f0;
            --bg: #f8fafc;
            --muted: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--navy);
            background: #fff;
            font-size: 13px;
            line-height: 1.6;
        }

        /* ── Screen wrapper ── */
        .screen-wrap {
            max-width: 960px;
            margin: 2rem auto;
            padding: 0 1.5rem 3rem;
        }

        /* ── Top action bar (hidden on print) ── */
        .action-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            background: var(--navy);
            border-radius: 14px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
        }
        .action-bar-title {
            color: #fff;
            font-weight: 700;
            font-size: .95rem;
        }
        .action-bar-title span { color: var(--gold); }
        .btn-bar {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .55rem 1.1rem;
            border-radius: 9px;
            font-size: .82rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: opacity .15s;
        }
        .btn-bar:hover { opacity: .85; }
        .btn-print { background: var(--blue); color: #fff; }
        .btn-back  { background: rgba(255,255,255,.12); color: #fff; }

        /* ── Report page ── */
        .report-page {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(10,37,64,.08);
        }

        /* Header */
        .report-header {
            background: linear-gradient(135deg, var(--navy) 0%, #1e3a5f 100%);
            padding: 2.5rem 2.5rem 2rem;
            position: relative;
            overflow: hidden;
        }
        .report-header::after {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(245,158,11,.12);
        }
        .report-logo {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-bottom: 1.5rem;
        }
        .report-logo-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--blue), var(--gold));
            display: flex; align-items: center; justify-content: center;
        }
        .report-logo-icon svg { display: block; }
        .report-logo-name {
            font-size: 1.3rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.3px;
        }
        .report-logo-name span { color: var(--gold); }
        .report-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.4px;
            margin-bottom: .4rem;
            position: relative;
            z-index: 1;
        }
        .report-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            position: relative;
            z-index: 1;
        }
        .report-meta-item {
            font-size: .78rem;
            color: rgba(255,255,255,.65);
        }
        .report-meta-item strong { color: rgba(255,255,255,.9); }

        /* Stats row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 0;
            border-bottom: 1px solid var(--border);
        }
        .stat-cell {
            padding: 1.1rem .75rem;
            text-align: center;
            border-right: 1px solid var(--border);
        }
        .stat-cell:last-child { border-right: none; }
        .stat-cell-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--navy);
            line-height: 1;
            margin-bottom: .2rem;
        }
        .stat-cell-label {
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--muted);
        }
        .stat-dot {
            display: inline-block;
            width: 8px; height: 8px;
            border-radius: 50%;
            margin-right: 4px;
            vertical-align: middle;
        }

        /* Table */
        .report-table-wrap { padding: 0; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .8rem;
        }
        thead th {
            background: var(--navy);
            color: rgba(255,255,255,.8);
            font-weight: 600;
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: .7rem 1rem;
            text-align: left;
            white-space: nowrap;
        }
        tbody tr { border-bottom: 1px solid var(--border); }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:nth-child(even) { background: var(--bg); }
        tbody td { padding: .65rem 1rem; vertical-align: middle; }
        .td-muted { color: var(--muted); }

        .action-badge {
            display: inline-block;
            padding: .2em .55em;
            border-radius: 5px;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .2px;
        }
        .module-badge {
            display: inline-block;
            padding: .2em .55em;
            border-radius: 5px;
            font-size: .68rem;
            font-weight: 600;
            background: #eff6ff;
            color: #1d4ed8;
        }

        /* Footer */
        .report-footer {
            padding: 1.25rem 2.5rem;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: .72rem;
            color: var(--muted);
            background: var(--bg);
        }

        /* Empty */
        .empty-report {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--muted);
        }

        /* ── Print styles ── */
        @media print {
            body { background: #fff; font-size: 11px; }
            .action-bar { display: none !important; }
            .screen-wrap { margin: 0; padding: 0; max-width: 100%; }
            .report-page { border: none; border-radius: 0; box-shadow: none; }
            thead th { background: #0A2540 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            tbody tr:nth-child(even) { background: #f8fafc !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .report-header { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .stats-row { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            @page { margin: 1.5cm; size: A4 landscape; }
        }
    </style>
</head>
<body>

<div class="screen-wrap">

    <!-- Action bar -->
    <div class="action-bar">
        <div class="action-bar-title">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            Jongo<span>Hub</span> — <?= esc($label) ?>
        </div>
        <div style="display:flex;gap:.6rem;flex-wrap:wrap">
            <!-- Switch period -->
            <?php if ($period === 'weekly'): ?>
                <a href="<?= base_url('admin/audit-logs/download?period=monthly&format=pdf') ?>" class="btn-bar btn-back">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Monthly Report
                </a>
            <?php else: ?>
                <a href="<?= base_url('admin/audit-logs/download?period=weekly&format=pdf') ?>" class="btn-bar btn-back">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Weekly Report
                </a>
            <?php endif; ?>
            <!-- CSV download -->
            <a href="<?= base_url('admin/audit-logs/download?period='.$period.'&format=csv') ?>" class="btn-bar btn-back">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Download CSV
            </a>
            <!-- Print / Save as PDF -->
            <button onclick="window.print()" class="btn-bar btn-print">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                Save as PDF
            </button>
            <!-- Back -->
            <a href="<?= base_url('admin/audit-logs') ?>" class="btn-bar btn-back">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                Back
            </a>
        </div>
    </div>

    <!-- Report page -->
    <div class="report-page">

        <!-- Header -->
        <div class="report-header">
            <div class="report-logo">
                <div class="report-logo-icon">
                    <svg width="22" height="22" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="20" cy="9"  r="4"   fill="white"/>
                        <circle cx="9"  cy="27" r="4"   fill="white"/>
                        <circle cx="31" cy="27" r="4"   fill="white"/>
                        <circle cx="20" cy="34" r="2.8" fill="white" opacity=".7"/>
                        <line x1="20" y1="13" x2="20" y2="31" stroke="white" stroke-width="2.2" stroke-linecap="round" opacity=".65"/>
                        <line x1="18" y1="12" x2="11" y2="24" stroke="white" stroke-width="2.2" stroke-linecap="round" opacity=".65"/>
                        <line x1="22" y1="12" x2="29" y2="24" stroke="white" stroke-width="2.2" stroke-linecap="round" opacity=".65"/>
                    </svg>
                </div>
                <span class="report-logo-name">Jongo<span>Hub</span></span>
            </div>
            <div class="report-title"><?= esc($label) ?></div>
            <div class="report-meta">
                <div class="report-meta-item">
                    <strong>Period:</strong> <?= date('M d, Y', strtotime($dateFrom)) ?> – <?= date('M d, Y', strtotime($dateTo)) ?>
                </div>
                <div class="report-meta-item">
                    <strong>Total Records:</strong> <?= count($logs) ?>
                </div>
                <div class="report-meta-item">
                    <strong>Generated:</strong> <?= esc($generatedAt) ?>
                </div>
                <div class="report-meta-item">
                    <strong>By:</strong> <?= esc($adminName) ?>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <?php
        $statDefs = [
            'CREATE'     => ['#166534', '#dcfce7'],
            'UPDATE'     => ['#854d0e', '#fef9c3'],
            'DELETE'     => ['#991b1b', '#fee2e2'],
            'LOGIN'      => ['#1d4ed8', '#eff6ff'],
            'LOGOUT'     => ['#475569', '#f1f5f9'],
            'LOGIN_FAIL' => ['#9d174d', '#fdf2f8'],
        ];
        ?>
        <div class="stats-row">
            <?php foreach ($statDefs as $key => [$color, $bg]): ?>
            <div class="stat-cell">
                <div class="stat-cell-value" style="color:<?= $color ?>">
                    <?= $countByAction[$key] ?? 0 ?>
                </div>
                <div class="stat-cell-label">
                    <span class="stat-dot" style="background:<?= $color ?>"></span><?= $key ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Table -->
        <div class="report-table-wrap">
            <?php if (empty($logs)): ?>
                <div class="empty-report">
                    <p style="font-size:1rem;font-weight:600;margin-bottom:.35rem">No activity recorded</p>
                    <p style="font-size:.85rem">There are no audit log entries for this period.</p>
                </div>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Record</th>
                        <th>Description</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $i => $log):
                        [$color, $bg] = $statDefs[$log['action']] ?? ['#475569','#f1f5f9'];
                    ?>
                    <tr>
                        <td class="td-muted"><?= $i + 1 ?></td>
                        <td class="td-muted" style="white-space:nowrap">
                            <?= date('M d, Y', strtotime($log['created_at'])) ?><br>
                            <span style="font-size:.7rem"><?= date('g:i:s A', strtotime($log['created_at'])) ?></span>
                        </td>
                        <td style="font-weight:600"><?= esc($log['user_name'] ?? 'Deleted User') ?></td>
                        <td>
                            <span class="action-badge" style="background:<?= $bg ?>;color:<?= $color ?>">
                                <?= esc($log['action']) ?>
                            </span>
                        </td>
                        <td><span class="module-badge"><?= esc($log['module']) ?></span></td>
                        <td class="td-muted" style="text-align:center"><?= $log['record_id'] ?? '—' ?></td>
                        <td class="td-muted" style="max-width:220px"><?= esc($log['description'] ?? '—') ?></td>
                        <td class="td-muted" style="white-space:nowrap"><?= esc($log['ip_address'] ?? '—') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div class="report-footer">
            <span>JongoHub — Audit Report &copy; <?= date('Y') ?></span>
            <span>Generated on <?= esc($generatedAt) ?> by <?= esc($adminName) ?></span>
        </div>

    </div>
</div>

</body>
</html>
