<?php
/**
 * Sales Presentation Studio - Index
 */
?>
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.02em;">Sales Presentation Studio</h2>
            <p class="text-muted m-0" style="font-size: 0.9rem;">
                "The presentation is where you make your money. 10 components executed with excellence."
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= eurl('/laps') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to LAPS Console
            </a>
            <a href="<?= eurl('/laps/golf-bag') ?>" class="btn btn-outline-success">
                <i class="fas fa-golf-ball me-1"></i> Open Golf Bag
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-header bg-white border-bottom p-3">
            <h5 class="fw-bold m-0 text-dark">
                <i class="fas fa-users-cog me-2 text-warning"></i> Prospects Ready for Sales Presentation
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em;">
                            <th class="ps-4">Prospect</th>
                            <th>Company</th>
                            <th>LAPS Stage</th>
                            <th>3 Baskets Status</th>
                            <th>Estimated Value</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($leads)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-calendar-check fa-3x mb-3 text-secondary opacity-50"></i>
                                <h5>No active appointments awaiting presentation</h5>
                                <p class="mb-3">Move leads to "Appointment" stage from your LAPS Dashboard.</p>
                                <a href="<?= eurl('/laps') ?>" class="btn btn-primary btn-sm">Go to LAPS Dashboard</a>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($leads as $l): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($l['first_name'] . ' ' . $l['last_name']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($l['email'] ?? '') ?></small>
                            </td>
                            <td><?= htmlspecialchars($l['company'] ?? 'Individual') ?></td>
                            <td>
                                <span class="badge" style="background: <?= $l['laps_stage'] === 'presentation' ? '#f59e0b' : '#8b5cf6' ?>;">
                                    <?= ucfirst($l['laps_stage']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($l['present_situation']) && !empty($l['prize_outcome'])): ?>
                                <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> 3 Baskets Filled</span>
                                <?php else: ?>
                                <span class="badge bg-secondary opacity-75">Incomplete</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-success">
                                <?= formatCurrency($l['value'] ?? 0) ?>
                            </td>
                            <td class="text-end pe-4">
                                <a href="<?= eurl('/laps/studio/' . $l['id']) ?>" class="btn btn-warning text-dark fw-bold btn-sm shadow-sm" style="border-radius: 6px;">
                                    <i class="fas fa-play-circle me-1"></i> Launch 10-Step Studio
                                </a>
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
