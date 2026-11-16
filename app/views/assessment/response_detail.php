<?php
/**
 * Scorecard Submission Responses Detail
 */
?>
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= eurl('/laps') ?>">LAPS Console</a></li>
                    <li class="breadcrumb-item"><a href="<?= eurl('/assessments') ?>">Scorecards</a></li>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($submission['name']) ?></li>
                </ol>
            </nav>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.02em;">
                Scorecard Breakdown: <?= htmlspecialchars($submission['name']) ?>
            </h2>
            <p class="text-muted m-0" style="font-size: 0.9rem;">
                Submitted on <?= date('M j, Y H:i', strtotime($submission['created_at'])) ?> · Overall Score: <strong><?= $submission['score_percentage'] ?>%</strong>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= eurl('/assessments') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Scorecards
            </a>
            <?php if (!empty($submission['lead_id'])): ?>
            <a href="<?= eurl('/laps/pitch/' . $submission['lead_id']) ?>" class="btn btn-primary">
                <i class="fas fa-bullhorn me-1"></i> Open Hook Pitch
            </a>
            <a href="<?= eurl('/laps/studio/' . $submission['lead_id']) ?>" class="btn btn-warning text-dark fw-bold">
                <i class="fas fa-play me-1"></i> Launch 10-Step Studio
            </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        <!-- Prospect Card -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom p-3">
                    <h6 class="fw-bold m-0 text-dark"><i class="fas fa-user me-2 text-primary"></i> Prospect Dossier</h6>
                </div>
                <div class="card-body p-3" style="font-size: 0.88rem;">
                    <div class="mb-2"><strong>Name:</strong> <?= htmlspecialchars($submission['name']) ?></div>
                    <div class="mb-2"><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($submission['email']) ?>"><?= htmlspecialchars($submission['email']) ?></a></div>
                    <div class="mb-2"><strong>Phone:</strong> <?= htmlspecialchars($submission['phone'] ?? 'N/A') ?></div>
                    <div class="mb-2"><strong>Company:</strong> <?= htmlspecialchars($submission['company'] ?? 'N/A') ?></div>
                    <div class="mb-2"><strong>Assessment:</strong> <?= htmlspecialchars($submission['assessment_title']) ?></div>
                    <div class="mt-3 p-3 text-center rounded" style="background: rgba(37,99,235,0.08);">
                        <div class="fw-bold text-muted small text-uppercase">Diagnostic Score</div>
                        <div class="fw-bold text-primary" style="font-size: 2rem;"><?= $submission['score_percentage'] ?>%</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Responses by 3 Baskets -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 14px;">
                <div class="card-header bg-white border-bottom p-3">
                    <h6 class="fw-bold m-0 text-dark"><i class="fas fa-clipboard-check me-2 text-success"></i> Answers &amp; Strategic Hints</h6>
                </div>
                <div class="card-body p-4">
                    <div class="vstack gap-3">
                        <?php foreach ($answers as $a): ?>
                        <div class="p-3 border rounded bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-secondary"><?= ucfirst($a['basket'] ?? 'situation') ?> Basket</span>
                                <span class="badge bg-primary">Score: <?= $a['score'] ?? 5 ?>/10</span>
                            </div>
                            <h6 class="fw-bold text-dark mt-2 mb-1"><?= htmlspecialchars($a['question'] ?? '') ?></h6>
                            <p class="text-primary fw-bold mb-1" style="font-size: 0.95rem;">
                                &rarr; <?= htmlspecialchars($a['answer'] ?? '') ?>
                            </p>
                            <?php if (!empty($a['hint'])): ?>
                            <small class="text-muted d-block fst-italic">
                                <i class="fas fa-lightbulb text-warning me-1"></i> Strategic Action: <?= htmlspecialchars($a['hint']) ?>
                            </small>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
