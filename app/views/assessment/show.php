<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($assessment['title']) ?> · Tek Trend</title>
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
            display: flex;
            flex-direction: column;
        }
        .scorecard-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            padding: 3.5rem 1rem 3rem;
            text-align: center;
        }
        .option-label {
            display: block;
            background: #fff;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.15rem 1.25rem;
            margin-bottom: 0.85rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .option-label:hover {
            border-color: var(--brand-primary);
            background: #f0f7ff;
            transform: translateY(-1px);
        }
        .form-check-input:checked + .option-text {
            color: var(--brand-primary);
            font-weight: 600;
        }
        .option-card-checked {
            border-color: var(--brand-primary) !important;
            background: #eff6ff !important;
            box-shadow: 0 4px 12px rgba(37,99,235,0.1);
        }
        .progress-bar-wrap {
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        .progress-bar-fill {
            height: 100%;
            background: var(--brand-primary);
            width: 0%;
            transition: width 0.3s ease;
        }
    </style>
</head>
<body>

    <!-- Header Banner -->
    <header class="scorecard-header">
        <div class="container" style="max-width: 780px;">
            <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill" style="background: rgba(255,255,255,0.1); font-size: 0.85rem;">
                <i class="fas fa-chart-pie text-info"></i> Official LAPS Growth Diagnostic
            </div>
            <h1 class="fw-bold mb-2" style="font-size: 2.2rem; letter-spacing: -0.02em;">
                <?= htmlspecialchars($assessment['title']) ?>
            </h1>
            <p class="text-white-50 m-0" style="font-size: 1.1rem;">
                <?= htmlspecialchars($assessment['subtitle']) ?>
            </p>
        </div>
    </header>

    <!-- Main Diagnostic Assessment Flow -->
    <main class="container my-5" style="max-width: 760px; flex: 1;">
        <!-- Progress Bar -->
        <div class="progress-bar-wrap">
            <div class="progress-bar-fill" id="progressBar"></div>
        </div>

        <form action="<?= eurl('/assessment/' . $assessment['slug'] . '/submit') ?>" method="POST" id="scorecardForm">
            <?php foreach ($questions as $idx => $q): ?>
            <div class="question-step" id="step-<?= $idx ?>" style="<?= $idx > 0 ? 'display: none;' : '' ?>">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-primary text-uppercase" style="font-size: 0.75rem;">Question <?= ($idx + 1) ?> of <?= count($questions) ?></span>
                    <span class="text-muted" style="font-size: 0.82rem; text-transform: uppercase;"><?= ucfirst($q['basket']) ?> Basket</span>
                </div>

                <h3 class="fw-bold mb-4" style="font-size: 1.4rem;">
                    <?= htmlspecialchars($q['question_text']) ?>
                </h3>

                <div class="options-container mb-4">
                    <?php foreach ($q['options'] as $opt): ?>
                    <label class="option-label" onclick="selectOption(this, <?= $idx ?>, <?= count($questions) ?>)">
                        <div class="d-flex align-items-start gap-3">
                            <input class="form-check-input mt-1" type="radio" name="answers[<?= $q['id'] ?>]" value="<?= $opt['id'] ?>" required>
                            <span class="option-text" style="font-size: 1rem;"><?= htmlspecialchars($opt['option_text']) ?></span>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex justify-content-between">
                    <?php if ($idx > 0): ?>
                    <button type="button" class="btn btn-outline-secondary" onclick="prevStep(<?= $idx ?>)">
                        <i class="fas fa-arrow-left me-1"></i> Previous
                    </button>
                    <?php else: ?>
                    <div></div>
                    <?php endif; ?>

                    <button type="button" class="btn btn-primary px-4 fw-bold" onclick="nextStep(<?= $idx ?>, <?= count($questions) ?>)">
                        Next <i class="fas fa-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Final Lead Capture Step (Scores the Lead) -->
            <div class="question-step" id="step-final" style="display: none;">
                <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 16px; background: #fff;">
                    <div style="width: 56px; height: 56px; border-radius: 50%; background: rgba(37,99,235,0.1); color: var(--brand-primary); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1rem;">
                        <i class="fas fa-envelope-open-text"></i>
                    </div>
                    <h3 class="fw-bold mb-2">Where Should We Send Your Scorecard &amp; Analysis?</h3>
                    <p class="text-muted mb-4" style="font-size: 0.95rem;">
                        We've calculated your growth readiness score across lead generation, presentation conversion, and systems automation. Enter your details to view your results instantly.
                    </p>

                    <div class="row g-3 text-start mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Full Name *</label>
                            <input type="text" class="form-control py-2" name="name" placeholder="e.g. Jane Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Work Email *</label>
                            <input type="email" class="form-control py-2" name="email" placeholder="jane@company.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phone Number (WhatsApp)</label>
                            <input type="tel" class="form-control py-2" name="phone" placeholder="+254 700 000 000">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Company / Brand Name</label>
                            <input type="text" class="form-control py-2" name="company" placeholder="e.g. Acme Tech Labs">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary py-3 px-5 fw-bold shadow" style="font-size: 1.1rem; border-radius: 10px;">
                        <i class="fas fa-chart-line me-2"></i> Reveal My Growth Score &amp; Insights
                    </button>
                    <small class="text-muted mt-2 d-block">100% Confidential. Instant personalized diagnostic report.</small>
                </div>
            </div>
        </form>
    </main>

    <!-- Simple Footer -->
    <footer class="text-center py-4 text-muted border-top bg-white" style="font-size: 0.85rem;">
        <div class="container">
            Tek Trend Innovations · Powered by Daniel Priestley's LAPS Methodology
        </div>
    </footer>

    <script>
    const totalQuestions = <?= count($questions) ?>;

    function updateProgress(step) {
        const percentage = Math.round((step / totalQuestions) * 100);
        document.getElementById('progressBar').style.width = percentage + '%';
    }

    function selectOption(labelEl, curStep, total) {
        const container = labelEl.closest('.options-container');
        container.querySelectorAll('.option-label').forEach(el => el.classList.remove('option-card-checked'));
        labelEl.classList.add('option-card-checked');
        const radio = labelEl.querySelector('input[type="radio"]');
        radio.checked = true;

        // Auto-advance after small delay for smooth experience
        setTimeout(() => {
            nextStep(curStep, total);
        }, 250);
    }

    function nextStep(curStep, total) {
        const curEl = document.getElementById('step-' + curStep);
        const radioChecked = curEl.querySelector('input[type="radio"]:checked');
        if (!radioChecked) {
            alert('Please select an option to continue.');
            return;
        }

        curEl.style.display = 'none';
        if (curStep + 1 < total) {
            document.getElementById('step-' + (curStep + 1)).style.display = 'block';
            updateProgress(curStep + 1);
        } else {
            document.getElementById('step-final').style.display = 'block';
            updateProgress(totalQuestions);
        }
    }

    function prevStep(curStep) {
        document.getElementById('step-' + curStep).style.display = 'none';
        document.getElementById('step-' + (curStep - 1)).style.display = 'block';
        updateProgress(curStep - 1);
    }
    </script>
</body>
</html>
