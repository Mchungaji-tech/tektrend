<?php $pageTitle = 'Lead: ' . sanitize($lead['first_name'] . ' ' . $lead['last_name']); ?>

<div class="card mb-4">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.25rem;">
                <h2 style="font-size: 1.35rem; font-weight: 800; color: var(--text-main);">
                    <?= sanitize($lead['first_name'] . ' ' . $lead['last_name']) ?>
                </h2>
                <span class="badge <?= sanitize($lead['status']) ?>"><?= ucfirst(str_replace('_', ' ', sanitize($lead['status']))) ?></span>
                <?php if (!empty($lead['laps_stage'])): ?>
                <span class="badge" style="background: rgba(59,130,246,0.15); color: #2563eb; font-weight: 700; border: 1px solid rgba(59,130,246,0.3);">
                    LAPS: <?= strtoupper(sanitize($lead['laps_stage'])) ?>
                </span>
                <?php endif; ?>
                <?php if (!empty($lead['assessment_score'])): ?>
                <span class="badge" style="background: rgba(16,185,129,0.15); color: #10b981; font-weight: 700;">
                    Scorecard: <?= (int)$lead['assessment_score'] ?>%
                </span>
                <?php endif; ?>
            </div>
            <p style="color: var(--text-muted); font-size: 0.85rem;">Company: <strong><?= sanitize($lead['company'] ?? 'Independent Client') ?></strong> · Value: <strong style="color: var(--primary);"><?= formatCurrency($lead['value']) ?></strong></p>
        </div>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="<?= eurl('/laps/pitch/' . $lead['id']) ?>" class="btn btn-outline" style="border-color: #2563eb; color: #2563eb;">
                <i class="fas fa-bullhorn"></i> 30s Hook Pitch
            </a>
            <a href="<?= eurl('/laps/studio/' . $lead['id']) ?>" class="btn btn-primary" style="background: #f59e0b; border-color: #f59e0b; color: #000; font-weight: 700;">
                <i class="fas fa-chalkboard-teacher"></i> 10-Step Studio
            </a>
            <a href="<?= eurl('/leads/' . $lead['id'] . '/edit') ?>" class="btn btn-outline">
                <i class="fas fa-edit"></i> Edit Lead
            </a>
            <a href="<?= eurl('/leads') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> All Leads
            </a>
        </div>
    </div>
</div>

<!-- Daniel Priestley 3 Baskets & LAPS Summary -->
<?php if (!empty($lead['present_situation']) || !empty($lead['prize_outcome']) || !empty($lead['problem_criteria'])): ?>
<div class="card mb-4" style="border-left: 4px solid #f59e0b;">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h3 class="card-title" style="color: #b45309;"><i class="fas fa-shopping-basket me-2"></i> The 3 Baskets Discovery (Daniel Priestley Sales Framework)</h3>
        <?php if (!empty($lead['package_offered'])): ?>
        <span class="badge bg-warning text-dark text-uppercase"><?= sanitize($lead['package_offered']) ?> Tier Offered</span>
        <?php endif; ?>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; padding: 1rem;">
        <div style="background: var(--bg-surface, #f8fafc); padding: 1rem; border-radius: 8px; border: 1px solid var(--border);">
            <strong style="color: #2563eb; display: block; margin-bottom: 0.25rem;">Basket 1: Present Situation</strong>
            <p style="margin: 0; font-size: 0.85rem; color: var(--text-main); white-space: pre-line;"><?= sanitize($lead['present_situation'] ?? 'Not yet documented') ?></p>
        </div>
        <div style="background: var(--bg-surface, #f8fafc); padding: 1rem; border-radius: 8px; border: 1px solid var(--border);">
            <strong style="color: #10b981; display: block; margin-bottom: 0.25rem;">Basket 2: The Prize (Desired Outcome)</strong>
            <p style="margin: 0; font-size: 0.85rem; color: var(--text-main); white-space: pre-line;"><?= sanitize($lead['prize_outcome'] ?? 'Not yet documented') ?></p>
        </div>
        <div style="background: var(--bg-surface, #f8fafc); padding: 1rem; border-radius: 8px; border: 1px solid var(--border);">
            <strong style="color: #ef4444; display: block; margin-bottom: 0.25rem;">Basket 3: Problem & Criteria</strong>
            <p style="margin: 0; font-size: 0.85rem; color: var(--text-main); white-space: pre-line;"><?= sanitize($lead['problem_criteria'] ?? 'Not yet documented') ?></p>
        </div>
    </div>
