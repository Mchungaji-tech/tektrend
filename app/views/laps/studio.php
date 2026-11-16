<?php
/**
 * 10-Step Sales Presentation Studio
 * Implements Daniel Priestley's Sales Presentation Methodology:
 * Framing -> Rapport -> Permission -> 3 Baskets -> Golf Bag Insights -> Methods -> Solution (Bronze/Silver/Gold) -> Ball-Boy Objections -> Completing
 */
?>
<div class="presentation-studio-container pb-5">
    <!-- Top Header Bar -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; background: #1e293b; color: #fff;">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge" style="background: rgba(245,158,11,0.25); color: #f59e0b; font-weight: 700;">
                        10-STEP SALES PRESENTATION COCKPIT
                    </span>
                    <span class="badge bg-secondary"><?= htmlspecialchars($lead['company'] ?? 'Private Client') ?></span>
                </div>
                <h2 class="m-0 fw-bold" style="letter-spacing: -0.02em;">
                    <?= htmlspecialchars($lead['first_name'] . ' ' . $lead['last_name']) ?>
                </h2>
                <small class="text-white-50">Email: <?= htmlspecialchars($lead['email']) ?> | Phone: <?= htmlspecialchars($lead['phone'] ?? 'N/A') ?></small>
            </div>
            <div class="d-flex align-items-center gap-3">
                <!-- Rapport Timer (2-3 Minutes) -->
                <div class="text-center p-2 rounded" style="background: rgba(255,255,255,0.08); min-width: 130px;">
                    <div style="font-size: 0.7rem; text-transform: uppercase; color: #94a3b8;">Call Timer</div>
                    <div id="callTimer" class="fw-bold" style="font-size: 1.25rem; font-family: monospace; color: #38bdf8;">00:00</div>
                </div>
                <button type="button" class="btn btn-outline-light btn-sm" onclick="toggleTimer()" id="timerBtn">
                    <i class="fas fa-play me-1"></i> Start
                </button>
                <a href="<?= eurl('/laps') ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-times me-1"></i> Exit Studio
                </a>
            </div>
        </div>
    </div>

    <!-- Main Presentation Form -->
    <form action="<?= eurl('/laps/studio/' . $lead['id']) ?>" method="POST" id="presentationForm">
        <?= csrfField() ?>

        <div class="row g-4">
            <!-- Left Side: The 10 Steps Guided Workflow -->
            <div class="col-lg-8">

                <!-- STEP 1: FRAMING -->
                <div class="card border-0 shadow-sm mb-4 studio-step-card" style="border-radius: 14px;">
                    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark"><span class="badge bg-primary me-2">Step 1</span> Framing &amp; High-Value Presence</span>
                        <small class="text-muted">Show up as high-value before you even open your mouth</small>
                    </div>
                    <div class="card-body p-3" style="font-size: 0.88rem;">
                        <p class="text-muted mb-2">Check each item to confirm high-value framing:</p>
                        <div class="d-flex gap-4 flex-wrap">
                            <label class="form-check">
                                <input class="form-check-input" type="checkbox" checked>
                                <span class="form-check-label">Branded background / clean venue</span>
                            </label>
                            <label class="form-check">
                                <input class="form-check-input" type="checkbox" checked>
                                <span class="form-check-label">Pre-meeting confirmation sent</span>
                            </label>
                            <label class="form-check">
                                <input class="form-check-input" type="checkbox" checked>
                                <span class="form-check-label">Visual deck / collateral opened</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: RAPPORT -->
                <div class="card border-0 shadow-sm mb-4 studio-step-card" style="border-radius: 14px;">
                    <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark"><span class="badge bg-primary me-2">Step 2</span> Rapport Building (2–3 Minutes)</span>
                        <small class="text-muted">Friendly connection without staying here too long</small>
                    </div>
                    <div class="card-body p-3" style="font-size: 0.88rem;">
                        <ul class="mb-0 text-muted ps-3">
                            <li>Use their name: <strong><?= htmlspecialchars($lead['first_name']) ?></strong></li>
                            <li>Find common ground, smile, be polite and complimentary.</li>
                            <li>Do not spend 20 minutes chitchatting; transition briskly into Step 3.</li>
                        </ul>
                    </div>
                </div>

                <!-- STEP 3: PERMISSION SCRIPT -->
                <div class="card border-0 shadow-sm mb-4 studio-step-card" style="border-radius: 14px; background: linear-gradient(135deg, rgba(59,130,246,0.06) 0%, rgba(59,130,246,0.01) 100%); border-left: 4px solid #3b82f6 !important;">
                    <div class="card-header bg-transparent border-0 p-3 pb-0">
                        <span class="fw-bold text-primary"><span class="badge bg-primary me-2">Step 3</span> The Permission Transition</span>
                    </div>
                    <div class="card-body p-3" style="font-size: 0.92rem;">
                        <div class="p-3 bg-white rounded border fst-italic text-dark mb-2">
                            "We can either have a bit of a chitchat today and get to know each other, or I've got a bit of a process where I can ask you a series of questions and then give you some recommendations as to what to do next. Would you like to have a chitchat or are you happy to go through the process?"
                        </div>
                        <small class="text-muted">&rarr; 95% of executives and buyers answer: <em>"I'd like to go through the process."</em></small>
                    </div>
                </div>

                <!-- STEPS 4, 5, 6: THE THREE BASKETS (Heart of Discovery) -->
                <div class="card border-0 shadow-sm mb-4 studio-step-card" style="border-radius: 14px;">
                    <div class="card-header bg-white border-bottom p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark"><span class="badge bg-warning text-dark me-2">Steps 4–6</span> Fill The 3 Baskets Full to The Brim</span>
                            <span class="badge bg-light text-secondary border">Discovery Phase</span>
                        </div>
                        <small class="text-muted">Do lots of asking and listening. Never pitch the solution until all three baskets are overflowing.</small>
                    </div>
                    <div class="card-body p-4">
                        <!-- Basket 1: Present Situation -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-primary d-flex justify-content-between">
                                <span><i class="fas fa-shopping-basket me-1"></i> Basket 1: Present Situation (Current State)</span>
                                <small class="text-muted fw-normal">What is less than perfect about where they are today?</small>
                            </label>
                            <textarea class="form-control" name="present_situation" rows="3" placeholder="e.g. Existing manual workflows, fragmented tools, slow legacy site, tech debt, team overworked..." required><?= htmlspecialchars($lead['present_situation'] ?? '') ?></textarea>
                        </div>

                        <!-- Basket 2: The Prize -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-success d-flex justify-content-between">
                                <span><i class="fas fa-trophy me-1"></i> Basket 2: The Prize (The Movie In Their Mind)</span>
                                <small class="text-muted fw-normal">What is the desired outcome and future reality they are buying access to?</small>
                            </label>
                            <textarea class="form-control" name="prize_outcome" rows="3" placeholder="e.g. Scaling revenue past $2M, automated onboarding, high-speed custom platform that converts without founder touching every lead..." required><?= htmlspecialchars($lead['prize_outcome'] ?? '') ?></textarea>
                        </div>

                        <!-- Basket 3: Problem & Criteria -->
                        <div class="mb-2">
                            <label class="form-label fw-bold text-danger d-flex justify-content-between">
                                <span><i class="fas fa-exclamation-triangle me-1"></i> Basket 3: Roadblocks, Past Failures &amp; Criteria</span>
                                <small class="text-muted fw-normal">What has failed in the past? What criteria must be satisfied?</small>
                            </label>
                            <textarea class="form-control" name="problem_criteria" rows="3" placeholder="e.g. Previous agencies delivered bug-ridden code; must integrate with current database; needs launch in 30 days..." required><?= htmlspecialchars($lead['problem_criteria'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- STEP 7: INSIGHT -> METHOD -> SOLUTION (Gold, Silver, Bronze) -->
                <div class="card border-0 shadow-sm mb-4 studio-step-card" style="border-radius: 14px;">
                    <div class="card-header bg-white border-bottom p-3">
                        <span class="fw-bold text-dark"><span class="badge bg-success me-2">Step 7</span> Insight &rarr; Method &rarr; Solution Packaging</span>
                        <div class="text-muted small">The best salespeople never jump straight to the product. They share an Insight, lead to a Method, then present Tiered Solutions.</div>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Select Tiered Package to Present (Anchored with Visual Collateral)</label>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="p-3 border rounded h-100 text-center tier-card" style="border-radius: 10px; cursor: pointer;" onclick="selectTier('bronze')">
                                        <input type="radio" name="package_offered" id="tierBronze" value="bronze" <?= ($lead['package_offered'] ?? '') === 'bronze' ? 'checked' : '' ?>>
                                        <h6 class="fw-bold text-secondary mt-2 mb-1">Bronze Tier</h6>
                                        <small class="text-muted d-block mb-2">Turnkey Setup &amp; Standard Foundation</small>
                                        <div class="fw-bold text-dark">$49 – $99 / mo or $1,500</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 border rounded h-100 text-center tier-card border-primary" style="border-radius: 10px; cursor: pointer; background: rgba(59,130,246,0.04);" onclick="selectTier('silver')">
                                        <input type="radio" name="package_offered" id="tierSilver" value="silver" <?= ($lead['package_offered'] ?? 'silver') === 'silver' ? 'checked' : '' ?>>
                                        <h6 class="fw-bold text-primary mt-2 mb-1">Silver Tier (Core)</h6>
                                        <small class="text-muted d-block mb-2">Full Custom Engine &amp; Growth Automation</small>
                                        <div class="fw-bold text-primary">$3,500 – $7,500</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-3 border rounded h-100 text-center tier-card" style="border-radius: 10px; cursor: pointer;" onclick="selectTier('gold')">
                                        <input type="radio" name="package_offered" id="tierGold" value="gold" <?= ($lead['package_offered'] ?? '') === 'gold' ? 'checked' : '' ?>>
                                        <h6 class="fw-bold text-warning mt-2 mb-1">Gold Tier (Enterprise)</h6>
                                        <small class="text-muted d-block mb-2">All-In Acceleration &amp; Dedicated Architect</small>
                                        <div class="fw-bold text-dark">$15,000+</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-bold">Deal Value ($)</label>
                            <input type="number" step="0.01" class="form-control" name="deal_value" value="<?= (float)($lead['value'] ?? 3500) ?>">
                        </div>
                    </div>
                </div>

                <!-- STEP 8: THE BALL-BOY OBJECTION CATCHER -->
                <div class="card border-0 shadow-sm mb-4 studio-step-card" style="border-radius: 14px;">
                    <div class="card-header bg-white border-bottom p-3">
                        <span class="fw-bold text-dark"><span class="badge bg-danger me-2">Step 8</span> Discussion: The Ball-Boy Objection Technique</span>
                        <div class="text-muted small">Never play conversational tennis! Catch each objection on your pad, hold onto it, ask "Is there anything else?", and answer in one cohesive batch.</div>
                    </div>
                    <div class="card-body p-4">
                        <label class="form-label fw-bold text-dark">Document Bundled Objections &amp; Criteria Raised</label>
                        <textarea class="form-control" name="objections_notes" rows="3" placeholder="e.g. 1) Price concern on upfront retainer. 2) Timing: needs board sign-off in 48 hours. 3) Color/Branding preferences."><?= htmlspecialchars($lead['objections_notes'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- STEP 9 & 10: COMPLETING & STAGE ADVANCEMENT -->
                <div class="card border-0 shadow-sm mb-4 studio-step-card" style="border-radius: 14px; background: #f8fafc; border: 1px solid #e2e8f0;">
                    <div class="card-header bg-white border-bottom p-3">
                        <span class="fw-bold text-dark"><span class="badge bg-dark me-2">Step 9 &amp; 10</span> Completing the Sale or Next Appointment</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3 align-items-center mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Next LAPS Outcome Stage</label>
                                <select class="form-select" name="laps_stage">
                                    <option value="sale" <?= $lead['laps_stage'] === 'sale' ? 'selected' : '' ?>>S · Sale Won (Complete Paperwork &amp; Onboard)</option>
                                    <option value="presentation" <?= $lead['laps_stage'] === 'presentation' ? 'selected' : '' ?>>P · Presentation Delivered (48-Hour Follow-up Window)</option>
                                    <option value="appointment" <?= $lead['laps_stage'] === 'appointment' ? 'selected' : '' ?>>A · Rescheduled Next Appointment</option>
                                    <option value="nurture" <?= $lead['laps_stage'] === 'nurture' ? 'selected' : '' ?>>Move to Nurture Sequence</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-bold" style="border-radius: 8px;">
                                <i class="fas fa-check-circle me-1"></i> Save Presentation &amp; Update Deal
                            </button>
                            <a href="<?= eurl('/laps') ?>" class="btn btn-outline-secondary py-2">Return to Dashboard</a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Side: Golf Bag Live Drawer (Ready-to-Use Clubs During Call) -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 20px;">
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
                        <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                            <h6 class="fw-bold m-0 text-success"><i class="fas fa-golf-ball me-2"></i> Golf Bag of Insights</h6>
                            <span class="badge bg-success"><?= count($golfBag) ?> Clubs</span>
                        </div>
                        <div class="card-body p-3" style="max-height: 650px; overflow-y: auto;">
                            <p class="text-muted" style="font-size: 0.8rem;">
                                Pull out the right insight or method matching their exact Prize or Problem.
                            </p>

                            <?php foreach ($golfBag as $item): ?>
                            <div class="p-3 mb-2 rounded border bg-light" style="font-size: 0.82rem;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="text-dark"><?= htmlspecialchars($item['title']) ?></strong>
                                    <span class="badge <?= $item['type'] === 'insight' ? 'bg-primary' : ($item['type'] === 'method' ? 'bg-success' : 'bg-warning text-dark') ?>" style="font-size: 0.65rem;">
                                        <?= ucfirst($item['type']) ?>
                                    </span>
                                </div>
                                <p class="text-muted mb-2"><?= htmlspecialchars($item['summary']) ?></p>
                                <?php if (!empty($item['talking_points'])): ?>
                                <div class="fw-bold text-secondary mb-1">Talking Points:</div>
                                <div class="text-dark mb-2" style="white-space: pre-line;"><?= htmlspecialchars($item['talking_points']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($item['example_script'])): ?>
                                <button type="button" class="btn btn-xs btn-outline-dark w-100" onclick="copyClubScript(`<?= addslashes(htmlspecialchars($item['example_script'])) ?>`)">
                                    <i class="fas fa-copy me-1"></i> Copy Script
                                </button>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
let timerInterval = null;
let secondsElapsed = 0;

function toggleTimer() {
    const btn = document.getElementById('timerBtn');
    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
        btn.innerHTML = '<i class="fas fa-play me-1"></i> Resume';
    } else {
        timerInterval = setInterval(() => {
            secondsElapsed++;
            const mins = String(Math.floor(secondsElapsed / 60)).padStart(2, '0');
            const secs = String(secondsElapsed % 60).padStart(2, '0');
            document.getElementById('callTimer').textContent = `${mins}:${secs}`;
        }, 1000);
        btn.innerHTML = '<i class="fas fa-pause me-1"></i> Pause';
    }
}

function selectTier(tier) {
    document.getElementById('tierBronze').checked = (tier === 'bronze');
    document.getElementById('tierSilver').checked = (tier === 'silver');
    document.getElementById('tierGold').checked   = (tier === 'gold');
}

function copyClubScript(scriptText) {
    navigator.clipboard.writeText(scriptText).then(() => {
        alert('Insight script copied! Paste or speak into your presentation.');
    });
}
</script>
