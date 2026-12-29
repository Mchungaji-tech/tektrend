<?php
$pageTitle = 'Virtual Company Operations Console';
$currentWorkStatus = $user['work_status'] ?? 'working';

// Flatten pipeline deals once for the dashboard stream
$allFlattenedDeals = [];
foreach (($stages ?? []) as $sk => $sData) {
    foreach (($sData['deals'] ?? []) as $d) {
        $d['stage_key'] = $sk;
        $d['stage_name'] = $sData['name'] ?? ucfirst($sk);
        $d['stage_color'] = $sData['color'] ?? '#3b82f6';
        $allFlattenedDeals[] = $d;
    }
}
$openTasksCount = $stats['tasks_in_progress'] ?? 0;
$totalTasksCount = $stats['total_tasks'] ?? 0;
?>

<style>
    .dash-hero {
        background: linear-gradient(135deg, var(--bg-card) 0%, var(--bg-card-subtle) 100%);
        border-left: 5px solid var(--primary);
        padding: 1.5rem 1.75rem;
    }
    .dash-hero-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.25rem; }
    .dash-hero-meta { display: flex; align-items: center; gap: 0.65rem; margin-bottom: 0.35rem; flex-wrap: wrap; }
    .dash-hero h2 { font-size: 1.55rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.02em; }
    .dash-hero p.lead { color: var(--text-muted); font-size: 0.88rem; margin-top: 0.2rem; }
    .dash-hero-right { display: flex; flex-direction: column; gap: 0.75rem; align-items: flex-end; }
    .dash-status-form {
        display: flex; align-items: center; gap: 0.35rem;
        background: var(--bg-card); padding: 0.3rem 0.5rem;
        border-radius: 9999px; border: 1px solid var(--border);
    }
    .dash-quick-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; justify-content: flex-end; }

    .status-pill-btn {
        border: none; background: transparent; padding: 0.25rem 0.55rem; border-radius: 9999px;
        font-size: 0.75rem; font-weight: 600; cursor: pointer;
        display: inline-flex; align-items: center; gap: 0.35rem;
        color: var(--text-muted); transition: all 0.2s ease; font-family: inherit;
    }
    .status-pill-btn:hover { background: var(--bg-card-subtle); color: var(--text-main); }
    .status-pill-btn.active { font-weight: 700; }
    .status-pill-btn.active.working { background: rgba(16, 185, 129, 0.15); color: var(--success); }
    .status-pill-btn.active.meeting { background: rgba(139, 92, 246, 0.15); color: #8b5cf6; }
    .status-pill-btn.active.break { background: rgba(245, 158, 11, 0.15); color: var(--accent); }
    .status-pill-btn.active.away { background: rgba(148, 163, 184, 0.15); color: var(--text-light); }
    .status-pill-btn .dot { width: 7px; height: 7px; border-radius: 50%; }

    .dash-kpi .stat-card { padding: 1.25rem 1.35rem; }
    .dash-kpi .stat-card .value { font-size: 1.65rem; }
    .dash-kpi .stat-icon { width: 40px; height: 40px; font-size: 1.05rem; margin-bottom: 0.75rem; }

    .dash-grid { display: grid; gap: 1.5rem; margin-bottom: 1.5rem; align-items: start; }
    .dash-grid--two { grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); }
    .dash-grid--even { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .dash-grid > .card { margin-bottom: 0; height: 100%; }
    .dash-card-tall { display: flex; flex-direction: column; height: 560px; }
    .dash-card-tall .card-header { padding-bottom: 0.75rem; }

    .dash-scroll { flex: 1; overflow-y: auto; display: flex; flex-direction: column; gap: 0.65rem; }
    .dash-list { display: flex; flex-direction: column; gap: 0.6rem; }

    .dash-tile {
        background: var(--bg-card-subtle); border: 1px solid var(--border);
        border-radius: var(--radius-sm); padding: 0.8rem 0.9rem;
    }
    .dash-tile-row { display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; }
    .dash-tile-title { font-weight: 700; color: var(--text-main); font-size: 0.86rem; }
    .dash-tile-sub { font-size: 0.74rem; color: var(--text-muted); display: flex; gap: 0.45rem; align-items: center; flex-wrap: wrap; margin-top: 0.15rem; }
    .dash-empty { color: var(--text-muted); font-size: 0.84rem; text-align: center; padding: 1.5rem 0.5rem; margin: auto; }

    .dash-room-tabs {
        display: flex; gap: 0.4rem; padding: 0.4rem 0.5rem;
        background: var(--bg-card-subtle); border-radius: var(--radius-sm);
        border: 1px solid var(--border); margin-bottom: 0.75rem; overflow-x: auto;
    }
    .dash-room-tab {
        font-size: 0.74rem; font-weight: 600; padding: 0.28rem 0.65rem;
        border-radius: 9999px; text-decoration: none; white-space: nowrap;
        background: var(--bg-card); color: var(--text-muted); border: 1px solid var(--border);
    }
    .dash-room-tab.is-active { background: var(--primary); color: #ffffff; border-color: var(--primary); }

    .dash-chat-box {
        flex: 1; overflow-y: auto; padding: 1rem;
        background: var(--bg-card-subtle); border-radius: var(--radius-md);
        border: 1px solid var(--border); display: flex; flex-direction: column; gap: 0.85rem;
    }
    .dash-chat-name { font-weight: 700; color: var(--text-main); font-size: 0.8rem; }
    .dash-chat-time { font-size: 0.68rem; color: var(--text-light); margin-left: auto; }
    .dash-chat-avatar {
        width: 22px; height: 22px; border-radius: 50%;
        background: var(--primary-light); color: var(--primary);
        font-size: 0.65rem; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
    }
    .dash-chat-bubble {
        margin-left: 1.85rem; padding: 0.55rem 0.85rem;
        background: var(--bg-card); border-radius: var(--radius-sm);
        border: 1px solid var(--border); font-size: 0.85rem;
        color: var(--text-main); line-height: 1.4; width: fit-content; max-width: 90%;
    }
    .dash-chat-form { margin-top: 0.75rem; }
    .dash-chat-form-row { display: flex; gap: 0.5rem; }
    .dash-chat-form input { flex: 1; font-size: 0.85rem; }

    .dash-stage-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; margin-bottom: 0.75rem; }
    .dash-stage {
        background: var(--bg-card-subtle); border: 1px solid var(--border);
        border-left: 3px solid var(--primary); border-radius: var(--radius-sm); padding: 0.5rem 0.75rem;
    }
    .dash-stage-name { font-size: 0.66rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; }
    .dash-stage-total { font-size: 1.02rem; font-weight: 800; color: var(--text-main); margin-top: 0.15rem; }
    .dash-stage-count { font-size: 0.68rem; color: var(--text-light); }

    .dash-dept-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1rem; }
    .dash-dept {
        background: var(--bg-card-subtle); border: 1px solid var(--border);
        border-radius: var(--radius-md); padding: 1.1rem;
        display: flex; flex-direction: column; justify-content: space-between; gap: 0.85rem;
    }
    .dash-dept-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 0.6rem; }
    .dash-dept h4 { font-size: 0.97rem; font-weight: 800; color: var(--text-main); }
    .dash-dept p { font-size: 0.79rem; color: var(--text-muted); line-height: 1.4; margin-top: 0.3rem; }
    .dash-dept-foot {
        display: flex; align-items: center; justify-content: space-between;
        padding-top: 0.7rem; border-top: 1px solid var(--border); font-size: 0.78rem;
    }
    .dash-avatar-dot {
        width: 24px; height: 24px; border-radius: 50%; color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.65rem; font-weight: 700;
    }

    .dash-cms-list { display: flex; flex-direction: column; gap: 0.7rem; }
    .dash-cms-item {
        display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;
        padding: 0.7rem 0.9rem; border-radius: var(--radius-sm);
        background: var(--bg-card-subtle); border: 1px solid var(--border);
    }
    .dash-cms-item-left { display: flex; align-items: center; gap: 0.65rem; min-width: 0; }
    .dash-cms-item-title { font-weight: 700; font-size: 0.84rem; color: var(--text-main); }
    .dash-cms-item-sub { font-size: 0.71rem; color: var(--text-muted); }

    .dash-footer-card {
        display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;
        padding-top: 0.9rem; border-top: 1px solid var(--border); margin-top: 1rem;
    }

    @keyframes pulseDot {
        0% { transform: scale(0.95); opacity: 0.8; }
        50% { transform: scale(1.3); opacity: 1; }
        100% { transform: scale(0.95); opacity: 0.8; }
    }

    @media (max-width: 1100px) {
        .dash-grid--two, .dash-grid--even { grid-template-columns: 1fr; }
        .dash-hero-right { align-items: flex-start; }
        .dash-quick-actions { justify-content: flex-start; }
        .dash-card-tall { height: auto; min-height: 420px; }
    }
    @media (max-width: 640px) {
        .dash-stage-grid { grid-template-columns: 1fr 1fr; }
        .dash-hero h2 { font-size: 1.3rem; }
    }
