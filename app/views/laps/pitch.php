<?php
/**
 * Hook Pitch Engine: Name, Same, Fame, Pain, Aim, Game
 * Implements Daniel Priestley's 30-second appointment booking framework
 */
?>
<div class="container-fluid p-0">
    <!-- Breadcrumb & Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= eurl('/laps') ?>">LAPS Console</a></li>
                    <li class="breadcrumb-item active">30s Hook Pitch Engine</li>
                </ol>
            </nav>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.02em;">
                Hook Pitch: <?= htmlspecialchars($lead['first_name'] . ' ' . $lead['last_name']) ?>
            </h2>
            <p class="text-muted m-0" style="font-size: 0.9rem;">
                "The first sale is not about the product. It's about getting people to commit time to explore what you offer."
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= eurl('/laps') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to LAPS
            </a>
            <button type="button" class="btn btn-success fw-bold" onclick="copyFullPitch()">
                <i class="fas fa-copy me-1"></i> Copy 30s Pitch
            </button>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left: 4-Step Appointment Setting Flow & 6 Pitch Pillars -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom p-3">
                    <h5 class="fw-bold m-0 text-primary">
                        <i class="fas fa-microphone-alt me-2"></i> Daniel Priestley's Hook Pitch Framework
                    </h5>
                    <small class="text-muted">Must fit in 30–45 seconds spoken aloud or 1 concise paragraph in text/WhatsApp.</small>
                </div>
                <div class="card-body p-4">
                    <form action="<?= eurl('/laps/pitch/' . $lead['id']) ?>" method="POST" id="pitchForm">
                        <?= csrfField() ?>

                        <!-- Pillar 1: NAME -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark d-flex justify-content-between">
                                <span>1. NAME <small class="text-muted fw-normal">(Who are you and where are you calling from?)</small></span>
                                <span class="badge bg-light text-secondary border">Who</span>
                            </label>
                            <input type="text" class="form-control" name="pitch_name" id="pName" value="<?= htmlspecialchars($pitch['name']) ?>" required oninput="updatePreview()">
                        </div>

                        <!-- Pillar 2: SAME -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark d-flex justify-content-between">
                                <span>2. SAME <small class="text-muted fw-normal">(Familiar category & reference point they already understand)</small></span>
                                <span class="badge bg-light text-secondary border">Category</span>
                            </label>
                            <input type="text" class="form-control" name="pitch_same" id="pSame" value="<?= htmlspecialchars($pitch['same']) ?>" required oninput="updatePreview()">
                        </div>

                        <!-- Pillar 3: FAME -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark d-flex justify-content-between">
                                <span>3. FAME <small class="text-muted fw-normal">(What makes you special? Awards, stats, client numbers, track record)</small></span>
                                <span class="badge bg-light text-secondary border">Distinction</span>
                            </label>
                            <input type="text" class="form-control" name="pitch_fame" id="pFame" value="<?= htmlspecialchars($pitch['fame']) ?>" required oninput="updatePreview()">
                        </div>

                        <!-- Pillar 4: PAIN -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark d-flex justify-content-between">
                                <span>4. PAIN <small class="text-muted fw-normal">(The core frustration or bottleneck they experience before buying)</small></span>
                                <span class="badge bg-danger text-white">Crucial</span>
                            </label>
                            <textarea class="form-control" name="pitch_pain" id="pPain" rows="2" required oninput="updatePreview()"><?= htmlspecialchars($pitch['pain']) ?></textarea>
                        </div>

                        <!-- Pillar 5: AIM -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark d-flex justify-content-between">
                                <span>5. AIM <small class="text-muted fw-normal">(What you aim to do about that frustration: 10x better outcome)</small></span>
                                <span class="badge bg-light text-secondary border">Mission</span>
                            </label>
                            <input type="text" class="form-control" name="pitch_aim" id="pAim" value="<?= htmlspecialchars($pitch['aim']) ?>" required oninput="updatePreview()">
                        </div>

                        <!-- Pillar 6: GAME -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark d-flex justify-content-between">
                                <span>6. GAME <small class="text-muted fw-normal">(The bigger vision of what your company wants to achieve in the industry)</small></span>
                                <span class="badge bg-light text-secondary border">Vision</span>
                            </label>
                            <input type="text" class="form-control" name="pitch_game" id="pGame" value="<?= htmlspecialchars($pitch['game']) ?>" required oninput="updatePreview()">
                        </div>

                        <div class="form-check form-switch mb-4 p-3 bg-light rounded border">
                            <input class="form-check-input ms-0 me-2" type="checkbox" id="advanceCheck" name="advance_to_appointment" value="1" checked>
                            <label class="form-check-label fw-bold" for="advanceCheck">
                                Advance Lead to "A · Appointments" stage upon saving
                            </label>
                            <div class="text-muted small ps-4">Secures this prospect into your weekly appointment pipeline rhythm.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-bold" style="border-radius: 8px;">
                                <i class="fas fa-save me-1"></i> Save Hook Pitch &amp; Update Lead
                            </button>
                            <a href="<?= eurl('/laps') ?>" class="btn btn-outline-secondary py-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right: Real-time Spoken & WhatsApp Script Preview -->
        <div class="col-lg-4">
            <!-- 4-Step Call Blueprint -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%); border: 1px solid #e2e8f0;">
                <div class="card-header bg-transparent border-0 p-3 pb-0">
                    <h6 class="fw-bold m-0 text-dark"><i class="fas fa-list-ol me-2 text-primary"></i> 4 Steps to Booking</h6>
                </div>
                <div class="card-body p-3 pt-2" style="font-size: 0.85rem;">
                    <ol class="ps-3 mb-0 text-muted">
                        <li class="mb-1"><strong>Reaffirm Relevance:</strong> "You filled in our growth form/scorecard..."</li>
                        <li class="mb-1"><strong>Ask Permission:</strong> "Have I caught you at a good time? I've got 60 seconds to see if it's appropriate to set an appointment..."</li>
                        <li class="mb-1"><strong>Pitch Value:</strong> Deliver the 30-second Hook Pitch below.</li>
                        <li><strong>Ask Commitment:</strong> "Here's the link to my diary, or suggest a time that suits your schedule."</li>
                    </ol>
                </div>
            </div>

            <!-- Spoken Script Card -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark"><i class="fas fa-comment-dots me-1 text-success"></i> Spoken / WhatsApp Script</span>
                    <button class="btn btn-sm btn-outline-success" onclick="copyFullPitch()">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
                <div class="card-body p-3" style="font-size: 0.88rem; line-height: 1.6; background: #fafafa;">
                    <p id="pitchPreview" class="m-0 text-dark" style="white-space: pre-wrap; font-family: system-ui, sans-serif;"></p>
                </div>
            </div>

            <!-- Prospect Context Box -->
            <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom p-3">
                    <span class="fw-bold text-dark"><i class="fas fa-user-circle me-1 text-info"></i> Prospect Dossier</span>
                </div>
                <div class="card-body p-3" style="font-size: 0.85rem;">
                    <div class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($lead['email'] ?? 'N/A') ?></div>
                    <div class="mb-1"><strong>Phone:</strong> <?= htmlspecialchars($lead['phone'] ?? 'N/A') ?></div>
                    <div class="mb-1"><strong>Company:</strong> <?= htmlspecialchars($lead['company'] ?? 'N/A') ?></div>
                    <div class="mb-1"><strong>Signal Type:</strong> <span class="badge bg-secondary"><?= htmlspecialchars($lead['signal_type'] ?? 'form') ?></span></div>
                    <?php if (!empty($lead['assessment_score'])): ?>
                    <div class="mt-2 p-2 rounded bg-light border text-primary fw-bold">
                        Diagnostic Score: <?= $lead['assessment_score'] ?>%
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updatePreview() {
    const name = document.getElementById('pName').value.trim();
    const same = document.getElementById('pSame').value.trim();
    const fame = document.getElementById('pFame').value.trim();
    const pain = document.getElementById('pPain').value.trim();
    const aim  = document.getElementById('pAim').value.trim();
    const game = document.getElementById('pGame').value.trim();

    const script = `Hi <?= htmlspecialchars($lead['first_name']) ?>, this is ${name}.

${same}. ${fame}.

Right now, ${pain}.

What we aim to do is ${aim}.

Our bigger vision is that ${game}.

I'd love to set a brief 15-minute time on our calendar to explore if this is relevant for your roadmap. What time works best for you this week?`;

    document.getElementById('pitchPreview').textContent = script;
}

function copyFullPitch() {
    const text = document.getElementById('pitchPreview').textContent;
    navigator.clipboard.writeText(text).then(() => {
        alert('Hook pitch copied to clipboard!');
    });
}

document.addEventListener('DOMContentLoaded', updatePreview);
</script>