</div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
    <!-- Left: Details -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Prospect Profile</h3>
        </div>
        <div style="display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.88rem;">
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;">
                <span style="color: var(--text-muted);">Contact Name</span>
                <strong style="color: var(--text-main);"><?= sanitize($lead['first_name'] . ' ' . $lead['last_name']) ?></strong>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;">
                <span style="color: var(--text-muted);">Company</span>
                <strong style="color: var(--text-main);"><?= sanitize($lead['company'] ?? '-') ?></strong>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;">
                <span style="color: var(--text-muted);">Email</span>
                <span style="color: var(--text-main);"><?= sanitize($lead['email'] ?? '-') ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;">
                <span style="color: var(--text-muted);">Phone</span>
                <span style="color: var(--text-main);"><?= sanitize($lead['phone'] ?? '-') ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;">
                <span style="color: var(--text-muted);">Position</span>
                <span style="color: var(--text-main);"><?= sanitize($lead['position'] ?? '-') ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;">
                <span style="color: var(--text-muted);">Lead Source</span>
                <span style="color: var(--text-main);"><?= sanitize($lead['source_name'] ?? 'Direct Inbound') ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;">
                <span style="color: var(--text-muted);">Deal Value</span>
                <strong style="color: var(--primary); font-size: 1.05rem;"><?= formatCurrency($lead['value']) ?></strong>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;">
                <span style="color: var(--text-muted);">Priority</span>
                <span class="badge status <?= sanitize($lead['priority']) ?>"><?= ucfirst(sanitize($lead['priority'])) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 0.5rem;">
                <span style="color: var(--text-muted);">Next Scheduled Follow-up</span>
                <strong style="color: var(--text-main);"><?= $lead['next_followup'] ? formatDateTime($lead['next_followup']) : 'None scheduled' ?></strong>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span style="color: var(--text-muted);">Assigned Consultant</span>
                <strong style="color: var(--text-main);"><?= sanitize(($lead['assigned_first'] ?? '') . ' ' . ($lead['assigned_last'] ?? '')) ?: 'Unassigned' ?></strong>
            </div>
        </div>
    </div>

    <!-- Right: Add Activity -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Log Consultation Activity</h3>
        </div>
        <form method="POST" action="<?= eurl('/leads/' . $lead['id'] . '/activity') ?>">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <div class="form-group">
                <label>Activity Type</label>
                <select name="type" class="form-control">
                    <option value="note">Internal Note</option>
                    <option value="call">Phone Call</option>
                    <option value="email">Email Outreach</option>
                    <option value="meeting">Video Consultation</option>
                </select>
            </div>
            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" class="form-control" placeholder="e.g. Scoping Call regarding Portal Customization" required>
            </div>
            <div class="form-group">
                <label>Activity Notes</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Key outcomes and next steps agreed..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Save Activity Log</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Activity History & Touchpoints</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>Type</th>
                    <th>Subject</th>
                    <th>Summary</th>
                    <th>Logged By</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($activities)): ?>
                    <tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">No activities logged yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($activities as $a): ?>
                        <tr>
                            <td style="color: var(--text-muted);"><?= formatDateTime($a['activity_at']) ?></td>
                            <td><span class="badge badge-info"><?= ucfirst(sanitize($a['type'])) ?></span></td>
                            <td><strong style="color: var(--text-main);"><?= sanitize($a['subject'] ?? '-') ?></strong></td>
                            <td style="color: var(--text-main);"><?= sanitize($a['description'] ?? '-') ?></td>
                            <td style="color: var(--text-muted);"><?= sanitize(($a['first_name'] ?? '') . ' ' . ($a['last_name'] ?? '')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