</style>

<!-- 1. COMMAND RIBBON: greeting, live status, quick actions -->
<div class="card dash-hero mb-4">
    <div class="dash-hero-row">
        <div>
            <div class="dash-hero-meta">
                <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.3); font-weight: 700;">
                    <i class="fas fa-circle" style="font-size: 0.55rem; animation: pulseDot 2s infinite;"></i> Virtual HQ Online
                </span>
                <span style="font-size: 0.8rem; color: var(--text-muted);">
                    <i class="fas fa-clock" style="margin-right: 0.25rem;"></i> <?= date('H:i') ?> EAT · Eldoret HQ &amp; Remote Operations
                </span>
            </div>
            <h2>Welcome back, <?= sanitize($user['first_name'] ?? 'Executive') ?></h2>
            <p class="lead">
                Logged in as <strong><?= sanitize(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?></strong>
                (<?= sanitize($user['position'] ?? ucfirst($user['role'] ?? 'Executive')) ?>) · Tek Trend Virtual Company Operations
            </p>
        </div>

        <div class="dash-hero-right">
            <form method="POST" action="<?= eurl('/work-status') ?>" class="dash-status-form">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); margin: 0 0.4rem;">Status:</span>
                <button type="submit" name="status" value="working" class="status-pill-btn <?= $currentWorkStatus === 'working' ? 'active working' : '' ?>" title="Working">
                    <span class="dot" style="background: #10b981;"></span> Working
                </button>
                <button type="submit" name="status" value="meeting" class="status-pill-btn <?= $currentWorkStatus === 'meeting' ? 'active meeting' : '' ?>" title="In Meeting">
                    <span class="dot" style="background: #8b5cf6;"></span> Meeting
                </button>
                <button type="submit" name="status" value="break" class="status-pill-btn <?= $currentWorkStatus === 'break' ? 'active break' : '' ?>" title="On Break">
                    <span class="dot" style="background: #f59e0b;"></span> Break
                </button>
                <button type="submit" name="status" value="away" class="status-pill-btn <?= $currentWorkStatus === 'away' ? 'active away' : '' ?>" title="Away">
                    <span class="dot" style="background: #94a3b8;"></span> Away
                </button>
            </form>

            <div class="dash-quick-actions">
                <a href="<?= eurl('/content') ?>" class="btn btn-primary btn-sm"><i class="fas fa-magic"></i> CMS Studio</a>
                <a href="<?= eurl('/invoices/create') ?>" class="btn btn-outline btn-sm"><i class="fas fa-plus"></i> Invoice</a>
                <a href="<?= eurl('/leads/create') ?>" class="btn btn-outline btn-sm"><i class="fas fa-user-plus"></i> Lead</a>
                <a href="<?= eurl('/consultations') ?>" class="btn btn-video btn-sm"><i class="fas fa-video"></i> Boardroom</a>
            </div>
        </div>
    </div>
