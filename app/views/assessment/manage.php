<?php
/**
 * Signals of Interest & Scorecards Management (ScoreApp Engine)
 */
?>
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= eurl('/laps') ?>">LAPS Console</a></li>
                    <li class="breadcrumb-item active">Signals of Interest &amp; Scorecards</li>
                </ol>
            </nav>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.02em;">Signals of Interest &amp; Scorecards</h2>
            <p class="text-muted m-0" style="font-size: 0.9rem;">
                "The signal of interest happens on your landing page. When people fill in an online assessment, that is a strong qualified lead."
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= eurl('/laps') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to LAPS
            </a>
            <a href="<?= eurl('/assessment/growth-readiness') ?>" target="_blank" class="btn btn-primary">
                <i class="fas fa-external-link-alt me-1"></i> Open Live Scorecard
            </a>
        </div>
    </div>

    <!-- Active Assessments -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-header bg-white border-bottom p-3">
            <h5 class="fw-bold m-0 text-dark"><i class="fas fa-clipboard-check me-2 text-primary"></i> Active Diagnostic Scorecards</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr style="font-size: 0.8rem; text-transform: uppercase;">
                            <th class="ps-4">Title</th>
                            <th>Public Link</th>
                            <th>Total Submissions</th>
                            <th>Average Readiness</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($assessments as $a): ?>
                        <tr>
                            <td class="ps-4">
                                <strong class="text-dark"><?= htmlspecialchars($a['title']) ?></strong>
                                <small class="text-muted d-block"><?= htmlspecialchars($a['subtitle']) ?></small>
                            </td>
                            <td>
                                <code>/assessment/<?= htmlspecialchars($a['slug']) ?></code>
                            </td>
                            <td>
                                <span class="badge bg-secondary"><?= (int)$a['submission_count'] ?> completed</span>
                            </td>
                            <td>
                                <span class="fw-bold text-success"><?= round((float)$a['avg_score']) ?>%</span>
                            </td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="<?= eurl('/assessment/' . $a['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i> View Live
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Submissions Table -->
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-header bg-white border-bottom p-3">
            <h5 class="fw-bold m-0 text-dark"><i class="fas fa-users me-2 text-success"></i> Recent Scorecard Submissions (Auto-generated LAPS Leads)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr style="font-size: 0.8rem; text-transform: uppercase;">
                            <th class="ps-4">Prospect</th>
                            <th>Company</th>
                            <th>Score</th>
                            <th>LAPS Stage</th>
                            <th>Date</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentSubmissions)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No scorecard submissions logged yet.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($recentSubmissions as $sub): ?>
                        <tr>
                            <td class="ps-4">
                                <strong><?= htmlspecialchars($sub['name']) ?></strong>
                                <small class="text-muted d-block"><?= htmlspecialchars($sub['email']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($sub['company'] ?? 'Individual') ?></td>
                            <td>
                                <span class="badge bg-primary" style="font-size: 0.82rem;">
                                    <?= $sub['score_percentage'] ?>%
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <?= ucfirst($sub['laps_stage'] ?? 'lead') ?>
                                </span>
                            </td>
                            <td class="text-muted" style="font-size: 0.85rem;">
                                <?= date('M j, Y H:i', strtotime($sub['created_at'])) ?>
                            </td>
                            <td class="text-end pe-4">
                                <a href="<?= eurl('/assessments/' . $sub['id'] . '/responses') ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-list me-1"></i> Responses
                                </a>
                                <?php if (!empty($sub['lead_id'])): ?>
                                <a href="<?= eurl('/laps/pitch/' . $sub['lead_id']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-bullhorn me-1"></i> Hook Pitch
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
