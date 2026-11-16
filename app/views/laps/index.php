<?php
/**
 * LAPS Sales Rhythm & Engine Dashboard
 * Implements Daniel Priestley's LAPS Framework: Leads -> Appointments -> Presentations -> Sales
 */
?>
<div class="laps-dashboard-wrap">

    <!-- Top Hero Header -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge" style="background: rgba(59,130,246,0.15); color: #3b82f6; font-size: 0.8rem; font-weight: 700; padding: 4px 10px; border-radius: 6px;">
                    <i class="fas fa-bolt me-1"></i> DANIEL PRIESTLEY SALES METHODOLOGY
                </span>
                <span class="badge" style="background: rgba(16,185,129,0.15); color: #10b981; font-size: 0.8rem; font-weight: 700; padding: 4px 10px; border-radius: 6px;">
                    <i class="fas fa-golf-ball me-1"></i> <?= $golfBagCount ?> Golf Bag Clubs
                </span>
            </div>
            <h1 class="page-title m-0" style="font-size: 1.85rem; font-weight: 800; letter-spacing: -0.02em;">
                LAPS Sales Rhythm Console
            </h1>
            <p class="text-muted m-0" style="font-size: 0.92rem;">
                "LAPS is the engine room of your business: Leads &rarr; Appointments &rarr; Presentations &rarr; Sales."
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#aiTranscriptModal" style="border-radius: 8px; font-weight: 600;">
                <i class="fas fa-wand-magic-sparkles me-1 text-primary"></i> AI Call Intelligence
            </button>
            <a href="<?= eurl('/laps/golf-bag') ?>" class="btn btn-outline-success" style="border-radius: 8px; font-weight: 600;">
                <i class="fas fa-golf-ball me-1"></i> Golf Bag
            </a>
            <a href="<?= eurl('/assessment/growth-readiness') ?>" target="_blank" class="btn btn-primary" style="border-radius: 8px; font-weight: 600;">
                <i class="fas fa-external-link-alt me-1"></i> View Scorecard
            </a>
        </div>
    </div>

    <!-- Speed to Lead Alert (If any new signal of interest waiting) -->
    <?php if (!empty($urgentLeads)): ?>
    <div class="alert alert-warning mb-4 shadow-sm border-0" style="border-radius: 12px; background: linear-gradient(135deg, rgba(245,158,11,0.15) 0%, rgba(245,158,11,0.05) 100%); border-left: 5px solid #f59e0b !important;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
                <div style="width: 44px; height: 44px; border-radius: 10px; background: #f59e0b; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                    <i class="fas fa-stopwatch"></i>
                </div>
                <div>
                    <h5 class="m-0 fw-bold" style="color: #b45309;">Speed-to-Lead Alert: <?= count($urgentLeads) ?> Prospect(s) Awaiting 60-Second Follow-Up</h5>
                    <p class="m-0 text-muted" style="font-size: 0.88rem;">"Sales and money loves speed. The faster you follow up, the more sales you're going to make."</p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <?php $topUrgent = reset($urgentLeads); ?>
                <a href="<?= eurl('/laps/pitch/' . $topUrgent['id']) ?>" class="btn btn-sm btn-warning text-dark fw-bold px-3" style="border-radius: 6px;">
                    <i class="fas fa-phone me-1"></i> Launch 30s Hook Pitch (<?= htmlspecialchars($topUrgent['first_name']) ?>)
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 4 Weekly Rhythm Scorecards (L -> A -> P -> S) -->
    <div class="row g-3 mb-4">
        <!-- LEADS -->
        <div class="col-md-3 col-sm-6">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px; background: #fff; border-top: 4px solid #3b82f6 !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.05em;">L · Leads (Signals)</span>
                        <span class="badge" style="background: rgba(59,130,246,0.1); color: #3b82f6;">Target <?= $weeklyMetrics['leads_target'] ?>/wk</span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="m-0 fw-bold" style="font-size: 2.2rem; color: #1e293b;"><?= $weeklyMetrics['leads_count'] ?></h2>
                        <span class="text-muted" style="font-size: 0.85rem;">this week</span>
                    </div>
                    <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center text-muted" style="font-size: 0.8rem;">
                        <span>Conv. to Appt:</span>
                        <strong class="text-primary"><?= $weeklyMetrics['ratio_l_to_a'] ?>%</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- APPOINTMENTS -->
        <div class="col-md-3 col-sm-6">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px; background: #fff; border-top: 4px solid #8b5cf6 !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.05em;">A · Appointments</span>
                        <span class="badge" style="background: rgba(139,92,246,0.1); color: #8b5cf6;">Target <?= $weeklyMetrics['appts_target'] ?>/wk</span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="m-0 fw-bold" style="font-size: 2.2rem; color: #1e293b;"><?= $weeklyMetrics['appointments_count'] ?></h2>
                        <span class="text-muted" style="font-size: 0.85rem;">booked</span>
                    </div>
                    <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center text-muted" style="font-size: 0.8rem;">
                        <span>Conv. to Pres:</span>
                        <strong style="color: #8b5cf6;"><?= $weeklyMetrics['ratio_a_to_p'] ?>%</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- PRESENTATIONS -->
        <div class="col-md-3 col-sm-6">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px; background: #fff; border-top: 4px solid #f59e0b !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.05em;">P · Presentations</span>
                        <span class="badge" style="background: rgba(245,158,11,0.1); color: #f59e0b;">Target <?= $weeklyMetrics['pres_target'] ?>/wk</span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="m-0 fw-bold" style="font-size: 2.2rem; color: #1e293b;"><?= $weeklyMetrics['presentations_count'] ?></h2>
                        <span class="text-muted" style="font-size: 0.85rem;">delivered</span>
                    </div>
                    <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center text-muted" style="font-size: 0.8rem;">
                        <span>Conv. to Sale:</span>
                        <strong style="color: #f59e0b;"><?= $weeklyMetrics['ratio_p_to_s'] ?>%</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- SALES -->
        <div class="col-md-3 col-sm-6">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px; background: #fff; border-top: 4px solid #10b981 !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.05em;">S · Sales (Won)</span>
                        <span class="badge" style="background: rgba(16,185,129,0.1); color: #10b981;">Target <?= $weeklyMetrics['sales_target'] ?>/wk</span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <h2 class="m-0 fw-bold" style="font-size: 2.2rem; color: #1e293b;"><?= $weeklyMetrics['sales_count'] ?></h2>
                        <span class="text-muted" style="font-size: 0.85rem;">closed</span>
                    </div>
                    <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center text-muted" style="font-size: 0.8rem;">
                        <span>Overall Conversion:</span>
                        <strong class="text-success"><?= $weeklyMetrics['overall_conversion'] ?>%</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4-Column LAPS Kanban Rhythm Board -->
    <div class="laps-kanban-board row g-3 mb-4">
        <?php foreach ($stages as $key => $col): ?>
        <div class="col-lg-3 col-md-6">
            <div class="kanban-column p-3 rounded-3 shadow-sm" style="background: #f8fafc; border: 1px solid #e2e8f0; min-height: 520px; display: flex; flex-direction: column;">
                <!-- Column Header -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <h6 class="m-0 fw-bold" style="color: <?= $col['color'] ?>; font-size: 0.95rem;">
                            <?= $col['title'] ?>
                        </h6>
                        <small class="text-muted" style="font-size: 0.75rem;"><?= $col['subtitle'] ?></small>
                    </div>
                    <span class="badge rounded-pill" style="background: <?= $col['color'] ?>; color: #fff; font-size: 0.8rem; padding: 4px 9px;">
                        <?= count($col['leads']) ?>
                    </span>
                </div>

                <!-- Cards Container -->
                <div class="kanban-cards-list flex-grow-1" style="overflow-y: auto; max-height: 600px;">
                    <?php if (empty($col['leads'])): ?>
                    <div class="text-center py-4 text-muted" style="font-size: 0.85rem;">
                        <i class="fas fa-inbox fa-2x mb-2 text-secondary opacity-50"></i>
                        <p class="m-0">No active prospects in <?= strtoupper($key) ?></p>
                    </div>
                    <?php else: ?>
                    <?php foreach ($col['leads'] as $l): ?>
                    <div class="card mb-2 border-0 shadow-sm" style="border-radius: 10px; background: #fff; border-left: 3px solid <?= $col['color'] ?> !important;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h6 class="m-0 fw-bold" style="font-size: 0.92rem; color: #1e293b;">
                                    <a href="<?= eurl('/leads/' . $l['id']) ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($l['first_name'] . ' ' . $l['last_name']) ?>
                                    </a>
                                </h6>
                                <?php if (!empty($l['assessment_score'])): ?>
                                <span class="badge bg-primary" title="ScoreApp Diagnostic Score" style="font-size: 0.7rem;">
                                    <?= $l['assessment_score'] ?>% Score
                                </span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($l['company'])): ?>
                            <div class="text-muted mb-2" style="font-size: 0.8rem;">
                                <i class="fas fa-building me-1 opacity-75"></i> <?= htmlspecialchars($l['company']) ?>
                            </div>
                            <?php endif; ?>

                            <!-- Value & LAPS Actions -->
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2" style="font-size: 0.78rem;">
                                <span class="fw-bold text-success">
                                    <?= formatCurrency($l['value'] ?? 0) ?>
                                </span>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border py-0 px-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" style="font-size: 0.75rem;">
                                        Stage: <?= ucfirst($key) ?>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size: 0.8rem;">
                                        <li><span class="dropdown-header">Move to LAPS Stage</span></li>
                                        <li>
                                            <form action="<?= eurl('/laps/stage/' . $l['id']) ?>" method="POST">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="laps_stage" value="lead">
                                                <button type="submit" class="dropdown-item">L · Lead (Signal)</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="<?= eurl('/laps/stage/' . $l['id']) ?>" method="POST">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="laps_stage" value="appointment">
                                                <button type="submit" class="dropdown-item">A · Appointment</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="<?= eurl('/laps/stage/' . $l['id']) ?>" method="POST">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="laps_stage" value="presentation">
                                                <button type="submit" class="dropdown-item">P · Presentation</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="<?= eurl('/laps/stage/' . $l['id']) ?>" method="POST">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="laps_stage" value="sale">
                                                <button type="submit" class="dropdown-item text-success fw-bold">S · Sale (Won)</button>
                                            </form>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="<?= eurl('/laps/stage/' . $l['id']) ?>" method="POST">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="laps_stage" value="nurture">
                                                <button type="submit" class="dropdown-item text-warning">Nurture Sequence</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Tailored Tool Shortcuts based on stage -->
                            <div class="mt-2 pt-2 border-top d-flex gap-1 flex-wrap">
                                <?php if ($key === 'lead'): ?>
                                <a href="<?= eurl('/laps/pitch/' . $l['id']) ?>" class="btn btn-xs btn-outline-primary w-100" style="font-size: 0.75rem; padding: 3px 6px;">
                                    <i class="fas fa-bullhorn me-1"></i> 30s Hook Pitch
                                </a>
                                <?php elseif ($key === 'appointment'): ?>
                                <a href="<?= eurl('/laps/studio/' . $l['id']) ?>" class="btn btn-xs btn-primary w-100" style="font-size: 0.75rem; padding: 3px 6px;">
                                    <i class="fas fa-chalkboard-teacher me-1"></i> Start 10-Step Pitch
                                </a>
                                <?php elseif ($key === 'presentation'): ?>
                                <a href="<?= eurl('/laps/studio/' . $l['id']) ?>" class="btn btn-xs btn-warning text-dark w-100 fw-bold" style="font-size: 0.75rem; padding: 3px 6px;">
                                    <i class="fas fa-edit me-1"></i> Review 3 Baskets
                                </a>
                                <?php elseif ($key === 'sale'): ?>
                                <a href="<?= eurl('/invoices/create?customer_id=' . $l['id']) ?>" class="btn btn-xs btn-success w-100" style="font-size: 0.75rem; padding: 3px 6px;">
                                    <i class="fas fa-file-invoice me-1"></i> Issue Invoice
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>