</div>

<!-- 2. KEY VITALS (KPI GRID) -->
<div class="stats-grid dash-kpi mb-4">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(79, 70, 229, 0.12); color: var(--primary);">
            <i class="fas fa-file-invoice-dollar"></i>
        </div>
        <div class="label">Total Invoiced Volume</div>
        <div class="value"><?= formatCurrency($stats['total_revenue'] ?? 48500) ?></div>
        <div class="footer-text" style="color: var(--success); font-weight: 600; display: flex; justify-content: space-between; gap: 0.5rem;">
            <span><i class="fas fa-arrow-up"></i> <?= formatCurrency($stats['revenue_this_month'] ?? 14200) ?> this month</span>
            <a href="<?= eurl('/invoices') ?>" style="color: var(--primary); text-decoration: none;">Invoices →</a>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.12); color: var(--accent);">
            <i class="fas fa-columns"></i>
        </div>
        <div class="label">Active CRM Pipeline</div>
        <div class="value"><?= formatCurrency($totalPipelineValue ?? 143000) ?></div>
        <div class="footer-text" style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem;">
            <span style="color: var(--text-muted); font-weight: 600;"><?= $stats['total_leads'] ?? 18 ?> deals in stages</span>
            <a href="<?= eurl('/leads/pipeline') ?>" style="color: var(--accent); text-decoration: none; font-weight: 700;">Kanban →</a>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.12); color: var(--success);">
            <i class="fas fa-laptop-code"></i>
        </div>
        <div class="label">Turnkey Demos &amp; Domains</div>
        <div class="value"><?= $portfolioDemosCount ?? 11 ?> Active</div>
        <div class="footer-text" style="display: flex; justify-content: space-between; gap: 0.5rem;">
            <a href="<?= eurl('/live-demos') ?>" target="_blank" style="color: var(--success); text-decoration: none; font-weight: 600;">
                <i class="fas fa-external-link-alt"></i> Public Showcase
            </a>
            <a href="<?= eurl('/demos') ?>" style="color: var(--text-muted); text-decoration: none;">Manage →</a>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(139, 92, 246, 0.12); color: #8b5cf6;">
            <i class="fas fa-users-viewfinder"></i>
        </div>
        <div class="label">Corporate Team Online</div>
        <div class="value"><?= count($onlineUsers ?? []) ?: 4 ?> / <?= $stats['total_users'] ?? 6 ?></div>
        <div class="footer-text" style="display: flex; justify-content: space-between; gap: 0.5rem;">
            <span style="color: var(--success); font-weight: 600;"><i class="fas fa-circle" style="font-size: 0.6rem;"></i> Live active</span>
            <a href="<?= eurl('/chat') ?>" style="color: #8b5cf6; text-decoration: none; font-weight: 600;">Office Chat →</a>
        </div>
    </div>
