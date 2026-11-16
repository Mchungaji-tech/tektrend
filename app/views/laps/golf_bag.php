<?php
/**
 * Sales Golf Bag: Insights & Methods Repository
 * Implements Daniel Priestley's "Golf Bag" concept of 5-10 pre-rehearsed frameworks
 */
?>
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= eurl('/laps') ?>">LAPS Console</a></li>
                    <li class="breadcrumb-item active">Golf Bag Repository</li>
                </ol>
            </nav>
            <h2 class="fw-bold m-0" style="letter-spacing: -0.02em;">Sales Golf Bag of Insights &amp; Methods</h2>
            <p class="text-muted m-0" style="font-size: 0.9rem;">
                "Great salespeople have 5 to 10 insights and methods in their mental golf bag ready to pull out at the right moment."
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= eurl('/laps') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to LAPS
            </a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newClubModal">
                <i class="fas fa-plus me-1"></i> Add Club to Bag
            </button>
        </div>
    </div>

    <!-- Filter Buttons -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <button class="btn btn-sm btn-dark filter-btn active" onclick="filterClubs('all')">All Clubs (<?= count($items) ?>)</button>
        <button class="btn btn-sm btn-outline-primary filter-btn" onclick="filterClubs('insight')">Insights (Perspectives &amp; Authority)</button>
        <button class="btn btn-sm btn-outline-success filter-btn" onclick="filterClubs('method')">Methods (Frameworks &amp; Journeys)</button>
        <button class="btn btn-sm btn-outline-warning text-dark filter-btn" onclick="filterClubs('objection_handler')">Objection Handlers (Ball-Boy)</button>
    </div>

    <!-- Golf Bag Grid -->
    <div class="row g-4" id="golfBagGrid">
        <?php foreach ($items as $item): ?>
        <div class="col-lg-6 club-item" data-type="<?= htmlspecialchars($item['type']) ?>">
            <div class="card h-100 border-0 shadow-sm" style="border-radius: 14px; border-top: 4px solid <?= $item['type'] === 'insight' ? '#3b82f6' : ($item['type'] === 'method' ? '#10b981' : '#f59e0b') ?> !important;">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge mb-1 <?= $item['type'] === 'insight' ? 'bg-primary' : ($item['type'] === 'method' ? 'bg-success' : 'bg-warning text-dark') ?>">
                            <?= ucfirst(str_replace('_', ' ', $item['type'])) ?>
                        </span>
                        <h5 class="fw-bold m-0 text-dark"><?= htmlspecialchars($item['title']) ?></h5>
                    </div>
                    <form action="<?= eurl('/laps/golf-bag/' . $item['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('Remove this club from your Golf Bag?');">
                        <?= csrfField() ?>
                        <button type="submit" class="btn btn-sm text-danger border-0 p-1">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
                <div class="card-body p-3" style="font-size: 0.88rem;">
                    <p class="text-muted mb-3"><?= htmlspecialchars($item['summary']) ?></p>

                    <?php if (!empty($item['talking_points'])): ?>
                    <div class="p-2 mb-3 rounded bg-light border">
                        <strong class="d-block text-secondary mb-1" style="font-size: 0.78rem; text-transform: uppercase;">Key Talking Points:</strong>
                        <div class="text-dark" style="white-space: pre-line;"><?= htmlspecialchars($item['talking_points']) ?></div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($item['example_script'])): ?>
                    <div class="p-2 rounded border bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-secondary" style="font-size: 0.78rem; text-transform: uppercase;">Spoken Delivery Script:</strong>
                            <button type="button" class="btn btn-xs btn-outline-dark" onclick="copyText(`<?= addslashes(htmlspecialchars($item['example_script'])) ?>`)">
                                <i class="fas fa-copy me-1"></i> Copy
                            </button>
                        </div>
                        <div class="fst-italic text-muted" style="white-space: pre-line;"><?= htmlspecialchars($item['example_script']) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal: Add New Club -->
<div class="modal fade" id="newClubModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header bg-dark text-white" style="border-radius: 14px 14px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fas fa-golf-ball me-2 text-success"></i> Add New Club to Golf Bag</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= eurl('/laps/golf-bag') ?>" method="POST">
                <?= csrfField() ?>
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Framework / Insight Title</label>
                            <input type="text" class="form-control" name="title" placeholder="e.g. The 80/20 Software Architecture Leverage" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Club Type</label>
                            <select class="form-select" name="type">
                                <option value="insight">Insight (Big Picture Perspective)</option>
                                <option value="method">Method (Proprietary Step-by-Step)</option>
                                <option value="case_study">Case Study (Proof Point)</option>
                                <option value="objection_handler">Objection Handler (Ball-Boy)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Summary &amp; When to Pull This Club</label>
                        <textarea class="form-control" name="summary" rows="2" placeholder="Explain what problem or prize triggers pulling this club..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Talking Points</label>
                        <textarea class="form-control" name="talking_points" rows="3" placeholder="- Point 1&#10;- Point 2&#10;- Point 3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Spoken Script / Pitch Delivery</label>
                        <textarea class="form-control" name="example_script" rows="3" placeholder="What the salesperson says word-for-word..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light" style="border-radius: 0 0 14px 14px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">Save to Golf Bag</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function filterClubs(type) {
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active', 'btn-dark'));
    event.target.classList.add('active', 'btn-dark');

    const items = document.querySelectorAll('.club-item');
    items.forEach(item => {
        if (type === 'all' || item.getAttribute('data-type') === type) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function copyText(txt) {
    navigator.clipboard.writeText(txt).then(() => {
        alert('Copied to clipboard!');
    });
}
</script>