<!-- AI Call Transcript Intelligence Modal -->
<div class="modal fade" id="aiTranscriptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header bg-dark text-white" style="border-radius: 14px 14px 0 0;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width: 34px; height: 34px; border-radius: 8px; background: rgba(59,130,246,0.25); color: #60a5fa; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-wand-magic-sparkles"></i>
                    </div>
                    <div>
                        <h5 class="modal-title m-0 fw-bold">AI Sales Meeting Transcript Intelligence</h5>
                        <small class="text-muted" style="font-size: 0.78rem;">Ingest transcripts to extract the 3 Baskets, objections, and new Golf Bag insights.</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="aiTranscriptForm">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Attach to Existing Prospect (Optional)</label>
                        <select class="form-select" id="aiLeadSelect" name="lead_id">
                            <option value="0">-- General Intelligence (No specific lead) --</option>
                            <?php foreach ($leads as $l): ?>
                            <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['first_name'] . ' ' . $l['last_name'] . ($l['company'] ? ' (' . $l['company'] . ')' : '')) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Paste Call Notes, Transcript, or AI Note-taker Output</label>
                        <textarea class="form-control" id="aiTranscriptText" rows="6" placeholder="Paste notes from Zoom, Otter, Fireflies, or your call notes here..." required></textarea>
                    </div>

                    <button type="submit" id="aiAnalyzeBtn" class="btn btn-primary w-100 py-2 fw-bold" style="border-radius: 8px;">
                        <i class="fas fa-bolt me-1"></i> Analyze Call &amp; Fill 3 Baskets
                    </button>
                </form>

                <!-- Results Display -->
                <div id="aiAnalysisResults" class="mt-4 pt-3 border-top" style="display: none;">
                    <h6 class="fw-bold text-success mb-3"><i class="fas fa-check-circle me-1"></i> Analysis Complete</h6>

                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <div class="p-2 border rounded bg-light" style="font-size: 0.82rem;">
                                <strong class="text-primary d-block">Basket 1: Situation</strong>
                                <span id="resSituation"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-2 border rounded bg-light" style="font-size: 0.82rem;">
                                <strong class="text-success d-block">Basket 2: The Prize</strong>
                                <span id="resPrize"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-2 border rounded bg-light" style="font-size: 0.82rem;">
                                <strong class="text-danger d-block">Basket 3: Problem / Criteria</strong>
                                <span id="resProblem"></span>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 border rounded mb-3" style="background: rgba(245,158,11,0.08); font-size: 0.85rem;">
                        <strong class="text-warning text-dark d-block mb-1">Recommended Solution Tier &amp; Next Script</strong>
                        <div id="resNextScript" class="fst-italic text-muted"></div>
                    </div>

                    <div class="p-3 border rounded" style="background: rgba(16,185,129,0.08); font-size: 0.85rem;">
                        <strong class="text-success d-block mb-1">Generated Insight for Golf Bag</strong>
                        <div id="resGolfBag"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const aiForm = document.getElementById('aiTranscriptForm');
    const analyzeBtn = document.getElementById('aiAnalyzeBtn');
    const resultsBox = document.getElementById('aiAnalysisResults');

    if (aiForm) {
        aiForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const transcript = document.getElementById('aiTranscriptText').value.trim();
            const leadId = document.getElementById('aiLeadSelect').value;

            if (!transcript) return;

            analyzeBtn.disabled = true;
            analyzeBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Running Daniel Priestley AI Model...';

            fetch('<?= eurl('/laps/ai/analyze') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    transcript: transcript,
                    lead_id: leadId
                })
            })
            .then(res => res.json())
            .then(data => {
                analyzeBtn.disabled = false;
                analyzeBtn.innerHTML = '<i class="fas fa-bolt me-1"></i> Re-Analyze Call';

                if (data.success && data.analysis) {
                    const a = data.analysis;
                    document.getElementById('resSituation').textContent = a.present_situation || 'N/A';
                    document.getElementById('resPrize').textContent = a.prize_outcome || 'N/A';
                    document.getElementById('resProblem').textContent = a.problem_criteria || 'N/A';
                    document.getElementById('resNextScript').textContent = a.next_touch_script || 'N/A';
                    document.getElementById('resGolfBag').textContent = a.suggested_golf_bag_insight || 'N/A';
                    resultsBox.style.display = 'block';
                } else {
                    alert(data.error || 'Failed to analyze transcript.');
                }
            })
            .catch(err => {
                analyzeBtn.disabled = false;
                analyzeBtn.innerHTML = '<i class="fas fa-bolt me-1"></i> Analyze Call & Fill 3 Baskets';
                alert('Analysis request failed. Please check network.');
            });
        });
    }
});
</script>
