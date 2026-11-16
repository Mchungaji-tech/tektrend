<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Growth Readiness Score · Tek Trend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --brand-primary: #2563eb;
            --brand-dark: #0f172a;
            --brand-bg: #f8fafc;
        }
        body {
            background-color: var(--brand-bg);
            color: #1e293b;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            min-height: 100vh;
        }
        .results-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            padding: 4rem 1rem 3.5rem;
            text-align: center;
        }
        .score-circle {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            border: 6px solid #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.8rem;
            font-weight: 800;
            color: #10b981;
            margin: 0 auto 1.5rem;
            background: rgba(16,185,129,0.08);
        }
    </style>
</head>
<body>

    <!-- Hero Score Summary -->
    <section class="results-hero">
        <div class="container" style="max-width: 780px;">
            <div class="score-circle">
                <?= $scorePercentage ?>%
            </div>
            <h1 class="fw-bold mb-2">Growth Readiness Score for <?= htmlspecialchars($name) ?></h1>
            <p class="text-white-50 m-0" style="font-size: 1.1rem;">
                Based on Daniel Priestley's LAPS Framework (Leads &rarr; Appointments &rarr; Presentations &rarr; Sales)
            </p>
        </div>
    </section>

    <!-- Main Results Breakdown -->
    <main class="container my-5" style="max-width: 800px;">
        <!-- Executive Assessment Summary -->
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 16px; background: #fff;">
            <h4 class="fw-bold mb-3 text-dark"><i class="fas fa-microscope me-2 text-primary"></i> Diagnostic Summary</h4>
            <p style="font-size: 1rem; line-height: 1.6;" class="text-muted">
                <?php if ($scorePercentage >= 75): ?>
                <strong class="text-success">Tier 1: High Scaling Readiness.</strong> Your business has strong foundational elements. To transition from 6-figure revenue to high 7-figure authority, your next priority is transitioning from manual sales calls into systemized 3-tier product packaging (Gold, Silver, Bronze) and an asset-driven LAPS rhythm.
                <?php elseif ($scorePercentage >= 50): ?>
                <strong class="text-primary">Tier 2: Growth Bottleneck Identified.</strong> You are generating interest, but your conversion pipeline drops off between booking appointments and closing presentations. By executing the 3-Baskets discovery model and the 7-touch follow-up cadence, you can double conversion rates without spending more on traffic.
                <?php else: ?>
                <strong class="text-warning text-dark">Tier 3: Foundational Architecture Needed.</strong> You are currently stuck in sporadic word-of-mouth with no predictable lead engine. You need to implement the 11 Touches in 90 Days visibility law and create Signal of Interest diagnostic assets.
                <?php endif; ?>
            </p>

            <!-- CTA: Book 1-on-1 Consultation -->
            <div class="p-4 rounded mt-3" style="background: linear-gradient(135deg, rgba(37,99,235,0.08) 0%, rgba(37,99,235,0.02) 100%); border-left: 4px solid var(--brand-primary);">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5 class="fw-bold m-0 text-primary">Schedule Your 1-on-1 Diagnostic Consultation</h5>
                        <small class="text-muted">Review your 3 Baskets with our Senior Solutions Architect via live video.</small>
                    </div>
                    <a href="<?= eurl('/#consultation') ?>" class="btn btn-primary fw-bold px-4 py-2" style="border-radius: 8px;">
                        <i class="fas fa-video me-1"></i> Book Video Meeting
                    </a>
                </div>
            </div>
        </div>

        <!-- Answers Breakdown -->
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 16px; background: #fff;">
            <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-clipboard-list me-2 text-primary"></i> Your Growth Dimensions</h4>

            <div class="vstack gap-3">
                <?php foreach ($answers as $a): ?>
                <div class="p-3 rounded border bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="text-dark" style="font-size: 0.95rem;"><?= htmlspecialchars($a['question']) ?></strong>
                        <span class="badge bg-secondary"><?= ucfirst($a['basket']) ?> Basket</span>
                    </div>
                    <div class="text-primary fw-bold mb-1" style="font-size: 0.9rem;">
                        <i class="fas fa-check-circle me-1"></i> <?= htmlspecialchars($a['answer']) ?>
                    </div>
                    <?php if (!empty($a['hint'])): ?>
                    <small class="text-muted d-block fst-italic">
                        <i class="fas fa-lightbulb text-warning me-1"></i> Strategic Action: <?= htmlspecialchars($a['hint']) ?>
                    </small>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Return Home -->
        <div class="text-center my-4">
            <a href="<?= eurl('/') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-home me-1"></i> Return to Tek Trend Homepage
            </a>
        </div>
    </main>

    <footer class="text-center py-4 text-muted border-top bg-white" style="font-size: 0.85rem;">
        <div class="container">
            Tek Trend Innovations · Bespoke Software Architecture &amp; LAPS Growth Systems
        </div>
    </footer>
</body>
</html>
