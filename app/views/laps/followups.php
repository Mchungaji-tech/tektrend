<?php
/**
 * 7-Touch Follow-up Cadence & "Have You Given Up?" Reactivation Dashboard
 * Implements Daniel Priestley's 48-Hour Peak Window, 7-Touch Cadence, and Reactivation Campaign
 */
?>
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= eurl('/laps') ?>">LAPS Console</a></li>
                    <li class="breadcrumb-item active">7-Touch Cadence &amp; Reactivation</li>
                </ol>
            </nav>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.02em;">Sales Follow-up &amp; Reactivation Console</h2>
            <p class="text-muted m-0" style="font-size: 0.9rem;">
                "Between the presentation and sales follow-up, you can double the business. Follow up at least 7 times."
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= eurl('/laps') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to LAPS
            </a>
        </div>
    </div>

    <!-- 1. The 48-Hour Peak Window Alert -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; border-left: 5px solid #ec4899 !important;">
        <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
            <div>
                <span class="badge" style="background: rgba(236,72,153,0.15); color: #ec4899; font-weight: 700;">
                    <i class="fas fa-fire me-1"></i> 48-HOUR PEAK DECISION WINDOW
                </span>
                <h5 class="fw-bold m-0 text-dark mt-1">Prospects Presented in the Last 48 Hours</h5>
            </div>
            <span class="badge rounded-pill bg-danger"><?= count($peak48Leads) ?> Urgent</span>
        </div>
        <div class="card-body p-3">
            <?php if (empty($peak48Leads)): ?>
            <p class="text-muted m-0" style="font-size: 0.88rem;">No presentations currently in the 48-hour peak window.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead>
                        <tr class="table-light">
                            <th>Prospect</th>
                            <th>Tier Offered</th>
                            <th>Deal Value</th>
                            <th>Touches Logged</th>
                            <th class="text-end">Record Follow-up Touch</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($peak48Leads as $l): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($l['first_name'] . ' ' . $l['last_name']) ?></strong>
                                <small class="text-muted d-block"><?= htmlspecialchars($l['company'] ?? 'Private') ?></small>
                            </td>
                            <td>
                                <span class="badge <?= ($l['package_offered'] ?? '') === 'gold' ? 'bg-warning text-dark' : 'bg-primary' ?>">
                                    <?= ucfirst($l['package_offered'] ?? 'Silver') ?> Tier
                                </span>
                            </td>
                            <td class="fw-bold text-success"><?= formatCurrency($l['value'] ?? 0) ?></td>
                            <td><span class="badge bg-secondary"><?= $l['followup_count'] ?> of 7 touches</span></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#recordTouchModal" onclick="prepareTouchModal(<?= $l['id'] ?>, '<?= addslashes(htmlspecialchars($l['first_name'] . ' ' . $l['last_name'])) ?>', <?= $l['followup_count'] ?>)">
                                    <i class="fas fa-check-circle me-1"></i> Log Touch #<?= ($l['followup_count'] + 1) ?>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 2. Active 7-Touch Cadence Queue -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-header bg-white border-bottom p-3">
            <h5 class="fw-bold m-0 text-dark"><i class="fas fa-redo me-2 text-primary"></i> Active 7-Touch Cadence Engine</h5>
            <small class="text-muted">Research shows most reps stop after 1 touch. We automate and track all 7 touchpoints.</small>
        </div>
        <div class="card-body p-3">
            <?php if (empty($activeCadence)): ?>
            <p class="text-muted m-0" style="font-size: 0.88rem;">No leads currently in mid-cadence follow-up.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead>
                        <tr class="table-light">
                            <th>Prospect</th>
                            <th>Stage</th>
                            <th>Progress (7 Rule)</th>
                            <th>Next Follow-up Due</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activeCadence as $l): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($l['first_name'] . ' ' . $l['last_name']) ?></strong>
                                <small class="text-muted d-block"><?= htmlspecialchars($l['email']) ?></small>
                            </td>
                            <td><span class="badge bg-info text-dark"><?= ucfirst($l['laps_stage']) ?></span></td>
                            <td>
                                <div class="d-flex align-items-center gap-2" style="width: 150px;">
                                    <div class="progress flex-grow-1" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: <?= min(100, round(($l['followup_count'] / 7) * 100)) ?>%;"></div>
                                    </div>
                                    <small class="text-muted"><?= $l['followup_count'] ?>/7</small>
                                </div>
                            </td>
                            <td><?= $l['next_followup'] ? date('M j, Y', strtotime($l['next_followup'])) : 'As soon as possible' ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#recordTouchModal" onclick="prepareTouchModal(<?= $l['id'] ?>, '<?= addslashes(htmlspecialchars($l['first_name'] . ' ' . $l['last_name'])) ?>', <?= $l['followup_count'] ?>)">
                                    <i class="fas fa-plus me-1"></i> Log Touch #<?= ($l['followup_count'] + 1) ?>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 3. Stale Leads: "Have You Given Up?" Reactivation Campaign -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; border-top: 4px solid #f59e0b !important;">
        <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-warning text-dark mb-1">CHAPTER 10 REACTIVATION</span>
                <h5 class="fw-bold m-0 text-dark">The "Have You Given Up on [X]?" Campaign</h5>
                <small class="text-muted">For leads with 6+ touches or 21+ days dormant without closing. Sends a provoking email with ScoreApp diagnostic link.</small>
            </div>
            <button class="btn btn-outline-warning text-dark btn-sm fw-bold" onclick="showTemplateModal()">
                <i class="fas fa-envelope-open-text me-1"></i> Preview 9-Word Email
            </button>
        </div>
        <div class="card-body p-3">
            <?php if (empty($reactivationQueue)): ?>
            <p class="text-muted m-0" style="font-size: 0.88rem;">No dormant prospects awaiting reactivation.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                    <thead>
                        <tr class="table-light">
                            <th>Dormant Prospect</th>
                            <th>Company</th>
                            <th>Total Touches</th>
                            <th>Reactivation Status</th>
                            <th class="text-end">Trigger Reactivation</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reactivationQueue as $l): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($l['first_name'] . ' ' . $l['last_name']) ?></strong>
                                <small class="text-muted d-block"><?= htmlspecialchars($l['email']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($l['company'] ?? 'N/A') ?></td>
                            <td><span class="badge bg-secondary"><?= $l['followup_count'] ?> Touches Completed</span></td>
                            <td>
                                <?php if ($l['reactivation_status'] === 'reactivation_sent'): ?>
                                <span class="badge bg-warning text-dark"><i class="fas fa-paper-plane me-1"></i> Reactivation Sent</span>
                                <?php else: ?>
                                <span class="badge bg-light text-muted border">Dormant</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <form action="<?= eurl('/laps/followups/' . $l['id'] . '/reactivate') ?>" method="POST" class="d-inline">
                                    <?= csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-warning text-dark fw-bold">
                                        <i class="fas fa-bolt me-1"></i> Send "Have You Given Up?"
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal: Log 7-Touch Follow-up -->
<div class="modal fade" id="recordTouchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header bg-primary text-white" style="border-radius: 14px 14px 0 0;">
                <h5 class="modal-title fw-bold" id="touchModalTitle">Record Touchpoint in 7-Touch Cadence</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="recordTouchForm" action="" method="POST">
                <?= csrfField() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Channel</label>
                        <select class="form-select" name="touch_type">
                            <option value="email">Email</option>
                            <option value="whatsapp">WhatsApp / SMS</option>
                            <option value="call">Phone Call</option>
                            <option value="video">Personal Video Message (Loom)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Reason for Touch (Daniel Priestley's 7 Angles)</label>
                        <select class="form-select" name="touch_reason">
                            <option value="48-Hour Decision Window Recap">Touch 1: 48-Hour Decision Window Recap</option>
                            <option value="New Customer Success Story / Testimonial">Touch 2: New Customer Success Story / Testimonial</option>
                            <option value="Sharing a Relevant Golf Bag Insight">Touch 3: Sharing a Relevant Golf Bag Insight</option>
                            <option value="New Industry Benchmark Data / Research">Touch 4: New Industry Benchmark Data / Research</option>
                            <option value="Timeline & Onboarding Slot Availability">Touch 5: Timeline & Onboarding Slot Availability</option>
                            <option value="Follow-up on Board / Stakeholder Approval">Touch 6: Follow-up on Board / Stakeholder Approval</option>
                            <option value="Reactivation: Have You Given Up?">Touch 7: Reactivation ("Have You Given Up?")</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Notes / Content Sent</label>
                        <textarea class="form-control" name="touch_notes" rows="3" placeholder="Brief note about what was communicated..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light" style="border-radius: 0 0 14px 14px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">Log Touch &amp; Advance</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function prepareTouchModal(leadId, leadName, currentCount) {
    const nextTouch = currentCount + 1;
    document.getElementById('touchModalTitle').textContent = `Log Touch #${nextTouch} for ${leadName}`;
    document.getElementById('recordTouchForm').action = `<?= eurl('/laps/followups/') ?>${leadId}/touch`;
}

function showTemplateModal() {
    alert(`DANIEL PRIESTLEY'S 9-WORD REACTIVATION EMAIL:

Subject: Have you given up on [Business Growth / Scaling Systems]?

Hi [First Name],

We haven't connected for a while, and I wanted to ask: Have you given up on [achieving X goal / building your custom platform]?

If you have given up, no problem at all—let me know and I will take you off our follow-up list so I don't bother you.

However, if you're still working towards this, take 2 minutes to complete our updated Growth Scorecard here:
<?= baseUrl() ?>/assessment/growth-readiness

Best,
[Your Name]`);
}
</script>