</div>

<!-- 3. OPERATIONS: CHAT + SALES PIPELINE -->
<div class="dash-grid dash-grid--two">
    <div class="card dash-card-tall">
        <div class="card-header">
            <div>
                <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                    <h3 class="card-title"><i class="fas fa-comments" style="color: var(--primary);"></i> Virtual Office Chat</h3>
                    <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: var(--success); border: 1px solid rgba(16,185,129,0.3);">
                        <i class="fas fa-hashtag"></i> <?= sanitize($activeRoom['name'] ?? 'General') ?>
                    </span>
                </div>
                <p class="card-subtitle">Real-time team communication &amp; announcements</p>
            </div>
            <a href="<?= eurl('/chat') ?>" class="btn btn-outline btn-sm">Open Chat →</a>
        </div>

        <div class="dash-room-tabs">
            <?php foreach (($chatRooms ?? []) as $r): ?>
                <a href="<?= eurl('/chat/room/' . $r['id']) ?>" class="dash-room-tab <?= ($activeRoom['id'] ?? 0) === $r['id'] ? 'is-active' : '' ?>">
                    # <?= sanitize($r['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div id="dashChatBox" class="dash-chat-box">
            <?php if (empty($recentChatMessages)): ?>
                <p class="dash-empty">No recent messages in this channel. Say hello to the team below.</p>
            <?php else: ?>
                <?php foreach ($recentChatMessages as $m): ?>
                    <div>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <div class="dash-chat-avatar"><?= strtoupper(substr($m['first_name'] ?? 'U', 0, 1)) ?></div>
                            <span class="dash-chat-name"><?= sanitize(($m['first_name'] ?? 'User') . ' ' . ($m['last_name'] ?? '')) ?></span>
                            <span class="dash-chat-time"><?= timeAgo($m['created_at'] ?? 'now') ?></span>
                        </div>
                        <div class="dash-chat-bubble"><?= nl2br(sanitize($m['message'])) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <form method="POST" action="<?= eurl('/chat/room/' . ($activeRoom['id'] ?? 1) . '/send') ?>" class="dash-chat-form">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <div class="dash-chat-form-row">
                <input type="text" name="message" class="form-control" placeholder="Quick message to #<?= sanitize($activeRoom['name'] ?? 'General') ?>..." required>
                <button type="submit" class="btn btn-primary" style="padding: 0.55rem 0.95rem;" title="Send"><i class="fas fa-paper-plane"></i></button>
            </div>
        </form>
    </div>

    <div class="card dash-card-tall">
        <div class="card-header">
            <div>
                <h3 class="card-title"><i class="fas fa-chart-line" style="color: var(--accent);"></i> Sales Deal Pipeline</h3>
                <p class="card-subtitle">Active deals &amp; retainer negotiations</p>
            </div>
            <div style="display: flex; gap: 0.4rem;">
                <a href="<?= eurl('/leads/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Deal</a>
                <a href="<?= eurl('/leads/pipeline') ?>" class="btn btn-outline btn-sm">Kanban →</a>
            </div>
        </div>

        <div class="dash-stage-grid">
            <?php foreach (['proposal', 'negotiation', 'closed_won'] as $shKey):
                $stObj = $stages[$shKey] ?? ['name' => ucfirst(str_replace('_', ' ', $shKey)), 'total' => 0, 'deals' => [], 'color' => '#3b82f6'];
            ?>
                <div class="dash-stage" style="border-left-color: <?= $stObj['color'] ?>;">
                    <div class="dash-stage-name"><?= sanitize($stObj['name']) ?></div>
                    <div class="dash-stage-total"><?= formatCurrency($stObj['total']) ?></div>
                    <div class="dash-stage-count"><?= count($stObj['deals']) ?> active deals</div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="dash-scroll">
            <?php if (empty($allFlattenedDeals)): ?>
                <p class="dash-empty">No active pipeline deals.</p>
            <?php else: ?>
                <?php foreach (array_slice($allFlattenedDeals, 0, 6) as $deal): ?>
                    <div class="dash-tile dash-tile-row">
                        <div>
                            <div class="dash-tile-title"><?= sanitize(($deal['first_name'] ?? '') . ' ' . ($deal['last_name'] ?? '')) ?></div>
                            <div class="dash-tile-sub">
                                <span><i class="fas fa-building"></i> <?= sanitize($deal['company'] ?? 'Client') ?></span>
                                <span>·</span>
                                <span style="color: <?= $deal['stage_color'] ?>; font-weight: 700;"><?= sanitize($deal['stage_name']) ?></span>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: 800; color: var(--primary); font-size: 0.92rem;"><?= formatCurrency($deal['value'] ?? 0) ?></div>
                            <form method="POST" action="<?= eurl('/leads/' . $deal['id'] . '/stage') ?>" style="margin-top: 0.25rem;">
                                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                <select name="stage" onchange="this.form.submit()" aria-label="Move deal stage" style="font-size: 0.7rem; padding: 0.2rem 0.4rem; border-radius: 4px; background: var(--bg-card); border: 1px solid var(--border);">
                                    <?php foreach ($stages as $stageKey => $st): ?>
                                        <option value="<?= $stageKey ?>" <?= $deal['stage_key'] === $stageKey ? 'selected' : '' ?>><?= sanitize($st['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- 4. BILLING + TASKS -->
<div class="dash-grid dash-grid--two">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title"><i class="fas fa-receipt" style="color: var(--success); margin-right: 0.4rem;"></i> Invoicing &amp; Client Billing</h3>
                <p class="card-subtitle">Recent invoices and settlement status</p>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <a href="<?= eurl('/invoices/create') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Create</a>
                <a href="<?= eurl('/invoices') ?>" class="btn btn-outline btn-sm">All →</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Client</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Due</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentInvoices)): ?>
                        <tr><td colspan="6" class="dash-empty">No recent invoices recorded.</td></tr>
                    <?php else: ?>
                        <?php foreach ($recentInvoices as $inv): ?>
                            <tr>
                                <td><strong style="font-family: monospace; color: var(--primary); font-size: 0.84rem;"><?= sanitize($inv['invoice_number']) ?></strong></td>
                                <td>
                                    <div style="font-weight: 700; font-size: 0.84rem;"><?= sanitize(($inv['first_name'] ?? '') . ' ' . ($inv['last_name'] ?? '')) ?></div>
                                    <div style="font-size: 0.72rem; color: var(--text-muted);"><?= sanitize($inv['company'] ?? '-') ?></div>
                                </td>
                                <td><strong><?= formatCurrency($inv['total']) ?></strong></td>
                                <td><span class="badge <?= sanitize($inv['status']) ?>"><?= ucfirst($inv['status']) ?></span></td>
                                <td style="color: var(--text-muted); font-size: 0.8rem;"><?= formatDate($inv['due_date']) ?></td>
                                <td style="text-align: right; white-space: nowrap;">
                                    <a href="<?= eurl('/invoices/' . $inv['id']) ?>" class="btn btn-outline btn-sm" style="padding: 0.25rem 0.55rem;" title="View Invoice"><i class="fas fa-eye"></i></a>
                                    <a href="<?= eurl('/invoices/' . $inv['id'] . '/pdf') ?>" target="_blank" class="btn btn-outline btn-sm" style="padding: 0.25rem 0.55rem;" title="Download PDF"><i class="fas fa-file-pdf" style="color: var(--danger);"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title"><i class="fas fa-tasks" style="color: #8b5cf6; margin-right: 0.4rem;"></i> Tasks Due Soon</h3>
                <p class="card-subtitle"><?= (int)$openTasksCount ?> in progress · <?= (int)$totalTasksCount ?> total tasks</p>
            </div>
            <a href="<?= eurl('/tasks') ?>" class="btn btn-outline btn-sm">All Tasks →</a>
        </div>

        <div class="dash-list">
            <?php if (empty($tasksDueSoon)): ?>
                <p class="dash-empty">No open tasks due. Everything is clear.</p>
            <?php else: ?>
                <?php foreach ($tasksDueSoon as $task): ?>
                    <div class="dash-tile dash-tile-row">
                        <div>
                            <div class="dash-tile-title"><?= sanitize($task['title'] ?? 'Untitled task') ?></div>
                            <div class="dash-tile-sub">
                                <span><i class="fas fa-user"></i> <?= sanitize(trim(($task['first_name'] ?? 'Unassigned') . ' ' . ($task['last_name'] ?? ''))) ?></span>
                                <?php if (!empty($task['due_date'])): ?>
                                    <span>·</span>
                                    <span><i class="fas fa-calendar"></i> <?= formatDate($task['due_date']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <span class="badge <?= sanitize($task['status'] ?? 'pending') ?>"><?= ucfirst(str_replace('_', ' ', $task['status'] ?? 'pending')) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- 5. DEPARTMENT WINGS -->
<div class="card mb-4">
    <div class="card-header">
        <div>
            <h3 class="card-title"><i class="fas fa-building" style="color: var(--primary); margin-right: 0.4rem;"></i> Virtual Company Corporate Wings</h3>
            <p class="card-subtitle">Active operational departments, appointed leadership, and live presence</p>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <a href="<?= eurl('/departments') ?>" class="btn btn-outline btn-sm"><i class="fas fa-sitemap"></i> Directory</a>
            <a href="<?= eurl('/employees') ?>" class="btn btn-outline btn-sm"><i class="fas fa-user-tie"></i> All Staff</a>
        </div>
    </div>

    <div class="dash-dept-grid">
        <?php if (!empty($departments)): ?>
            <?php foreach ($departments as $dept): ?>
                <div class="dash-dept" style="border-top: 4px solid <?= sanitize($dept['color'] ?? '#3b82f6') ?>;">
                    <div>
                        <div class="dash-dept-head">
                            <h4><?= sanitize($dept['name']) ?></h4>
                            <span class="badge" style="background: var(--bg-card); color: var(--text-main); border: 1px solid var(--border); font-size: 0.68rem;">
                                <i class="fas fa-users" style="color: <?= sanitize($dept['color'] ?? 'var(--primary)') ?>;"></i> <?= (int)$dept['employee_count'] ?> Staff
                            </span>
                        </div>
                        <p><?= sanitize($dept['description'] ?? 'Departmental operations and delivery.') ?></p>
                    </div>
                    <div class="dash-dept-foot">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <div class="dash-avatar-dot" style="background: <?= sanitize($dept['color'] ?? '#3b82f6') ?>;">
                                <?= strtoupper(substr($dept['head_first_name'] ?? 'H', 0, 1)) ?>
                            </div>
                            <span style="color: var(--text-main); font-weight: 600;"><?= sanitize(($dept['head_first_name'] ?? 'Lead') . ' ' . ($dept['head_last_name'] ?? '')) ?></span>
                        </div>
                        <a href="<?= eurl('/departments/' . $dept['id'] . '/edit') ?>" style="color: var(--text-muted); text-decoration: none; font-size: 0.74rem; font-weight: 600;">Configure →</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="dash-empty">No active corporate departments configured.</p>
        <?php endif; ?>
    </div>
</div>

<!-- 6. CMS HUB + RECENT ACTIVITY -->
<div class="dash-grid dash-grid--even">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title"><i class="fas fa-magic" style="color: var(--primary); margin-right: 0.4rem;"></i> Front-End Visual CMS Hub</h3>
                <p class="card-subtitle">Control public landing page copy and photos</p>
            </div>
            <a href="<?= eurl('/content') ?>" class="btn btn-primary btn-sm"><i class="fas fa-sliders-h"></i> Studio</a>
        </div>

        <div class="dash-cms-list">
            <div class="dash-cms-item">
                <div class="dash-cms-item-left">
                    <i class="fas fa-heading" style="color: var(--primary);"></i>
                    <div>
                        <div class="dash-cms-item-title">Hero Section &amp; Brand Letters</div>
                        <div class="dash-cms-item-sub"><?= sanitize(cms('hero_brand_letters', 'TEKTREND')) ?> · Main headings</div>
                    </div>
                </div>
                <a href="<?= eurl('/content?tab=hero') ?>" class="btn btn-outline btn-sm" style="font-size: 0.74rem;">Edit</a>
            </div>

            <div class="dash-cms-item">
                <div class="dash-cms-item-left">
                    <i class="fas fa-cubes" style="color: #06b6d4;"></i>
                    <div>
                        <div class="dash-cms-item-title">4 Core Capabilities &amp; Services</div>
                        <div class="dash-cms-item-sub">Titles, descriptions &amp; hover photos</div>
                    </div>
                </div>
                <a href="<?= eurl('/content?tab=services') ?>" class="btn btn-outline btn-sm" style="font-size: 0.74rem;">Edit</a>
            </div>

            <div class="dash-cms-item">
                <div class="dash-cms-item-left">
                    <i class="fas fa-camera" style="color: var(--accent);"></i>
                    <div>
                        <div class="dash-cms-item-title">Master Photos &amp; Media Gallery</div>
                        <div class="dash-cms-item-sub">Replace any front-end image</div>
                    </div>
                </div>
                <a href="<?= eurl('/content?tab=photos') ?>" class="btn btn-outline btn-sm" style="font-size: 0.74rem;">Upload</a>
            </div>

            <div class="dash-cms-item">
                <div class="dash-cms-item-left">
                    <i class="fas fa-chart-line" style="color: #10b981;"></i>
                    <div>
                        <div class="dash-cms-item-title">Trust Metrics &amp; Performance Stats</div>
                        <div class="dash-cms-item-sub"><?= sanitize(cms('metric_1_val', '99.9%')) ?> · <?= sanitize(cms('metric_2_val', '< 85ms')) ?> · <?= sanitize(cms('metric_3_val', '15+')) ?></div>
                    </div>
                </div>
                <a href="<?= eurl('/content?tab=metrics') ?>" class="btn btn-outline btn-sm" style="font-size: 0.74rem;">Edit</a>
            </div>
        </div>

        <div class="dash-footer-card">
            <span style="font-size: 0.75rem; color: var(--text-muted);"><i class="fas fa-check-circle" style="color: var(--success);"></i> Live front-end in sync</span>
            <a href="<?= eurl('/') ?>" target="_blank" class="btn btn-sm btn-outline" style="border-color: var(--primary-border); color: var(--primary);">
                <i class="fas fa-external-link-alt"></i> Preview Landing Page
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title"><i class="fas fa-history" style="color: var(--accent); margin-right: 0.4rem;"></i> Recent Activity</h3>
                <p class="card-subtitle">Latest actions across the workspace</p>
            </div>
        </div>

        <div class="dash-list">
            <?php if (empty($recentActivities)): ?>
                <p class="dash-empty">No recent activity recorded yet.</p>
            <?php else: ?>
                <?php foreach (array_slice($recentActivities, 0, 6) as $act): ?>
                    <div class="dash-tile">
                        <div class="dash-tile-row">
                            <div class="dash-tile-title"><?= sanitize(ucwords(str_replace('_', ' ', $act['action'] ?? 'activity'))) ?></div>
                            <span class="dash-tile-sub" style="margin-top: 0;"><?= timeAgo($act['created_at'] ?? 'now') ?></span>
                        </div>
                        <div class="dash-tile-sub">
                            <span><i class="fas fa-user"></i> <?= sanitize(trim(($act['first_name'] ?? 'System') . ' ' . ($act['last_name'] ?? ''))) ?></span>
                            <?php if (!empty($act['details'])): ?>
                                <span>·</span>
                                <span><?= sanitize(strlen((string)$act['details']) > 70 ? substr((string)$act['details'], 0, 70) . '...' : (string)$act['details']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Auto scroll chat box to bottom
const chatEl = document.getElementById('dashChatBox');
if (chatEl) {
    chatEl.scrollTop = chatEl.scrollHeight;
}
</script>
